<?php
/* ============================================================
   File: db.php
   Project: Gym Tracker
   Author: Zidane
   What it does: connects to the MySQL database.
   This is the ONLY file with database settings.
   On mi-linux: change the 4 values below to your uni details
   (user = your student number, database = "db" + student number).
   ============================================================ */

// Database settings (XAMPP defaults: user "root", no password)
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "gym_tracker";

// Make mysqli throw an error (exception) when something goes wrong
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Connect. If it fails, show a simple message.
// We never show the real error, because it can leak server details to attackers.
try {
    $mysqli = new mysqli($db_host, $db_user, $db_pass, $db_name);
    $mysqli->set_charset("utf8mb4");
} catch (mysqli_sql_exception $e) {
    exit("Sorry, the database is not available right now.");
}
