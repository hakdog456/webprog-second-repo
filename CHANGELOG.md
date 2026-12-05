# Jurassic Bark — CHANGELOG

All post-midterm changes, grouped by the audit item they fix. Audit
reference: `AUDIT.md` (C = Critical, H = High, M = Medium, L = Low, #N =
modernization idea). See `DEPLOYMENT.md` for hosting setup.

## Restructured — Dec 2026

- Repo reorganized into a standard PHP layout (`public/` web root with
  `admin/` and `assets/`, `includes/`, `config/`, `database/`); files
  moved with `git mv`, all include/require paths now use `__DIR__`.
- Pet-image paths in `imageDirectory` are now root-relative
  (`/assets/images/...`); `database/migrate-image-paths.sql` upgrades
  databases created before the restructure.
- New root `.htaccess` (whole-repo deployments rewrite into `public/`)
  plus `Require all denied` files in `includes/` and `config/`.

## Fixed — Critical

### C1 / C3 — Server-side auth & identity (`4f72b87`)
- New `auth.php` (session guard helpers) included by every endpoint.
  User endpoints require a logged-in session; admin endpoints check
  `privilege === 'admin'` server-side; user-data endpoints derive the
  userId from `$_SESSION`, never from the request body.
- `submit-application.php` no longer accepts a client-supplied `userId`
  or falls back to hardcoded user 27.
- Placeholder user/pet auto-inserts removed from
  `submit-application.php` and `ensure-transaction-by-status.php`.

### C2 — Client-side admin gate (`4f72b87`)
- `check-if-admin.js` no longer sets `username = 'admin'` in
  localStorage; admin status is verified server-side via `check-admin.php`
  and driven by DB `privilege`, not username.

### C4 — Client-controlled payments (`5985e7e`, `b1ea60c`)
- `update-payment.php` computes the amount from the pet's price in the
  DB; the client-sent total is stored only as a reference field.
- `PAYMENT_MODE` gate in `config.php`: the endpoint returns 501 unless
  the deployment explicitly sets `sandbox`, and the payment page shows a
  visible Test-mode notice.

### C5 — Arbitrary file deletion via `update-pet.php` (`4f72b87`)
- The old-image path is read from the DB row, never from the client;
  unlink is confined to the upload directory.

### C6 — Dead `database.php` / hardcoded credentials (`4f72b87`, `f5531e6`)
- One `config.php` (git-ignored) + `db.php` connection layer; all ~20
  hardcoded `mysqli(...)`/PDO credentials removed. `database.php`
  (wrong DB name, alert on include) deleted.

## Fixed — High

### H1 — Stored XSS in pet listings (`fa765b8`)
- `ourAnimals.js` escapes pet name/breed/image values when rendering.

### H2 — Adminer shipped (`4f72b87`)
- `adminer.php` removed from the repo; DB management stays in the host's
  phpMyAdmin.

### H3 — Real-looking seed accounts (`4f72b87`)
- `adoptiondb.sql` now ships demo accounts with documented passwords:
  `admin`/`admin2`/`demo`, all `Adopt123!` (change on deploy), plus fake
  applicant data in transactions.

### H4 — Session handling (`4f72b87`, `fa765b8`)
- `session_regenerate_id(true)` on login (fixation).
- `logout.php` added with real `session_destroy()`; logout buttons on
  user-profile and data-overview call it.

### H5 — Upload hardening (`05697d8`, `017b8c3`)
- MIME validation + image size caps on `add-pet.php` / `update-pet.php`;
  endpoints are auth-gated (C1).

### H6 — Signup validation (`05697d8`, `017b8c3`)
- Server-side checks: required fields, username charset/length, email
  format, password length; generic error messages (no raw SQL errors).

## Fixed — Medium / Low

### M1 — Dead links & stale duplicates (`96235b5`)
- 17 pages renamed `.html` → `.php`; dead duplicates `index.html`,
  `ourAnimals.html`, `petDetails.html` deleted; all nav/footer/JS links
  point at the canonical PHP pages.

### M2 — Windows-only paths (`017b8c3`)
- Backslash image path in `ourAnimals.php` fixed; no localhost URLs or
  root-absolute paths remain (verified in `b1ea60c`).

### M4 — Error handling (`05697d8`, `4f72b87`)
- Raw `$e->getMessage()` / `$conn->error` leaks removed; generic JSON
  errors with correct HTTP codes; duplicate applications return 409,
  unknown pet/user 422 (not 500).

### M5 — Meet & greet validation (`017b8c3`)
- `update-meet-and-greet.php` requires a strict `Y-m-d H:i:s` date,
  rejects garbage (422); `meetGreetDateTime` made nullable in the schema
  so the "insert now to satisfy NOT NULL" hack is gone.

### M6 — Credentials (`4f72b87`, `b1ea60c`)
- Single `config.php`/`db.php`; `config.example.php` documents the shape;
  `DEPLOYMENT.md` covers InfinityFree-style setup.

### M7 — Dead files (`f5531e6`)
- `test.html`, `test_sqlite.php` (leaked full schema), `database.php`,
  `.DS_Store` removed; `.gitignore` in place.

### L2/L3 — Schema & HTML quality (`017b8c3`)
- `users.email` widened to varchar(100); nested `<p>` in `petDetails.php`
  fixed; "Jurrasic" typo fixed in titles.

## Modernization (Phase 3)

| # | Item | Commit |
|---|------|--------|
| 1+8 | Shared nav/footer partials; every page PHP; nav/footer CSS consolidated into `globalFooterNav.css` | `96235b5` |
| 2 | Mobile-first: sign-up labels stack above inputs under 480px | `2c10a7b` |
| 3 | Search + filter (species/age/status) + sort on Our Animals; adopted pets visible with Adopted tag | `ef29b17` |
| 4 | `my-applications.php` adoption status tracker (server-driven, no localStorage routing) | `c233428` |
| 5 | Admin data-overview: search + 10-per-page pagination across transactions/users/pets | `6e73c0b` |
| 6 | Accessibility: skip link, alt text, aria-labels, keyboard-accessible heart buttons | `e93db88` |
| 7 | Perf: 7.4MB background → 268KB webp, lazy loading + intrinsic dims, font dedupe | `3a9f25e` |
| 9 | All 57 `alert()` calls → non-blocking toasts + `jbFlash` relay | `77d8ee6` |
| 10 | Email confirmation stub on application submit (log-only; `email-confirmation.php`, real SMTP slot marked) | `00967d1` |
| 11 | Rate limiting: signup 5/IP/hour, applications 10/IP/hour via `rate_limits` table | `13fef61` |

## Found during live end-to-end testing (`6c37e8d`)

- `partials/nav.php` required `auth.php` itself — pages that never
  loaded it (static pages) fataled on the new My Applications link.
- Duplicate application / unknown pet responses overrode their specific
  409/422 status with a blanket 500.
- Login didn't store the user's email in the session, so confirmation
  emails went to a fallback address.
