<?php
session_start();


require "../config/config.php"; // koneksi database

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = mysqli_real_escape_string($koneksi, $_POST['password']);

    $query = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE username = '$username'");
    if (mysqli_num_rows($query) === 1) {
        $user = mysqli_fetch_assoc($query);

        if (password_verify($password, $user['password'])) {
            // Set session sesuai level
            if ($user['level'] == 1) {
                // Admin
                $_SESSION['userid'] = $user['userid'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['level'] = 1;
                header("Location: ../dashboard.php");
                exit();
            } elseif ($user['level'] == 2) {
                // User
                $_SESSION['userid'] = $user['userid'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['level'] = 2;
                header("Location: ../dashboard-user.php");
                exit();
            } else {
                echo "<script>alert('Level tidak dikenali.');</script>";
            }
        } else {
            echo "<script>alert('Password salah!');</script>";
        }
    } else {
        echo "<script>alert('Username tidak ditemukan!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Login | Bakso Tulang Rangu</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../asset/AdminLTE-3.2.0/AdminLTE-3.2.0AdminLTE-3.2.0/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="../asset/AdminLTE-3.2.0/AdminLTE-3.2.0/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="../asset/AdminLTE-3.2.0/AdminLTE-3.2.0/dist/css/adminlte.min.css">
  <link rel="shortcut icon" href="../asset/img/cart.png" type="image/x-icon">
  <style>
    body {
      background-image: url('../asset/image/bg-login-bakso.jpg');
      background-size: cover;
      background-position: center;
    }
  </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <a href="#" class="h1"><b>Bakso Tulang Rangu</b></a>
    </div>
    <div class="card-body">
      <p class="login-box-msg">Sign in untuk memulai sesi</p>
      <form action="" method="post">
        <div class="input-group mb-3">
          <input type="text" name="username" class="form-control" placeholder="Username" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-user"></span></div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-lock"></span></div>
          </div>
        </div>
        <div class="mb-3">
          <button type="submit" name="login" class="btn btn-primary btn-block">Sign In</button>
          <a href="register.php" class="btn btn-secondary btn-block">Register</a>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="../asset/AdminLTE-3.2.0/plugins/jquery/jquery.min.js"></script>
<script src="../asset/AdminLTE-3.2.0/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../asset/AdminLTE-3.2.0/dist/js/adminlte.min.js"></script>
</body>
</html>
