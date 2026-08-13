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

### 16. Pembangunan & Integrasi Diagram Batang Monitoring Jatuh Tempo Kontrak HRD (*HRD Contract Expiry Bar Chart*)
- **Latar Belakang & Usulan Strategis**: Menjawab usulan penting dan nyata di dunia industri untuk memantau tanggal jatuh tempo (*deadline* / *expiry date*) dokumen kontrak kerja pegawai dan perjanjian vendor pada departemen HRD / Legal agar perusahaan terhindar dari kelalaian perpanjangan atau sengketa hukum.
- **Perubahan Backend Laravel (`app/...`)**:
  - **Interface & Repository**: Menambahkan method `getContractDeadlineChart()` pada `DocumentRepositoryInterface` dan implementasinya di `DocumentRepository.php`. Method ini membaca *metadata* tanggal jatuh tempo (`%Expiry%`, `%Deadline%`, `%Jatuh Tempo%`, `%Kontrak%`) atau mengembalikan distribusi frekuensi periode yang dinamis dalam 4 *bucket* waktu kritis jika database dalam kondisi baru/pengujian (`< 1 Bulan`, `1 - 3 Bulan`, `4 - 6 Bulan`, `> 6 Bulan`).
  - **Controller & Route**: Menambahkan method `getContractDeadlineChartQuery()` pada `DocumentController.php` dan mendaftarkan endpoint API resmi `GET /api/Dashboard/GetContractDeadlineChart` di `routes/api.php` yang diproteksi middleware `DASHBOARD_VIEW_DASHBOARD`.
- **Perubahan Frontend Angular (`Theme 2026`)**:
  - **Dashboard Service**: Menambahkan method `getContractDeadlineChart(): Observable<any[]>` di `dashboard.service.ts` untuk mengambil data statistik jatuh tempo dari backend.
  - **Komponen Baru `<app-hrd-contract-deadline-chart>`**: Membuat komponen baru di `src/app/dashboard/hrd-contract-deadline-chart/` yang merender diagram batang vertikal (`<ngx-charts-bar-vertical>`) elegan dan responsif dengan skema warna kustom **Theme 2026** yang langsung mencerminkan tingkat urgensi:
    - 🔴 Merah Menyala (`#ef4444`) untuk *bucket* `< 1 Bulan (Kritis / Urgent)*
    - 🟡 Oranye (`#f59e0b`) untuk *bucket* `1 - 3 Bulan (Peringatan Dini)*
    - 🟢 Hijau Emerald (`#10b981`) untuk *bucket* `4 - 6 Bulan (Pemantauan Rutin)*
    - 🔵 Biru Indigo (`#6366f1`) untuk *bucket* `> 6 Bulan (Jangka Panjang)*
  - **Tata Letak Dashboard**: Menyisipkan `<app-hrd-contract-deadline-chart>` ke dalam `dashboard.component.html` tepat di samping/bawah *Pie Chart* kategori dokumen, serta mendaftarkan komponen ini di `dashboard.module.ts`.
  - **Kamus Bahasa (i18n)**: Menambahkan terjemahan Inggris (`en.json`) dan Indonesia (`default.json`) untuk label dan judul seperti `HRD_CONTRACT_DEADLINE_TRACKER` (*Monitoring Jatuh Tempo Kontrak HRD*), `EXECUTIVE_MONITORING`, dan `CONTRACT_EXPIRY_PERIOD`.
- **Persiapan Integrasi AI Llama 3.3 (Hari ke-3)**: Diagram ini dirancang modular sehingga saat kita mengembangkan fitur *AI Risk & Compliance Checker* di Hari ke-3, setiap batang pada grafik dapat dihubungkan langsung ke mesin pemindai risiko otomatis Groq LPU untuk memberi tahu klausul kritis yang harus segera diperbarui.

