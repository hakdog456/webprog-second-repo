# Jurassic Bark — Audit (Phase 1)

Static audit of the repo. No code was changed. Line references are approximate to the current `main` files.

**Repo shape:** 90+ files — 25 PHP scripts (API endpoints + `login.php`/`ourAnimals.php`/`petDetails.php` page renderers), 15 HTML pages, vanilla JS per page, one CSS file per page, `adoptiondb.sql` (MariaDB-style dump: 4 tables — `users`, `pets`, `transactions`, `likedpet`), ~140 images.

**Architecture in one paragraph:** Login (`login.php`) is the only PHP that uses sessions. Everything after login is static HTML + JS that fetches JSON from unauthenticated PHP endpoints, passing identity via `localStorage` (`username`, `userId`, `petID`, `transactionID`, `jurassicBark_user`). Payments and admin actions are just `update-*.php` POST calls with no auth. `privilege` is stored in the DB and session but never checked anywhere.

---

## CRITICAL

### C1. No server-side authorization on any admin or user endpoint
- `add-pet.php`, `delete-pet.php`, `update-pet.php`, `update-payment.php`, `update-transaction-status.php`, `update-evaluation.php`, `update-meet-and-greet.php`, `get-all-users.php`, `get-all-transactions.php`, `get-transaction-by-id.php`, `get-all-pets-admin.php`, `manage-liked-pet.php`, `get-user-pets.php` — none call `session_start()` or check `$_SESSION['privilege']`. Only `login.php` and `submit-application.php` even start a session.
- Anyone on the internet can, with curl: add/delete/edit any pet, mark any transaction `Paid`/`Adopted-Final`, list **every user's email**, and read any application's full `evaluation` JSON (names, phone, address, employment, signature) by ID.
- The only "auth" is client-side (`check-if-admin.js`, `adminNavRedirect.js`) — see C2.
- **Fix:** add `session_start()` + a shared `require_once 'auth.php'` guard on every endpoint; admin endpoints check `$_SESSION['privilege'] === 'admin'`; user-data endpoints compare the requested `userId` against `$_SESSION['user_id']`.

### C2. Admin gate sets `username = 'admin'` for every visitor; "admin" is checked by username, not privilege
- `check-if-admin.js:3` — `localStorage.setItem('username', 'admin');` runs **unconditionally** on every admin page load. So every visitor passes the gate, and this also overwrites the real logged-in user's `username` used by `submit-application.js`, `user-stage-router.js`, and the like/unlike flow (attributes actions to the wrong user or to "admin").
- `check-if-admin.js:1-16` — the whole gate is "hide the page with CSS, show it if `localStorage.username === 'admin'`". Trivially bypassed in DevTools, and the server endpoints behind it don't check anything anyway (C1).
- `adminNavRedirect.js:12-19` — redirects nav for `username === 'admin'`; the DB's real admins (`privilege='admin'`: users 27, 28) get *no* admin UI, while seed user `carl` (privilege `user`) has username `admin` and *does*. The `privilege` column (`adoptiondb.sql`, users table; `login.php:36`) is dead weight.
- **Fix:** delete `check-if-admin.js`'s `setItem` line and the localStorage gate entirely; gate admin pages server-side (PHP session check rendering the page or redirecting) and drive UI off `privilege`, never username.

### C3. Identity is client-controlled on state-changing endpoints
- `submit-application.php:27-28,46` — `userId` comes from `$_SESSION['user_id']` first but **falls back to the client's JSON body**, then to hardcoded placeholder **27** (which is real user "dustin/hakdog" in the seed data). A logged-out attacker can attribute applications to any user; a real user with a stale localStorage gets their application filed under someone else.
- `manage-liked-pet.php` — like/unlike taken from GET `userId`/`username` params; anyone can tamper with anyone's likes.
- `get-user-pets.php`, `get-transaction-by-pet-user.php` — accept client-supplied `userId`/`username` (IDOR / info disclosure).
- **Fix:** server endpoints must derive identity exclusively from `$_SESSION`; reject requests without a session (or return 401).

