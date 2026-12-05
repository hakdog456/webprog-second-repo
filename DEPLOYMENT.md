# Deploying Jurassic Bark to shared hosting (PHP 8.x + MySQL/MariaDB)

Tested target: InfinityFree-style free shared hosting (works the same on
any cPanel host with PHP 8.x and phpMyAdmin).

## 1. Create the database

1. In the hosting panel, create a MySQL database. The panel assigns you a
   **database name**, **username**, **password**, and a **host** that is
   NOT `localhost` (InfinityFree example: `sql123.epizy.com`).
2. Note these four values — they go into `config/config.php` in step 3.

## 2. Import the schema + sample data

1. Open the host's **phpMyAdmin** and select the database you created.
2. Go to the **Import** tab, choose `database/adoptiondb.sql`, and run it.
3. It creates 4 tables (`users`, `pets`, `transactions`, `likedpet`) and
   inserts demo data:
   - `admin` / `Adopt123!` (admin)
   - `admin2` / `Adopt123!` (admin)
   - `demo` / `Adopt123!` (regular user)

   The file intentionally has **no `CREATE DATABASE` / `USE` statement** —
   you import into the already-selected database, which is what shared
   hosts require.

## 3. Configure the app

1. Copy `config/config.example.php` to `config/config.php`.
2. Fill in `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` from step 1.
3. `config/config.php` is git-ignored — real credentials are never
   committed. Every PHP script loads the database through
   `includes/db.php`, which is the only file that reads it.

## 4. Upload the files

**Recommended (most secure):** upload the *contents* of `public/` into
`htdocs`/`public_html`, and upload `includes/`, `config/` and
`database/` **one level above** the web root. `includes/db.php` resolves
its own location with `__DIR__`, and config/credentials then sit outside
the web root where no URL can reach them.

**Alternative (single-folder upload):** upload the whole repo into
`htdocs`. The root `.htaccess` rewrites every request into `public/`, so
`yoursite.epizy.com/index.php` serves `public/index.php`, while direct
requests to `/includes/...` or `/config/...` are denied by the
`Require all denied` `.htaccess` files inside those folders. (If the
host doesn't support `.htaccess`, use the recommended split instead.)

Don't upload: `.git*` folders/files, `AUDIT.md`, `_bugfixing.md`,
`DEPLOYMENT.md`, `CHANGELOG.md`, `README.md` — and `database/` in the
single-folder case is kept out only by the .htaccess deny (prefer the
split if unsure).

`config/config.php` is a plain PHP file that only defines constants — if
someone opens it directly in a browser, PHP executes it and outputs
nothing (and in the split layout it isn't web-reachable at all).

Page links, fetches and asset URLs are relative to `public/` (e.g.
`fetch('get-pet.php')` from a page in `public/`, `../includes/...` in
PHP), and pet-image paths in the DB are root-relative
(`/assets/images/...`), so the site works when `public/` **is** the web
root. Subfolder installs (`yoursite.epizy.com/subdir/`) are not
supported — the login redirect and image paths assume the domain root,
which is what shared hosts give you.

## 5. PHP settings

- PHP 8.x works out of the box — no deprecated functions are used.
- `mysqli` and `pdo_mysql` must be enabled (they are by default on
  InfinityFree/XAMPP).
- Timezone for scheduling is set in code (`Asia/Manila`).

## 6. Payments — sandbox only

- There is **no payment gateway** and **no gateway credentials anywhere
  in the repo**. The payment page is a demo checkout: the amount shown
  comes from the pet's price in the database, and marking the
  transaction `Paid` is a local status update.
- A visible **"Test mode"** notice is shown on the payment page.
- `update-payment.php` refuses to run unless `PAYMENT_MODE` is
  `'sandbox'` (501 otherwise), so a real gateway can never be
  half-configured. When you integrate one later, keep its keys in
  `config.php` (git-ignored) — never in the repo.

## 7. After deploying — checklist

- [ ] Open the site — homepage renders, "Our Animals" lists pets.
- [ ] Log in as `admin / Adopt123!` and **change the password** (the
      demo hashes are public in this repo).
- [ ] Verify `logout.php` works and `/config/config.php` +
      `/includes/db.php` are NOT reachable from the browser (403/404,
      never their contents).
- [ ] Open a pet page and confirm its image loads (paths in the DB start
      with `/assets/images/...`).