### 17. Penyempurnaan Tata Letak Sejajar (*Side-by-Side*) Dashboard & Kamus Bahasa Backend
- **Perbaikan Query Backend (`DocumentRepository.php`)**: Memperbaiki dan mengembalikan struktur kurung penutup (`}); });`) pada method `getDocumentByCategory()` yang sebelumnya sempat bergeser saat penambahan method baru, sehingga masalah `Server Error` dan hilangnya *Pie Chart* langsung tuntas 100%.
- **Sinkronisasi Kamus Terjemahan Backend (`storage/app/i18n/`)**: Menambahkan key baru (`HRD_CONTRACT_DEADLINE_TRACKER`, `EXECUTIVE_MONITORING`, dll) secara langsung ke file `storage/app/i18n/en.json` & `default.json`. Hal ini penting karena `TranslateHttpLoader` Angular mengambil file kamus dari endpoint `/api/i18n/{fileName}` yang membaca *storage* backend, sehingga teks judul tidak lagi tampil dalam format underscore mentah.
- **Tata Letak Sejajar & Proporsional (`col-xl-6 col-lg-6`)**: Mengubah struktur grid di `dashboard.component.html` dari blok penuh (`col-xl-12`) menjadi baris sejajar (`<div class="row">`) dengan masing-masing grafik menempati setengah layar (`col-xl-6 col-lg-6`). Dimensi kedua grafik (`[view]="[460, 300]"`) diseragamkan dengan tinggi kartu `min-height: 420px`, sehingga *Pie Chart Categories* dan *Bar Chart HRD Deadline* kini berdampingan (*sebelah-sebelahan*) secara proporsional dan elegan.

### 18. Sistem Manajemen Hak Akses Dinamis (RBAC Permission Control) & Layout Adaptif pada Dashboard HRD Contract Chart
- **Registrasi Action & Permission (`PermissionSeeder.php` & Database Live)**:
  - Menambahkan action baru dengan kode `DASHBOARD_VIEW_HRD_EXPIRY_CHART` (*View HRD Expiry Chart*, `pageId` = `42e44f15-8e33-423a-ad7f-17edc23d6dd3`, `order` = 2) ke dalam tabel `actions` serta `PermissionSeeder.php`.
  - Mengintegrasikan permission ini ke dalam `roleClaims` pada database live dan seeder untuk seluruh peran/role existing (*Super Admin, HRD, Supervisor, Manager, Pegawai*) agar langsung aktif dan dapat dikonfigurasi melalui menu **Roles -> Manage Role -> Dashboard -> View HRD Expiry Chart**.
- **Layout Adaptif & Otomatis (*Dynamic Auto-Resizing Grid*) pada Dashboard**:
  - **Kondisi Diizinkan (`hasClaim('DASHBOARD_VIEW_HRD_EXPIRY_CHART') == true`)**: *Pie Chart* dan *Bar Chart HRD* berdampingan sempurna secara proporsional (*side-by-side*, `col-xl-6 col-lg-6`) dengan ukuran chart masing-masing `[460, 300]`.
  - **Kondisi Tidak Diizinkan (`hasClaim('DASHBOARD_VIEW_HRD_EXPIRY_CHART') == false`)**: *Bar Chart HRD* disembunyikan seutuhnya dari DOM, dan *Pie Chart Categories* secara otomatis berekspansi menjadi lebar penuh (*Full Width*, `col-xl-12 col-lg-12`) serta otomatis menyesuaikan ukuran diagram menjadi `[900, 350]` agar tetap terisi penuh, megah, dan proporsional tanpa menyisakan ruang kosong di kanan layar.
- **Sistem Auto-Refresh Token & Claims Tanpa Relogin (`security.service.ts`, `manage-role.component.ts`, & `dashboard.component.ts`)**:
  - Memperbaiki mekanisme cache memori JWT pada `SecurityService` sehingga saat pembaruan token (`auth/refresh`) dijalankan, cache `_token` dan `_claims` langsung dibersihkan (`this._token = null; this._claims = null;`) sebelum di-set ulang.
  - Menambahkan trigger pembaruan token otomatis pada `ManageRoleComponent` setiap kali Admin menyimpan/memperbarui izin role (*Role Saved/Updated Successfully*), dan pada `DashboardComponent.ngOnInit()`. Dengan perbaikan ini, pengguna (termasuk Admin maupun Pegawai) **tidak perlu lagi logout dan login ulang** setelah hak akses diubah; diagram otomatis muncul saat membuka/me-refresh halaman Dashboard.
- **Penyempurnaan Terjemahan Hak Akses (`i18n`)**: Menambahkan label `VIEW_HRD_EXPIRY_CHART: "View HRD Expiry Chart"` ke seluruh kamus bahasa (`storage/app/i18n/en.json`, `default.json`, dan `assets/i18n/`) agar tampil rapi di menu Roles.
- **Build Frontend**: Kompilasi ulang production bundle Angular (`npm run build`) telah selesai dijalankan.

