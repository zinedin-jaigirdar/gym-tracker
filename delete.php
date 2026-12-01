<?php
/* ============================================================
   File: delete.php
   Project: Gym Tracker
   Author: Zidane
   What it does: DELETE (the D in CRUD).
   - GET: asks "Are you sure?"
   - POST: deletes the workout.
   Deleting only happens on POST (a form button), never from a
   plain link, so it cannot be triggered by accident or by another site.
   ============================================================ */

include("setup.php");
require_login();

$id = get_id($_GET["id"] ?? "");

// ---------- Load the workout (only if it belongs to this user) ----------
$workout = null;
if ($id) {
    $stmt = $mysqli->prepare("SELECT * FROM workouts WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $_SESSION["user_id"]);
    $stmt->execute();
    $workout = $stmt->get_result()->fetch_assoc();
}

if (!$workout) {
    http_response_code(404);
    echo $twig->render("message.html", [
        "title" => "Workout not found",
        "text"  => "That workout does not exist.",
    ]);
    exit();
}

// ---------- User clicked "Yes, delete" ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_csrf();

    $stmt = $mysqli->prepare("DELETE FROM workouts WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $_SESSION["user_id"]);
    $stmt->execute();

    set_flash("Workout deleted.");
    header("Location: index.php");
    exit();
}

// ---------- Show the "Are you sure?" page ----------
echo $twig->render("delete.html", ["workout" => $workout]);
