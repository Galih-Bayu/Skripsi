<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Ramsey\Uuid\Uuid;

class AiPromptTemplateStandardSeeder extends Seeder
{
    public function run()
    {
        // 1. Bersihkan template enterprise yang sebelumnya ditambahkan
        DB::table('aiPromptTemplates')->delete();

        // 2. Kembalikan template standar umum
        $standardTemplates = [
            [
                'id' => Uuid::uuid4()->toString(),
                'name' => 'Generate Document Summary / Buat Ringkasan',
                'description' => 'Membuat ringkasan dari poin-poin penting pada dokumen.',
                'promptInput' => 'Buatkan ringkasan yang komprehensif dari teks berikut ini: **Teks Dokumen**',
                'modifiedDate' => date('Y-m-d H:i:s')
            ],
            [
                'id' => Uuid::uuid4()->toString(),
                'name' => 'Rewrite & Paraphrase / Tulis Ulang',
                'description' => 'Menulis ulang dokumen dengan gaya bahasa yang profesional.',
                'promptInput' => 'Tulis ulang teks berikut ini dengan gaya bahasa profesional: **Teks Dokumen**',
                'modifiedDate' => date('Y-m-d H:i:s')
            ],
            [
                'id' => Uuid::uuid4()->toString(),
                'name' => 'Fix Grammar & Spelling / Perbaiki Tata Bahasa',
                'description' => 'Memperbaiki kesalahan ketik dan tata bahasa.',
                'promptInput' => 'Perbaiki tata bahasa dan ejaan dari teks berikut ini agar baku: **Teks Dokumen**',
                'modifiedDate' => date('Y-m-d H:i:s')
            ],
            [
                'id' => Uuid::uuid4()->toString(),
                'name' => 'Translate to English / Terjemahkan ke Inggris',
                'description' => 'Menerjemahkan teks ke bahasa Inggris.',
                'promptInput' => 'Terjemahkan teks berikut ini ke dalam Bahasa Inggris: **Teks Dokumen**',
                'modifiedDate' => date('Y-m-d H:i:s')
            ]
        ];

        DB::table('aiPromptTemplates')->insert($standardTemplates);
    }
}
