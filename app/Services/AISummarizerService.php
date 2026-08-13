<?php

namespace App\Services;

use App\Models\Documents;
use App\Models\DocumentSummary;
use App\Services\FileContentExtractor;
use OpenAI;
use Illuminate\Support\Facades\Log;

class AISummarizerService
{
    protected $extractor;

    public function __construct(FileContentExtractor $extractor)
    {
        $this->extractor = $extractor;
    }

    /**
     * Generate or fetch cached summary for a document
     */
    public function generateSummary(Documents $document)
    {
        // 1. Check Cache in Database
        $cached = DocumentSummary::where('document_id', $document->id)->first();
        if ($cached) {
            return [
                'overview' => $cached->overview,
                'key_points' => $cached->key_points,
                'warnings' => $cached->warnings,
                'action_items' => $cached->action_items
            ];
        }

        // 2. Cache Miss: Extract content
        $content = $this->extractor->extractContent($document->url, $document->location);

        if (empty(trim($content))) {
            $content = "Dokumen ini belum memiliki teks yang dapat diekstrak atau merupakan file gambar tanpa teks tebal.";
        } else {
            if (mb_strlen($content) > 100000) {
                $content = mb_substr($content, 0, 100000) . "\n... [Teks dipotong demi efisiensi pemrosesan AI]";
            }
        }

        // 3. System Prompt
        $prompt = "Anda adalah AI Executive Document Analyst profesional.\n"
            . "Berikut adalah isi teks dari dokumen berjudul \"{$document->name}\":\n\n"
            . "=== ISI DOKUMEN ===\n"
            . "{$content}\n"
            . "=== AKHIR DOKUMEN ===\n\n"
            . "Tugas Anda: Buatlah Ringkasan Eksekutif (Executive Summary) profesional, padat, dan terstruktur rapi dalam Bahasa Indonesia sesuai jenis dokumen.\n\n"
            . "ATURAN FORMAT WAJIB (SANGAT PENTING UTK PARSING):\n"
            . "Anda WAJIB menuliskan 4 judul bagian ini secara persis:\n"
            . "### 📌 Ringkasan Eksekutif\n"
            . "(Isi ringkasan)\n\n"
            . "### 🎯 Poin-Poin & Klausul Utama\n"
            . "(Isi poin-poin)\n\n"
            . "### ⚠️ Peringatan & Tenggat Waktu\n"
            . "(Isi peringatan)\n\n"
            . "### 💡 Rekomendasi Tindakan\n"
            . "(Isi rekomendasi)";

        // 4. API Request
        $apiKey = env('GROQ_API_KEY', env('OPENAI_API_KEY'));
        if (empty($apiKey)) {
            throw new \Exception('API key is not configured.');
        }

        $client = OpenAI::factory()
            ->withApiKey($apiKey)
            ->withBaseUri('https://api.groq.com/openai/v1')
            ->make();

        $response = $client->chat()->create([
            'model' => 'llama-3.3-70b-versatile',
            'messages' => [
                ['role' => 'user', 'content' => $prompt],
            ],
            'temperature' => 0.3
        ]);

        $fullMarkdown = $response->choices[0]->message->content ?? '';

        // 5. Parse Markdown using Regex
        $parsed = $this->parseMarkdown($fullMarkdown);

        // 6. Save to DB
        $summary = DocumentSummary::create([
            'document_id' => $document->id,
            'overview' => $parsed['overview'],
            'key_points' => $parsed['key_points'],
            'warnings' => $parsed['warnings'],
            'action_items' => $parsed['action_items']
        ]);

        return $parsed;
    }

    /**
     * MarkdownSplitterEngine using Regex
     */
    protected function parseMarkdown($text)
    {
        $parsed = [
            'overview' => '',
            'key_points' => '',
            'warnings' => '',
            'action_items' => ''
        ];

        // Ensure newline normalization
        $text = str_replace("\r\n", "\n", $text);

        // Define regex for each section
        // We look for ### Title, then capture everything until the next ### or end of string
        $sections = [
            'overview' => '/###\s*(?:\*\*)?\s*(?:📌)?\s*Ringkasan Eksekutif\s*(?:\*\*)?\s*(.*?)(?=###|$)/is',
            'key_points' => '/###\s*(?:\*\*)?\s*(?:🎯)?\s*Poin[- ]Poin.*?\s*(?:\*\*)?\s*(.*?)(?=###|$)/is',
            'warnings' => '/###\s*(?:\*\*)?\s*(?:⚠️)?\s*Peringatan.*?\s*(?:\*\*)?\s*(.*?)(?=###|$)/is',
            'action_items' => '/###\s*(?:\*\*)?\s*(?:💡)?\s*Rekomendasi.*?\s*(?:\*\*)?\s*(.*?)(?=###|$)/is',
        ];

        foreach ($sections as $key => $pattern) {
            if (preg_match($pattern, $text, $matches)) {
                $parsed[$key] = trim($matches[1]);
            }
        }
        
        // Fallback if AI didn't follow the headings strictly
        if (empty($parsed['overview'])) {
            $parsed['overview'] = $text; // Dump everything to overview if parsing fails
        }

        return $parsed;
    }
}
