<?php
session_start();

if (!isset($_SESSION["userid"])) {
    header("location: ../auth/login-admin.php");
    exit();
}

require "../config/config.php";
require "../config/functions.php";

$stokbarang = getData("SELECT * FROM tbl_barang");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok</title>
</head>
<body>
    <h2 style="text-align: center;">Laporan Stok <br>Pepes Hj. Ika</h2>
    <hr>
    <table border="1" cellspacing="0" cellpadding="8" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Satuan</th>
                <th>Jumlah Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $totalAll = 0;
            foreach ($stokbarang as $stock) {
                echo "<tr>
                    <td>{$no}</td>
                    <td>{$stock['nama_barang']}</td>
                    <td>{$stock['kategori']}</td>
                    <td>{$stock['stock']}</td>
                </tr>";
                $totalAll += $stock['stock'];
                $no++;
            }
            ?>
            <tr>
                <td colspan="4" align="right"><strong>Total Stok:          <?= number_format($totalAll, 0, ',', '.') ?></strong></td>
            </tr>
        </tbody>
    </table>
</body>
</html>