<?php
/* ============================================================
   File: logout.php
   Project: Gym Tracker
   Author: Zidane
   What it does: logs the user out by destroying the session,
   then sends them to the login page.
   ============================================================ */

session_start();

// Empty the session and delete it
$_SESSION = [];
session_destroy();

header("Location: login.php");
exit();
