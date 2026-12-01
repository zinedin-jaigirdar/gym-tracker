<?php
/* ============================================================
   File: register.php
   Project: Gym Tracker
   Author: Zidane
   What it does: lets a new user create an account.
   - Checks username, password and captcha.
   - Saves the password ENCRYPTED with password_hash() (never plain text).
   ============================================================ */

include("setup.php");

// Already logged in? Go to the list
if (!empty($_SESSION["user_id"])) {
    header("Location: index.php");
    exit();
}

$errors = [];
$username = "";

// ---------- The form was sent ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_csrf();

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm"] ?? "";

    // Captcha first: stops robots
    if (!check_captcha($_POST["captcha"] ?? "")) {
        $errors[] = "The captcha code was wrong. Please try again.";
    }

    // Username: 3-20 letters, numbers or _
    if (!preg_match("/^[A-Za-z0-9_]{3,20}$/", $username)) {
        $errors[] = "Username must be 3-20 characters: letters, numbers or _ only.";
    }

    // Password: at least 8 characters, with a letter and a number
    if (strlen($password) < 8 || !preg_match("/[A-Za-z]/", $password) || !preg_match("/[0-9]/", $password)) {
        $errors[] = "Password must be at least 8 characters and include a letter and a number.";
    }
    if ($password !== $confirm) {
        $errors[] = "The two passwords do not match.";
    }

    // Is the username already taken?
    if (!$errors) {
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        if ($stmt->get_result()->fetch_assoc()) {
            $errors[] = "That username is already taken.";
        }
    }

    // All good: save the user with a HASHED password
    if (!$errors) {
        // password_hash turns "secret123" into a long scrambled string (bcrypt).
        // It cannot be turned back, so even if the database is stolen, passwords are safe.
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $mysqli->prepare("INSERT INTO users (username, password_hash) VALUES (?, ?)");
        $stmt->bind_param("ss", $username, $hash);
        $stmt->execute();

        set_flash("Account created. You can now log in.");
        header("Location: login.php");
        exit();
    }
}

echo $twig->render("register.html", [
    "errors"   => $errors,
    "username" => $username,
]);
