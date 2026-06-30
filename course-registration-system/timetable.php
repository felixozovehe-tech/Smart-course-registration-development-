<?php
session_start();
include("includes/db.php");
include("includes/auth.php");

$username = $_SESSION['username'];

// Fetch timetable for registered courses
$query = mysqli_query($conn, "
    SELECT c.course_code, c.course_title, t.day, t.start_time, t.end_time
    FROM registrations r
    JOIN courses c ON r.course_id = c.id
    JOIN timetable t ON c.id = t.course_id
    WHERE r.username = '$username'
    ORDER BY 
        FIELD(t.day, 'Monday','Tuesday','Wednesday','Thursday','Friday'),
        t.start_time ASC
");

// Organize data by day
$timetable = [];
while($row = mysqli_fetch_assoc($query)){
    $timetable[$row['day']][] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Timetable</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body style="background:#f4f7fb;">

<nav class="navbar navbar-dark" style="background:#2c3e50;">
    <div class="container-fluid">
        <span class="navbar-brand">My Timetable</span>
        <a href="dashboard.php" class="btn btn-light btn-sm">Back</a>
    </div>
</nav>

<div class="container mt-4">

    <div class="card shadow" style="border-radius:15px;">
        <div class="card-body">

            <h4 class="mb-4">Weekly Schedule</h4>

            <?php if(empty($timetable)){ ?>
                <div class="alert alert-warning">No registered courses yet.</div>
            <?php } else { ?>

                <div class="row">

                    <?php foreach($timetable as $day => $courses){ ?>
                        <div class="col-md-4 mb-3">
                            <div class="card h-100" style="border-radius:12px;">
                                <div class="card-header text-white" style="background:#3498db;">
                                    <strong><?php echo $day; ?></strong>
                                </div>
                                <div class="card-body">

                                    <?php foreach($courses as $c){ ?>
                                        <div class="mb-3 p-2" style="background:#ecf0f1; border-radius:8px;">
                                            <strong><?php echo $c['course_code']; ?></strong><br>
                                            <small><?php echo $c['course_title']; ?></small><br>
                                            <span style="font-size:13px;">
                                                <?php echo $c['start_time']; ?> - <?php echo $c['end_time']; ?>
                                            </span>
                                        </div>
                                    <?php } ?>

                                </div>
                            </div>
                        </div>
                    <?php } ?>

                </div>

            <?php } ?>

        </div>
    </div>

</div>

<script>
$(document).ready(function(){
    $(".card").hide().fadeIn(600);
});
</script>

</body>
</html>