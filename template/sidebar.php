<?php
if (session_status() == PHP_SESSION_NONE) session_start();
require_once(__DIR__ . '/../config/config.php');
// pastikan koneksi dimuat
require (__DIR__ . '/../config/functions.php'); // pastikan fungsi userLogin() dimuat

$user = userLogin(); // panggil hanya sekali
?>

<aside class="main-sidebar sidebar-dark-primary elevation-4" style="height: 100vh; position: fixed; top: 0; left: 0; overflow-y: auto;">
    <!-- Brand Logo -->
    <a href="<?= $main_url ?>dashboard.php" class="brand-link">
        <img src="<?= $main_url ?>asset/image/bakso.png" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">Bakso Tulang Rangu</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= $main_url ?>asset/image/logo.png" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block" style="color : white"><?= 'Fariz' ?></a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <!-- d -->
                <li class="nav-item">
                    <a href="<?= $main_url ?>dashboard.php" class="nav-link ">
                        <i class="nav-icon fas fa-tachometer-alt text-sm"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= $main_url ?>barang" class="nav-link">
                    <i class="nav-icon fas ion-android-cart text-sm"></i>
                        <p>Produk</p>
                    </a>
                </li>
                <!-- Laporan -->
                <li class="nav-header">Laporan</li>
                <li class="nav-item">
                    <a href="<?= $main_url ?>laporan-penjualan" class="nav-link">
                        <i class="nav-icon fas fa-chart-line text-sm"></i>
                        <p>Laporan Penjualan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= $main_url ?>laporan-stok" class="nav-link">
                        <i class="nav-icon fas fa-warehouse text-sm"></i>
                        <p>Laporan Stock</p>
                    </a>
                </li>

                <!-- Pengaturan (khusus level 1) -->
                <li class="nav-item has-treeview">
                    <a href="" class="nav-link">
                        <i class="nav-icon fas fa-cog text-sm"></i>
                        <p>
                            Pengaturan
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= $main_url ?>user/data-user.php" class="nav-link">
                                <i class="far fa-circle nav-icon text-sm"></i>
                                <p>Users</p>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>
