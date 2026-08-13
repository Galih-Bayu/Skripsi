<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\AIPromptTemplates;
use Ramsey\Uuid\Uuid;

class AiPromptTemplateEnterpriseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Bersihkan template sosmed/lawas yang tidak relevan dengan EDMS Skripsi
        DB::table('aiPromptTemplates')->delete();

        // 2. Insert 8 Enterprise Context-Aware Document Drafting Templates
        $enterpriseTemplates = [
            [
                'id' => Uuid::uuid4()->toString(),
                'name' => 'Surat Perjanjian Kerja / Employment Contract',
                'description' => 'Menyusun draf resmi Surat Perjanjian Kerja karyawan baru lengkap pasal demi pasal (lingkup kerja, kompensasi, jam kerja, dan sanksi).',
                'promptInput' => 'Buatkan draf resmi dan lengkap Surat Perjanjian Kerja (Employment Contract) antara Perusahaan/Pemberi Kerja dengan Karyawan/Pekerja baru dengan rincian berikut:
- Nama Perusahaan / Pihak Pertama: **Pihak Pertama**
- Nama Karyawan / Pihak Kedua: **Pihak Kedua**
- Posisi & Jabatan: **Posisi Jabatan**
- Gaji Pokok & Tunjangan: **Gaji Pokok**
- Masa Kontrak / Durasi: **Masa Kontrak**

Struktur dokumen harus memuat:
1. Judul Resmi & Nomor Surat
2. Identitas Para Pihak (Pihak Pertama dan Pihak Kedua)
3. Pasal 1: Lingkup Tugas & Penempatan
4. Pasal 2: Hak, Gaji, dan Kompensasi
5. Pasal 3: Jam Kerja & Cuti
6. Pasal 4: Kerahasiaan Data (NDA Klausul)
7. Pasal 5: Berakhirnya Perjanjian & Penyelesaian Perselisihan
8. Kolom Penandatanganan resmi Para Pihak (Pihak Pertama dan Pihak Kedua). Gunakan bahasa hukum profesional, tegas, dan terstruktur.',
                'modifiedDate' => date('Y-m-d H:i:s')
            ],
            [
                'id' => Uuid::uuid4()->toString(),
                'name' => 'Surat Perjanjian Kerahasiaan (NDA) / Non-Disclosure Agreement',
                'description' => 'Menyusun draf Perjanjian Kerahasiaan Data (NDA) untuk proteksi informasi strategis perusahaan saat proyek atau kemitraan.',
                'promptInput' => 'Buatkan draf formal Surat Perjanjian Kerahasiaan / Non-Disclosure Agreement (NDA) yang mengikat secara hukum dengan rincian berikut:
- Pihak Pemberi Informasi (Disclosing Party): **Pihak Pemberi Informasi**
- Pihak Penerima Informasi (Receiving Party): **Pihak Penerima Informasi**
- Topik / Proyek Kerjasama: **Topik Proyek**
- Durasi Kewajiban Kerahasiaan: **Durasi Kerahasiaan**
- Sanksi & Denda Pelanggaran: **Sanksi Pelanggaran**

Dokumen harus disusun formal terbagi dalam pasal-pasal mencakup definisi informasi rahasia, kewajiban proteksi, pengecualian, masa berlaku, konsekuensi hukum jika bocor, serta blok tanda tangan resmi kedua belah pihak.',
                'modifiedDate' => date('Y-m-d H:i:s')
            ],
            [
                'id' => Uuid::uuid4()->toString(),
                'name' => 'Surat Keputusan (SK) Direksi / Official Board Decree',
                'description' => 'Menyusun draf resmi Surat Keputusan Direksi/Manajemen untuk pengangkatan, kebijakan baru, atau restrukturisasi.',
                'promptInput' => 'Buatkan draf formal Surat Keputusan (SK) Direksi/Manajemen Perusahaan dengan rincian:
- Nomor SK: **Nomor SK**
- Perihal / Tentang: **Perihal SK**
- Pertimbangan (Menimbang & Mengingat): **Pertimbangan**
- Pokok Keputusan (Memutuskan & Menetapkan): **Keputusan Utama**
- Tanggal Mulai Berlaku: **Tanggal Berlaku**

Gunakan standar format resmi Surat Keputusan organisasi (Header SK, Konsiderans Menimbang, Mengingat, Memperhatikan, Memutuskan, Menetapkan Pasal/Diktum KESATU, KEDUA, KETIGA, serta Tanda Tangan Direktur Utama).',
                'modifiedDate' => date('Y-m-d H:i:s')
            ],
            [
                'id' => Uuid::uuid4()->toString(),
                'name' => 'Surat Tugas Karyawan / Official Assignment Letter',
                'description' => 'Menyusun draf penugasan resmi karyawan untuk perjalanan dinas, inspeksi lapangan, atau perwakilan perusahaan.',
                'promptInput' => 'Buatkan draf Surat Tugas resmi perusahaan untuk karyawan dengan rincian penugasan berikut:
- Nama & NIP Karyawan yang Ditugaskan: **Nama Karyawan**
- Tugas / Proyek Utama: **Tugas Utama**
- Lokasi & Tempat Penugasan: **Lokasi Tujuan**
- Tanggal Pelaksanaan: **Tanggal Pelaksanaan**
- Alokasi Anggaran / Fasilitas: **Fasilitas Anggaran**

Susun surat dengan kop/header resmi, konsiderans penugasan, rincian instruksi kerja, kewajiban pelaporan sepulang penugasan, tanggal pengeluaran surat, dan kolom tanda tangan Pejabat/HRD berwenang.',
                'modifiedDate' => date('Y-m-d H:i:s')
            ],
            [
                'id' => Uuid::uuid4()->toString(),
                'name' => 'Notulen Rapat Eksekutif / Meeting Minutes & Action Items',
                'description' => 'Menyusun dokumen resmi hasil rapat eksekutif, pembahasan keputusan, dan daftar target penanggung jawab (Action Items).',
                'promptInput' => 'Buatkan draf dokumen Notulen Rapat Eksekutif (Meeting Minutes) terstruktur profesional dengan rincian berikut:
- Agenda Rapat: **Agenda Rapat**
- Pihak yang Hadir & Pimpinan Rapat: **Pihak Hadir**
- Poin Pembahasan Utama: **Poin Pembahasan**
- Keputusan Rapat yang Disepakati: **Keputusan Disepakati**
- Daftar Target Tindak Lanjut (Action Items & PIC): **Target Action Items**

Format notulen dalam bentuk tabel dan poin bullet yang rapi (Tanggal, Lokasi, Peserta, Ringkasan Pembahasan, Tabel Keputusan & Penanggung Jawab, serta Tanda Tangan Notulis dan Pimpinan Rapat).',
                'modifiedDate' => date('Y-m-d H:i:s')
            ],
            [
                'id' => Uuid::uuid4()->toString(),
                'name' => 'Memorandum Internal / Official Inter-Office Memo',
                'description' => 'Menyusun draf Memo Internal antar departemen/divisi mengenai instruksi operasional, pengumuman, atau kebijakan baru.',
                'promptInput' => 'Buatkan draf resmi Memorandum Internal (Inter-Office Memo) perusahaan dengan rincian:
- Dari Departemen / Divisi: **Dari Departemen**
- Kepada Departemen / Seluruh Staf: **Kepada Departemen**
- Perihal / Subjek Memo: **Perihal Memo**
- Isi Instruksi / Kebijakan: **Isi Instruksi**
- Batas Waktu Pelaksanaan: **Batas Waktu**

Gunakan standar format Inter-Office Memo formal (TO, FROM, DATE, SUBJECT, Latar Belakang, Poin-Poin Instruksi Kerja, dan Penutup/Tanda Tangan Kepala Divisi).',
                'modifiedDate' => date('Y-m-d H:i:s')
            ],
            [
                'id' => Uuid::uuid4()->toString(),
                'name' => 'Proposal Proyek Bisnis / Business Project Proposal',
                'description' => 'Menyusun draf Proposal Bisnis formal lengkap dengan latar belakang, tujuan, metodologi, dan estimasi anggaran.',
                'promptInput' => 'Buatkan draf resmi Proposal Proyek Bisnis yang terstruktur dan persuasif dengan rincian:
- Nama Proyek / Kemitraan: **Nama Proyek**
- Klien / Mitra Sasaran: **Mitra Sasaran**
- Latar Belakang & Masalah: **Latar Belakang**
- Solusi & Metodologi Kerja: **Solusi Metodologi**
- Target Output & Estimasi Waktu/Biaya: **Target Output Anggaran**

Struktur proposal mencakup Bab I Pendahuluan, Bab II Ruang Lingkup & Metodologi, Bab III Rencana Kerja & Anggaran, Bab IV Penutup, serta kolom tanda tangan pengaju proposal.',
                'modifiedDate' => date('Y-m-d H:i:s')
            ],
            [
                'id' => Uuid::uuid4()->toString(),
                'name' => 'Surat Penawaran Kerjasama / Partnership Offer Letter',
                'description' => 'Menyusun draf surat penawaran kemitraan strategis, pasokan barang/jasa, atau tender formal kepada calon klien.',
                'promptInput' => 'Buatkan draf Surat Penawaran Kerjasama (Partnership Offer Letter) resmi kepada calon klien/mitra bisnis dengan rincian:
- Nama Perusahaan Penawar: **Perusahaan Penawar**
- Nama Klien yang Dituju: **Klien Tujuan**
- Jenis Produk / Layanan yang Ditawarkan: **Produk Layanan**
- Keunggulan Utama & Penawaran Khusus: **Keunggulan Penawaran**
- Masa Berlaku Penawaran & Kontak: **Masa Berlaku**

Susun surat dengan salam pembuka formal, perkenalan perusahaan, rincian penawaran & benefit, ketentuan kerjasama awal, dan penutup resmi beserta tanda tangan Direktur Komersial.',
                'modifiedDate' => date('Y-m-d H:i:s')
            ]
        ];

        DB::table('aiPromptTemplates')->insert($enterpriseTemplates);
    }
}
