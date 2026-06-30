<?php
session_start();
include("includes/db.php");
include("includes/auth.php");

$username = $_SESSION['username'];

// Fetch all courses
$courses = mysqli_query($conn, "SELECT * FROM courses");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register Courses</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body style="background:#eef2f7;">

<nav class="navbar navbar-dark" style="background:#34495e;">
    <div class="container-fluid">
        <span class="navbar-brand">Course Registration</span>
        <a href="dashboard.php" class="btn btn-light btn-sm">Back</a>
    </div>
</nav>

<div class="container mt-4">

    <div class="card shadow" style="border-radius:15px;">
        <div class="card-body">

            <h4 class="mb-3">Select Courses</h4>

            <div id="message"></div>

            <form id="courseForm">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Select</th>
                            <th>Course Code</th>
                            <th>Course Title</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = mysqli_fetch_assoc($courses)){ ?>
                        <tr>
                            <td>
                                <input type="checkbox" class="courseCheckbox" value="<?php echo $row['id']; ?>">
                            </td>
                            <td><?php echo $row['course_code']; ?></td>
                            <td><?php echo $row['course_title']; ?></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>

                <button type="submit" class="btn btn-primary">Register Selected Courses</button>
            </form>

        </div>
    </div>

</div>

<script>
$(document).ready(function(){

    // Check conflict on selection
    $(".courseCheckbox").change(function(){
        let selected = [];

        $(".courseCheckbox:checked").each(function(){
            selected.push($(this).val());
        });

        $.ajax({
            url: "ajax/check_conflict.php",
            method: "POST",
            data: {courses: selected},
            success: function(response){
                if(response == "conflict"){
                    $("#message").html('<div class="alert alert-danger">Time conflict detected! Adjust your selection.</div>');
                } else {
                    $("#message").html('');
                }
            }
        });
    });

    // Submit registration
    $("#courseForm").submit(function(e){
        e.preventDefault();

        let selected = [];

        $(".courseCheckbox:checked").each(function(){
            selected.push($(this).val());
        });

        $.ajax({
            url: "ajax/register_course.php",
            method: "POST",
            data: {courses: selected},
            success: function(response){
                $("#message").html('<div class="alert alert-info">'+response+'</div>');
            }
        });
    });

});
</script>

</body>
</html>