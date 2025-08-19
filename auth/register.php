<?php
require "../config/config.php";
$alert = "";

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $name     = mysqli_real_escape_string($koneksi, $_POST['name']);
    $level    = 2; // 1: admin, 2: user/pelanggan

    // Cek username sudah ada atau belum
    $cek = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE username='$username'");
    if (mysqli_num_rows($cek) > 0) {
        $alert = "Username sudah digunakan!";
    } else {
        $query = mysqli_query($koneksi, "INSERT INTO tbl_user (username, password, name, level) 
                                         VALUES ('$username', '$password', '$name', '$level')");
        if ($query) {
            echo "<script>
                    alert('Registrasi berhasil! Silakan login.');
                    window.location.href = 'login.php';
                  </script>";
            exit;
        } else {
            $alert = "Registrasi gagal. Silakan coba lagi.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Bakso Tulang Rangu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="<?= $main_url ?>asset/AdminLTE-3.2.0/AdminLTE-3.2.0/plugins/fontawesome-free/css/all.min.css">
    <!-- icheck bootstrap -->
    <link rel="stylesheet" href="<?= $main_url ?>asset/AdminLTE-3.2.0/AdminLTE-3.2.0/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- AdminLTE -->
    <link rel="stylesheet" href="<?= $main_url ?>asset/AdminLTE-3.2.0/AdminLTE-3.2.0/dist/css/adminlte.min.css">
    <link rel="shortcut icon" href="<?= $main_url ?>asset/image/bg-login-bakso.jpg" type="image/x-icon">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: url('background-login.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Inter', sans-serif;
        }

        .register-box {
            width: 400px;
            margin: 80px auto;
        }

        .card {
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: #007bff;
            color: white;
            border-radius: 12px 12px 0 0;
        }

        .btn-primary {
            background-color: #007bff;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .form-control {
            border-radius: 8px;
        }

        .alert {
            font-size: 14px;
        }
    </style>
</head>
<body class="hold-transition login-page">

<div class="register-box">
    <div class="card">
        <div class="card-header text-center">
            <h4><b>Register</b> Bakso Tulang Rangu</h4>
        </div>
        <div class="card-body">
            <?php if ($alert): ?>
                <div class="alert alert-danger"><?= $alert ?></div>
            <?php endif; ?>
            <form action="" method="post">
                <div class="mb-3">
                    <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required>
                </div>
                <div class="mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Username" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <div class="mb-3">
                    <button type="submit" name="register" class="btn btn-primary btn-block">Daftar</button>
                </div>
                <div class="text-center">
                    <a href="login.php">← Sudah punya akun?</a>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- AdminLTE JS -->
<script src="<?= $main_url ?>asset/AdminLTE-3.2.0/plugins/jquery/jquery.min.js"></script>
<script src="<?= $main_url ?>asset/AdminLTE-3.2.0/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= $main_url ?>asset/AdminLTE-3.2.0/dist/js/adminlte.min.js"></script>
</body>
</html>
