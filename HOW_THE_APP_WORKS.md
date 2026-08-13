# How This App Works — Electronic Document Management System (EDMS)

A complete, in-depth explanation of how the application works, its architecture, the
data flow, and every major feature. No code has been changed to produce this document.

---

## 1. What the App Is

This is an **Enterprise Electronic Document Management System (EDMS)** — a web
application for storing, organizing, searching, sharing, versioning, and routing
company documents, plus reminders, file requests, and AI-assisted document
generation/summarization.

It is a **two-part application**:

| Part | Technology | Location |
|------|------------|----------|
| Backend (REST API + server rendering) | **Laravel 11** (PHP 8.2+), MySQL | project root |
| Frontend (Single Page Application) | **Angular 18** (NgRx, Material, Bootstrap) | `resources/frontend/angular` |

The Angular app is compiled at build time into `public/assets/angular` and served by
Laravel. The two halves talk over a JSON API under the `/api/*` prefix.

---

## 2. High-Level Architecture & Request Lifecycle

```
Browser
  │
  │  GET /dashboard        (any non-api URL)
  ▼
Laravel  routes/web.php  →  catch-all  →  AngularController::index()  →  view('angular')
  │                                                              (compiled SPA shell)
  │  (user is now running the Angular SPA)
  │
  │  GET /api/documents    (Authorization: Bearer <JWT>)
  ▼
routes/api.php  →  Middleware group 'auth' (+ 'hasToken:...' for permissions)
  ▼
Controllers  →  Repositories (interface + implementation)  →  Eloquent Models  →  MySQL
  │
  └── Services (file extraction, TNT full-text index, Groq/OpenAI calls, email, PDF)
```

Key idea: **Laravel serves the compiled Angular app AND the JSON API.** All feature
routes live in `routes/api.php`; every non-`api/`, non-`install/`, non-`update/` URL
falls through to the SPA.

---

## 3. Tech Stack

### Backend (Laravel 11)
- PHP `^8.2`, Laravel framework `^11.31`
- **MySQL** database (default), local disk or **S3** storage for uploaded files
- **JWT authentication** (`php-open-source-saver/jwt-auth`)
- **TNTSearch full-text engine** via Laravel Scout (`teamtnt/laravel-scout-tntsearch-driver`)
- **Groq / OpenAI client** (`openai-php/client`) for AI features
- PDF (`barryvdh/laravel-dompdf`, `smalot/pdfparser`), Word (`phpoffice/phpword`),
  Excel (`phpoffice/phpspreadsheet`)
- Email via **PHPMailer** (SMTP settings stored in DB)
- Laravel Pulse (monitoring), Sanctum, Tinker

### Frontend (Angular 18.2)
- Angular CLI 18, **NgModule-based** app (not standalone)
- **Angular Material + CDK**, Bootstrap 5, `@ng-select/ng-select`, ngx-toastr, ngx-charts
- **NgRx** (Store, Effects, Entity, Data) for state management
- **@auth0/angular-jwt** + custom `@mlglobtech/license-validator-docphp` for token/license
- PDF viewer (`ngx-extended-pdf-viewer`), doc viewer (`ngx-doc-viewer`), CKEditor 5
- `@ngx-translate` for i18n (language JSON files loaded from the API)

---

## 4. Folder Structure (What Lives Where)

### Root
- `app/` — PHP backend code
- `routes/` — `api.php` (all JSON endpoints), `web.php` (SPA catch-all),
  `install.php`, `update.php`, `console.php`
- `config/` — Laravel config (incl. `jwt.php`, `scout.php`, `constants.php`)
- `database/` — `migrations/` (schema) and `seeders/` (default roles/users/permissions)
- `resources/frontend/angular/` — the **entire Angular frontend**
- `resources/views/` — Blade templates (incl. `angular.blade.php`, installer pages)
- `storage/` — uploaded files (`storage/app`), TNT search index (`storage/app/search_index/`)
- `public/` — web root; `public/assets/angular` holds the built SPA

