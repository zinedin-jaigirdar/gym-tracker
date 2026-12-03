<?php
/* ============================================================
   File: setup.php
   Project: Gym Tracker
   Author: Zidane
   What it does: included at the top of EVERY page. It:
     1. sends security headers
     2. starts the session (remembers who is logged in)
     3. connects to the database (db.php)
     4. loads helper functions (functions.php)
     5. sets up Twig (the template engine)
   ============================================================ */

// ---------- 1. Security headers ----------
// Stop other sites showing our pages inside a frame (clickjacking)
header("X-Frame-Options: DENY");
// Stop the browser guessing file types
header("X-Content-Type-Options: nosniff");
// Only send the page address to our own site
header("Referrer-Policy: same-origin");
// HSTS: on HTTPS (like mi-linux), tell the browser to always use HTTPS for a year
if (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") {
    header("Strict-Transport-Security: max-age=31536000");
}
// Do not tell visitors which PHP version we run (attackers look for old versions)
header_remove("X-Powered-By");
// Do not let the browser cache our pages, so private workout data
// cannot be seen with the Back button after logging out
header("Cache-Control: no-store, no-cache, must-revalidate");
// Content Security Policy: only load scripts/styles from our site and the Bootstrap CDN.
// This blocks injected <script> tags (extra XSS protection).
header("Content-Security-Policy: default-src 'self'; "
     . "script-src 'self' https://cdn.jsdelivr.net; "
     . "style-src 'self' https://cdn.jsdelivr.net; "
     . "img-src 'self' data:; form-action 'self'; frame-ancestors 'none'");

// ---------- 2. Session ----------
// httponly = JavaScript cannot read the session cookie
// samesite = the cookie is not sent from other websites (helps stop CSRF)
session_set_cookie_params([
    "httponly" => true,
    "samesite" => "Strict",
    "secure"   => !empty($_SERVER["HTTPS"]),
]);
session_start();

// ---------- 3. Database ----------
include(__DIR__ . "/db.php");

// ---------- 4. Helper functions ----------
include(__DIR__ . "/functions.php");

// ---------- 5. Twig ----------
// Local (XAMPP): Twig is in this project's vendor folder.
// mi-linux: Twig is installed in public_html/vendor (one folder up), like Workshop 07.
if (file_exists(__DIR__ . "/vendor/autoload.php")) {
    require_once __DIR__ . "/vendor/autoload.php";
} else {
    require_once __DIR__ . "/../vendor/autoload.php";
}

// Templates live in the "templates" folder.
// Caching is OFF during development so changes show straight away.
$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . "/templates");
$twig = new \Twig\Environment($loader, ["autoescape" => "html"]);

// Values every template can use
$twig->addGlobal("logged_in_user", $_SESSION["username"] ?? null);
$twig->addGlobal("csrf_token", get_csrf_token());
$twig->addGlobal("flash", get_flash());