### C4. Payment is simulated and client-controlled
- `payment-page.js:15-27` — transaction loaded by `transactionId` from the URL (any ID); `payment-page.js:53` — the amount paid is read from the page's DOM text; `payment-page.js:57-64` — sends `{transactionId, total}` to `update-payment.php`, which marks the transaction **`Paid`**.
- `update-payment.php:~100` — server does `floatval(preg_replace('/[^0-9.]/','',$total))` on the client string. Pay ₱0 (or ₱1) for any pet; no gateway, no server-side price lookup, no signature.
- There is no real payment provider anywhere — that's fine for a course project, but then the amount must be computed server-side.
- **Fix (sandbox-only):** server fetches the pet price from the DB by `transactionId`, ignores client `total` (or validates it matches), and labels the flow "test mode" in the UI. Real gateways are out of scope.

### C5. Arbitrary file deletion via `update-pet.php`
- `update-pet.php:~40` — `$imageDirectory = $_POST['currentImagePath']`, then `unlink($imageDirectory)` when a new image is uploaded. The path is client-supplied → delete any file the PHP process can write (e.g., any uploaded image, `adoptiondb.sql`).
- **Fix:** never unlink a client-provided path; look up the existing `imageDirectory` from the DB row by `petId` instead, and only unlink inside the upload directory.

### C6. `database.php` is dead code with wrong DB name and an alert
- `database.php:5` — `$db_name = "adoptionDB"` (dump/other files use `adoptiondb`; MySQL on Linux is case-sensitive for database names → this file can never connect on Linux hosting).
- `database.php:16` — on success it prints `<script>alert('connected')</script>` into whatever includes it.
- **Nothing includes it** — every endpoint hardcodes its own credentials (`mysqli('127.0.0.1','root','',...)` in 15+ files, PDO DSN in `petDetails.php:12-18`, `get-pet.php`, `get-all-pets-admin.php`, `add-pet.php`, `update-pet.php`, `delete-pet.php`; `localhost` in `database.php`/`signup.php`). A credential change means editing ~20 files.
- **Fix:** delete `database.php` (or make it the single real connection: one `db.php` returning a PDO, `require_once`d everywhere); see M6 for config file.

---

## HIGH

### H1. Stored XSS in pet listings
- `ourAnimals.js:56-73` — pet cards are built with template-literal `innerHTML` using `pet.name`, `pet.breed`, `gender`, `pet.imageDirectory` unescaped. A pet named `<img src=x onerror=...>` (insertable by anyone via C1) runs JS for every visitor. `pet.name` is echoed into admin pages too.
- `petDetails.php` is fine (uses `htmlspecialchars` throughout).
- **Fix:** build cards with `document.createElement` + `textContent`, or escape via `textContent` before insert. Server-side, validate/sanitize pet fields in `add-pet.php`/`update-pet.php`.

### H2. DB admin tool shipped and exposed
- `adminer.php` + the plan to bundle `static/download/5.4.1/adminer-5.4.1.php` — Adminer gives a full DB login screen to the world. On shared hosting with weak DB passwords this is effectively "root shell for anyone who knows the URL". (The bundled copy is currently **missing** — the redirect 404s — see L2.)
- **Fix:** delete `adminer.php` before any deployment; manage the DB via the host's phpMyAdmin.

### H3. Seed/sample data ships real-looking accounts and personal info
- `adoptiondb.sql` — 6 users incl. two `privilege='admin'` accounts and one user literally named `admin` (privilege `user` — see C2), all with bcrypt hashes; transactions contain application `evaluation` JSON (names, phones, addresses).
- **Fix:** for the deliverable dump, ship 1 admin + 1 demo user with a documented password, and fake applicant data. Also note: `submit-application.php:89-99` and `ensure-transaction-by-status.php:9-30` auto-insert "Placeholder User" rows into the live `users` table — production data pollution.

