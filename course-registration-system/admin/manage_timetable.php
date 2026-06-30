<?php
session_start();
include("../includes/db.php");

// Check admin login
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}

// ===============================
// ADD TIMETABLE
// ===============================
if(isset($_POST['add_schedule'])){
    $course_id = intval($_POST['course_id']);
    $day = $_POST['day'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    mysqli_query($conn, "INSERT INTO timetable (course_id, day, start_time, end_time)
    VALUES ('$course_id', '$day', '$start_time', '$end_time')");
}

// ===============================
// DELETE TIMETABLE
// ===============================
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM timetable WHERE id=$id");
}

// ===============================
// FETCH COURSES
// ===============================
$courses = mysqli_query($conn, "SELECT * FROM courses ORDER BY course_code ASC");

// ===============================
// FETCH TIMETABLE
// ===============================
$timetable = mysqli_query($conn, "
SELECT t.id, c.course_code, c.course_title, t.day, t.start_time, t.end_time
FROM timetable t
JOIN courses c ON t.course_id = c.id
ORDER BY FIELD(t.day,'Monday','Tuesday','Wednesday','Thursday','Friday'), t.start_time ASC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Timetable</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body style="background:#f4f6f9;">

<nav class="navbar navbar-dark" style="background:#1f2d3d;">
  <div class="container-fluid">
    <a class="navbar-brand" href="dashboard.php">Admin Panel</a>
    <a href="dashboard.php" class="btn btn-light btn-sm">Back</a>
  </div>
</nav>

<div class="container mt-4">

<h3 class="mb-3">Manage Timetable</h3>

<!-- ADD SCHEDULE FORM -->
<div class="card mb-4 shadow-sm" style="border-radius:15px;">
<div class="card-body">

<form method="POST">
<div class="row">

<div class="col-md-4 mb-2">
<select name="course_id" class="form-control" required>
<option value="">Select Course</option>
<?php while($c = mysqli_fetch_assoc($courses)){ ?>
<option value="<?php echo $c['id']; ?>">
<?php echo $c['course_code'].' - '.$c['course_title']; ?>
</option>
<?php } ?>
</select>
</div>

<div class="col-md-2 mb-2">
<select name="day" class="form-control" required>
<option value="">Day</option>
<option>Monday</option>
<option>Tuesday</option>
<option>Wednesday</option>
<option>Thursday</option>
<option>Friday</option>
</select>
</div>

<div class="col-md-2 mb-2">
<input type="time" name="start_time" class="form-control" required>
</div>

<div class="col-md-2 mb-2">
<input type="time" name="end_time" class="form-control" required>
</div>

<div class="col-md-2 mb-2">
<button type="submit" name="add_schedule" class="btn btn-success w-100">Add</button>
</div>

</div>
</form>

</div>
</div>

<!-- TIMETABLE LIST -->
<div class="card shadow-sm" style="border-radius:15px;">
<div class="card-body">

<table class="table table-bordered table-hover">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Course Code</th>
<th>Title</th>
<th>Day</th>
<th>Start</th>
<th>End</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php while($t = mysqli_fetch_assoc($timetable)){ ?>
<tr>
<td><?php echo $t['id']; ?></td>
<td><?php echo $t['course_code']; ?></td>
<td><?php echo $t['course_title']; ?></td>
<td><?php echo $t['day']; ?></td>
<td><?php echo $t['start_time']; ?></td>
<td><?php echo $t['end_time']; ?></td>
<td>
<a href="?delete=<?php echo $t['id']; ?>"
onclick="return confirm('Delete schedule?')"
class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php } ?>

</tbody>
</table>

</div>
</div>

</div>

<script>
$(document).ready(function(){
$(".card").hide().fadeIn(700);
});
</script>

</body>
</html>