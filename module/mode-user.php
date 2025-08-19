<?php

function insert($data){
    global $koneksi;

    $username   = strtolower(mysqli_real_escape_string($koneksi, $data['username']));
    $name       = strtolower(mysqli_real_escape_string($koneksi, $data['name']));
    $password   = strtolower(mysqli_real_escape_string($koneksi, $data['password']));
    $level      = strtolower(mysqli_real_escape_string($koneksi, $data['level']));
    $gambar     = strtolower(mysqli_real_escape_string($koneksi, $_FILES['image']['name']));


    $pass   = password_hash($password, PASSWORD_DEFAULT);

    $cekUsername    = mysqli_query($koneksi, "SELECT username FROM tbl_user WHERE username = '$username'");
    if (mysqli_num_rows($cekUsername) > 0) {
        echo '<script>
                alert("username sudah terpakai, user baru gagal diregistrasi !");
            </script>';
    return false;
    }

    if ($gambar != null) {
        $gambar = uploadimg();
    } else {
        $gambar = 'default.png';
    }

    // gambar tidak sesuai validasi
    if ($gambar == '') {
        return false;
    }

    $sqlUser    = "INSERT INTO tbl_user VALUE (null, '$username', '$name', '$pass', '$level', '$gambar')";
    mysqli_query($koneksi, $sqlUser);

    return mysqli_affected_rows($koneksi);
}  

function deleteUser($id, $foto){
    global $koneksi;

    $sqlDel  = "DELETE FROM tbl_user WHERE userid = $id";
    mysqli_query($koneksi, $sqlDel);
    if ($foto != 'default.png'){
        unlink('../asset/image/' .$foto);
    }

    return mysqli_affected_rows($koneksi);
}

function selectUser1($level){
    $result = null;
    if ($level == 1) {
        $result = "selected";
    }
    return $result;
}

function selectUser2($level){
    $result = null;
    if ($level == 2) {
        $result = "selected";
    }
    return $result;
}

function selectUser3($level){
    $result = null;
    if ($level == 3) {
        $result = "selected";
    }
    return $result;
}

function UpdateUser($data){
    global $koneksi;

    $iduser     = strtolower(mysqli_real_escape_string($koneksi, $data['id']));
    $username   = strtolower(mysqli_real_escape_string($koneksi, $data['username']));
    $name       = strtolower(mysqli_real_escape_string($koneksi, $data['name']));
    $level      = strtolower(mysqli_real_escape_string($koneksi, $data['level']));
    $gambar     = strtolower(mysqli_real_escape_string($koneksi, $_FILES['image']['name']));
    $fotoLama   = strtolower(mysqli_real_escape_string($koneksi, $data['oldimg']));

    // cek username sekarang
    $queryUsername  = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE userid = $iduser");
    $dataUsername   = mysqli_fetch_assoc($queryUsername);
    $curUsername    = $dataUsername['username'];

    // cek username baru
    $newUsername    = mysqli_query($koneksi, "SELECT username FROM tbl_user WHERE username = '$username'");

    if ($username !== $curUsername) {
        if (mysqli_num_rows($newUsername)) {
            echo "<script>
            alert(' username sudah terpakai, update data user gagal ! ');
            document.location.href = 'data-user.php';
            </script>";
            return false;
        }
    }

    // cek gambar
    if ($gambar != null) {
        $url     = "data-user.php";
        $imgUser = uploadimg($url);
        if ($fotoLama != 'default.png') {
            @unlink('../asset/image' . $fotoLama);
        } 
    } else {
        $imgUser = $fotoLama;
    }

    mysqli_query($koneksi, "UPDATE tbl_user SET
                            username    = '$username',
                            name    = '$name',
                            level    = '$level',
                            foto    = '$imgUser'
                            WHERE userid = $iduser
                            ");
    
    return mysqli_affected_rows($koneksi);
}  


?>