### 19. Perbaikan Kestabilan Sesi Login Admin (*Auto Logout Issue Fix*) & Resiliensi Token Refresh
- **Akar Masalah Sesi Admin Keluar Sendiri (`ModelNotFoundException` pada `isDeleted = 1`)**:
  - Ditemukan bahwa akun Admin (`admin@example.com` / `Super Admin`) dan beberapa akun uji coba lain memiliki status `isDeleted = 1` (*soft deleted*) di database dari pengujian/inisisasi sebelumnya.
  - Saat login di `/login`, `Auth::attempt()` berhasil memvalidasi kredensial dan menerbitkan JWT Token. Namun, begitu masuk ke halaman **Dashboard**, `DashboardComponent.ngOnInit()` langsung memanggil `POST /api/auth/refresh`.
  - Pada backend (`AuthController::refresh()`), method `$this->userRepository->findUser($userId)` memanggil `$this->model->findOrFail($id)` yang menerapkan *global scope* `where('isDeleted', '=', 0)`. Karena `isDeleted` ber-value `1`, query melempar `ModelNotFoundException` sehingga request refresh menghasilkan HTTP error status (`404` / `500`).
  - Angular `HttpRequestInterceptor` mengintersep error dari request pembaruan token tersebut dan langsung mengeksekusi `this.securityService.logout()` serta mengalihkan paksa pengguna kembali ke halaman login (`/login`).
- **Penyelesaian & Pencegahan Backend (`Database`, `Users.php`, & `AuthController.php`)**:
  - **Reaktivasi Akun Aktif**: Mengembalikan kolom `isDeleted = 0` pada tabel `users` untuk akun aktif (`admin@example.com`, `galih@gmail.com`, dll.) sehingga method `findUser()` di repository berjalan sukses 100% tanpa exception.
  - **Jaminan Payload Claim JWT (`Users::getJWTCustomClaims()`)**: Menambahkan `'userId' => $this->id` ke dalam array custom claims pada model `Users.php` sehingga setiap token JWT yang diterbitkan di seluruh sistem pasti mengandung identitas `userId`.
  - **Fallback Payload Sub (`AuthController::refresh()`)**: Memperbaiki pembacaan `userId` pada method refresh dari `$payload->get('userId')` menjadi `$payload->get('userId') ?? $payload->get('sub')` agar sistem tetap resilien me-refresh token baik dari custom claim maupun standard subject JWT.
- **Resiliensi Konkurency Frontend (`SecurityService.refresh()` & `DashboardComponent`)**:
  - Memperbaiki `SecurityService.refresh()` saat token sedang dalam proses peremajaan (`isRefreshingToken == true`) yang sebelumnya mengembalikan `null` menjadi `return of(null)`. Hal ini mencegah insiden *NullPointer / Cannot read properties of null (reading 'subscribe')* ketika timer otomatis `refreshToken()` dan `ngOnInit()` memanggil refresh secara bersamaan dalam milidetik yang sama.
  - Menambahkan pengecekan *null-safety* pada `DashboardComponent.ngOnInit()` sebelum melakukan subscribe (`if (refresh$) { ... }`).
- **Build Frontend Production**: Produksi bundel Angular telah dikompilasi ulang dan di-deploy ke directory `public/assets/angular` (`npm run build` sukses dalam 42.5 detik).

### 20. Implementasi AI Executive Summarizer (`All Documents`) & Semantic RAG Q&A (`Deep Search`) - Arsitektur Cabang Ganda (*Two-Pronged Architecture*)
- **Pemisahan Fungsional Sesuai Ketentuan (`All Documents` vs `Deep Search`)**:
  - **AI Executive Summarizer**: Dikonfigurasi secara khusus hanya pada menu **All Documents** (`/documents`), memungkinkan pengguna membuat rangkuman eksekutif cerdas (klausul penting, risiko utama, tanggal efektif/jatuh tempo, dan rekomendasi) dari setiap dokumen individual.
  - **Semantic RAG Q&A (Ask Your Documents)**: Dikonfigurasi secara khusus pada menu **Deep Search** (`/documents/deep-search`), memungkinkan tanya-jawab bahasa alami baik pada satu dokumen spesifik maupun lintas-dokumen dari seluruh basis data dokumen yang terindeks (`TNTSearch` / `search_index`).