### `app/` (backend organization)
- `app/Http/Controllers/` — one controller per feature (Documents, Users, Roles, Workflows…)
- `app/Repositories/Contracts/` — repository interfaces
- `app/Repositories/Implementation/` — Eloquent query implementations
- `app/Models/` — Eloquent models (one per table)
- `app/Services/` — file text extraction, TNT indexing, Groq/OpenAI streaming, AI summarizer
- `app/Console/Commands/` — scheduled reminder/email commands
- `app/Http/Middleware/` — `Authenticate`, `HasToken` (permission gate), CORS, etc.
- `app/Installer/` — server requirements / env / DB checks used by the web installer

---

## 5. Backend in Detail

### 5.1 Routing
- `routes/api.php` — every API endpoint. Public endpoints (login, forgot/recover
  password, company profile, shared links, file-request public upload). Everything else
  is inside `Route::middleware(['auth'])`.
- `routes/web.php` — a **catch-all**: `Route::any('/{any}', AngularController::index)`
  excludes `api`, `install`, `update` prefixes, so the SPA handles all deep links.
- `routes/install.php` — multi-step web installer (requirements → permissions → setup →
  database → user → finalize).
- `routes/update.php` — app updater screen.
- `routes/console.php` — artisan closure commands.

### 5.2 Authentication (JWT + Claims)
- **Login** (`AuthController@login`):
  1. `Auth::attempt(credentials)` validates email/password (JWT guard).
  2. Writes a `LoginAudit` row (user, time, remote IP, lat/long, success/failure).
  3. Reads permission claims: joined from **roles → roleClaims** plus the user's own
     **userClaims**, deduplicated/sorted.
  4. Re-issues the JWT **embedded with** `claims`, `email`, `userId`, `licensekey`,
     `purchasecode`.
  5. Returns user + bearer token. The frontend stores it and attaches it on every request.
- **Refresh** re-generates a token with the same embedded claims.
- Middleware `auth` (`Authenticate`) verifies a valid JWT on every protected route.
- Middleware `hasToken:CLAIM1,CLAIM2` reads the `claims` array embedded in the JWT and
  returns **403** unless the user holds one of the required claims.
  Example: `GET /api/documents` requires `hasToken:ALL_DOCUMENTS_VIEW_DOCUMENTS`.
  (See `app/Http/Middleware/HasToken.php`.)

### 5.3 Authorization Model (Roles, Permissions, "Claims")
- Tables: `users`, `roles`, `userRoles`, `roleClaims`, `userClaims`, `actions`, `pages`.
- A "claim" is a string like `USER_VIEW_USERS`, `ALL_DOCUMENTS_EDIT_DOCUMENT`,
  `WORKFLOW_ADD_WORKFLOW`, etc. Permissions are seeded incrementally
  (`PermissionSeeder`, `PermissionSeederV2…V50`).
- Permissions can be granted **to a role** (all members) or **individually to a user**.
- The list of seeded permissions is stored in the JWT so route middleware can check it
  instantly without DB queries.

### 5.4 Repository Pattern
- Controllers depend on **interfaces** (e.g. `DocumentRepositoryInterface`).
- Bindings are registered in `app/Providers/RepositoryServiceProvider.php`.
- Implementations contain the real Eloquent/query logic
  (e.g. `DocumentRepository` builds paginated, filtered, claim-aware queries).
- A base `BaseRepository` provides common CRUD helpers.

### 5.5 Database Schema Highlights
Everything is created by `database/migrations/*`:

- **Users & security**: `users`, `roles`, `userRoles`, `roleClaims`, `userClaims`,
  `loginAudits`
- **Documents**: `documents`, `documentMetaDatas`, `documentVersions`,
  `documentRolePermissions`, `documentUserPermissions`, `documentComments`,
  `documentAuditTrails`, `documentTokens`, `documentShareableLink`,
  `documentSummaries`, `documentStatus`
- **Organization**: `categories`, `clients`, `pages`, `actions`, `pageHelper`
- **Reminders**: `reminders`, `reminderUsers`, `dailyReminders`, `weekly`-style tables
  (`halfYearly`, `quarterly`), `reminderNotifications`, `userNotifications`,
  `reminderSchedulers`, `sendEmails`
