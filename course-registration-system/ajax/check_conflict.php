<?php

session_start();
include("../includes/db.php");
include("../includes/functions.php");

header("Content-Type: text/plain");

// Ensure user is logged in
if(!isset($_SESSION['username'])){
    echo "unauthorized";
    exit();
}

// Get selected courses
$course_ids = isset($_POST['courses']) ? $_POST['courses'] : [];

if(empty($course_ids)){
    echo "ok";
    exit();
}

// Check for timetable conflict
if(hasTimeConflict($conn, $course_ids)){
    echo "conflict";
} else {
    echo "ok";
}

?>