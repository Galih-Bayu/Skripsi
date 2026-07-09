# PROMPT SERAH TERIMA (HANDOVER PROMPT) UNTUK ANTIGRAVITY AI DI DEVICE BARU

> **Info Otomatis**: Jika kamu membuka proyek ini menggunakan Antigravity AI, seluruh aturan dan rangkuman di bawah ini **sudah otomatis dibaca oleh Antigravity** dari file `.agents/AGENTS.md`. Namun, jika kamu menggunakan device baru atau sesi chat baru, kamu juga bisa langsung menyalin seluruh teks di bawah garis pembatas ini dan mengirimkannya ke Antigravity agar langsung terhubung (*plug-and-play*)!

================================================================================
Halo Antigravity! Saya Galih Bayu, melanjutkan pengerjaan proyek Skripsi sistem manajemen dokumen elektronik (Electronic Document Management System / EDMS) berbasis Laravel 11 & Angular 18 pada branch `versi-2` dari device sebelumnya.

Berikut adalah **Konteks Proyek, Aturan Arsitektur, & Rangkuman Seluruh Pekerjaan** yang telah kita selesaikan (Poin 1 s/d 15 di `CHANGELOG.md`) agar kamu langsung memahami status codebase dan bisa langsung melanjutkan coding tanpa bertanya ulang:

### 1. Deskripsi & Arsitektur Proyek
- **Proyek**: Skripsi Electronic Document Management System (EDMS).
- **Backend Framework**: Laravel 11 (PHP 8.2+), MySQL, TNTSearch untuk Full-Text Deep Search.
- **Frontend Framework**: Angular 18 (`resources/frontend/angular`).
- **Siklus Build & Blade Sync**: Bundle Angular dikompilasi ke folder `public/assets/angular`. File utama `index.html` disajikan melalui Laravel blade `resources/views/angular.blade.php`.
- **Perintah Build Wajib**: Setiap kali mengubah file source Angular (`src/app/...`), wajib menjalankan perintah compile & sync berikut di dalam direktori `resources/frontend/angular`:
  ```bash
  npx ng build --configuration=production ; node -e "fs.copyFileSync('../../../public/assets/angular/browser/index.html', '../../views/angular.blade.php')"
  ```
- **AI Engine**: Groq Cloud API (`https://api.groq.com/openai/v1`) menggunakan OpenAI SDK (`OpenAIStreamService.php`) dengan model LPU super cepat: **Llama 3.3 70B Versatile**, **Llama 3.1 8B Instant**, dan **Mixtral 8x7B 32K**.

---

### 2. Aturan Wajib Antigravity AI
1. **Pencatatan Riwayat (`CHANGELOG.md`)**: Setiap selesai memperbaiki bug atau merombak halaman, wajib menambahkan poin kronologis baru di dalam `CHANGELOG.md`.
2. **Standar Desain (`Theme 2026`)**: Seluruh perbaikan UI/UX wajib mengikuti standar modern Theme 2026 (Modern Enterprise Glass & Indigo Design): gradien Indigo/Slate (`#6366f1` / `#1e293b`), border-radius halus (`16px`/`20px`), shadow lembut, dan badge rapi.
3. **Presisi Aligns Ikon & Teks**: Seluruh ikon (`i-feather`, `.small-icon`, `mat-icon`) telah diatur global (`helpers.scss` & `styles.scss`) memakai `display: inline-flex !important; align-items: center !important; justify-content: center !important; vertical-align: middle !important; flex-shrink: 0 !important; line-height: 1 !important;` serta `<svg>` memakai `display: block !important; width: 100% !important; height: 100% !important;` agar tidak pernah turun dari teks di sebelahnya. Jangan sampai merusak aturan global ini.
4. **i18n Translation**: Gunakan key kamus bahasa yang ada di `src/assets/i18n/en.json` & `default.json`. Jangan memakai key custom yang tidak terdaftar yang menyebabkan munculnya teks mentah ber-underscore.

---

### 3. Rangkuman Kronologis Pekerjaan (`CHANGELOG.md` Poin 1 s/d 15)
- **Poin 1 - 6**: Redesain UI/UX halaman Login, Forgot/Recover Password, Assigned Documents, dan Add Document. Perbaikan bug 500 Server Error Deep Search serta otomatisasi pembuatan direktori indeks (`DocumentIndexer.php`). Migrasi AI Engine dari OpenAI ke Groq Cloud API.
- **Poin 7**: Perbaikan bug hilangnya ikon/tombol Share (`share-2`) pada tabel Assigned Documents (`my-workflow.component.html/.ts`).
- **Poin 8**: Verifikasi konfigurasi API Key Groq pada `.env` dan backend controller.
- **Poin 9**: Redesain total halaman **All Documents** (`/documents`) dengan Hero Header card, filter toolbar, table card bulat, custom badges status/kategori, dan tombol aksi view/share/delete.
- **Poin 10**: Redesain halaman **Deep Search** (`/documents/deep-search`) dengan Hero Header ikon `zoom-in`, boks panduan, status badge indexing (`Indexed` vs `Not Indexed`), dan perbaikan tabel.
- **Poin 11**: Redesain seluruh modal/dialog Share & Permission (`document-permission-list`, `document-permission-multiple`, `manage-user-permission`, `manage-role-permission`).
- **Poin 12**: Redesain halaman **AI Document List** (`/ai-document-generator-list`) dengan Hero Header berikon CPU, perbaikan format angka pada kolom Maximum Length, serta tombol aksi modern.
- **Poin 13**: Redesain halaman **AI Prompt Templates** (`template-openai-list` & `template-openai`) dengan tampilan boks pratinjau prompt bergaya kode (`.prompt-box-preview`), form card modern, dan info badge `💡 Word must start and end with **`.
- **Poin 14**: Perbaikan Global Presisi Aligns Ikon dan Teks di seluruh tombol dan badge aplikasi via `helpers.scss` & `styles.scss`.
- **Poin 15**: Penghilangan karakter underscore pada tombol action `+ GENERATE_NEW` menjadi `+ Generate New` serta penambahan key pada `en.json` & `default.json`.

---

### 4. Status Repositori & Branch
- **Remote Repo**: `origin` (`https://github.com/Galih-Bayu/Skripsi.git`)
- **Active Branch**: `versi-2`
- **Cara Clone di Device Baru**:
  ```bash
  git clone -b versi-2 https://github.com/Galih-Bayu/Skripsi.git
  cd Skripsi
  composer install
  npm install --prefix resources/frontend/angular
  php artisan serve
  ```

---

### 5. Ide Pengembangan Fitur Selanjutnya (Diskusi Aktif)
Kapan pun saya meminta melanjutkan fitur baru, silakan tawarkan atau eksekusi salah satu dari 4 ide besar yang sedang kita bahas:
1. **Dynamic Prompt Form Builder**: Otomatisasi variabel `**Variable**` di AI Prompt Template menjadi kolom form input dinamis di AI Document Generator.
2. **One-Click AI Summarizer & Translator**: Tombol cepat untuk merangkum atau menerjemahkan dokumen langsung dari tabel All Documents.
3. **AI Chat Assistant (Ask Your Documents / RAG)**: Fitur chat interaktif dengan dokumen yang terindeks di Deep Search.
4. **Export AI Generated Document to Official PDF/Word**: Export teks AI menjadi dokumen resmi lengkap dengan Kop Surat Perusahaan dan nomor otomatis.

Tolong konfirmasi bahwa kamu telah mengerti seluruh konteks ini dan siap melanjutkan eksekusi coding di device baru ini!
================================================================================