- **File Requests**: `fileRequests`, `fileRequestDocuments`, `allowFileExtensions`
- **Workflow engine**: `workflows`, `workflowSteps`, `workflowTransitions`,
  `workflowTransitionUsers`, `workflowTransitionRoles`, `documentWorkflow`,
  `workflowLogs`
- **AI**: `aiPromptTemplates`, `openaiDocuments`
- **Settings**: `emailSMTPSettings`, `languages`, `companyProfile`

Note: Most tables use **UUID primary keys** (`app/Traits/Uuids.php`) and a pattern of
`createdDate` / `modifiedDate` timestamps, `createdBy` / `modifiedBy` user ids, plus
soft-delete (`deletedAt`) and an `isDeleted` flag with global scopes on models.

### 5.6 Documents — the Core Feature

**Upload / create** (`DocumentController@saveDocument`):
- Validates file, stores it on disk (`local` or `s3` depending on storage settings).
- Creates a `documents` row + `documentMetaDatas` (custom metadata), records who created
  it, assigns category/client/status, can create the first **version**.
- Optionally indexes the file's text for deep search.
- Generates a PDF preview via **Dompdf** where applicable.

**List** (`getDocuments`): paginated server-side listing (pageSize/skip) filtered by
category, client, status, owner, date; only documents the user has a claim/permission
to see. Response carries `totalCount`/`pageSize`/`skip` headers.

**Detail / metadata / comments / audit trail**: each document can have metadata key/value
pairs, comments (`documentComments`), and an immutable audit trail
(`documentAuditTrails`) of every action.

**Versions**: uploading a new file creates a `documentVersions` row; you can restore an
older version (`restoreDocumentVersion`).

**Permissions / sharing**:
- `documentRolePermissions` and `documentUserPermissions` grant view/edit/delete/download
  rights per role or per user on a document (or many documents at once).
- Shareable links (`documentShareableLink`) create public URLs with optional password,
  expiry, and download/view toggles. Public endpoints under `/api/document-sharable-link/*`
  don't require authentication.

**Archive & delete**: archive soft-hides the document; delete moves it to trash with an
optional **permanent delete**; archived documents are listed/restored via the
`ArchiveDocumentController`.

**Download / preview**: files stream back with proper headers; `officeviewer` resolves a
token to a path (public link, file request, or version) and streams the file so the
frontend can render it in embedded viewers.

### 5.7 Deep Search (Full-Text Indexing)
- `app/Services/FileContentExtractor.php` extracts raw text from **txt, pdf, docx/doc,
  xlsx/xls** (PDF parser, PHPWord, PhpSpreadsheet).
- `app/Services/DocumentIndexer.php` writes that text into a **TNTSearch** (SQLite) index
  stored at `storage/app/search_index/documents.index` and supports add/delete/search/optimize.
- `GET /api/documents/deep-search` searches the index and returns matching documents with
  a joined, human-readable shape (category name, client, status, creator).
- Documents can be explicitly indexed/un-indexed
  (`POST`/`DELETE /api/documents/deep-search/{id}`) with the `isIndexed` flag tracked on
  the row.

### 5.8 Workflow Engine (document routing/approval)
A BPMN-like state machine built from these tables:
- `workflows` — a reusable process definition.
- `workflowSteps` — states/nodes in the process.
- `workflowTransitions` — allowed moves between steps (`fromStepId → toStepId`), each with
  a color, order, and a `isFirstTransaction` flag; transitions can be restricted to
  **users** (`workflowTransitionUsers`) and/or **roles** (`workflowTransitionRoles`).
- `documentWorkflow` — an *instance* of a workflow attached to a document, with
  `currentStepId` and status `Initiated / InProgress / Completed / Cancelled`.
- `workflowLogs` — history of each transition with comments.

