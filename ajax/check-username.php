<?php
/* ============================================================
   File: ajax/check-username.php
   Project: Gym Tracker
   Author: Zidane
   What it does: AJAX form-filling help on the register page.
   While the user types a username, js/app.js asks this script
   if it is free:   ajax/check-username.php?username=zidane
   Answer (JSON):   {"valid": true, "available": false}
   ============================================================ */

include("../setup.php");
header("Content-Type: application/json");

$username = trim($_GET["username"] ?? "");

// Same rule as register.php: 3-20 letters, numbers or _
$valid = (bool) preg_match("/^[A-Za-z0-9_]{3,20}$/", $username);
$available = false;

// Only ask the database if the username format is valid
if ($valid) {
    $stmt = $mysqli->prepare("SELECT id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $available = !$stmt->get_result()->fetch_assoc();
}

echo json_encode(["valid" => $valid, "available" => $available]);
