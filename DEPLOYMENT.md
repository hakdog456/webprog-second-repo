# Deploying Jurassic Bark to shared hosting (PHP 8.x + MySQL/MariaDB)

Tested target: InfinityFree-style free shared hosting (works the same on
any cPanel host with PHP 8.x and phpMyAdmin).

## 1. Create the database

1. In the hosting panel, create a MySQL database. The panel assigns you a
   **database name**, **username**, **password**, and a **host** that is
   NOT `localhost` (InfinityFree example: `sql123.epizy.com`).
2. Note these four values — they go into `config.php` in step 3.

## 2. Import the schema + sample data

1. Open the host's **phpMyAdmin** and select the database you created.
2. Go to the **Import** tab, choose `adoptiondb.sql`, and run it.
3. It creates 4 tables (`users`, `pets`, `transactions`, `likedpet`) and
   inserts demo data:
   - `admin` / `Adopt123!` (admin)
   - `admin2` / `Adopt123!` (admin)
   - `demo` / `Adopt123!` (regular user)

   The file intentionally has **no `CREATE DATABASE` / `USE` statement** —
   you import into the already-selected database, which is what shared
   hosts require.

## 3. Configure the app

1. Copy `config.example.php` to `config.php`.
2. Fill in `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` from step 1.
3. `config.php` is git-ignored — real credentials are never committed.
   Every PHP script loads the database through `db.php`, which is the
   only file that reads `config.php`.

## 4. Upload the files

Upload everything to the `htdocs`/`public_html` folder, **except**:

- `.git*` folders/files, `AUDIT.md`, `_bugfixing.md`, `DEPLOYMENT.md`
- `adoptiondb.sql` — keep it out of the webroot so nobody can download
  the whole schema; you only need it once, for the phpMyAdmin import
- `config.php` — never commit it to git, but you DO upload it to the
  host (with the host's values from step 3); it just isn't in the repo

Note: `config.php` is a plain PHP file that only defines constants — if
someone opens it directly in a browser, PHP executes it and outputs
nothing.

All pages use **relative paths** (`fetch('get-pet.php')`,
`src="images/..."`), so the site works from any subfolder
(`yoursite.epizy.com/` or `yoursite.epizy.com/subdir/`) without changes.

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
- [ ] Verify `logout.php` works and `config.php` is not reachable from
      the browser (it should download nothing / return empty, never
      show its contents).