Flow:
1. Admin builds a workflow (steps + transitions + assignees) in Workflow Settings.
2. A user starts it on a document (`POST /api/documentWorkflow`), status `Initiated`.
3. At each step, the current approver performs the next transition
   (`POST /api/documentWorkflow/performNextTransition`) — the engine checks the transition
   is valid from the current step and that the user is assigned.
4. `GET /api/documentWorkflow/{id}/visualWorkflow` returns the graph for the frontend
   (rendered with ngx-graph).
5. Workflow logs are viewable (`GET /api/workflow-logs`); cancellation is available.

### 5.9 File Requests (collect documents from outside)
- Admin creates a **File Request** (`fileRequests`): subject, recipient email, max size,
  max number of documents, allowed file extensions, optional password, expiry time.
- A public link is generated; outsiders upload files without logging in
  (`POST /api/file-request-document/{id}`) — these become `fileRequestDocuments`
  (status: pending/approved/rejected).
- Admin approves or rejects each submitted document
  (`POST /api/file-request-document/document`, `PUT /api/file-request-document/reject`).
- Approved documents can be downloaded/read.

### 5.10 Reminders, Notifications & Scheduled Emails
- Reminders attach to documents with frequencies (`FrequencyEnum`):
  **Daily, Weekly, Monthly, Quarterly, Half-Yearly, Yearly, Custom Date**.
- Tables store reminder definition + assigned users + a computed "scheduler" entry
  (`reminderSchedulers`) for the next due date.
- **Scheduled artisan commands** (`app/Console/Commands/`), registered in
  `app/Console/Kernel.php`:
  - `notification:daily|weekly|monthy|quarterly|halfYearly|yearly|customDateReminderSchedule`
    run **daily**;
  - `notification:reminderSchedule` and `notification:sendEmailSuppliers` run
    **every 10 minutes**.
- When a reminder is due, the system creates `reminderNotifications` /
  `userNotifications` and can send an email (`sendEmails`) using the SMTP settings
  configured in the admin panel.
- Users see notifications in the bell menu and reminders on the dashboard calendar.

### 5.11 Email (SMTP Settings)
- `emailSMTPSettings` table stores SMTP host/port/user/pass (encrypted) and a
  `fromEmail`. Admins manage it under Settings.
- Emails are sent through **PHPMailer** (`EmailRepository`), used for reminders and the
  "send document" feature (`POST /api/email`).

### 5.12 AI Features (Groq Cloud / OpenAI-compatible)
The app calls **Groq Cloud** (`https://api.groq.com/openai/v1`) using the OpenAI PHP
client, model default `llama-3.3-70b-versatile`.

- **AI Prompt Templates** (`aiPromptTemplates`): reusable prompts with `**variables**`;
  admin CRUD under AI Templates.
- **AI Document Generator** (`OpenAIController@stream`): streams a completion
  (SSE — server-sent events) using the chosen model, language, creativity, maximum
  length, and tone; the finished result is saved into `openaiDocuments` and listed on
  the AI Documents page. Can also be exported as an official document
  (`DocumentController@saveAIDocument`).
- **AI Assistant — Document Summarizer** (`AiAssistantController@generateDocumentSummary`
  + `AISummarizerService`): extracts the file text, asks Groq for a structured Executive
  Summary (Overview, Key Points, Warnings/Deadlines, Action Items), parses the markdown,
  and **caches** the result in `documentSummaries`.
- **AI Assistant — RAG Q&A** (`AiAssistantController@streamDocumentQa`): streams an
  answer grounded in either (a) a single document's extracted text, or (b) the top
  TNTSearch results across all indexed documents ("Ask your documents"), with chat history.
- API key configured via `GROQ_API_KEY` (falls back to `OPENAI_API_KEY`) in `.env`,
  or entered in Settings → OpenAI key.

### 5.13 Users, Roles, Categories, Clients, Statuses
- Users CRUD + password reset + profile update + per-user claims.
- Roles CRUD + role claims; assign users to roles (`RoleUsersController`).
- `categories` with subcategories, `clients` (companies), `documentStatus` (custom
  statuses with color codes) — all used to organize and filter documents.
