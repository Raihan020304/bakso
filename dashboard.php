<?php
session_start();

if (!isset($_SESSION['userid'])) {
    header("location: ../auth/login.php");
    exit();
}

require "config/config.php";
require "config/functions.php";

$title = "Dashboard - Bakso";
require "template/header.php";
require "template/navbar.php";
require "template/sidebar.php";

// Ambil data dashboard
$jumlah_produk = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM tbl_barang"));
$jumlah_order = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM orders"));
$jumlah_laporan = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM orders WHERE payment_status = 'success'"));
$q = mysqli_query($koneksi, "SELECT SUM(total_price) AS total FROM orders WHERE payment_status = 'success'");
$d = mysqli_fetch_assoc($q);
$total_penjualan = $d['total'] ?? 0;
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Dashboard</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= $main_url?>dashboard.php">Home</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <div class="content">
    <div class="container-fluid">
        <div class="row">
          <!-- Produk -->
          <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?= $jumlah_produk ?></h3>
                <p>Produk</p>
              </div>
              <div class="icon">
                <i class="ion ion-android-cart"></i>
              </div>
            </div>
          </div>

          <!-- Laporan Penjualan -->
          <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
              <div class="inner">
                <h3><?= $jumlah_laporan ?></h3>
                <p>Laporan Penjualan</p>
              </div>
              <div class="icon">
                <i class="nav-icon fas fa-chart-line"></i>
              </div>
            </div>
          </div>

          <!-- Total Nilai Penjualan -->
          <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
              <div class="inner">
                <h3>Rp <?= number_format($total_penjualan, 0, ',', '.') ?></h3>
                <p>Total Nilai Penjualan</p>
              </div>
              <div class="icon">
                <i class="ion ion-person-stalker"></i>
              </div>
            </div>
          </div>

          <!-- Order -->
          <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
              <div class="inner">
                <h3><?= $jumlah_order ?></h3>
                <p>Order</p>
              </div>
              <div class="icon">
                <i class="ion ion-android-cart"></i>
              </div>
            </div>
          </div>
        </div>
    </div>
</div>

<?php
require "template/footer.php";
?>
