<?php

function insert($data){
    global $koneksi;

    $id_barang  = mysqli_real_escape_string($koneksi, $data['id_barang']);
    $nama_barang    = mysqli_real_escape_string($koneksi, $data['nama_barang']);
    $harga_jual = mysqli_real_escape_string($koneksi, $data['harga_jual']);
    $kategori       = mysqli_real_escape_string($koneksi, $data['kategori']);
    $stock      = mysqli_real_escape_string($koneksi, $data['stock']);
    $gambar     = mysqli_real_escape_string($koneksi, $_FILES['image']['nama_barang']);


//upload gambar barang
if ($gambar != null){
    $gambar = uploadimg(null, $id_barang);
} else {
    $gambar = 'default_brg.png';
}

//gambar tidak sesuai validasi 
if ($gambar == '') {
    return false;
}

$sqlBrg = "INSERT INTO tbl_barang VALUE ('$id_barang', '$nama_barang', '$harga_jual', '$kategori', '$stock', '$gambar')";
mysqli_query($koneksi, $sqlBrg);

return mysqli_affected_rows($koneksi);
}

function delete($id, $gbr){
    global $koneksi;

    $sqlDel = "DELETE FROM tbl_barang WHERE id_barang = '$id'";
    mysqli_query($koneksi, $sqlDel);
    if ($gbr != 'default_brg.png') {
        unlink('../asset/image/' . $gbr);
    }
    return mysqli_affected_rows($koneksi);
}

function update($data){
    global $koneksi;

    $id_barang = mysqli_real_escape_string($koneksi, $data['id_barang']);
    $name = mysqli_real_escape_string($koneksi, $data['name']);
    $harga_jual = mysqli_real_escape_string($koneksi, $data['harga_jual']);
    $kategori = mysqli_real_escape_string($koneksi, $data);
    $stock= mysqli_real_escape_string($koneksi, $data['stock']);
    $gbrLama = mysqli_real_escape_string($koneksi, $data['oldImg']);
    $gambar = mysqli_real_escape_string($koneksi, $_FILES['image']['name']);

    if ($gambar != null){
        $url = "index.php";
        if ($gbrLama == 'default_brg.png'){
            $nmgbr = $id_barang;

        } else {
            $nmgbr = $id_barang . '-' . rand(10, 1000);
        }
        $imgBrg = uploadimg(null, $id_barang);
        if ($gbrLama != 'default_brg.png'){
            @unlink('../asset/image/'.$gbrLama);
        }
    } else {
        $imgBrg = $gbrLama;
    }

    mysqli_query($koneksi, "UPDATE tbl_barang SET
    nama_barang = '$name',
    harga_jual = '$harga_jual',
    kategori = '$kategori',
    stock_minimal = $stock,
    gambar = '$imgBrg'
        WHERE id_barang = '$id_barang'
    ");
    
return mysqli_affected_rows($koneksi);
}
?>