- `pages`/`actions` are the permission "modules" metadata; `pageHelper` holds per-page
  helper texts (admin-editable guidance).

### 5.14 Settings & Misc
- **Company Profile**: logo, name, license key/purchase code, storage choice
  (local vs S3), OpenAI key. License activation endpoint.
- **Languages**: language JSON files (`lang/*.json`) downloaded via
  `GET /api/i18n/{fileName}`; default language stored on company profile. UI text comes
  from these files via `@ngx-translate`.
- **Login Audit**: table of all login attempts (success/fail, IP, geolocation),
  admin-viewable.
- **Dashboard**: totals, documents per category chart, contract deadline chart,
  monthly reminder calendar — fed by `DashboardRepository`/`DashboardController`.

---

## 6. Frontend in Detail (Angular)

Root: `resources/frontend/angular/src`

### 6.1 App bootstrap
`main.ts` → `platformBrowserDynamic().bootstrapModule(AppModule)`.
`core.module.ts` registers an `APP_INITIALIZER` (`initialize-app-factory.ts`) that runs
`LicenseInitializerService.initialize()` before the UI renders (license validation).

### 6.2 Routing
`src/app/app-routing.module.ts`:
- Public: `login`, `forgot-password`, `reset-password`, `activate-license`,
  `remove-license-key`, `preview/:code` (public document link), `file-requests/preview/:code`,
  `error-msg`.
- Everything else nests under `LayoutComponent` (header + sidebar) and is **lazy-loaded**
  per feature module, guarded by `AuthGuard` and optionally claim-protected via
  `data: { claimType: '...' }`.
- Default route `''` → Document Library.

### 6.3 Auth & token handling
- `core/security/security.service.ts` — login, logout, refresh (with an auto-refresh
  timer set to `environment.tokenExpiredTimeInMin` = 50 min), parsing the JWT payload to
  recover the `claims` array, and `hasClaim()` checks.
- Token stored in `localStorage` (`bearerToken`, `authObj`) via
  `LicenseValidatorService` from `@mlglobtech/license-validator-docphp`.
- `core/interceptor/http-interceptor.module.ts` — an `HttpRequestInterceptor` that:
  - prefixes every request URL with `api/` and the configured `environment.apiUrl`;
  - attaches `Authorization: Bearer <token>`;
  - globally handles **401** (logout → redirect to login), 403, 409, and validation errors.

### 6.4 State management
NgRx (Store + Effects + Entity + **NgRx Data**). `store/entity-metadata.ts` defines
entities (Page, Action, PageAction, Category) so simple CRUD screens don't need custom
reducers.

### 6.5 Services
One Angular service per feature (e.g. `document/document.service.ts`,
`workflows/...`, `file-request/...`), all using `HttpClient` against relative paths
(`documents`, `auth/login`, `dashboard/reminders/{m}/{y}`, ...). API URLs are composed as
`${apiUrl}api/${path}`.

### 6.6 Feature modules (mirror the backend)
- `document-library/`, `document/` (detail, permissions, versions, deep-search,
  send-email, comments), `archived-document/`, `bulk-document-upload/`,
  `document-audit-trail/`, `document-status/`
- `dashboard/` (ngx-charts + reminder calendar)
- `user/`, `role/`, `login-audit/`, `category/`, `client/`
- `reminder/`, `notification/`
- `workflows/` (settings, my workflows, all workflows, logs, visual graph)
- `file-request/`
- `open-ai/` (templates + AI document generator with SSE streaming)
- `email-smtp-setting/`, `company-profile/`, `allow-file-extension/`, `languages/`,
  `page-helper/`, `page/`
- `layout/` (main shell), `shared/` (viewers, pipes, loading indicator),
  `core/` (security, interceptor, error handler, common dialogs)

