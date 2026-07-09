# ANTIGRAVITY AUTOMATIC WORKSPACE RULES & PROJECT CONTEXT (EDMS SKRIPSI)

Welcome, Antigravity AI! You are pair programming with **Galih Bayu** on his Skripsi project: **Electronic Document Management System (EDMS)**.
Whenever Galih opens this workspace on any device, these rules and project context are automatically loaded so you can immediately resume work without asking redundant questions.

## 1. Project Architecture & Tech Stack
- **Project Type**: Skripsi Electronic Document Management System (EDMS).
- **Backend Framework**: Laravel 11 (PHP 8.2+), MySQL database, TNTSearch for full-text semantic/deep searching.
- **Frontend Framework**: Angular 18 (`resources/frontend/angular`).
- **Production Bundle Workflow**: Angular is built to `public/assets/angular`. The main entry point `index.html` is served by Laravel via `resources/views/angular.blade.php`.
- **Rebuild Command**: Whenever modifying Angular source files (`src/app/...`), ALWAYS run this exact build and copy command inside `resources/frontend/angular`:
  ```bash
  npx ng build --configuration=production ; node -e "fs.copyFileSync('../../../public/assets/angular/browser/index.html', '../../views/angular.blade.php')"
  ```
- **AI Engine**: Groq Cloud API (`https://api.groq.com/openai/v1`) using OpenAI SDK (`OpenAIStreamService.php`) with models like **Llama 3.3 70B Versatile**, **Llama 3.1 8B Instant**, and **Mixtral 8x7B 32K**.

## 2. Mandatory Core Rules
1. **Always Update `CHANGELOG.md`**: Every single bug fix, UI modernization, or new feature MUST be documented with a new numbered section in `CHANGELOG.md` before finishing your task.
2. **Theme 2026 Design System**: All UI/UX updates must strictly follow our signature **Theme 2026 (Modern Enterprise Glass & Indigo Design)**:
   - Curated HSL/Indigo/Violet/Slate gradients (`linear-gradient(135deg, #6366f1 0%, #4f46e5 100%)` or `#1e293b`).
   - Cards (`.modern-page-header`, `.modern-table-card`, `.modern-form-card`) with smooth `border-radius: 16px/20px`, soft borders (`#e2e8f0`), and subtle box-shadows.
   - Clean badges (`.badge.bg-primary-subtle`, `.modern-doc-badge`).
3. **Global Icon & Alignment Precision**:
   - Never let icons (`<i-feather>`, `.small-icon`, `<mat-icon>`) drop down below text. Our global fix in `helpers.scss` and `styles.scss` enforces:
     `display: inline-flex !important; align-items: center !important; justify-content: center !important; vertical-align: middle !important; flex-shrink: 0 !important; line-height: 1 !important;` on icon containers, and `display: block !important; width: 100% !important; height: 100% !important;` on inner `<svg>` tags.
4. **i18n Translation Rules**:
   - Always use valid translation keys from `src/assets/i18n/en.json` (and `default.json`). Never use non-existent keys with underscores that fall back to raw key strings (e.g., write `{{'GENERATE' | translate}} New` instead of `{{'GENERATE_NEW' | translate}}`).

## 3. Summary of Completed Progress (`CHANGELOG.md` Points 1 to 15)
- **Points 1-6**: UI/UX redesign for Login, Forgot/Recover Password, Assigned Documents, Add Document. Fixed Deep Search 500 server error and re-indexed documents (`DocumentIndexer.php`). Migrated AI Engine from OpenAI to Groq LPU API.
- **Point 7**: Fixed missing Share button/icon (`share-2`) on `Assigned Documents` table (`my-workflow.component.html/.ts`).
- **Point 8**: Verified Groq API keys and configurations (`.env`, `OpenAIController.php`, `OpenAIStreamService.php`).
- **Point 9**: Modernized `All Documents` (`/documents`) UI/UX: Hero Header card, filter toolbar, table card, custom badges, and responsive action buttons.
- **Point 10**: Modernized `Deep Search` (`/documents/deep-search`) UI/UX: Hero Header card with `zoom-in` icon, guidelines box, indexing badges (`Indexed` vs `Not Indexed`), and action buttons.
- **Point 11**: Modernized Document Permissions & Share Dialogs (`document-permission-list`, `document-permission-multiple`, `manage-user-permission`, `manage-role-permission`).
- **Point 12**: Modernized `AI Document List` (`/ai-document-generator-list`) UI/UX: Hero Header card with CPU icon, fixed Maximum Length numerical column formatting, and custom buttons.
- **Point 13**: Modernized `AI Prompt Templates` (`/ai-prompt-template` -> `template-openai-list` & `template-openai`) UI/UX: Hero Header, prompt preview boxes (`.prompt-box-preview`), modern form card, and `💡 Word must start and end with **` info badge.
- **Point 14**: Global Icon Vertical Alignment Fix across `helpers.scss` & `styles.scss` (eliminating SVG baseline gaps so all feather and material icons center precisely).
- **Point 15**: Fixed underscore fallback text on action buttons (`GENERATE_NEW` -> `{{'GENERATE' | translate}} New` and added key to `en.json`/`default.json`).

## 4. Current Branch & Repository
- **Remote Repo**: `https://github.com/Galih-Bayu/Skripsi.git` (Remote name: `origin`).
- **Active Branch**: `versi-2`.
- When cloning on a new device: `git clone -b versi-2 https://github.com/Galih-Bayu/Skripsi.git`.

## 5. Next Planned Innovation Ideas (Current Discussion with Galih)
Galih and Antigravity are currently brainstorming the next big innovations for his Skripsi:
1. **Dynamic Prompt Form Builder**: Automatically detecting `**Variable**` placeholders in AI Prompt Templates (`template-openai`) and turning them into dynamic input form fields on the AI Document Generator screen (`ai-document-generator-form`).
2. **One-Click AI Summarizer & Translator**: Adding a direct "✨ AI Summarize" or "🌐 AI Translate" popup button right inside the `All Documents` and `Assigned Documents` tables.
3. **AI Chat Assistant (Ask Your Documents / RAG)**: Adding a "Chat with AI" tab in Deep Search where users can ask natural language questions about indexed documents.
4. **Export AI Generated Documents to Official PDF/Word**: Exporting generated AI text with official company letterheads, automatic document numbers, and digital signatures.

Whenever Galih sends a prompt, check if he wants to execute one of these ideas or tackle a new task, and immediately dive in with precision!
