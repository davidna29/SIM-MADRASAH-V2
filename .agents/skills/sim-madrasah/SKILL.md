---
name: sim-madrasah
description: "Use for any work in the SIM Madrasah project (Laravel/Blade/Tailwind, production misnupalangkaraya.sch.id, MIS NU data, public site, API Hermes). Activates when continuing a session, planning a feature, deploying, importing MIS NU data, editing public pages, or touching API v1. Do not skip the handoff/rules step."
---

# SIM Madrasah — Project Workflow

## First 5 minutes (mandatory)

1. Read `docs/SESSION-START.md`.
2. Read `.ai/rules/index.md`, then every rule matching the paths you will touch.
3. Read `docs/AI-HANDOFF.md` (status, conventions, traps).
4. Run `git status` and `git log --oneline -5` before changing anything.
5. Identify whether the task touches **production**; if yes, read `docs/DEPLOY-PRODUCTION-2026-11-23.md`.

Do not read the whole repository blindly. Read the module's controller, model, views, routes, tests, and adjacent code.

## Stack & architecture

- Laravel 13, PHP 8.4, Blade, Tailwind CSS v4, Alpine.js, MySQL/MariaDB.
- RBAC: `users.role` + `user_roles`, `RoleMiddleware` supports `role:a|b`.
- Validation: Form Requests; authorization: Policies; writes: idempotent where relevant.
- Shared UI: `resources/views/components/ui/*`; public layout `x-layouts.publik`; panel `x-layouts.page`.
- Public content must respect publication/approval flags.
- API v1: Sanctum, scopes, `Idempotency-Key`, audit via `activity('api')`.

## Commands

```bash
composer serve
php artisan test --compact
php artisan test --compact tests/Feature/FooTest.php
vendor/bin/pint --dirty --format agent
npm run build
```

Definition of done: targeted tests pass, full suite passes, Pint clean, build updated when Tailwind classes changed, docs updated if status/conventions changed.

## MIS NU data

- Source: `DATABASE SISWA EMIS MIS NU (2026-2027).xlsx`, PROFIL/KM docx, teacher/slider photo folders.
- Importers: `misnu:import-siswa`, `misnu:import-galeri`, `misnu:import-prestasi`, `misnu:import-prestasi-arsip`, `misnu:import-foto-guru`, `misnu:import-slider`, `misnu:import-hero`.
- Rules: NIS lokal 6 digit in `students.nis`; EMIS NIS in `documents`; NIK synthetic flagged; do not overwrite employee NIK.
- Counts and mapping: `docs/MISNU-ONBOARDING.md`.

## Production

- Read runbook before touching.
- Always backup DB + storage; never `migrate:fresh`.
- Deploy: commit/push (explicit approval) → server reset → migrate → optimize → verify.
- Camera/server path and backup locations are in the runbook; do not copy secrets.
- After deploy check `git status` on server, public pages 200, and logs.

## API Hermes

- Contract: `docs/API-V1.md`.
- `cms:write` handles CMS writes; `cms:publish` is restricted.
- POST writes require `Idempotency-Key`; audit actions use `api_*`.
- Existing endpoints: news, agenda, gallery items, home video, achievement archive (`/cms/prestasi`, `/cms/prestasi/bulk`).

## Pitfalls

- Route model binding parameter names must match.
- Fixed routes before wildcards.
- Do not put multi-role routes inside `role:super_admin`.
- Blade: space between directives; no `{{ }}` inside component attributes.
- Tailwind is static: rebuild and commit `public/build` after class changes.
- MySQL enforces FK/unique; no SQLite assumptions.
- Public legal PDFs are private and login-gated.
- Hero/video media use approved/public records only.

## When unsure

Prefer the existing pattern; read sibling files/tests. Ask before destructive operations, dependency changes, or production mutation.
