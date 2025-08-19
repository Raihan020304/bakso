<?php

session_start();

if (!isset($_SESSION['userid'])) {
    header("location: ../auth/login.php");
    exit();
}

require "../config/config.php";
require "../config/functions.php";
require "../module/mode-user.php";

if (isset($_GET['id']) && isset($_GET['foto'])) {
    $id = $_GET['id'];
    $foto = $_GET['foto'];

    if (deleteUser($id, $foto)) {
        echo "<script>
                alert('User berhasil dihapus.');
                window.location.href = 'data-user.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal menghapus user.');
                window.location.href = 'data-user.php';
              </script>";
    }
} else {
    echo "<script>
            alert('Parameter tidak lengkap.');
            window.location.href = 'data-user.php';
          </script>";
}
?>
