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

### 10. Modernisasi Menyeluruh Modul Share & Hak Akses Dokumen
- **Perbaikan Typo Bahasa & Terjemahan (`en.json` & `default.json`)**: Memperbaiki salah ketik bawaan sistem lawas yaitu `"Spacify the Period"` menjadi `"Specify the Period"` dan teks error `"Requred"` menjadi `"Required"` di seluruh file bahasa baik di master maupun di `storage/app/i18n/`.
- **Redesain 4 Modal Dialog Share & 1 Tab Permission**: Merombak total seluruh ekosistem pembagian dokumen agar konsisten dengan Theme 2026:
  - **Multiple Documents Share Modal (`document-permission-multiple`)**: Mengubah header menjadi `.modern-dialog-header` ber-gradien, mengubah daftar dokumen menjadi badge Indigo, dan form input/select menjadi gaya modern ber-border halus dengan tombol simpan gradien Indigo.
  - **Single Document Share Modal (`document-permission-list`)**: Menambahkan *Document Info Card* di atas tabel, merombak tombol aksi, tabel, badge status unduhan, serta tombol hapus.
  - **Sub-Modal User & Role Permission (`manage-user-permission` / `manage-role-permission`)**: Menyelaraskan tampilan form penetapan hak akses agar serasi dengan modal utama.
  - **Tab Permission di Detail Dokumen (`document-permissions`)**: Memodernisasi tabel dan tombol pada tab perincian hak akses di halaman detail dokumen.

### 11. Modernisasi & Redesain UI/UX Halaman Deep Search (`/documents/deep-search`)
- **Redesain HTML (`document-deep-search.component.html`)**:
  - Mengganti header teks biasa menjadi **Modern Hero Header Card** (`.modern-page-header`) berikon `zoom-in` dengan subtitle deskriptif profesional.
  - Mengganti boks pencarian biasa menjadi **Modern Search Toolbar Card** (`.modern-filter-card`) dengan input modern berikon, tombol *Search* gradien Indigo mewah (`.modern-btn-primary`), serta merombak teks penjelasan yang sebelumnya merah seperti error menjadi **Modern Info Box Card** (`.modern-info-box`) berwarna hijau-indigo berikon info.
  - Mengganti tabel dengan **Modern Table Card** (`.modern-table-card`), mempercantik tautan nama dokumen (`.doc-link`), mengubah label Storage menjadi badge pil rapi, serta mengubah teks status (seperti *biasa saja* atau *berbahaya*) menjadi badge modern (`.modern-status-badge`) yang elegan.
  - Memperindah tampilan kosong (*No Data Found*) dengan ikon folder dan pesan yang komunikatif.
  - **Perbaikan Ikon Tombol Share Multiple Selected Documents**: Mengembalikan class tombol pada header tabel saat seleksi dokumen dari `.modern-btn-primary` ke `.btn-primary` standar Angular Material (`mat-mini-fab`) agar padding & border-radius kustom tidak menindih ukuran tombol bulat yang menyebabkan ikon *share* tertekan/hilang. Kini tombol Share saat multi-select tampil sempurna berbentuk lingkaran indigo berikon putih persis seperti di All Documents.
- **Styling SCSS (`document-deep-search.component.scss`)**: Mengisi style SCSS dengan seluruh aturan desain modern Theme 2026.
- **Build Frontend**: Melakukan kompilasi ulang production bundle Angular (`npx ng build --configuration=production`) dan menyalin `index.html` ke `angular.blade.php`.

### 12. Modernisasi & Redesain UI/UX Halaman AI Document List (`/ai-document-generator-list`)
- **Perbaikan Bug Kolom Maximum Length**: Memperbaiki kesalahan kode lawas pada tabel di mana kolom *Maximum Length* sebelumnya menampilkan variabel `element.toneOfVoice` (sehingga muncul teks "Professional"). Kini diperbaiki menjadi `element.maximumLength` sehingga menampilkan angka panjang maksimal dokumen dengan benar.
- **Redesain HTML (`ai-document-generator-list.component.html`)**:
  - Mengganti header teks biasa menjadi **Modern Hero Header Card** (`.modern-page-header`) berikon prosesor AI (`cpu`) dengan subtitle profesional, serta menambahkan tombol **+ Generate New** bergradien Indigo yang langsung mengarahkan pengguna ke halaman pembuatan dokumen AI.
  - Mengganti boks pencarian biasa menjadi **Modern Filter Toolbar Card** (`.modern-filter-card`) dengan input berikon pencarian (`.search-input-wrapper`).
  - Mengganti tabel biasa menjadi **Modern Table Card** (`.modern-table-card`) ber-border bulat 20px dan shadow halus.
  - Merombak tombol aksi di tabel (View & Delete) dari tombol datar lawas menjadi tombol modern berlapis warna transparan Indigo (`.modern-btn-action-view`) dan Merah (`.modern-btn-action-delete`) dengan efek *glow* saat di-hover.
  - Mempercantik tampilan kolom dengan badge rapi untuk *Language*, *Creativity*, dan *Tone of Voice*, serta memperindah tampilan kosong (*No Data Found*) dengan ikon folder yang komunikatif.
- **Styling SCSS (`ai-document-generator-list.component.scss`)**: Mengisi style SCSS yang sebelumnya kosong dengan seluruh aturan desain modern Theme 2026.
- **Build Frontend**: Melakukan kompilasi ulang production bundle Angular (`npx ng build --configuration=production`) dan menyalin `index.html` ke `angular.blade.php`.

