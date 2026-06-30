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

$username = $_SESSION['username'];

// Get selected courses
$course_ids = isset($_POST['courses']) ? $_POST['courses'] : [];

if(empty($course_ids)){
    echo "no_selection";
    exit();
}

// Final server-side conflict check (important for security)
if(hasTimeConflict($conn, $course_ids)){
    echo "conflict";
    exit();
}

// Register courses (duplicates automatically ignored in function)
$success = registerCourses($conn, $username, $course_ids);

if($success){
    echo "success";
} else {
    echo "failed";
}

?>