<?php

session_start();
include("../includes/db.php");

header("Content-Type: text/plain");

// Ensure user is logged in
if(!isset($_SESSION['username'])){
    echo "unauthorized";
    exit();
}

$username = $_SESSION['username'];

// Get course id(s)
$course_ids = isset($_POST['courses']) ? $_POST['courses'] : [];

if(empty($course_ids)){
    echo "no_selection";
    exit();
}

$all_success = true;

foreach($course_ids as $course_id){

    $course_id = intval($course_id);

    $query = mysqli_query($conn, "
        DELETE FROM registrations 
        WHERE username='$username' AND course_id='$course_id'
    ");

    if(!$query){
        $all_success = false;
    }
}

if($all_success){
    echo "success";
} else {
    echo "failed";
}

?>