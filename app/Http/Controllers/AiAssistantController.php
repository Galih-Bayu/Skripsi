<?php

namespace App\Http\Controllers;

use App\Models\Documents;
use App\Services\FileContentExtractor;
use App\Services\DocumentIndexer;
use App\Services\OpenAIStreamService;
use Illuminate\Http\Request;

class AiAssistantController extends Controller
{
    protected $openAI;
    protected $extractor;
    protected $indexer;

    public function __construct(
        OpenAIStreamService $openAI,
        FileContentExtractor $extractor,
        DocumentIndexer $indexer
    ) {
        $this->openAI = $openAI;
        $this->extractor = $extractor;
        $this->indexer = $indexer;
    }

    /**
     * Generate Executive Summary with Database Caching (JSON response)
     */
    public function generateDocumentSummary(Request $request, \App\Services\AISummarizerService $summarizerService)
    {
        try {
            $request->validate(['documentId' => 'required|string']);
            
            $document = Documents::findOrFail($request->documentId);

            // Generate or fetch summary from cache using the new service
            $parsed = $summarizerService->generateSummary($document);

            // Return JSON response directly
            return response()->json($parsed, 200);

        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Gagal menghasilkan ringkasan AI: ' . $th->getMessage(),
            ], 500);
        }
    }

    /**
     * Stream Semantic RAG Q&A (Single Document or Deep Search Multi-Document Q&A)
     */
    public function streamDocumentQa(Request $request)
    {
        try {
            $apiKey = env('GROQ_API_KEY', env('OPENAI_API_KEY'));
            if (empty($apiKey)) {
                return response()->json([
                    'message' => 'Groq / OpenAI API key is not configured.',
                ], 404);
            }

            $request->validate([
                'question' => 'required|string',
            ]);

            $question = $request->question;
            $documentId = $request->documentId ?? null;
            $chatHistory = $request->chatHistory ?? [];

            $groundingText = "";

            if (!empty($documentId)) {
                $document = Documents::find($documentId);
                if ($document) {
                    $content = $this->extractor->extractContent($document->url, $document->location);
                    if (empty(trim($content))) {
                        $content = "(Teks dokumen tidak dapat dibaca atau kosong)";
                    } elseif (mb_strlen($content) > 100000) {
                        $content = mb_substr($content, 0, 100000) . "\n... [Teks dipotong]";
                    }
                    $groundingText = "Dokumen Target: \"{$document->name}\"\n=== ISI DOKUMEN ===\n{$content}\n=== AKHIR DOKUMEN ===";
                }
            } else {
                $results = $this->indexer->search($question, 6);
                $matchedIds = $results['ids'] ?? [];

                if (empty($matchedIds)) {
                    $matchedIds = Documents::where('isIndexed', true)->orderBy('createdDate', 'desc')->limit(6)->pluck('id')->toArray();
                }

                $docs = Documents::whereIn('id', $matchedIds)->get();
                $groundingText = "Berikut adalah cuplikan dari beberapa dokumen relevan yang ditemukan di dalam sistem EDMS:\n\n";

                foreach ($docs as $doc) {
                    $content = $this->extractor->extractContent($doc->url, $doc->location);
                    if (!empty(trim($content))) {
                        $snippet = mb_substr(trim($content), 0, 4000);
                        $groundingText .= "--- DOKUMEN: [{$doc->name}] ---\n{$snippet}\n...\n\n";
                    }
                }
            }

            $systemPrompt = "Anda adalah AI RAG Assistant (Retrieval-Augmented Generation) yang cerdas, akurat, dan membantu dalam Electronic Document Management System (EDMS).\n"
                . "Anda bertugas menjawab pertanyaan pengguna khusus berdasarkan informasi kontekstual berikut:\n\n"
                . "{$groundingText}\n\n"
                . "Aturan Utama Menjawab:\n"
                . "1. Jawablah secara akurat, lugas, dan profesional berdasarkan fakta di dalam teks dokumen di atas.\n"
                . "2. Jika menjawab atau menyadur fakta, selalu sebutkan nama dokumen sumbernya dalam tanda kurung, contoh: (Sumber: [Nama Dokumen]).\n"
                . "3. Jika pertanyaan berada di luar konteks dokumen atau informasinya tidak ditemukan, sampaikan secara jujur bahwa informasi tersebut tidak ada di dalam dokumen yang relevan.\n"
                . "4. Gunakan format Markdown rapi (bold, bullet points) agar mudah dibaca.";

            $messages = [
                ['role' => 'system', 'content' => $systemPrompt]
            ];

            if (is_array($chatHistory)) {
                $count = count($chatHistory);
                $start = max(0, $count - 4);
                for ($i = $start; $i < $count; $i++) {
                    $role = ($chatHistory[$i]['role'] ?? '') === 'user' ? 'user' : 'assistant';
                    $content = $chatHistory[$i]['content'] ?? '';
                    if (!empty($content)) {
                        $messages[] = ['role' => $role, 'content' => $content];
                    }
                }
            }

            $messages[] = ['role' => 'user', 'content' => $question];

            $stream = $this->openAI->streamChatWithMessages($messages, 'llama-3.3-70b-versatile');

            return response()->stream(function () use ($stream) {
                foreach ($stream as $response) {
                    $delta = $response->choices[0]->delta->content ?? '';
                    if ($delta !== '') {
                        echo "data: " . json_encode(['text' => $delta]) . "\n\n";
                        ob_flush();
                        flush();
                    }
                }
                echo "data: " . json_encode(['text' => '##[[DONE]]##']) . "\n\n";
                ob_flush();
                flush();
            }, 200, [
                'Content-Type' => 'text/event-stream',
                'Cache-Control' => 'no-cache',
                'Connection' => 'keep-alive',
            ]);
        } catch (\Throwable $th) {
            return response()->json([
                'message' => 'Gagal menghasilkan jawaban AI: ' . $th->getMessage(),
            ], 500);
        }
    }
}
