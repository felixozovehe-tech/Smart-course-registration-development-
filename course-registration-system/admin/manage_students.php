<?php
session_start();
include("../includes/db.php");

// Check admin login
if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit();
}

// ===============================
// ADD STUDENT
// ===============================
if(isset($_POST['add_student'])){
    $full_name = $_POST['full_name'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $department = $_POST['department'];
    $level = $_POST['level'];

    mysqli_query($conn, "INSERT INTO students (full_name, username, password, department, level) 
    VALUES ('$full_name', '$username', '$password', '$department', '$level')");
}

// ===============================
// DELETE STUDENT
// ===============================
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM students WHERE id=$id");
}

// ===============================
// FETCH STUDENTS
// ===============================
$students = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Students</title>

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

    <h3 class="mb-3">Manage Students</h3>

    <!-- ADD STUDENT FORM -->
    <div class="card mb-4 shadow-sm" style="border-radius:15px;">
        <div class="card-body">

            <form method="POST">
                <div class="row">

                    <div class="col-md-3 mb-2">
                        <input type="text" name="full_name" class="form-control" placeholder="Full Name" required>
                    </div>

                    <div class="col-md-2 mb-2">
                        <input type="text" name="username" class="form-control" placeholder="Username" required>
                    </div>

                    <div class="col-md-2 mb-2">
                        <input type="password" name="password" class="form-control" placeholder="Password" required>
                    </div>

                    <div class="col-md-3 mb-2">
                        <input type="text" name="department" class="form-control" placeholder="Department" required>
                    </div>

                    <div class="col-md-1 mb-2">
                        <input type="text" name="level" class="form-control" placeholder="Level" required>
                    </div>

                    <div class="col-md-1 mb-2">
                        <button type="submit" name="add_student" class="btn btn-success w-100">Add</button>
                    </div>

                </div>
            </form>

        </div>
    </div>

    <!-- STUDENT LIST -->
    <div class="card shadow-sm" style="border-radius:15px;">
        <div class="card-body">

            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Department</th>
                        <th>Level</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

                    <?php while($row = mysqli_fetch_assoc($students)){ ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['full_name']; ?></td>
                        <td><?php echo $row['username']; ?></td>
                        <td><?php echo $row['department']; ?></td>
                        <td><?php echo $row['level']; ?></td>
                        <td>
                            <a href="?delete=<?php echo $row['id']; ?>" 
                               onclick="return confirm('Delete this student?')" 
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
