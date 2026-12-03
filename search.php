<?php
/* ============================================================
   File: search.php
   Project: Gym Tracker
   Author: Zidane
   What it does: SEARCH on several criteria AT THE SAME TIME.
   Example: all "Legs" workouts that are "Hard", between 1 and 30 November.
   Every box is optional. Only the boxes the user filled in are used.
   ============================================================ */

include("setup.php");
require_login();

// ---------- Read the search boxes (from the URL, method="get") ----------
$filters = [
    "exercise"   => trim($_GET["exercise"] ?? ""),
    "category"   => $_GET["category"] ?? "",
    "difficulty" => $_GET["difficulty"] ?? "",
    "date_from"  => $_GET["date_from"] ?? "",
    "date_to"    => $_GET["date_to"] ?? "",
    "min_weight" => $_GET["min_weight"] ?? "",
];

// ---------- Build the SQL step by step ----------
// We always search only this user's workouts.
// For each box that was filled in, we add one more "AND ..." with a "?".
// $types and $params hold the values for bind_param (safe from SQL injection).
$sql = "SELECT * FROM workouts WHERE user_id = ?";
$types = "i";
$params = [$_SESSION["user_id"]];

// Exercise name contains the keyword (max 100 characters)
if ($filters["exercise"] !== "") {
    $sql .= " AND exercise LIKE ?";
    $types .= "s";
    // addcslashes makes % and _ normal letters, not SQL wildcards
    $params[] = "%" . addcslashes(mb_substr($filters["exercise"], 0, 100), "%_\\") . "%";
}

// Category: only if it is one of the allowed values (whitelist)
if (in_array($filters["category"], CATEGORIES, true)) {
    $sql .= " AND category = ?";
    $types .= "s";
    $params[] = $filters["category"];
}

// Difficulty: same idea
if (in_array($filters["difficulty"], DIFFICULTIES, true)) {
    $sql .= " AND difficulty = ?";
    $types .= "s";
    $params[] = $filters["difficulty"];
}

// From date / to date: only if they are real dates
if (is_valid_date($filters["date_from"])) {
    $sql .= " AND workout_date >= ?";
    $types .= "s";
    $params[] = $filters["date_from"];
}
if (is_valid_date($filters["date_to"])) {
    $sql .= " AND workout_date <= ?";
    $types .= "s";
    $params[] = $filters["date_to"];
}

// Minimum weight: only if it is a number
$min_weight = filter_var($filters["min_weight"], FILTER_VALIDATE_FLOAT);
if ($min_weight !== false) {
    $sql .= " AND weight_kg >= ?";
    $types .= "d";
    $params[] = $min_weight;
}

$sql .= " ORDER BY workout_date DESC, id DESC";

// ---------- Run the search ----------
// "...$params" passes every value in the array to bind_param
$stmt = $mysqli->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

// Did the user search, or just open the page?
$searched = isset($_GET["search"]);

echo $twig->render("search.html", [
    "filters"      => $filters,
    "results"      => $results,
    "num_rows"     => count($results),
    "searched"     => $searched,
    "categories"   => CATEGORIES,
    "difficulties" => DIFFICULTIES,
]);
