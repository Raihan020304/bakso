<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}


function updatePassword($data) {
    global $koneksi;

    // Pastikan user sudah login
    $user = userLogin();
    if ($user === null) {
        echo "<script>alert('User tidak ditemukan atau belum login');</script>";
        return false;
    }

    // Mengambil data password lama, password baru dan konfirmasi password
    $curPass    = trim(mysqli_real_escape_string($koneksi, $data['curPass']));
    $newPass    = trim(mysqli_real_escape_string($koneksi, $data['newPass']));
    $confPass   = trim(mysqli_real_escape_string($koneksi, $data['confPass']));
    $userActive = $user['username']; // Mendapatkan username dari data user yang login

    // Periksa kecocokan password baru dengan konfirmasi password
    if ($newPass !== $confPass) {
        echo "<script>
                alert('Password gagal diperbarui..');
                document.location.href='?msg=err1';
             </script>";
        return false;
    }

    // Verifikasi password lama
    if (!password_verify($curPass, $user['password'])) {
        echo "<script>
                alert('Password gagal diperbarui..');
                document.location.href='?msg=err2';
             </script>";
        return false;
    } else {
        // Hash password baru
        $pass = password_hash($newPass, PASSWORD_DEFAULT);
        
        // Update password di database
        $query = mysqli_query($koneksi, "UPDATE tbl_user SET password = '$pass' WHERE username = '$userActive'");
        
        // Periksa apakah query berhasil
        if (mysqli_affected_rows($koneksi) > 0) {
            return true; // Password berhasil diperbarui
        } else {
            echo "<script>alert('Gagal memperbarui password.');</script>";
            return false;
        }
    }
}


?>