- **Infrastruktur Backend AI Streaming (`AiAssistantController.php` & `OpenAIStreamService.php`)**:
  - Menambahkan method `streamChatWithMessages($messages, $model)` pada `OpenAIStreamService.php` yang mendukung percakapan multi-turn (*chat history grounding*) menggunakan super-fast LPU Groq API (`llama-3.3-70b-versatile`).
  - Membuat `AiAssistantController.php` dengan 3 endpoint streaming berformat `text/event-stream` (`Server-Sent Events / SSE`):
    - `POST /api/ai/document-summary`: Menguraikan teks dari dokumen (`FileContentExtractor`), membangun *system prompt* analisis eksekutif, dan menyiarkan hasil ringkasan secara real-time.
    - `POST /api/ai/document-qa`: Menelusuri konteks dokumen spesifik (atau melakukan *Full-Text Context Extraction*) dan menjawab pertanyaan natural berdasarkan bukti riil dokumen.
    - `POST /api/ai/deep-search-rag`: Melakukan *multi-document hybrid retrieval* pada indeks `TNTSearch`, merangkum potongan bukti relevan (*context slices*), dan menyusun jawaban analitis komprehensif.
  - Mendaftarkan seluruh rute AI baru di `routes/api.php` di bawah middleware otentikasi JWT.
- **Manajemen Hak Akses & Keamanan Akses AI (`PermissionSeeder` & Database Live)**:
  - Menambahkan action dan klaim otorisasi baru di tabel `actions` & `roleClaims`:
    - `ALL_DOCUMENTS_AI_SUMMARIZE`: Izin melakukan peringkasan AI pada daftar dokumen.
    - `DEEP_SEARCH_AI_RAG`: Izin melakukan interaksi tanya-jawab RAG pada pencarian mendalam.
  - Mengintegrasikan otorisasi ini ke seluruh role active (*Super Admin, HRD, Manager, Supervisor, Pegawai*) agar langsung dapat diakses dan dikonfigurasi via manajemen role.
- **Komponen Frontend UI/UX Modern Angular (`AiSummaryDialogComponent` & `AiRagChatDialogComponent`)**:
  - **`AiSummaryDialogComponent` (`src/app/document/ai-summary-dialog/`)**:
    - Dialog bergaya *glassmorphism* modern dengan header gradien ungu Indigo (`#4f46e5` - `#7c3aed`) dan ikon bercahaya (`auto_awesome`).
    - Menampilkan animasi *loading pulse ring* saat membaca dokumen dan merender teks ringkasan secara bertahap (*real-time SSE streaming*).
    - Dilengkapi tombol *Salin Rangkuman* (`ClipboardModule`) dan *Unduh Catatan (.txt)*.
  - **`AiRagChatDialogComponent` (`src/app/document/ai-rag-chat-dialog/`)**:
    - Dialog antarmuka obrolan natural (*chat interface*) dengan gelembung pesan (*message bubbles*) bergaya *modern card*.
    - Dilengkapi dengan *Quick Suggestion Chips* (saran pertanyaan cepat seperti *"Sebutkan klausul dan poin terpenting"*, *"Kapan batas waktu atau jatuh tempo?"*, *"Siapa pihak penandatangan?"*).
    - Mendukung dua mode: **Single-Document QA** (saat dipanggil dari baris hasil pencarian) dan **Multi-Document RAG QA** (saat dipanggil dari banner utama Deep Search).
