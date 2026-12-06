<?php
// ============================================
// Jurassic Bark - configuration template
//
// HOW TO USE:
//   1. Copy this file to `config.php` (same folder).
//   2. Fill in the values from your hosting control panel.
//   3. `config.php` is git-ignored, so real credentials never get committed.
//
// Every PHP script loads this through `db.php` - do NOT hard-code
// credentials anywhere else.
// ============================================

// --- Database (hosting panel -> MySQL Databases) ---
define('DB_HOST', '127.0.0.1'); // InfinityFree example: sql123.epizy.com (NOT localhost)
define('DB_NAME', 'adoptiondb');
define('DB_USER', 'root');      // InfinityFree: your assigned database user
define('DB_PASS', '');          // InfinityFree: your assigned database password

// --- Site behaviour ---
define('APP_TIMEZONE', 'Asia/Manila'); // used for scheduling validation and date math

// --- Payments ---
// 'sandbox' = demo checkout: no gateway, amount comes from the DB,
//             transaction is marked Paid locally (what this project uses).
// No real gateway keys (Stripe/PayPal/GCash/etc.) belong in this repo.
// When you integrate one, keep its keys in config.php (git-ignored).
define('PAYMENT_MODE', 'sandbox');
