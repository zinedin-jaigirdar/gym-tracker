<?php
/* ============================================================
   File: login.php
   Project: Gym Tracker
   Author: Zidane
   What it does: logs a user in.
   - Checks captcha, then username + password with password_verify().
   - On success, saves the user in the SESSION, so protected pages know who it is.
   ============================================================ */

include("setup.php");

// Already logged in? Go to the list
if (!empty($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

$error = "";
$username = "";

// ---------- The form was sent ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_csrf();

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (!check_captcha($_POST["captcha"] ?? "")) {
        $error = "The captcha code was wrong. Please try again.";
    } else {
        // Find the user (prepared statement)
        $stmt = $mysqli->prepare("SELECT id, username, password_hash FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        // password_verify compares the typed password with the saved hash
        if ($user && password_verify($password, $user["password_hash"])) {
            // New session id on login: stops "session fixation" attacks
            session_regenerate_id(true);
            $_SESSION["user_id"]  = $user["id"];
            $_SESSION["username"] = $user["username"];

            set_flash("Welcome back, " . $user["username"] . "!");
            header("Location: index.php");
            exit();
        }

        // Same message for wrong username OR wrong password,
        // so attackers cannot find out which usernames exist
        $error = "Wrong username or password.";
    }
}

echo $twig->render("login.html", [
    "error"    => $error,
    "username" => $username,
]);