### H4. Session handling gaps
- `login.php` — no `session_regenerate_id(true)` after successful login (session fixation); `$_SESSION` stays valid forever (no timeout, no `session_destroy` anywhere — there is **no `logout.php`**; "logout" in `user-profile.html:878` only clears localStorage, leaving the PHP session live).
- Server-side identity exists (`$_SESSION['user_id']`) but is only honored in `submit-application.php` — and even there it can be overridden (C3).
- **Fix:** `session_regenerate_id(true)` on login; add `logout.php` calling `session_destroy()`; call it from the profile page.

### H5. File upload: extension check only, no auth, no size cap
- `add-pet.php:29-46`, `update-pet.php:~30-45` — allowlist `jpg/jpeg/png/webp/gif` by filename extension only; no `getimagesize()`/finfo MIME check, no file-size limit, no auth (C1). Files land in the webroot under `images/homeImages/petPics/`.
- Risk: unauthenticated users can park arbitrary content (e.g., a polyglot GIF/HTML) on your domain. Not directly RCE (no `.php` extension possible), but combined with C1 it's a defacement/spam vector.
- **Fix:** add finfo MIME validation + `getimagesize()` + `$_FILES['image']['size']` cap (e.g., 3 MB); gate the endpoint (C1).

### H6. Signup: no server-side validation or CSRF protection
- `signup.php:15-18` — raw `$_POST` straight into the DB (SQL is parameterized — good); but no empty/length checks, no email format check, no username charset check, no CSRF token, and DB errors are echoed raw (`$conn->error`, `signup.php:52`; connection errors `die()` with details at `signup.php:11`).
- `sign-up.php` (the form) has only HTML `required` attributes; no client validation of password strength/match beyond the two password fields.
- **Fix:** server-side validation (lengths, `filter_var($email, FILTER_VALIDATE_EMAIL)`, username regex), generic error messages, and consider a CSRF token on the POST forms.

---

## MEDIUM

### M1. Broken / dead links and stale duplicates
- `adminer.php:4` → `static/download/5.4.1/adminer-5.4.1.php` **does not exist** (404).
- No `logout.php` exists though the UI implies logout (see H4).
- Stale duplicate pages: `index.html` vs `index.php`, `ourAnimals.html` vs `ourAnimals.php`, `petDetails.html` vs `petDetails.php` — the `.html` copies are older, static versions that no longer receive PHP data. Nav links mix both (`index.php:43-47` uses `.php` nav but `index.php:287-291` footer links `index.html`/`ourAnimals.html`; `ourAnimals.php:54-56` nav points to `index.html`/`ourAnimals.html`). Whoever lands on the `.html` copy gets a dead/pet-less page. `ourAnimals.js:75` routes "Know More" to `petDetails.html` (the static version), while `petDetails.php` expects `?id=`.
- **Fix:** pick one URL per page (the `.php` ones), update all hrefs, delete the `.html` duplicates (listed here first per your rules — confirm before deletion).

