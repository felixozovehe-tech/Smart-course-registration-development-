<?php

// Ensure session is started
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

// Check if user is logged in
if(!isset($_SESSION['username'])){
    // Redirect to login page if not authenticated
    header("Location: index.php");
    exit();
}

?>