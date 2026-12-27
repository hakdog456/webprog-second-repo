# Jurassic Bark — Pet Adoption Site

<p align="center">
  <a href="https://jurassicbark.alwaysdata.net"><img src="https://img.shields.io/website?url=https%3A%2F%2Fjurassicbark.alwaysdata.net&style=flat-square" alt="Live site"></a>
  <img src="https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.1+">
  <img src="https://img.shields.io/badge/MySQL%20%2F%20MariaDB-11.8-003545?style=flat-square&logo=mysql&logoColor=white" alt="MySQL / MariaDB">
  <img src="https://img.shields.io/badge/Frontend-vanilla%20JS%20%2F%20CSS-F7DF1E?style=flat-square&logo=javascript&logoColor=black" alt="Vanilla JS / CSS">
</p>

A PHP + MySQL web app for a fictional pet adoption center: visitors browse
available animals, like pets, submit adoption applications, schedule a
meet & greet, and pay the adoption fee (sandbox test mode). Admins manage
pets, review applications, and advance each adoption through its stages
(Application Placed → Interview → Meet & Greet → Approved → Ready for
Adoption → Paid → Adopted-Final).

Built for a Web Programming case study. Vanilla PHP 8 / MySQL / JS — no
frameworks, no build step.

## Features

- **Browse & search** — Our Animals grid with free-text search, species /
  age / adoption-status filters and sorting; pet details pages; like
  (heart) toggles per user.
- **Adoption flow** — application form (contact + home + personality
  evaluation), server-side validated; confirmation email stub;
  meet-and-greet scheduling with strict date validation; sandbox payment
  (server computes the amount from the DB — no real money moves).
- **Status tracker** — `my-applications.php` shows each application's
  7-stage progress, computed server-side from the DB.
- **Admin** — data overview with searchable/paginated transactions, users
  and pets; add/edit/delete pets; application review; server-side
  `privilege` checks on every admin page and endpoint.
- **Security hardening** — see `AUDIT.md` and `CHANGELOG.md`: session
  guards on all endpoints, identity from the PHP session only, CSRF
  tokens on admin forms, escaped rendering, upload MIME/size validation,
  rate limiting on signup/applications, no credentials in the repo.

## Local setup

Requirements: PHP 8.x with `mysqli` (or pdo_mysql), MariaDB/MySQL, e.g.
XAMPP.

1. Start MySQL (XAMPP control panel, or any local MariaDB) on port 3306.
2. Create the database and import the schema:
   ```
   mysql -u root -e "CREATE DATABASE IF NOT EXISTS adoptiondb"
   mysql -u root adoptiondb < database/adoptiondb.sql
   ```
   (In phpMyAdmin: select/create `adoptiondb`, then Import
   `database/adoptiondb.sql`. The dump has no `CREATE DATABASE`/`USE` on
   purpose. Upgrading a DB created before the Dec 2026 restructure? Run
   `database/migrate-image-paths.sql` once.)
3. Copy `config/config.example.php` → `config/config.php` and fill in your
   local credentials (XAMPP defaults: host `127.0.0.1`, db `adoptiondb`,
   user `root`, empty password). `config/config.php` is git-ignored —
   never commit it.
4. Serve the web root:
   ```
   php -S 127.0.0.1:8080 -t public
   ```
   and open http://127.0.0.1:8080/index.php.

Demo accounts (from the seed data — change them before any real deploy):
`admin` / `Adopt123!` (admin), `demo` / `Adopt123!` (regular user).

Notes:
- `PAYMENT_MODE` in `config.php` gates payments; set it to `sandbox` to
  enable the test payment flow locally.
- The DB import creates a `rate_limits` table. If it's missing, the rate
  limiter fails open (functionality unaffected).

## Deployment

**Current production:** <https://jurassicbark.alwaysdata.net> (alwaysdata,
MariaDB 11.8). Deploys run through GitHub Actions
(`.github/workflows/deploy.yml` + `scripts/deploy-ftp.py`), which consumes
the repo secrets `FTP_SERVER` / `FTP_USERNAME` / `FTP_PASSWORD` inside the
runner only:

- every push to this branch runs a **compare** audit — a 1:1 inventory of
  the live host vs this branch (uploads nothing);
- a commit message containing `[deploy-diff]` prints a content diff of every
  differing file; `[deploy]` uploads the changed files (each replaced live
  copy is backed up as a workflow artifact) and smoke-tests the site.

Host layout: the contents of `public/` map to `www/` (the docroot);
`includes/` sits at the FTP root next to `www/`, and `config/config.php`
exists only on the host — it is git-ignored and never uploaded.

### Free-hosting alternative (InfinityFree-style)

Full walkthrough: `DEPLOYMENT.md`. Short version:

1. Create the MySQL database in the hosting panel; note the assigned
   host/db name/user/password (the host is **not** `localhost`).
2. Import `adoptiondb.sql` via phpMyAdmin into that database.
3. Copy `config/config.example.php` → `config/config.php`, fill in the
   panel's values, and upload (FTP). Recommended split: the contents of
   `public/` go into `htdocs/`, and `includes/`, `config/`, `database/`
   go one level **above** the web root (they're then unreachable by URL).
   Alternatively upload the whole repo into `htdocs/` — the root
   `.htaccess` rewrites every request into `public/` and the
   `includes/.htaccess` + `config/.htaccess` deny files block direct
   access to helpers and credentials.
4. Post-deploy: change the demo passwords (users `admin`, `admin2`,
   `demo`), confirm `PAYMENT_MODE=sandbox`, and verify pages load over
   HTTPS. Manage the DB only through the panel's phpMyAdmin (Adminer was
   removed for security).
5. Keep `config.php` out of git; rotate its credentials if it ever leaks.

## Repo layout

```
public/            web root — pages, JSON endpoints, pet-adoption-eval.html
  admin/           admin-only pages (adminAnimals, data-overview, ...)
  assets/css|js|images   stylesheets, scripts, pet/branding images
includes/          db.php, auth.php, rate_limit.php, email-confirmation.php,
                   partials/ (nav + footer)  — never served directly
config/            config.example.php (+ git-ignored config.php)
database/          adoptiondb.sql, migrate-image-paths.sql, defaultpets.txt
.htaccess          whole-repo deployment: rewrites everything into public/
README.md / AUDIT.md / CHANGELOG.md / DEPLOYMENT.md / _bugfixing.md
```

- `public/*.php` pages — server-rendered; `public/get-*.php`,
  `update-*.php`, `add-pet.php`, `delete-pet.php` etc. — JSON API
  endpoints (session-guarded)
- `includes/` — shared PHP infrastructure, included via `__DIR__` paths
- `AUDIT.md` — security/quality audit that drove the fixes
- `CHANGELOG.md` — what changed, mapped to audit items
- `DEPLOYMENT.md` — hosting deployment walkthrough

## Known limitations

- **Payments are simulated.** `PAYMENT_MODE=sandbox` marks transactions
  `Paid` with the DB-computed price; no gateway is integrated and no card
  data is stored or sent anywhere. Real payments need a provider (e.g.
  PayPal/Maya) and a deployment with HTTPS.
- **Email is a log-only stub.** `email-confirmation.php` writes
  confirmations to the PHP error log (free hosting has no reliable SMTP
  and the repo ships no credentials). Upgrade point is clearly marked;
  admin panels on shared hosts can read that log.
- **Like state depends on localStorage/session.** The heart toggle works
  per logged-in user via `manage-liked-pet.php`; signed-out visitors see
  their likes only until refresh.
- **Free-hosting constraints.** InfinityFree-style hosts may throttle
  PHP-embedded images and cron-less pruning: rate-limit rows are pruned
  opportunistically per request, not on a schedule.
- **Meet & greet slots are not collision-checked.** Two applications for
  the same pet can book overlapping timeslots; the endpoint validates
  format and sanity but doesn't lock a calendar.
- **Deleting a pet cascades.** FKs delete that pet's transactions with it
  (audit L2); consider soft-delete if history must be preserved.
- **Seed data is fictional** but still demo-shaped — replace before any
  real deployment.