### M2. Windows-only path and case bugs
- `ourAnimals.php:103` — `src="images\ourAnimalsImages\search.svg"` — backslash paths work on XAMPP/Windows but break on Linux hosting (browsers treat `\` as part of the filename). Only occurrence found; grep for others during Phase 2.
- `index.php`/`index.html` reference `images/3d Logo.png` and `images/homeImages/Jurassic Bark.webp` (spaces in filenames — legal but fragile URL-encoding on some hosts).
- **Fix:** replace `\` with `/`; consider renaming spacey assets in Phase 3.

### M3. Client-trusted workflow state
- `user-stage-router.js`, `admin-stage-router.js` — flow routing is driven by `localStorage` (`petID`, `transactionID`, `username`) plus unauthenticated fetches. Any user can edit localStorage and land on any stage (e.g., jump straight to `payment-page.html?transactionId=7` for someone else's application — see C1/C4).
- `submit-application.js:121` — `userId` sent from query string/localStorage (C3). `submit-application.js:124` — `meetGreetDateTime` is set to "now" just to satisfy the NOT NULL column — fake data in every row.
- **Fix:** server-side stage enforcement: endpoints should only advance a transaction to the next legal status for the session owner; make `meetGreetDateTime` nullable in the schema.

### M4. Payment-page data hygiene / error handling
- `update-payment.php` tail, `update-evaluation.php`, `update-meet-and-greet.php` — on `affected_rows === 0` they return 404 "Transaction not found or no changes made" (a no-op update isn't an error); several files return raw `$e->getMessage()` to the client on PDO exceptions (`get-pet.php:32`, `add-pet.php:56`, `delete-pet.php:46`, `update-pet.php:52`, `get-all-pets-admin.php:22`) — leaks table/SQL details.
- **Fix:** catch exceptions, log server-side, return a generic JSON error + correct HTTP code.

### M5. Scheduling has no validation
- `update-meet-and-greet.php:30-44` — accepts any `meetGreetDateTime`/`location` strings; no date sanity (past dates), no duplicate-slot check (two transactions can book the same pet/slot), no timezone handling (server time on shared hosting ≠ PH time). `submit-application.php:62-67` silently replaces unparseable dates with "now".
- **Fix:** validate with `DateTime::createFromFormat`, reject past dates, add a uniqueness check per pet+timeslot (even a soft warning), and store in UTC or set the PHP timezone explicitly.

### M6. Credentials hard-coded in ~20 files (deployment blocker)
- Every endpoint re-declares `mysqli('127.0.0.1','root','', 'adoptiondb', 3306)` or the PDO DSN. On InfinityFree the host is *not* localhost and the user/password are assigned — you'd edit ~20 files, and the secrets are committed.
- **Fix:** one `config.php` (gitignored) defining DB constants + a `config.example.php`; every endpoint does `require_once 'config.php'; require_once 'db.php';`. (Deferred to Phase 2 per your instruction.)

### M7. Dead code and dev artifacts committed
- `test.html` (a stray "Meet and Greet - Bark Twain" mock page), `test_sqlite.php` (prints the full DB schema to anyone), `adminer.php` (H2), `database.php` (C6), `.DS_Store`, commented-out blocks in `login.php:40` and `index.php:109-128`, duplicate `signup.php`/`sign-up.php` naming confusion (the *form* is `sign-up.php`, the *API* is `signup.php` — one character apart).
- **Fix:** delete/retire after listing (needs your sign-off); rename the API to `api-register.php` or similar to kill the ambiguity.

### M8. Contact form does nothing
- `index.php:219-238` / `index.html` — "Send Message" has no name attributes on inputs, no JS handler, no backend. Same for the social icons pointing at `facebook.com`/`instagram.com`/`tiktok.com` homepages rather than (fictional) pages.
- **Fix:** either wire it to a `mailto:`/backend stub or mark it clearly as non-functional; point icons at `#` with a "demo" note.

---

## LOW

### L1. PHP 8 compatibility
Good news: I found **no PHP 8 fatal incompatibilities**. All SQL is prepared (`login.php:19-36`, all `get-*`/`update-*`), passwords use `password_hash`/`password_verify`, no deprecated constructs (`each()`, `create_function`, curly-brace offsets) anywhere. Minor notes:
- `mysqli_report(MYSQLI_REPORT_OFF)` in `submit-application.php:3` disables error reporting globally for that request (hides failures during dev).
- Several files rely on `get_result()` (mysqlnd) — fine on XAMPP and standard shared hosting.
- No `declare(strict_types=1)`; loose comparisons like `$pet['age'] > 1` on DB strings (`petDetails.php:60`) work but are sloppy.

### L2. Schema notes
- Dump is **MariaDB-flavored** (`DEFAULT current_timestamp()`, `CHECK (json_valid(...))`, `int(11)` display widths). Imports fine on InfinityFree's MariaDB; on strict MySQL 8 the CHECKs are OK (8.0.16+) but verify after import. No `CREATE DATABASE`/`USE` line — phpMyAdmin import requires selecting/creating `adoptiondb` first (document this in the README).
- `transactions.meetGreetDateTime` is `NOT NULL` — the direct cause of the "now" hack (M3).
- FKs are good: `transactions.petId/userId` and `likedpet` both `ON DELETE CASCADE` — but note **deleting a pet silently destroys all its transactions** (`delete-pet.php` relies on this). Consider `ON DELETE RESTRICT` for `transactions.petId` or soft-delete pets instead.
- `users.email` is `varchar(50)` — short for real emails; `evaluation` as a JSON blob in a `longtext` means no SQL-level querying of application fields (fine for a course project).

### L3. Misc quality issues
- `ourAnimals.php:38` — `data-pets='<?php echo ... $pets ... ?>'` but `$pets` is only defined in the `?json` branch (which `exit`s) — always renders empty; harmless dead code since `ourAnimals.js` fetches `?json=1` anyway.
- `petDetails.php:161-162` — invalid HTML: `<p class="details">` immediately containing another `<p>` (browsers will close it, splitting your layout).
- Typo in titles: "Jurrasic Bark" (`ourAnimals.php:29`, `petDetails.php:67`).
- `petDetails.js` fetches **all** pets (`get-all-pets.php`) then filters client-side to show one; `get-pet.php` exists and is unused for this.
- `login.php` redirects via JS (`window.location`) instead of `header('Location: ...')` (`login.php:40` — commented out); the footer years and "SEC Registration No. CN2025-XXXXXX" are placeholders (fine, but note it).
- Console noise: `petDetails.js`/`ourAnimals.js`/`user-stage-router.js` log extensively (some with emoji) — strip for production.
- No `.gitignore` (`.DS_Store` got committed).

---

## Modernization ideas (one line + effort, for Phase 3 picking)

1. Single shared header/footer include for nav+footer (currently copy-pasted in every page) — **M**
2. Mobile-first pass on the pet grid; cards already reflow but the fixed-width `.form-group` grid in sign-up breaks under 480px — **M**
3. Search/filter/sort on Our Animals (species, breed, age, status) — currently free-text only (`ourAnimals.js:42-55`) — **M**
4. Adoption status tracker page for applicants (server-driven, replacing localStorage routing) — **M**
5. Admin dashboard: replace table dumps in `data-overview.html` with paginated lists + search — **L**
6. Accessibility: alt text is empty on most `<img>` (`alt=""` on content images in `index.php`), no `<label>` on several inputs, no skip-link, heart buttons are bare `<img>` with no keyboard focus — **M**
7. Performance: `loading="lazy"` + width/height on the many large `.webp` images; fonts imported twice in `index.php:15-16` — **S**
8. Kill per-page duplicate CSS drift: shared `globalFooterNav.css` exists — extract nav/footer styles into it fully — **M**
9. Replace `alert()`-based UX (every flow uses `alert`) with inline messages/toasts — **S**
10. Email confirmation stub on application submit (log-only on free hosting, no SMTP creds) — **M**
11. Rate-limit or captcha the signup/application endpoints (shared hosting gets spammed) — **M**

---

## Suggested fix order for Phase 2 (one commit per group)

1. **Auth core:** `config.php`/`db.php`, session guard helper, apply to all endpoints (C1, C3, C5, C6, M6)
2. **Admin gate:** server-side privilege checks; remove `check-if-admin.js` setItem/gate (C2, H4 + `logout.php`)
3. **Payment integrity:** server-side price, test-mode label (C4, M4)
4. **XSS + uploads:** escape pet rendering, MIME/size validation (H1, H5, H6)
5. **Links/paths/backslash fixes + schema tweak** (`meetGreetDateTime` nullable) (M1, M2, M5, L2)
6. **Cleanup:** remove dead files (list confirmed with you first) (M7, L3)

## Not audited / couldn't verify statically
- Actual runtime behavior (no server/DB run during Phase 1) — `php -l` and a live walkthrough are Phase 4.
- `static/` assets beyond the missing Adminer file; the large HTML admin pages (`admin-review.html`, `data-overview.html`, `user-profile.html`) were skimmed for identity handling only, not line-by-line.
- Whether InfinityFree allows `CHECK` constraints on import (verify in Phase 4 with a test import).
