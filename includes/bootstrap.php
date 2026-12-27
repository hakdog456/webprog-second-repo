<?php
// Jurassic Bark - page bootstrap
// Pages include this as their FIRST line so the session starts before any
// HTML output. On hosts with output_buffering disabled (e.g. alwaysdata),
// starting the session mid-page (via partials/nav.php) triggers
// "session_start(): Session cannot be started after headers have already
// been sent" and loses the login session for that request.
// auth.php starts the session and defines the guards/helpers.
require_once __DIR__ . '/auth.php';
