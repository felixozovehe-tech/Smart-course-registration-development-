<?php
session_start();
include("../includes/db.php");

// Check admin login
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}

// ===============================
// ADD COURSE
// ===============================
if(isset($_POST['add_course'])){
    $code = $_POST['course_code'];
    $title = $_POST['course_title'];
    $unit = $_POST['credit_unit'];

    mysqli_query($conn, "INSERT INTO courses (course_code, course_title, credit_unit) VALUES ('$code', '$title', '$unit')");
}

// ===============================
// DELETE COURSE
// ===============================
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM courses WHERE id=$id");
}

// ===============================
// FETCH COURSES
// ===============================
$courses = mysqli_query($conn, "SELECT * FROM courses ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Courses</title>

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

    <h3 class="mb-3">Manage Courses</h3>

    <!-- ADD COURSE FORM -->
    <div class="card mb-4 shadow-sm" style="border-radius:15px;">
        <div class="card-body">

            <form method="POST">
                <div class="row">

                    <div class="col-md-4">
                        <input type="text" name="course_code" class="form-control" placeholder="Course Code" required>
                    </div>

                    <div class="col-md-5">
                        <input type="text" name="course_title" class="form-control" placeholder="Course Title" required>
                    </div>

                    <div class="col-md-2">
                        <input type="number" name="credit_unit" class="form-control" placeholder="Unit" required>
                    </div>

                    <div class="col-md-1">
                        <button type="submit" name="add_course" class="btn btn-success">Add</button>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <!-- COURSE LIST -->
    <div class="card shadow-sm" style="border-radius:15px;">
        <div class="card-body">

            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Course Code</th>
                        <th>Title</th>
                        <th>Unit</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                    <?php while($row = mysqli_fetch_assoc($courses)){ ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['course_code']; ?></td>
                        <td><?php echo $row['course_title']; ?></td>
                        <td><?php echo $row['credit_unit']; ?></td>
                        <td>
                            <a href="?delete=<?php echo $row['id']; ?>" 
                               onclick="return confirm('Delete this course?')" 
                               class="btn btn-danger btn-sm">
                               Delete
                            </a>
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