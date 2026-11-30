<?php
/* ============================================================
   File: index.php
   Project: Gym Tracker
   Author: Zidane
   What it does: READ (the R in CRUD). Lists all workouts of the
   logged-in user, newest first. HTML is in templates/index.html.
   ============================================================ */

include("setup.php");

// Only logged-in users can see this page
require_login();

// Prepared statement: the "?" is filled in safely by bind_param (stops SQL injection)
$sql = "SELECT * FROM workouts WHERE user_id = ? ORDER BY workout_date DESC, id DESC";
$stmt = $mysqli->prepare($sql);
$stmt->bind_param("i", $_SESSION["user_id"]);   // "i" = integer
$stmt->execute();
$workouts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Send the data to the template
echo $twig->render("index.html", [
    "workouts" => $workouts,
    "num_rows" => count($workouts),
]);
