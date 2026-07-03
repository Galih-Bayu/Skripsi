# Changelog - Electronic Document Management System (EDMS)
Proyek Skripsi oleh Galih Bayu
Berbasis Laravel 11 & Angular 18

All notable changes to this project will be documented in this file.

## [Riwayat Perbaikan & Fitur Sebelumnya]

### 1. Modernisasi & Redesain UI/UX (Angular Frontend)
- **Login, Forgot Password & Recover Password**: Desain dirombak total menjadi modern dan elegan dengan card layout bergaya glassmorphism transparan, tipografi rapi, transisi interaktif, dan palet warna senada profesional.
- **Assigned Documents**: Tampilan diperbarui agar modern, serta menghapus banner/teks kosong ("Kelola dan selesaikan tugas dokumen...") dan logo rusak yang tidak tampak.
- **Add Document**: Antarmuka dipercantik agar proporsional, mewah, dan selaras dengan halaman Assigned Documents.

### 2. Perbaikan Bug Deep Search 500 Server Error (`/documents/deep-search`)
- **Masalah**: Fitur pencarian mendalam sempat crash (Internal Server Error 500) karena direktori indeks tidak ada atau hasil pencarian array kosong.
- **Perbaikan**:
  - `app/Services/DocumentIndexer.php`: Menambahkan pembuatan direktori otomatis (`mkdir storage/app/search_index/`) pada `createIndex()` dan memastikan `search()` selalu mengembalikan array aman `['ids' => []]`.
  - `app/Repositories/Implementation/DocumentRepository.php`: Menambahkan pengecekan `isset($results['ids']) && !empty($results['ids'])` sebelum mengakses indeks dokumen.
  - Seluruh dokumen existing (`isIndexed = 1`) telah berhasil di-reindex.

### 3. Bugfix & Migrasi Mesin Kecerdasan Buatan (AI Document Generator) ke Groq API
- **Perbaikan Syntax**: Memperbaiki fatal error di `OpenAIController.php` baris 90 saat penyimpanan dokumen AI ke database akibat typo variabel ganda (`$$request['selectedModel']` menjadi `$request['selectedModel']`).
- **Migrasi ke Groq API (Super Fast LPU Streaming & Gratis)**:
  - Mengarahkan rute OpenAI SDK client (`app/Services/OpenAIStreamService.php`) ke Base URI Groq: `https://api.groq.com/openai/v1`.
  - Menambahkan API Key Groq pada `.env` (`GROQ_API_KEY` & `OPENAI_API_KEY`).
  - Mengubah default model backend ke `llama-3.3-70b-versatile`.
  - Memperbarui dropdown model di antarmuka Angular (`ai-document-generator-form.component.html/.ts`) menjadi pilihan model Groq: **Llama 3.3 70B Versatile**, **Llama 3.1 8B Instant**, dan **Mixtral 8x7B 32K**.
  - Frontend Angular telah di-build ulang (`npm run build`).

### 4. Manajemen Repositori & Dokumentasi
- Folder build `public/assets/angular` diizinkan di `.gitignore` agar proyek plug-and-play.
- Repositori dihubungkan ke GitHub: `https://github.com/Galih-Bayu/Skripsi`.

---

## [Update Terkini - Sesi PC Baru]

### 1. Perbaikan Bug Tampilan Teks Underscore (`DEEP_SEARCH`, `ASSIGNED_DOCUMENTS`, dll)
- **Masalah**: Label antarmuka Angular menampilkan raw key kapital ber-underscore di PC baru.
- **Penyebab**: Endpoint `/api/i18n/en.json` mengacu ke folder `storage/app/i18n/` yang kosong karena tidak ter-tracked oleh Git.
- **Perbaikan**: Menyalin seluruh file terjemahan bahasa dari master `resources/frontend/angular/src/assets/i18n/*.json` ke dalam `storage/app/i18n/`. Semua teks kini tampil rapi dalam bahasa Inggris bersih (tanpa underscore).

### 2. Modernisasi & Konsistensi UI/UX Halaman All Documents (`/documents`)
- **Redesain HTML (`document-list.component.html`)**: Mengganti header lama dengan **Modern Hero Header Card** (tombol gradien ungu `.modern-btn-primary`), filter box dengan **Modern Filter Toolbar Card** (`.modern-input` & `.modern-select` ber-ikon), serta tabel dengan **Modern Table Card**.
- **Styling SCSS (`document-list.component.scss`)**: Mengisi style SCSS yang sebelumnya kosong dengan aturan desain modern *Theme 2026* agar 100% konsisten dan serasi dengan halaman Assigned Documents.
- **Build Frontend**: Melakukan kompilasi ulang production bundle Angular (`npx ng build --configuration=production`) ke folder `public/assets/angular`.

### 3. Modernisasi & Konsistensi UI/UX Form Add Document di All Documents (`/documents/add`)
- **Redesain HTML (`document-manage-presentation.component.html`)**: Merombak tampilan form penambahan dokumen yang sebelumnya kaku dan datar menjadi mewah dan konsisten dengan halaman Add Document di Assigned Documents (`/add`). Dilengkapi dengan **Modern Hero Header Card** (tombol *Back*), pembagian seksi ber-ikon (*Document Upload & Details*, *Description & Meta Tags*, *Access Permissions & Sharing*), serta tombol *Save* gradien modern.
- **Styling SCSS (`document-manage-presentation.component.scss`)**: Mengisi style SCSS dengan palet warna, tipografi, dan input styling modern *Theme 2026*.

