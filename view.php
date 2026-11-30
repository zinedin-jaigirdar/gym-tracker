<?php
/* ============================================================
   File: view.php
   Project: Gym Tracker
   Author: Zidane
   What it does: READ one workout. Shows full details of the
   workout whose id is in the URL (view.php?id=5).
   ============================================================ */

include("setup.php");
require_login();

// Input filtering: the id must be a whole number above 0
$id = get_id($_GET["id"] ?? "");

$workout = null;
if ($id) {
    // "AND user_id = ?" means users can only see THEIR OWN workouts
    $stmt = $mysqli->prepare("SELECT * FROM workouts WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $_SESSION["user_id"]);
    $stmt->execute();
    $workout = $stmt->get_result()->fetch_assoc();
}

// Not found (or not theirs): show a friendly message
if (!$workout) {
    http_response_code(404);
    echo $twig->render("message.html", [
        "title" => "Workout not found",
        "text"  => "That workout does not exist.",
    ]);
    exit();
}

echo $twig->render("view.html", ["workout" => $workout]);
