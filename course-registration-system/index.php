<?php
session_start();
include("includes/db.php");

$error = "";

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = "SELECT * FROM students WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if(mysqli_num_rows($result) > 0){
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Course Registration System - Kogi State Polytechnic</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body{
            background: linear-gradient(rgba(0,0,0,0.75), rgba(0,0,0,0.75)), 
            url('https://source.unsplash.com/1600x900/?polytechnic,university,nigeria');
            background-size: cover;
            background-position: center;
            height: 100vh;
        }

        .glass-card{
            backdrop-filter: blur(10px);
            background: rgba(255,255,255,0.10);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 15px;
        }
    </style>
</head>

<body>

<!-- Admin Login Button -->
<div style="position: absolute; top: 20px; right: 20px;">
    <a href="admin/index.php" class="btn btn-outline-light btn-sm">Admin Login</a>
</div>

<div class="container d-flex justify-content-center align-items-center" style="height: 100vh;">

    <div class="card shadow-lg glass-card" style="width: 430px;">
        <div class="card-body p-4">

            <h3 class="text-center text-white mb-1" style="font-weight: bold;">
                Kogi State Polytechnic
            </h3>
            <h5 class="text-center text-light mb-4">
                Course Registration Portal
            </h5>

            <?php if($error != ""){ ?>
                <div class="alert alert-danger text-center"><?php echo $error; ?></div>
            <?php } ?>

            <form method="POST" action="">

                <div class="mb-3">
                    <label class="form-label text-white">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label text-white">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" name="login" class="btn btn-primary w-100" style="border-radius: 10px;">
                    Login
                </button>

            </form>

            <div class="text-center mt-3">
                <small style="color: #ddd;">
                     Course Registration System
                </small>
            </div>

        </div>
    </div>

</div>

<script>
$(document).ready(function(){
    $(".card").hide().fadeIn(900);
});
</script>

</body>
</html>