### 13. Modernisasi & Redesain UI/UX Halaman AI Prompt Template (`/ai-template` & `/ai-template/new`)
- **Redesain Halaman Daftar Template (`template-openai-list`)**:
  - Mengganti header teks biasa dengan **Modern Hero Header Card** (`.modern-page-header`) berikon dokumen (`file-text`) beserta subtitle profesional dan tombol **+ Add Prompt Template** bergradien Indigo mewah (`.modern-btn-primary`).
  - Mengubah tabel daftar template menjadi **Modern Table Card** (`.modern-table-card`) dengan border bulat 20px dan shadow halus.
  - Mempercantik tampilan isi *Prompt Input* yang sebelumnya hanya teks biasa menjadi boks pratinjau bergaya kode blok (`.prompt-box-preview`) yang rapi dan mudah dibaca.
  - Merombak tombol aksi hijau dan merah lawas menjadi tombol modern ber-border halus berlapis warna transparan Indigo (`.modern-btn-action-edit`) dan Merah (`.modern-btn-action-delete`) dengan animasi hover yang berkelas.
  - Menambahkan tampilan state kosong (*No Data Found*) berikon folder yang komunikatif.
- **Redesain Halaman Form Tambah/Edit Template (`template-openai`)**:
  - Merombak tampilan form dengan **Modern Form Card** (`.modern-form-card`), input ber-border halus (`.modern-input`), dan textarea bergaya font *monospace* (`.modern-textarea`) yang sangat nyaman untuk mengetik rumus/format prompt.
  - Mengubah teks peringatan merah lawas di sebelah label menjadi *info badge* berbingkai Indigo (`💡 Word must start and end with **`) yang elegan.
  - Merombak tombol aksi Save menjadi tombol gradien Indigo mewah (`.modern-btn-primary`) dan tombol Cancel menjadi tombol kaca putih/abu-abu modern (`.modern-btn-secondary`).
- **Styling SCSS**: Mengisi kedua file SCSS (`template-openai-list.component.scss` & `template-openai.component.scss`) yang sebelumnya kosong dengan seluruh aturan desain Theme 2026.
- **Build Frontend**: Melakukan kompilasi ulang production bundle Angular (`npx ng build --configuration=production`) dan menyalin `index.html` ke `angular.blade.php`.

### 14. Perbaikan Global Presisi Aligns Ikon dan Teks (`i-feather` & `.small-icon`)
- **Penyebab Masalah**: Pada tombol (seperti tombol *Save*) dan badge (seperti badge dokumen terpilih di modal *Share Document*), ikon feather sering kali terlihat turun atau tidak sejajar vertikal dengan teks di sebelahnya. Hal ini disebabkan oleh ukuran bawaan `<svg>` dari library angular-feather yang secara default berukuran 24x24px dan memiliki *baseline gap* (ruang descender bawah khas elemen inline), sehingga saat dimasukkan ke dalam wadah tombol atau badge yang lebih kecil (misal 14px atau 18px), ikon tersebut terdorong ke bawah dan tidak presisi di tengah.
- **Perbaikan CSS Global (`helpers.scss` & `styles.scss`)**:
  - Menambahkan aturan global untuk seluruh elemen `i-feather`, `.small-icon`, `.medium-icon`, `.large-icon`, dan `mat-icon` agar memiliki sifat `display: inline-flex !important; align-items: center !important; justify-content: center !important; vertical-align: middle !important; flex-shrink: 0 !important; line-height: 1 !important;`.
  - Mewajibkan elemen `<svg>` di dalamnya untuk memiliki sifat `width: 100% !important; height: 100% !important; display: block !important;`. Sifat `display: block` secara instan menghilangkan *baseline gap* di bawah SVG, dan `flex-shrink: 0` mencegah ikon tertekan/gepeng saat teks panjang.
  - Hasilnya: Kini seluruh ikon pada tombol *Save*, badge dokumen terpilih di modal *Share Document*, serta seluruh tombol dan badge di seluruh aplikasi terjamin 100% sejajar sempurna tepat di tengah-tengah teks!
- **Build Frontend**: Melakukan kompilasi ulang production bundle Angular (`npx ng build --configuration=production`) dan menyalin `index.html` ke `angular.blade.php`.

### 15. Perbaikan Teks Underscore pada Tombol Action (`GENERATE_NEW`)
- **Penyebab Masalah**: Pada halaman daftar AI Documents (`/ai-document-generator-list`), tombol action di pojok kanan atas menampilkan teks mentah dengan underscore yaitu `+ GENERATE_NEW`. Hal ini terjadi karena key `GENERATE_NEW` belum terdaftar di dalam file kamus bahasa (i18n), sehingga library `@ngx-translate/core` menampilkan key mentahnya sebagai *fallback*.
- **Perbaikan**:
  - Mengubah penulisan di `ai-document-generator-list.component.html` dari `{{'GENERATE_NEW' | translate}}` menjadi `{{'GENERATE' | translate}} New` agar langsung menggunakan kamus kata *Generate* yang sudah ada.
  - Menambahkan key baru `"GENERATE_NEW": "Generate New"` ke dalam file kamus utama (`en.json` & `default.json`) sebagai pencegahan ganda jika key tersebut digunakan kembali di masa depan.
- **Build Frontend**: Melakukan kompilasi ulang production bundle Angular (`npx ng build --configuration=production`) dan menyalin `index.html` ke `angular.blade.php`.









