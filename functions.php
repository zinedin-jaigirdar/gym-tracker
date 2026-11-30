<?php
/* ============================================================
   File: functions.php
   Project: Gym Tracker
   Author: Zidane
   What it does: small helper functions used by many pages
   (login check, CSRF tokens, messages, captcha, input filtering).
   ============================================================ */

// The allowed values for the drop-down lists
const CATEGORIES   = ["Chest", "Back", "Legs", "Shoulders", "Arms", "Core", "Cardio"];
const DIFFICULTIES = ["Easy", "Medium", "Hard"];

// ---------- Sessions: protect pages ----------
// Call this at the top of any page that needs a logged-in user.
// If nobody is logged in, send them to the login page and stop.
function require_login() {
    if (empty($_SESSION["user_id"])) {
        set_flash("Please log in first.", "warning");
        header("Location: login.php");
        exit();
    }
}

// ---------- CSRF protection ----------
// A secret random token is put in every form. When the form comes back,
// we check the token matches, so other websites cannot submit forms as the user.
function get_csrf_token() {
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

function check_csrf() {
    $sent = $_POST["csrf_token"] ?? "";
    if (!hash_equals(get_csrf_token(), $sent)) {
        http_response_code(400);
        exit("Invalid form submission. Please go back and try again.");
    }
}

// ---------- Flash messages ----------
// A message shown ONCE on the next page (e.g. "Workout added").
function set_flash($text, $type = "success") {
    $_SESSION["flash"] = ["text" => $text, "type" => $type];
}

function get_flash() {
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $flash;
}

// ---------- Captcha ----------
// captcha.php saves the code in the session. Here we compare what the user typed.
// The code is deleted after one try, so it cannot be reused.
function check_captcha($typed) {
    $correct = $_SESSION["captcha"] ?? "";
    unset($_SESSION["captcha"]);
    return $correct !== "" && strtoupper(trim($typed)) === $correct;
}

// ---------- Input filtering ----------
// Reads an id from the URL or form and makes sure it is a whole number above 0.
// Returns false if it is not valid.
function get_id($value) {
    return filter_var($value, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
}

// Checks a date is real and in the format YYYY-MM-DD
function is_valid_date($date) {
    $d = DateTime::createFromFormat("Y-m-d", $date);
    return $d && $d->format("Y-m-d") === $date;
}

// Reads the workout form (add and edit use the same form).
// Returns two things: the cleaned data and a list of error messages.
function read_workout_form() {
    $errors = [];

    // Read and trim every field (trim removes spaces at the start and end)
    $w = [
        "exercise"     => trim($_POST["exercise"] ?? ""),
        "category"     => $_POST["category"] ?? "",
        "difficulty"   => $_POST["difficulty"] ?? "",
        "sets_count"   => $_POST["sets_count"] ?? "",
        "reps"         => $_POST["reps"] ?? "",
        "weight_kg"    => $_POST["weight_kg"] ?? "",
        "workout_date" => $_POST["workout_date"] ?? "",
        "notes"        => trim(strip_tags($_POST["notes"] ?? "")),
    ];

    // Exercise: 2-100 characters, only letters, numbers, spaces and - ' ( )
    if (!preg_match("/^[A-Za-z0-9 \-'()]{2,100}$/", $w["exercise"])) {
        $errors[] = "Exercise must be 2-100 characters (letters, numbers, spaces, - ' ( ) only).";
    }

    // Category and difficulty must be one of the allowed values (whitelist)
    if (!in_array($w["category"], CATEGORIES, true)) {
        $errors[] = "Please choose a valid category.";
    }
    if (!in_array($w["difficulty"], DIFFICULTIES, true)) {
        $errors[] = "Please choose a valid difficulty.";
    }

    // Numbers: must be whole numbers in a sensible range
    $sets = filter_var($w["sets_count"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 20]]);
    if ($sets === false) {
        $errors[] = "Sets must be a whole number from 1 to 20.";
    }
    $reps = filter_var($w["reps"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 100]]);
    if ($reps === false) {
        $errors[] = "Reps must be a whole number from 1 to 100.";
    }

    // Weight: a decimal number from 0 to 500
    $weight = filter_var($w["weight_kg"], FILTER_VALIDATE_FLOAT);
    if ($weight === false || $weight < 0 || $weight > 500) {
        $errors[] = "Weight must be a number from 0 to 500 kg.";
    }

    // Date: must be a real date and not in the future
    if (!is_valid_date($w["workout_date"]) || $w["workout_date"] > date("Y-m-d")) {
        $errors[] = "Please enter a valid date that is not in the future.";
    }

    // Notes: optional, max 255 characters
    if (mb_strlen($w["notes"]) > 255) {
        $errors[] = "Notes can be 255 characters at most.";
    }

    return [$w, $errors];
}