### 6.7 Design
The project uses a custom "Theme 2026 (Modern Enterprise Glass & Indigo)" design system:
indigo gradients (#6366f1 → #4f46e5), glassmorphism cards, 10–20px radius, consistent
buttons/badges (documented in `HANDOVER_PROMPT.md` and `CHANGELOG.md`).

### 6.8 Build & deployment (how it connects to Laravel)
- `angular.json` builds to `public/assets/angular` (baseHref `/assets/angular/browser/`,
  hashed chunks, production builder).
- After `ng build`, `resources/views/angular.blade.php` is generated from the compiled
  `index.html` (the package.json `build` script copies it). Laravel's catch-all route then
  serves this SPA shell.
- Dev mode: the Angular CLI dev server proxies to `http://localhost:8000` (the Laravel
  server) per `environment.development.ts`.

---

## 7. End-to-End Example — "Login + Manage a Document"

1. User opens the site → Laravel catch-all serves `angular.blade.php` → Angular boots,
   license initializer runs, `AuthGuard` sees no token → redirect to `/login`.
2. Login form posts `POST /api/auth/login` → `AuthController` validates, writes a
   `LoginAudit`, collects claims from `userRoles → roles → roleClaims` + `userClaims`,
   returns a JWT with claims embedded. Angular stores token in localStorage.
3. User clicks "Documents" → interceptor calls `GET /api/documents` with the bearer
   token → `DocumentController@getDocuments` → `DocumentRepository` applies pagination,
   filters, and claim-based visibility → table renders.
4. User uploads a file → `POST /api/document` → controller stores the file, creates the
   document + metadata + first version, may index text → appears in the list.
5. User shares it → `POST /api/documentUserPermission` → grants another user access.
6. Later the document is moved through a workflow: `POST /api/documentWorkflow` then
   `POST /api/documentWorkflow/performNextTransition` → `workflowLogs` records each step.

---

## 8. Installation & Running

### One-time setup
- PHP 8.2+, Composer. DB config in `.env`.
- `composer install`, `php artisan key:generate`, run migrations & seeders
  (`php artisan migrate --seed`), build the frontend
  (`cd resources/frontend/angular && npm install && npx ng build --configuration=production`)
  then copy the built index into `resources/views/angular.blade.php`.
- Alternatively use the built-in **web installer**: visit `/install`, which checks
  server requirements & permissions, writes `.env` (DB credentials), runs the database
  migration, creates the admin user, and finalizes.
- Updates go through the `/update` screen (`UpdateController`).

### Background jobs
The Laravel scheduler must run for reminders/emails:
`php artisan schedule:work` (or a cron calling `php artisan schedule:run`).

### Frontend development
- Run Laravel: `php artisan serve` (dev URL `http://localhost:8000`).
- Run Angular dev server from `resources/frontend/angular` pointing at the API.

---

## 9. Key Files Quick Reference

| Purpose | File |
|---------|------|
| All API routes | `routes/api.php` |
| SPA catch-all route | `routes/web.php`, `app/Http/Controllers/AngularController.php` |
| Login/JWT/claims | `app/Http/Controllers/AuthController.php` |
| Permission middleware | `app/Http/Middleware/HasToken.php` |
| Document endpoints | `app/Http/Controllers/DocumentController.php` |
| Document queries | `app/Repositories/Implementation/DocumentRepository.php` |
| Full-text index | `app/Services/DocumentIndexer.php`, `app/Services/FileContentExtractor.php` |
| Workflow engine | `app/Http/Controllers/DocumentWorkflowController.php` + Workflow repos/models |
| AI generator (SSE) | `app/Http/Controllers/OpenAIController.php`, `app/Services/OpenAIStreamService.php` |
| AI summarizer / RAG | `app/Http/Controllers/AiAssistantController.php`, `app/Services/AISummarizerService.php` |
| Scheduler | `app/Console/Kernel.php`, `app/Console/Commands/*` |
| Schema | `database/migrations/*` |
| Default roles/users/permissions | `database/seeders/*` |
| Angular root | `resources/frontend/angular/src/main.ts`, `app/app-routing.module.ts` |
| Angular auth & HTTP | `core/security/*`, `core/interceptor/*` |
| Angular feature modules | `resources/frontend/angular/src/app/<feature>/` |
| Project history / design notes | `CHANGELOG.md`, `HANDOVER_PROMPT.md` |
