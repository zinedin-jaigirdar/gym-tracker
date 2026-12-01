<?php
/* ============================================================
   File: add.php
   Project: Gym Tracker
   Author: Zidane
   What it does: CREATE (the C in CRUD).
   - First visit (GET): shows an empty form.
   - Form sent (POST): checks the input, saves it, goes back to the list.
   ============================================================ */

include("setup.php");
require_login();

// Default values for an empty form (today's date filled in)
$workout = ["sets_count" => 3, "reps" => 10, "weight_kg" => 0, "workout_date" => date("Y-m-d")];
$errors = [];

// ---------- The form was sent ----------
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    check_csrf();

    // Input filtering (see functions.php)
    [$workout, $errors] = read_workout_form();

    // No errors? Save it with a prepared statement
    if (!$errors) {
        $sql = "INSERT INTO workouts
                (user_id, exercise, category, difficulty, sets_count, reps, weight_kg, workout_date, notes)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $mysqli->prepare($sql);
        // i = integer, s = string, d = decimal number
        $stmt->bind_param("isssiidss",
            $_SESSION["user_id"], $workout["exercise"], $workout["category"],
            $workout["difficulty"], $workout["sets_count"], $workout["reps"],
            $workout["weight_kg"], $workout["workout_date"], $workout["notes"]);
        $stmt->execute();

        set_flash("Workout added.");
        header("Location: index.php");
        exit();
    }
}

// ---------- Show the form (empty, or with errors) ----------
echo $twig->render("workout-form.html", [
    "page_title"  => "Add a workout",
    "button_text" => "Add workout",
    "action"      => "add.php",
    "workout"     => $workout,
    "errors"      => $errors,
    "categories"  => CATEGORIES,
    "difficulties"=> DIFFICULTIES,
    "today"       => date("Y-m-d"),
]);
