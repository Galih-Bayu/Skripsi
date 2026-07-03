# 📖 Catatan Pengembangan & Dokumentasi Perubahan (CHANGELOG)
**Proyek Skripsi:** Pengembangan Aplikasi Sistem Manajemen Dokumen Berbasis Web  
**Metodologi:** Iteratif & REST API Architecture dengan Role-Based Access Control (RBAC)

---

## [Versi 5.1.0] - 2026-07-03
### 🎨 Pembaruan Tampilan Antarmuka (UI/UX Modernization - Tahap 1)
#### 🌟 1. Desain Ulang Halaman Login (Modern Centered Layout)
* **Konteks & Tujuan:** Memperbaiki tampilan halaman login (*Login Page*) agar sesuai dengan standar antarmuka aplikasi web modern 2026. Sebelumnya halaman login terbagi menjadi 2 bagian (*split-screen*) dengan ilustrasi di kiri dan form di sebelah kanan bawah. Dosen pembimbing mengarahkan agar tampilan dibuat lebih profesional dan berada tepat di tengah (*centered layout*).
* **Perubahan Berkas:**
  * [MODIFY] `resources/frontend/angular/src/app/login/login.component.html`
    * Mengganti struktur *grid split-screen* (`col-lg-8` dan `col-lg-4`) menjadi wadah terpusat (*flex container centered*) `d-flex align-items-center justify-content-center min-vh-100`.
    * Memasukkan komponen kartu (*Glassmorphism Card*) untuk membungkus form login.
    * Menyesuaikan judul utama kembali menjadi sederhana `LOGIN` (tanpa atribut subjudul tambahan) agar bersih dan ringkas.
    * Mengganti *placeholder* input email menjadi `Enter your email` (menggantikan `nama@perusahaan.com`).
    * Membersihkan pesan kesalahan (*error validation messages*) dan tautan lupa sandi dengan menghapus karakter garis bawah (*underscore*) seperti `EMAIL_IS_REQUIRED` menjadi `Email is required`, `PLEASE_ENTER_VALID_EMAIL` menjadi `Please enter valid email`, `PASSWORD_IS_REQUIRED` menjadi `Password is required`, serta `FORGOT_PASSWORD?` menjadi `Forgot Password?`.
    * Menghapus elemen lencana keamanan (*Security Badge Pill*) bawah sesuai preferensi desain agar antarmuka lebih ringkas.
  * [MODIFY] `resources/frontend/angular/src/app/login/login.component.scss`
    * Merancang gaya *card glassmorphism* (`background: rgba(255, 255, 255, 0.96); backdrop-filter: blur(24px); border-radius: 24px; box-shadow: 0 25px 70px rgba(0, 0, 0, 0.35)`).
    * Membuat animasi halus *floating orb* (`@keyframes floatOrb`) pada latar belakang.
    * Menyesuaikan warna tipografi judul `LOGIN` dengan gradasi indigo modern (`linear-gradient(135deg, #6366f1 0%, #4f46e5 100%)`) agar selaras (*sinkron*) sempurna dengan tombol utama dan tema aplikasi.
    * Memperbaharui *styling input box* (`custom-input`) dengan efek *focus glow border* ungu/indigo (`#6366f1`) serta tombol *submit* bergradasi modern.
* **Hasil Verifikasi:** Form login kini tampil bersih minimalis, berpusat di tengah layar, warna judul `LOGIN` selaras harmonis dengan tombol dan tema aplikasi.

