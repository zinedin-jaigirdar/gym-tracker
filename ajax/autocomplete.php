<?php
/* ============================================================
   File: ajax/autocomplete.php
   Project: Gym Tracker
   Author: Zidane
   What it does: AJAX server script (like Workshop 05's ajax.php).
   js/app.js calls it with fetch() while the user types an exercise:
       ajax/autocomplete.php?term=ben
   It sends back matching exercise names as JSON, e.g. ["Bench Press"].
   ============================================================ */

include("../setup.php");

// We send back JSON, not HTML
header("Content-Type: application/json");

// Not logged in? Send an empty list
if (empty($_SESSION["user_id"])) {
    echo json_encode([]);
    exit();
}

// Input filtering: keyword of 1-50 characters
$term = trim($_GET["term"] ?? "");
if ($term === "" || mb_strlen($term) > 50) {
    echo json_encode([]);
    exit();
}

// Find up to 8 different exercise names that START with the keyword.
// Prepared statement = safe from SQL injection (Workshop 05 put $_GET straight in the SQL, which is unsafe).
$sql = "SELECT DISTINCT exercise FROM workouts WHERE exercise LIKE ? ORDER BY exercise LIMIT 8";
$stmt = $mysqli->prepare($sql);
// addcslashes puts a \ before % and _ so they are searched as normal letters,
// not as SQL wildcards (typing "%" should not match every exercise)
$like = addcslashes($term, "%_\\") . "%";
$stmt->bind_param("s", $like);
$stmt->execute();
$rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Turn the rows into a simple list of names and send it as JSON
$names = array_column($rows, "exercise");
echo json_encode($names);
