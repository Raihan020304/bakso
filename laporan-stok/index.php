<?php

session_start();

if (!isset($_SESSION["userid"])) {
    header("location: ../auth/login.php");
    exit();
}

require "../config/config.php";
require "../config/functions.php";


$title = "Laporan - Bakso Tulang Rangu";
require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";

$stokbarang= getData("SELECT * FROM tbl_barang");

?>

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Stok Barang</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= $main_url ?>dashboard.php">Home</a></li>
              <li class="breadcrumb-item active">Stok</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-list fa-sm"></i> Stok </h3>
              <a href="<?= $main_url ?>report/r-stok.php" class="btn btn-sm btn-outline-primary float-right" target="_blank"><i class="fas fa-print"> Cetak</i></a>
            </div>
            <div class="card-body table-responsive p-3">
    <table class="table table-hover text-nowrap" id="tbl_jual">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Satuan</th>
                <th class="text-center">Jumlah Stok</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach($stokbarang as $stock){ ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $stock['nama_barang'] ?></td>
                <td><?= $stock['kategori'] ?></td>
                <td class="text-center"><?= $stock['stock'] ?></td>
                <td>
    <?php
    if ($stock['stock'] <= 0) {
        echo "<span class='badge badge-danger'>Stok Habis</span>";
    } else {
        echo "<span class='badge badge-success'>Tersedia</span>";
    }
    ?>
</td>

            </tr>
            <?php
            }
            ?>
        </tbody>
            </table>
            </div>
        </div>
        </div>
    </section>

<?php

require "../template/footer.php";

?>