#### 🌟 2. Desain Ulang Halaman Lupa & Reset Sandi (Forgot & Recover Password Page)
* **Konteks & Tujuan:** Menyelaraskan seluruh alur autentikasi (*authentication flow*) agar konsisten dengan antarmuka baru halaman login. Mengganti tata letak *split-screen* lama dan membersihkan karakter garis bawah (*underscore*) pada teks terjemahan yang hilang.
* **Perubahan Berkas:**
  * [MODIFY] `resources/frontend/angular/src/app/forgot-password/forgot-password.component.html` & `forgot-password.component.scss`
    * Mengubah struktur ke wadah terpusat (*Centered Glassmorphism Card*) yang seragam dengan halaman login.
    * Mengganti judul menjadi `FORGOT PASSWORD` dengan pewarnaan gradasi indigo yang sinkron.
    * Membersihkan teks keterangan dan validasi dari karakter *underscore* (`FORGOTTEN_PASSWORD` -> `FORGOT PASSWORD`, `EMAIL_IS_REQUIRED` -> `Email is required`, dll.).
    * Menambahkan tautan kembali (*Back to Login*) dengan animasi geser ikon panah yang mulus.
  * [MODIFY] `resources/frontend/angular/src/app/recover-password/recover-password.component.html` & `recover-password.component.scss`
    * Menyelaraskan antarmuka halaman *Reset Password* (*pemulihan sandi dari tautan email*) ke desain kartu terpusat bergaya *Glassmorphism*.
* **Hasil Verifikasi:** Seluruh halaman autentikasi (Login, Forgot Password, Reset Password) kini memiliki identitas visual yang 100% selaras, modern, dan profesional.

---

## [Versi 5.2.0] - 2026-07-03
### 🎨 Pembaruan Tampilan & Perbaikan Hak Akses Fitur `ASSIGNED_DOCUMENTS` (Dokumen Penugasan)
#### 🌟 1. Desain Ulang Antarmuka Halaman Assigned Documents
* **Konteks & Tujuan:** Sesuai arahan dosen pembimbing untuk memperbarui tampilan aplikasi agar terlihat modern dan rapi, halaman utama `ASSIGNED_DOCUMENTS` (yang menjadi dasbor utama bagi Pegawai saat masuk ke sistem) dirombak total dari tampilan tabel biasa yang kaku menjadi antarmuka bertema *Modern Clean Dashboard 2026*.
* **Perubahan Berkas:**
  * [MODIFY] `resources/frontend/angular/src/app/document-library/document-library-list/document-library-list.component.html`
    * Mengganti *breadcrumb* standar dengan **Modern Page Header Banner** bersih berstruktur kartu minimalis. Sesuai masukan pengguna, kotak logo kosong dan keterangan subjudul dihapus agar judul tepat berada di sudut kiri tanpa kekusutan visual.
    * Menyempurnakan tombol aksi utama (`ADD_DOCUMENT` dan `MY_REMINDERS`) serta input pencarian dengan gaya modern menggunakan komponen ikon material (`<mat-icon>`).
    * Membungkus area pencarian (*Search Name/Description*, *Search Meta Tags*) serta filter (*Category*, *Storage*, *Client*, *Status*) ke dalam kartu **Modern Filter Toolbar Card**.
    * **Perbaikan Hak Akses (RBAC Bugfix):** Memperbaiki pengecekan klaim pada tombol aksi cepat (*quick comment* dan *quick version history*) di dalam sel tabel yang sebelumnya menggunakan `ALL_DOCUMENTS_MANAGE_COMMENT` menjadi `ASSIGNED_DOCUMENTS_MANAGE_COMMENT` dan `ASSIGNED_DOCUMENTS_VIEW_VERSION_HISTORY`.
  * [MODIFY] `resources/frontend/angular/src/app/document-library/document-library-list/document-library-list.component.scss`
    * Menambahkan berkas SCSS lengkap dengan gaya desain kontemporer: bayangan kartu lembut (*soft shadows*), sudut membulat 16-20px (*rounded corners*), dan header tabel berlatar abu kebiruan.

