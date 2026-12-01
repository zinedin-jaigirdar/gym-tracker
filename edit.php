<?php
/* ============================================================
   File: edit.php
   Project: Gym Tracker
   Author: Zidane
   What it does: UPDATE (the U in CRUD).
   - GET: loads the workout and shows the form already filled in.
   - POST: checks the input and saves the changes.
   ============================================================ */

include("setup.php");
require_login();

// Input filtering: id must be a whole number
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

$errors = [];

// ---------- The form was sent ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_csrf();
    [$workout, $errors] = read_workout_form();

    if (!$errors) {
        $sql = "UPDATE workouts
                SET exercise = ?, category = ?, difficulty = ?, sets_count = ?, reps = ?,
                    weight_kg = ?, workout_date = ?, notes = ?
                WHERE id = ? AND user_id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("sssiidssii",
            $workout["exercise"], $workout["category"], $workout["difficulty"],
            $workout["sets_count"], $workout["reps"], $workout["weight_kg"],
            $workout["workout_date"], $workout["notes"], $id, $_SESSION["user_id"]);
        $stmt->execute();

        set_flash("Workout updated.");
        header("Location: view.php?id=" . $id);
        exit();
    }
}

// ---------- Show the form (same template as add.php) ----------
echo $twig->render("workout-form.html", [
    "page_title"  => "Edit workout",
    "button_text" => "Save changes",
    "action"      => "edit.php?id=" . $id,
    "workout"     => $workout,
    "errors"      => $errors,
    "categories"  => CATEGORIES,
    "difficulties"=> DIFFICULTIES,
    "today"       => date("Y-m-d"),
]);
