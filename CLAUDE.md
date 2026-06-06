# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Commands

```bash
# Start all dev services (PHP server, queue worker, pail logs, Vite HMR)
composer run dev

# Build frontend assets for production
npm run build

# Fix code style (run before finalizing any PHP changes)
vendor/bin/pint --dirty

# Run all tests
php artisan test --compact

# Run a specific test file
php artisan test --compact tests/Feature/ExampleTest.php

# Run tests matching a name filter
php artisan test --compact --filter=testName

# Fresh database with seed
php artisan migrate:fresh --seed

# Export static translation strings to JSON
php artisan translatable:export id
php artisan translatable:export en
```

## Architecture

### Stack
- **Laravel 12** / **PHP 8.4** / **Livewire 4** (class-based, NOT Volt)
- **MaryUI** (`robsontenorio/mary`) on top of DaisyUI + TailwindCSS v4
- **Pest v4** for all tests; **Pint** for code style
- **Vite** with `@tailwindcss/vite` plugin — no `tailwind.config.js`

### Structural Patterns

**Actions** (`app/Actions/`): Single-responsibility classes that encapsulate business operations. Livewire components call Actions instead of containing logic themselves. Auth and User subfolders mirror the domain.

**DTOs** (`app/DTOs/`): Plain PHP classes for type-safe data transfer between layers (e.g., `LoginData`, `UserData`).

**Services** (`app/Services/`): `AuthService` handles auth flows; `AutoTranslationService` auto-fills missing locales using Google Translate (no API key required via `stichoza/google-translate-php`); `PasswordValidationRules` / `ProfileValidationRules` are shared rule providers.

**Livewire Components** (`app/Livewire/`): Grouped by domain — `Auth/`, `Admin/`, `Admin/User/`, `Settings/`, `User/`. Always use `php artisan make:livewire` to create new components.

**Form Requests** (`app/Http/Requests/`): Required for all validation. Existing requests cover Category, News, Tag, and User. Check siblings for whether the project uses array or string syntax for rules.

### Routing & Middleware
Routes are in `routes/web.php`. Middleware is registered in `bootstrap/app.php` (Laravel 12 — no `Kernel.php`). Custom middleware aliases: `role` (`RoleMiddleware`) and `guest` (`RedirectIfAuthenticated`). `SetLocale` and `SetTimezone` run globally on all web requests.

Route groups by role:
- `/admin/*` — requires `auth` + `role:super_admin`
- `/user/*` — requires `auth` + `verified` + `role:user`

### User Model
Roles are a string enum: `super_admin`, `user`. The model implements `MustVerifyEmail`. JSON-cast fields: `preferences` (array), `timezone`, `locale`. Profile photos stored via `profile_photo` path field.

### Internationalisation (i18n)
Two-layer translation system:
1. **Static UI strings** — use `__('...')` in Blade/PHP, then run `php artisan translatable:export {locale}` to sync `lang/id.json` and `lang/en.json`.
2. **Dynamic DB content** — use `spatie/laravel-translatable` trait (`HasTranslations`) on models with `json` columns. Use `<x-translatable-input>` in forms for tab-based ID/EN input. `AutoTranslationService::fillMissingTranslations()` auto-translates if only one language is provided.

### Reusable Blade Components
- `<x-modal-confirm>` — standardised delete confirmation modal, used across all delete flows
- `<x-translatable-input label="..." model="...">` — renders ID/EN tabs for translatable fields; the Livewire model must be an array `['id' => '', 'en' => '']`

### MaryUI Convention
Use MaryUI components (`<x-input>`, `<x-select>`, `<x-table>`, `<x-modal>`, `<x-button>`, etc.) for all UI. They integrate directly with Livewire's validation system. Check the MaryUI docs at https://mary-ui.com when composing new UI.

### Testing
All tests are Pest. Feature tests live in `tests/Feature/`, unit tests in `tests/Unit/`, browser tests in `tests/Browser/`. Create tests with `php artisan make:test --pest {Name}` (add `--unit` for unit tests). Use model factories and their states; do not manually set attributes that factories already handle.

### Code Style Rules
- Always use explicit return types and PHP 8 constructor property promotion
- Use curly braces for all control structures
- Prefer PHPDoc over inline comments; only add comments for genuinely non-obvious logic
- Never call `env()` outside config files — use `config('key')` instead
- Use `Model::query()` over `DB::` raw queries
- Always eager-load relationships to avoid N+1 queries
- Use named routes and `route()` helper for all internal links