#### 🌟 2. Perbaikan Global Teks Terjemahan Sistem (*Internationalization i18n Fix*)
* **Konteks & Tujuan:** Memperbaiki masalah global di mana seluruh antarmuka aplikasi menampilkan teks *raw translation key* dengan huruf kapital dan tanda garis bawah (`_`) seperti `ASSIGNED_DOCUMENTS`, `ADD_DOCUMENT`, `CATEGORY_NAME`, dll.
* **Akar Masalah:** Sistem Angular memuat terjemahan dari endpoint Laravel `/api/i18n/en.json`, yang membaca direktori backend `storage/app/i18n/`. Namun, direktori backend tersebut kosong sehingga mengembalikan respons array kosong `[]`. Akibatnya *ngx-translate* gagal menerjemahkan kunci dan menampilkan *raw key*.
* **Solusi & Perubahan:**
  * Menyalin seluruh berkas terjemahan (`*.json`) dari `resources/frontend/angular/src/assets/i18n/` ke dalam direktori server backend `storage/app/i18n/`.
* **Hasil Verifikasi:** Seluruh teks dengan karakter garis bawah (`_`) di aplikasi kini otomatis diterjemahkan dengan rapi dan manusiawi (misal: `Assigned Documents`, `Add Document`).

#### 🌟 3. Desain Ulang Antarmuka Halaman Add Document (`ADD_DOCUMENT`)
* **Konteks & Tujuan:** Sesuai permintaan pengguna agar tampilan formulir penambahan dokumen baru (`/add`) tidak jomplang dibandingkan halaman *Assigned Documents* yang sudah modern, halaman *Add Document* dirombak total dari kartu putih standar yang datar menjadi struktur bertema *Modern Form Dashboard 2026*.
* **Perubahan Berkas:**
  * [MODIFY] `resources/frontend/angular/src/app/document-library/add-document/add-document.component.html`
    * Mengganti header teks biasa menjadi **Modern Hero Header Card** bersudut membulat dengan judul tegas dan tombol kembali (*Back*) bergradasi lembut.
    * Membagi formulir ke dalam tiga seksi terstruktur berpemisah garis putus-putus elegan:
      1. *Document Upload & Details* (Mengunggah berkas, Nama Dokumen, Kategori, Penyimpanan, Status Dokumen, Klien).
      2. *Description & Meta Tags* (Keterangan/sinopsis dokumen serta daftar dinamis Meta Tags dengan tombol tambah/hapus berikon material).
      3. *Access Permissions & Sharing* (Pengaturan alokasi dan izin hak akses berbasis peran/pengguna dengan kotak kartu berbayang modern).
    * Mengganti tombol standar bawah dengan tombol bergradasi Indigo (`SAVE`) dan tombol sekunder modern (`CANCEL`).
  * [MODIFY] `resources/frontend/angular/src/app/document-library/add-document/add-document.component.css`
    * Menambahkan gaya CSS modern lengkap (sebelumnya 0 byte): transisi halus pada *input/textarea*, efek fokus bercahaya indigo (*focus ring*), bayangan kartu lembut, dan *hover lift* pada tombol aksi.
* **Hasil Verifikasi:** Formulir penambahan dokumen kini tampil sangat mewah, profesional, dan 100% senada dengan seluruh dasbor modern aplikasi.

#### 🌟 4. Perbaikan Kesalahan Server (*Internal Server Error 500*) pada Fitur Deep Search (`/documents/deep-search`)
* **Konteks & Gejala Masalah:** Saat pengguna membuka halaman `Deep Search` dan melakukan pencarian kata kunci (misal: `invoice`), sistem memunculkan spanduk merah *Server Error* dan konsol browser mencatat kesalahan `500 Internal Server Error` pada rute `GET /api/documents/deep-search?searchQuery=invoice`.
* **Analisis Akar Masalah:**
  1. Direktori penyimpanan indeks mesin pencari (`storage/app/search_index/`) belum ada di server lokal pengguna. Ketika `TNTSearch` mencoba membuat atau membaca berkas database SQLite (`documents.index`), operasi gagal dan menghasilkan array kosong atau penanganan pengecualian.
  2. Pada berkas `DocumentRepository::getDeepSearchDocuments()`, sistem langsung mengakses variabel `$documentIds = $results['ids'];` sebelum memeriksa apakah `$results['ids']` ada atau tidak kosong. Hal ini memicu kesalahan fatal PHP: `Undefined array key "ids"`.
