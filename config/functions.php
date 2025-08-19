<?php

if (!function_exists('uploadimg')) {
    function uploadimg($url = null, $name = null)
    {
        // Periksa apakah file ada di $_FILES
        if (!isset($_FILES['image']) || $_FILES['image']['error'] != 0) {
            if ($url != null) {
                echo '<script>
                    alert("Tidak ada file yang diupload, data gagal diupdate !");
                    document.location.href = "'. $url . '";
                </script>';
                die();
            } else {
                echo '<script>
                    alert("Tidak ada file yang diupload, data gagal ditambahkan !");
                </script>';
                return false;
            }
        }

        $namafile   = $_FILES['image']['name'];
        $ukuran     = $_FILES['image']['size'];
        $tmp        = $_FILES['image']['tmp_name'];

        // Validasi file gambar yang boleh diupload
        $ekstensiGambarValid = ['jpg', 'jpeg', 'png', 'gif'];
        $ekstensiGambar = explode('.', $namafile);
        $ekstensiGambar = strtolower(end($ekstensiGambar));

        if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
            if ($url != null) {
                echo '<script>
                    alert("File yang anda upload bukan gambar, data gagal diupdate !");
                    document.location.href = "'. $url . '";
                </script>';
                die();
            } else {
                echo '<script>
                    alert("File yang anda upload bukan gambar, data gagal ditambahkan !");
                </script>';
                return false;
            }
        }

        // Validasi ukuran gambar max 1 MB
        if ($ukuran > 1000000) {
            if ($url != null) {
                echo '<script>
                    alert("Ukuran gambar melebihi 1 MB, Data gagal diupdate !");
                    document.location.href = "'. $url . '";
                </script>';
                die();
            } else {
                echo '<script>
                    alert("Ukuran gambar tidak boleh melebihi 1 MB");
                </script>';
                return false;
            }
        }

        $namaFileBaru = rand(10, 1000) . '-' . $namafile;

        // Pindahkan file yang diupload ke folder tujuan
        move_uploaded_file($tmp, '../asset/image/' . $namaFileBaru);
        return $namaFileBaru;
    }
}

if (!function_exists('getData')) {
    function getData($sql) {
        global $koneksi;

        // Menjalankan query SQL
        $result = mysqli_query($koneksi, $sql);

        $rows = [];  // Array untuk menampung hasil query

        // Mengambil semua baris data dari query hasil dan memasukkannya ke dalam array
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }

        // Mengembalikan array hasil query
        return $rows;
    }
}

if (!function_exists('userLogin')) {
    function userLogin() {
        global $koneksi;

        if (!isset($_SESSION['userid'])) {
            echo "<script>alert('User tidak ditemukan atau belum login');</script>";
            return null;
        }

        $userId = $_SESSION['userid'];
        $query = mysqli_query($koneksi, "SELECT * FROM tbl_user WHERE userid = '$userId'");

        if (!$query) {
            die('Query error: ' . mysqli_error($koneksi));
        }

        if (mysqli_num_rows($query) > 0) {
            return mysqli_fetch_assoc($query);
        } else {
            echo "<script>alert('User tidak ditemukan di database');</script>";
            return null;
        }
    }
}
if (!function_exists('insertBarang')) {
    function insertBarang($data) {
        global $koneksi;
    
        // 1. Dapatkan ID terakhir
        $result = mysqli_query($koneksi, "SELECT MAX(id_barang) AS id_terakhir FROM tbl_barang");
        $dataId = mysqli_fetch_assoc($result);
        $idTerakhir = $dataId['id_terakhir'];
    
        // 2. Generate ID baru
        if ($idTerakhir) {
            $angkaTerakhir = (int)substr($idTerakhir, 3);
            $angkaBaru = $angkaTerakhir + 1;
            $id_barang = 'BG-' . str_pad($angkaBaru, 3, '0', STR_PAD_LEFT);
        } else {
            $id_barang = 'BG-001';
        }
    
        // 3. Ambil input dari user
        $nama_barang = mysqli_real_escape_string($koneksi, htmlspecialchars($data['nama_barang']));
        $harga_jual  = mysqli_real_escape_string($koneksi, htmlspecialchars($data['harga_jual']));
        $kategori    = mysqli_real_escape_string($koneksi, htmlspecialchars($data['kategori']));
        $stock       = mysqli_real_escape_string($koneksi, htmlspecialchars($data['stock']));
    
        // 4. Upload gambar
        $gambar = uploadimg();
        if (!$gambar) {
            return false;
        }
    
        // 5. Insert ke database
        $query = "INSERT INTO tbl_barang (id_barang, nama_barang, harga_jual, kategori, stock, gambar)
                  VALUES ('$id_barang', '$nama_barang', '$harga_jual', '$kategori', '$stock', '$gambar')";
    
        return executeQuery($koneksi, $query);
    }

    function update($data)
    {
        global $koneksi;
    
        $id_barang    = mysqli_real_escape_string($koneksi, $data['id_barang']);
        $nama_barang = mysqli_real_escape_string($koneksi, $data['nama_barang']);
        $harga_jual  = mysqli_real_escape_string($koneksi, $data['harga_jual']);
        $kategori       = mysqli_real_escape_string($koneksi, $data['kategori']);
        $stock       = mysqli_real_escape_string($koneksi, $data['stock']);
        $gambar_lama = isset($data['oldImg']) ? mysqli_real_escape_string($koneksi, $data['oldImg']) : '';


        
        if ($_FILES['gambar']['error'] === 4) {
            $gambar = $gambar_lama;
        } else {
            $gambar = uploadimg();
            if (!$gambar) return false;
        }        
        
        $query = "UPDATE tbl_barang SET 
                    nama_barang = '$nama_barang',
                    harga_jual = '$harga_jual',
                    kategori    = '$kategori',
                    stock = '$stock',
                    gambar = '$gambar'
                  WHERE id_barang = '$id_barang'";
    
        return mysqli_query($koneksi, $query);
    }
    

function executeQuery($koneksi, $query) {
    // Eksekusi query
    if (mysqli_query($koneksi, $query)) {
        return mysqli_affected_rows($koneksi);
    } else {
        echo "Error: " . mysqli_error($koneksi);
        return false;
    }
}
}

if (!function_exists('omset')) {
    function omset() {
        global $koneksi;

        $query = mysqli_query($koneksi, "SELECT SUM(total_price) AS total FROM orders WHERE payment_status = 'selesai'");
        $data = mysqli_fetch_assoc($query);
        $total = $data['total'] ?? 0;

        return number_format($total, 0, ',', '.');
    }
}


?>
