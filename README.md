# AI Builds My Website — Laravel MVP starter

An application-code overlay for a **fresh Laravel 13** installation. This is not a complete Composer/vendor distribution. It has a responsive Blade UI, account creation/sign-in, MySQL projects, source intake, Gemini research, owner fact review, constrained AI section generation, editing, regeneration, publishing/unpublishing and private uploads. No API key is included.

## Windows / PowerShell installation

1. Install PHP >=8.3 with pdo_mysql, Laravel-required PHP extensions, Composer and Docker Desktop. Confirm `php -v`, `composer -V`, `docker compose version`. Laravel installation: https://laravel.com/docs/13.x/installation.
2. Run `composer create-project laravel/laravel AI-Builds-My-Website "^13.0"` in your projects folder. Extract this archive elsewhere, then copy the **contents** of `ai-website-starter` into the fresh project root (merge folders and replace the default routes/web.php, README and compose.yaml). Do not replace an existing application with this overlay.
3. In the new project's `.env`, update the following values (choose strong, unique local database passwords; never commit them):

```dotenv
APP_NAME="AI Builds My Website"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3308
DB_DATABASE=ai_website_builder
DB_USERNAME=website_user
DB_PASSWORD=replace_with_unique_local_password
MYSQL_ROOT_PASSWORD=replace_with_different_root_password
GEMINI_API_KEY=
GEMINI_MODEL=
```

Get an API key at https://aistudio.google.com/apikey and choose a currently available generateContent-capable model supporting search, URL context, image/PDF input and JSON output. Model availability/quotas depend on your account. See https://ai.google.dev/gemini-api/docs/models and https://ai.google.dev/gemini-api/docs/pricing. Set the key and exact model ID in `.env` (without `models/` prefix). Some models or tools require billing. You can create a project and confirm facts without an AI key, but generation requires it. Only send files you have permission to share with the configured provider.

4. Run these commands in the Laravel root:

```powershell
docker compose up -d
docker compose ps
php artisan key:generate
php artisan config:clear
php artisan migrate
php artisan serve --host=127.0.0.1 --port=8000
```

Wait until MySQL is healthy before migrating. Open http://127.0.0.1:8000. If port 3308 is already in use, change the host port in compose.yaml and DB_PORT together. Blade CSS is inline; no Node build is needed for this starter. PHP upload limits should allow up to 4 MB per file and 20 MB total POST. For slow research, use a suitable PHP execution timeout; the starter runs research synchronously.

## Workflow

Create an account → create a project with any source mix → consent to AI research → review search notes, URL results, file extraction and provider evidence → resolve business identity and conflicting facts manually → confirm facts → generate draft → edit/regenerate section → publish approved snapshot → open site link. Optional photos are published only when selected; PDFs are never publicly served. Editing a draft does not change the published version until republished.

The generator deliberately constrains AI output to predefined section headings, while business values are rendered verbatim from owner-approved facts. It does not yet generate unrestricted marketing copy. Regeneration can change headings and restore original approved facts for the selected section; it does not modify other sections. User-written edits require explicit confirmation. Source research is advisory; AI citations and excerpts may themselves be incorrect. Research cannot guarantee coverage of Facebook/Instagram/Google Maps or login-protected URLs. Review actual provider metadata and source content manually, omit unknown values and never evade scraping restrictions.

## Testing

```powershell
php artisan test --filter=WebsiteWorkflowTest
```

Use a dedicated test database (the standard fresh Laravel phpunit.xml generally uses SQLite in-memory; ensure pdo_sqlite is enabled or configure an isolated MySQL test database). Never run RefreshDatabase tests against valuable data. Tests mock AI responses and cover owner isolation, publication gating, draft/published separation, unpublish and rejecting invented headings. The default Laravel example test expects `/` to return 200; remove it or adjust for the intentional login redirect. PHP syntax lint was run on the application code; Composer dependencies, migrations, Blade compilation, integration tests, real Gemini calls and deployment were not run in the authoring environment.

## Production gaps / next phase

- Add normalized source/claim evidence and conflict tables, explicit listing candidate selection and field-by-field review with links; current JSON research and owner confirmation are a minimal manual verification workflow, not an automated conflict engine.
- Add queued research, per-source status and retries, source editing/removal, concurrent-edit protection, usage quotas, email verification/password reset, upload scanning and file deletion/retention. File binaries are stored on private disk; MySQL stores their metadata, paths, research, facts, draft and published snapshot.
- Add more layouts, safe AI copy composition with fact references, version history, accessibility and browser testing. Set up deployment with a public HTTPS domain, a private database, backups, APP_DEBUG=false and production secret management. The local URL is not internet-accessible. Review AI provider attribution, search-result retention and privacy terms before commercial use.
- Do not commit `.env`, API credentials, production data, vendor or private uploads. Check `git status` before committing. This starter is not production-hardened.
