<?php
// Adminer is a full database-management tool (browse tables, edit rows,
// dump the database). Left unguarded it would let ANYONE manage the
// production database from a public URL. Only logged-in admins get through.
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_admin_page();
header('Location: static/download/5.4.1/adminer-5.4.1.php');