### 4. Modernisasi UI/UX Halaman AI Document Generator (`/ai-document-generator`)
- **Redesain HTML & SCSS Wrapper (`ai-document-generator.component.html/.scss`)**: Mengganti header lawas dengan **Modern Hero Header Card** berikon bintang AI (`auto_awesome`). Membagi layout menjadi 2 kolom kartu modern bergaya glassmorphism (`.modern-ai-card`), mempercantik border & toolbar CKEditor, serta memperindah loading overlay (`spinner-container`) dengan kartu putih elegan dan deskripsi penjelas *Groq AI is Generating Document...*.
- **Redesain HTML & SCSS Form (`ai-document-generator-form.component.html/.scss`)**: Menambahkan seksi judul berikon *AI Prompt & Model Configuration*, mengubah seluruh input/select menjadi `.modern-input`/`.mat-select-control` ber-border halus, serta mengganti tombol *Generate* biasa menjadi tombol gradien bercahaya (`.modern-btn-ai`) berikon petir (`bolt`) yang sangat futuristik dan selaras dengan tema sistem.

### 5. Perbaikan Glitch Layout Dropdown & Template Parameters pada AI Document Generator
- **Perbaikan Dropdown Overlay (`mat-select-control`)**: Menghapus aturan `display: flex !important` pada `::ng-deep .mat-select-control` di SCSS yang sebelumnya menyebabkan opsi dropdown (*mat-option*) tertekan secara horizontal menjadi huruf yang terputus-putus. Kini dropdown menu terbuka rapi secara vertikal dengan lebar yang proporsional.
- **Perapian Template Parameters (Keywords)**: Menata ulang input variabel dinamis yang muncul saat memilih AI Prompt Template ke dalam boks parameter bergrid (`row g-3 bg-light p-3 rounded-3`) yang bersih dan rapi.

### 6. Penyesuaian Desain & Penghapusan Boilerplate AI pada AI Document Generator
- **Harmonisasi Ikon**: Mengganti ikon bintang AI (`auto_awesome`) pada header halaman dengan ikon chip prosesor (`<i-feather name="cpu">`) agar 100% konsisten dengan ikon menu sidebar **AI Documents**.
- **Pembersihan Boilerplate & Emojis**: Menghapus judul seksi berkesan buatan AI (*AI Prompt & Model Configuration*, *Select templates...*) serta menghapus emoji (`⚡`, `🚀`, `🧠`) pada opsi dropdown model Groq maupun pada tombol *Generate* sehingga tampilan kembali bersih, elegan, dan profesional berkelas enterprise.

### 7. Penyelarasan Warna Tombol Action (Indigo Theme 2026)
- **Perbaikan Styling Tombol (`modern-btn-primary`)**: Memasukkan aturan kelas `.modern-btn-primary` bergradien Indigo mewah (`#6366f1` ke `#4f46e5`) langsung ke dalam SCSS komponen form (`ai-document-generator-form.component.scss`) dan komponen wrapper (`ai-document-generator.component.scss`). Ini mengatasi masalah ViewEncapsulation Angular yang sebelumnya membuat tombol *Generate* kehilangan warna latar (menjadi transparan), sekaligus memastikan warna tombol 100% konsisten dengan tombol **+ Add Document**.

### 8. Fine-Tuning Posisi Ikon Header & Tombol Generate
- **Presisi Vertikal Ikon Header**: Menambahkan `transform: translateY(-3px)` pada ikon chip prosesor (`cpu`) di header **AI Document Generator** agar posisinya terangkat ke atas tepat di garis tengah vertikal teks judul halaman.
- **Penyederhanaan Tombol Generate**: Menghapus ikon di dalam tombol *Generate* sehingga tombol kini tampil sangat bersih hanya dengan teks **Generate** di tengah boks warna Indigo.

### 9. Modernisasi Dialog Modal Add Document (Save As PDF)
- **Desain Dialog Konsisten Theme 2026 (`open-ai/ai-document-generator/add-document/`)**: Merombak tampilan modal dialog yang muncul saat menekan tombol **Save As PDF**. Mengganti desain Bootstrap flat lama dengan header bergradien halus (`.modern-dialog-header`), tombol close bundar beranimasi rotasi saat hover, input form ber-border halus (`.modern-input`), tombol tambah/hapus meta tags bergaya modern (`.modern-add-tag-btn`/`.modern-del-tag-btn`), serta tombol aksi Save bergradien Indigo mewah (`.modern-btn-primary`).
- **Perbaikan Label Duplikat pada Opsi Storage**: Menghapus teks tambahan `(Default)` pada opsi *Local Disk* di dalam dropdown Storage karena string terjemahan `{{"LOCAL" | translate}}` sudah secara bawaan menampilkan teks *Local Disk (Default)*, sehingga mencegah terjadinya label ganda *Local Disk (Default) (Default)*.