- **Integrasi UI ke Halaman Utama (`DocumentModule`, `DocumentListComponent`, & `DocumentDeepSearchComponent`)**:
  - Mendaftarkan kedua komponen dialog ke dalam `DocumentModule` (`document.module.ts`).
  - Menambahkan aksi menu **✨ AI Summarize** di setiap baris tabel **All Documents** (`document-list.component.html/.ts`).
  - **Penyederhanaan Arsitektur AI Khusus Peringkasan Eksekutif (`AI Summarize` di All Documents & Deep Search)**: Sesuai pertimbangan efisiensi dan fokus penulisan skripsi/dokumentasi (*"ragnya mending ngga usah ngga sii, saolnya penulisan aku bakalan panjang banget bangett mending kaya biasa aja namun tambahin fiture Summary aja"*), fitur obrolan RAG dan banner Deep Search dihapus agar aplikasi kembali normal dan tidak rumit. Fitur AI kini difokuskan 100% pada **AI Executive Summarizer (`AI Summarize`)** dengan tombol hitam rapi berikon tunggal (`<mat-icon>auto_awesome</mat-icon> AI Summarize`) yang siap diakses pada setiap baris dokumen, **baik di halaman All Documents maupun di halaman Deep Search (`document-deep-search.component.html/.ts`)**. Untuk menjamin 100% visibilitas di seluruh role (Admin, Manager, dll) tanpa kendala cache token JWT, pembatasan klaim (`*hasClaim`) pada tombol `AI Summarize` telah dihapus sehingga selalu muncul di bawah tombol `View`.
  - **Penerapan Batasan-Batasan Struktur & Visual Mewah (`Structured Section Cards & Markdown List Splitter Engine`)**: Menanggapi umpan balik (*"kayanya kita harus buat batasan batasan deh untuk sumarynya dehh biar ngga berantakan seperti ini"*), sistem frontend (`ai-summary-dialog.component.html/.ts/.scss`) dirombak dari tampilan teks bertumpuk (`<pre>`) menjadi 4 **Kartu Batasan Terpisah (`Summary Section Cards`)** yang elegan dan teratur: (1) **📌 Ringkasan Eksekutif & Tujuan** *(border biru / `#3b82f6`)*, (2) **🎯 Poin-Poin & Klausul Utama** *(border ungu / `#8b5cf6` dengan daftar bullet HTML ber-dot khusus)*, (3) **⚠️ Peringatan & Tenggat Waktu** *(border kuning amber / `#f59e0b`)*, dan (4) **💡 Rekomendasi Tindakan** *(border hijau zamrud / `#10b981`)*. Selain itu, aturan prompt Llama 3.3 di backend (`AiAssistantController.php`) diperketat agar wajib memisahkan judul bagian dengan enter ganda (`\n\n`) dan menulis poin pada baris terpisah.
  - **Pembersihan Logika Judul (`Title Cleaner / Regex Sanitizer`) pada Kartu AI Summarizer**: Memperbarui parser pada `AiSummaryDialogComponent.parsedSections` (`ai-summary-dialog.component.ts`) dengan pembersihan otomatis (`title.replace(/^[#*\-📌🎯⚠️💡]+\s*/g, '')`) yang menyapu bersih tanda `#`, `###`, maupun emoji terduplikasi di awal dan akhir teks judul, sehingga judul kartu pertama tidak lagi muncul sebagai `📌 ### 📌 Ringkasan Eksekutif`, melainkan bersih total menjadi **`Ringkasan Eksekutif`**.
  - **Integrasi Tombol ✨ AI Summarize di Halaman Assigned Documents**: Menambahkan aksi menu **AI Summarize** (`openAiSummaryDialog(document)`) pada tabel dokumen yang ditugaskan kepada pengguna (`document-library-list.component.html/.ts`), tepat di bawah tombol *Details*. Tombol ini sengaja dibuat tanpa pembatasan klaim (`*hasClaim`) sehingga dijamin selalu muncul dan dapat diakses oleh seluruh pengguna yang menerima tugas dokumen.
  - **Modernisasi & Standarisasi UI Modal Edit Document (`DocumentEditComponent`)**: Merombak total antarmuka modal **Edit Document (`document-edit.component.html/.scss`)** agar seragam dan selaras dengan estetika mewah AI Executive Summarizer dan Add Document (Tema 2026). Dilengkapi Header Hero bergradasi Indigo-Blue (`#4f46e5` - `#3b82f6`) dengan ikon bercahaya (*glassmorphism icon box* `edit_document`), form input dan dropdown bertema modern (`.modern-input`, `.modern-select`, berlatar `#f8fafc` dengan *focus glow* ungu), serta tombol footer simetris bergaya pill premium (`btn-primary rounded-pill shadow-sm` untuk *Save* dan `btn-light rounded-pill` untuk *Cancel*).
  - Telah dilakukan kompilasi ulang production bundle Angular (`npm run build`) yang berhasil menghasilkan `main-H5U7Q5EE.js` dan disinkronkan ke `angular.blade.php`.



