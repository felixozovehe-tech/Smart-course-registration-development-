<?php
session_start();
include("../includes/db.php");

$error = "";

// Admin login process
if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Simple admin authentication (no hashing as requested)
    $query = mysqli_query($conn, "SELECT * FROM admins WHERE username='$username' AND password='$password'");

    if(mysqli_num_rows($query) > 0){
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid admin credentials";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body style="background:linear-gradient(rgba(0,0,0,0.7),rgba(0,0,0,0.7)), url('../assets/images/admin-bg.jpg'); background-size:cover; height:100vh;">

<div class="container d-flex justify-content-center align-items-center" style="height:100vh;">

    <div class="card shadow-lg" style="width:420px; border-radius:15px;">
        <div class="card-body p-4">

            <h3 class="text-center mb-4" style="font-weight:bold;">Admin Panel Login</h3>

            <?php if($error != ""){ ?>
                <div class="alert alert-danger text-center"><?php echo $error; ?></div>
            <?php } ?>

            <form method="POST" action="">

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" name="login" class="btn btn-dark w-100">Login</button>

            </form>

            <div class="text-center mt-3">
                <small style="color:gray;">Smart Course Registration System Admin</small>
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
