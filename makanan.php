<?php
session_start();

if (!isset($_SESSION['userid'])) {
    header("location: ../auth/login.php");
    exit();
}

require "config/config.php";
require "config/functions.php";

if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    if ($_GET['aksi'] == 'tambah') {
        $_SESSION['keranjang'][$id] = ($_SESSION['keranjang'][$id] ?? 0) + 1;
    } elseif ($_GET['aksi'] == 'kurang') {
        if (isset($_SESSION['keranjang'][$id])) {
            $_SESSION['keranjang'][$id]--;
            if ($_SESSION['keranjang'][$id] <= 0) {
                unset($_SESSION['keranjang'][$id]);
            }
        }
    }
    header("Location: makanan.php");
    exit();
}

$bakso    = mysqli_query($koneksi, "SELECT * FROM tbl_barang WHERE kategori = 'Bakso' ORDER BY nama_barang ASC");
$mie_ayam = mysqli_query($koneksi, "SELECT * FROM tbl_barang WHERE kategori = 'Mie Ayam' ORDER BY nama_barang ASC");
$minuman  = mysqli_query($koneksi, "SELECT * FROM tbl_barang WHERE kategori = 'Minuman' ORDER BY nama_barang ASC");

$title = "Menu Makanan";
require "template-customer/header-customer.php";
require "template-customer/sidebar-customer.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= $title ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <style>
    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: sans-serif;
      transition: all 0.3s ease;
    }

    .custom-sidebar {
      width: 220px;
      height: 100vh;
      background: linear-gradient(180deg, #2196f3, #1e88e5);
      color: #fff;
      position: fixed;
      top: 0;
      left: 0;
      overflow-y: auto;
      transition: transform 0.3s ease;
      z-index: 999;
    }

    .custom-sidebar.closed {
      transform: translateX(-220px);
    }

    .sidebar-header {
      padding: 30px 20px 10px;
      text-align: center;
    }

    .brand-logo {
      width: 60px;
      border-radius: 50%;
      margin-bottom: 10px;
    }

    .brand-name {
      font-size: 18px;
      font-weight: bold;
    }

    .sidebar-menu ul {
      list-style: none;
      padding: 0;
      margin: 20px 0;
    }

    .sidebar-menu li {
      margin-bottom: 10px;
    }

    .sidebar-menu a {
      display: flex;
      align-items: center;
      padding: 10px 20px;
      color: white;
      text-decoration: none;
      transition: all 0.2s ease;
    }

    .sidebar-menu a:hover {
      background-color: rgba(255, 255, 255, 0.15);
      padding-left: 25px;
    }

    .sidebar-menu i {
      margin-right: 12px;
      width: 20px;
      text-align: center;
    }

    .sidebar-toggle-btn {
      position: fixed;
      top: 20px;
      left: 220px;
      background: #ffffff;
      border: none;
      color: #1e88e5;
      padding: 10px 12px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      z-index: 1000;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    body.sidebar-closed .sidebar-toggle-btn {
      left: 20px;
    }

    .content-wrapper {
      margin-left: 220px;
      padding: 20px;
      transition: margin-left 0.3s ease;
    }

    body.sidebar-closed .content-wrapper {
      margin-left: 0;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
      .custom-sidebar {
        transform: translateX(-220px);
      }

      .custom-sidebar.closed {
        transform: translateX(0);
      }

      .sidebar-toggle-btn {
        left: 20px;
      }

      body.sidebar-closed .sidebar-toggle-btn {
        left: 20px;
      }

      .content-wrapper {
        margin-left: 0;
      }
    }
  </style>
</head>
<body></body>

<!-- MAIN CONTAINER -->
<div class="main-content">
  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <h3 class="text-center mb-3">Menu Makanan & Minuman</h3>
      </div>
    </section>

    <section class="content">
      <div class="container">

<style>
  .product-grid {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 20px;
  }

  .product-card {
      background: #ffffff;
      border-radius: 16px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
      overflow: hidden;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      width: 200px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      min-height: 330px;
  }

  .product-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
  }

  .product-card img {
      width: 100%;
      height: 150px;
      object-fit: cover;
      border-bottom: 1px solid #eee;
  }

  .product-body {
      padding: 15px;
      text-align: center;
      flex-grow: 1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
  }

  .product-title {
      font-size: 16px;
      font-weight: 600;
      margin-bottom: 8px;
      color: #333;
  }

  .product-price {
      color: #e74c3c;
      font-weight: bold;
      font-size: 15px;
      margin-bottom: 12px;
  }

  .qty-control {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
  }

  .qty-control a {
      background-color: #1e88e5;
      color: #fff;
      font-size: 16px;
      font-weight: bold;
      border: none;
      border-radius: 50%;
      width: 34px;
      height: 34px;
      display: flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      transition: background 0.2s ease;
  }

  .qty-control a:hover {
      background-color: #1565c0;
  }

  .qty-control span {
      font-weight: bold;
      font-size: 15px;
      color: #333;
      min-width: 20px;
      text-align: center;
  }

  .section-title {
      margin-top: 40px;
      margin-bottom: 10px;
      font-weight: 700;
      color: #1e88e5;
      font-size: 20px;
      border-left: 5px solid #1e88e5;
      padding-left: 10px;
  }

  .main-content {
      margin-left: px;
      transition: margin-left 0.3s ease;
  }

  body.sidebar-closed .content-wrapper {
  margin-left: 0 !important;
}

.content-wrapper {
  margin-left: 240px;
  transition: margin-left 0.3s ease;
  padding: 20px;
  background-color: #f7f9fc;
  min-height: 100vh;
}


  .floating-cart-btn {
    position: fixed;
    bottom: 30px;
    right: 30px;
    background-color: #1e88e5;
    color: white;
    border-radius: 50%;
    padding: 15px 18px;
    font-size: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    z-index: 999;
    text-decoration: none;
  }

  .floating-cart-btn .cart-count {
    position: absolute;
    top: -5px;
    right: -5px;
    background: red;
    font-size: 11px;
    font-weight: bold;
    color: white;
    padding: 3px 6px;
    border-radius: 50%;
  }

  .floating-cart-btn:hover {
    background-color: #1565c0;
  }
</style>

<?php
function tampilkan_kategori($judul, $result, $keranjang) {
    global $main_url;
    echo "<div class='section-title'>$judul</div>";
    echo "<div class='product-grid'>";
    while ($row = mysqli_fetch_assoc($result)) {
        $gambar = !empty($row['gambar']) && file_exists("asset/image/" . $row['gambar'])
            ? $main_url . "asset/image/" . $row['gambar']
            : $main_url . "asset/image/default.png";
        $jumlah = $keranjang[$row['id_barang']] ?? 0;
        echo "
        <div class='product-card'>
            <img src='$gambar' alt='{$row['nama_barang']}'>
            <div class='product-body'>
                <div class='product-title'>{$row['nama_barang']}</div>
                <div class='product-price'>Rp " . number_format($row['harga_jual'], 0, ',', '.') . "</div>
                <div class='qty-control'>
                    <a href='?aksi=kurang&id={$row['id_barang']}'>−</a>
                    <span>$jumlah</span>
                    <a href='?aksi=tambah&id={$row['id_barang']}'>+</a>
                </div>
            </div>
        </div>
        ";
    }
    echo "</div>";
}

$keranjang = $_SESSION['keranjang'];
tampilkan_kategori("Bakso", $bakso, $keranjang);
tampilkan_kategori("Mie Ayam", $mie_ayam, $keranjang);
tampilkan_kategori("Minuman", $minuman, $keranjang);
?>

<?php $jumlah_item = array_sum($_SESSION['keranjang']); ?>
<a href="keranjang.php" class="floating-cart-btn">
  <i class="fas fa-shopping-cart"></i>
  <?php if ($jumlah_item > 0): ?>
    <span class="cart-count"><?= $jumlah_item ?></span>
  <?php endif; ?>
</a>

      </div>
    </section>
  </div>
</div>

<?php require "template-customer/footer-customer.php"; ?>