* **Solusi & Perubahan Berkas:**
  * [MODIFY] `app/Services/DocumentIndexer.php`
    * Menambahkan pengecekan otomatis `mkdir()` pada metode `createIndex()` untuk memastikan folder `storage/app/search_index/` dibuat otomatis apabila belum ada.
    * Memperbaiki penanganan *exception* dan *return value* pada metode `search()` agar selalu mengembalikan struktur `['ids' => []]` jika pencarian kosong atau terjadi kegagalan indeks, mencegah *crash*.
  * [MODIFY] `app/Repositories/Implementation/DocumentRepository.php`
    * Memindahkan pengecekan validasi `if (!isset($results['ids']) || empty($results['ids'])) { return []; }` ke sebelum pengaksesan `$documentIds = $results['ids'];`.
* **Hasil Verifikasi:** Fitur *Deep Search* kini berjalan 100% lancar, tidak lagi memicu kesalahan server 500, dan berhasil mengindeks dokumen-dokumen yang tersimpan.

#### 🌟 5. Perbaikan Penulisan Variabel (*Syntax Fix*) pada Penyimpanan Hasil AI Generator (`AI_DOCUMENTS`)
* **Konteks & Gejala Masalah:** Pemeriksaan pendahuluan pada controller AI Document Generator menemukan kesalahan penulisan variabel (*double dollar sign*) pada proses penyimpanan dokumen AI ke database.
* **Perubahan Berkas:**
  * [MODIFY] `app/Http/Controllers/OpenAIController.php`
    * Memperbaiki kesalahan sintaksis pada baris 90 di dalam metode `saveAIDocument()`, yaitu mengubah `$$request['selectedModel']` menjadi `$request['selectedModel']` untuk mencegah *fatal error* saat dokumen hasil generate disimpan.

#### 🌟 6. Migrasi Mesin Kecerdasan Buatan dari OpenAI ke Groq API (`AI_DOCUMENTS`)
* **Konteks & Tujuan:** Sesuai instruksi pengguna untuk mengganti penyedia API dari OpenAI menjadi **Groq Cloud API** (menggunakan *API Key* gratis serta model berkecepatan tinggi Llama 3), sistem dimodifikasi menyeluruh agar terhubung ke *endpoint* Groq yang kompatibel dengan standar SDK OpenAI.
* **Perubahan Berkas:**
  * [MODIFY] `.env`
    * Menambahkan kunci `GROQ_API_KEY` dan `OPENAI_API_KEY` berisi kunci API Groq milik pengguna (`gsk_qgU...`).
  * [MODIFY] `app/Services/OpenAIStreamService.php`
    * Menggunakan `OpenAI::factory()->withApiKey(...)->withBaseUri('https://api.groq.com/openai/v1')->make()` untuk mengalihkan seluruh pemrosesan *streaming AI* ke *server* Groq.
    * Menjadikan model `llama-3.3-70b-versatile` sebagai model default.
  * [MODIFY] `app/Http/Controllers/OpenAIController.php`
    * Memperbarui pengecekan ketersediaan kunci API pada metode `stream()` untuk mendeteksi `GROQ_API_KEY` / `OPENAI_API_KEY`.
    * Mengganti nilai *default fallback* model ke `llama-3.3-70b-versatile`.
  * [MODIFY] `resources/frontend/angular/src/app/open-ai/ai-document-generator/ai-document-generator-form/ai-document-generator-form.component.ts` & `.html`
    * Mengubah *dropdown* pilihan model AI di antarmuka dari model GPT menjadi model Groq: **Llama 3.3 70B Versatile**, **Llama 3.1 8B Instant**, dan **Mixtral 8x7B 32K**.
* **Hasil Verifikasi:** Fitur *AI Document Generator* kini berjalan dengan kecepatan super kilat menggunakan API Groq dan siap digunakan untuk demonstrasi skripsi tanpa error API Key.

---
