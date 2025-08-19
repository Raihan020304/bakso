<?php
session_start();
require "config/config.php";
require "config/functions.php";

$title = "Keranjang - Bakso";
require "template-customer/header-customer.php";
// require "template-customer/navbar-customer.php";
require "template-customer/sidebar-customer.php";

if (!isset($_SESSION['userid'])) {
    header("location: auth/login.php");
    exit();
}

if (!isset($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

if (isset($_GET['tambah'])) {
    $id = $_GET['tambah'];
    $_SESSION['keranjang'][$id] = ($_SESSION['keranjang'][$id] ?? 0) + 1;
    header("Location: keranjang.php");
    exit();
}

if (isset($_GET['hapus']) && $_GET['hapus'] !== "all") {
    unset($_SESSION['keranjang'][$_GET['hapus']]);
    header("Location: keranjang.php");
    exit();
}

if (isset($_GET['hapus']) && $_GET['hapus'] === "all") {
    $_SESSION['keranjang'] = [];
    header("Location: keranjang.php");
    exit();
}

$items = [];
$total = 0;

if (!empty($_SESSION['keranjang'])) {
    $escaped_ids = array_map(function ($id) use ($koneksi) {
        return "'" . mysqli_real_escape_string($koneksi, $id) . "'";
    }, array_keys($_SESSION['keranjang']));

    $ids_sql = implode(",", $escaped_ids);
    $query = mysqli_query($koneksi, "SELECT * FROM tbl_barang WHERE id_barang IN ($ids_sql)");

    while ($row = mysqli_fetch_assoc($query)) {
        $id = $row['id_barang'];
        if (!isset($_SESSION['keranjang'][$id])) continue;
        $jumlah = $_SESSION['keranjang'][$id];
        $subtotal = $row['harga_jual'] * $jumlah;
        $row['jumlah'] = $jumlah;
        $row['subtotal'] = $subtotal;
        $items[] = $row;
        $total += $subtotal;
    }
}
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
<body>
    
</body>
<!-- Content -->
<div class="content-wrapper">
    <section class="content pt-4">
        <div class="container" style="max-width: 1250px;">
            <h3 class="mb-4 font-weight-bold text-center">Keranjang Belanja</h3>

            <?php if (empty($items)) : ?>
                <div class="alert alert-info text-center">Keranjang Anda kosong.</div>
            <?php else : ?>
<style>
  .cart-card {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 6px 16px rgba(0,0,0,0.04);
      padding: 15px 20px;
      margin-bottom: 16px;
      flex-wrap: wrap;
  }

  .cart-card img {
      width: 70px;
      height: 70px;
      object-fit: cover;
      border-radius: 12px;
      margin-right: 16px;
  }

  .cart-info {
      flex: 1;
      display: flex;
      align-items: center;
  }

  .cart-info-details {
      display: flex;
      flex-direction: column;
  }

  .cart-info-details h5 {
      margin: 0;
      font-size: 16px;
      font-weight: 600;
      color: #2c3e50;
  }

  .cart-info-details small {
      color: #888;
      font-size: 14px;
      margin-top: 4px;
  }

  .cart-price {
      text-align: right;
      min-width: 120px;
  }

  .cart-price .harga {
      font-size: 16px;
      font-weight: bold;
      color: #e74c3c;
  }

  .cart-price .btn {
      margin-top: 6px;
  }

  .total-box {
      text-align: right;
      font-size: 20px;
      font-weight: bold;
      color: #1e88e5;
      margin-top: 30px;
      margin-bottom: 10px;
  }

  .cart-actions {
      display: flex;
      flex-wrap: wrap;
      justify-content: flex-end;
      gap: 10px;
      margin-bottom: 40px;
  }

  .cart-actions .btn {
      border-radius: 8px;
      padding: 8px 20px;
  }

  @media (max-width: 576px) {
      .cart-card {
          flex-direction: column;
          align-items: flex-start;
      }

      .cart-price {
          width: 100%;
          text-align: left;
          margin-top: 10px;
      }

      .total-box {
          text-align: center;
      }

      .cart-actions {
          justify-content: center;
      }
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

</style>

<?php foreach ($items as $item): 
    $gambar = !empty($item['gambar']) && file_exists("asset/image/" . $item['gambar']) 
        ? $main_url . "asset/image/" . $item['gambar']
        : $main_url . "asset/image/default.png";
?>
    <div class="cart-card">
        <div class="cart-info">
            <img src="<?= $gambar ?>" alt="<?= $item['nama_barang'] ?>">
            <div class="cart-info-details">
                <h5><?= $item['nama_barang'] ?></h5>
                <small><?= $item['jumlah'] ?> × Rp <?= number_format($item['harga_jual'], 0, ',', '.') ?></small>
            </div>
        </div>
        <div class="cart-price">
            <div class="harga">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></div>
            <a href="?hapus=<?= $item['id_barang'] ?>" class="btn btn-sm btn-outline-danger">Hapus</a>
        </div>
    </div>
<?php endforeach; ?>

<div class="total-box">
    Total Belanja: Rp <?= number_format($total, 0, ',', '.') ?>
</div>

<div class="cart-actions">
    <a href="?hapus=all" class="btn btn-outline-danger" onclick="return confirm('Hapus semua item dari keranjang?')">Hapus Semua</a>
    <a href="makanan.php" class="btn btn-outline-primary">Tambah Menu</a>
    <a href="checkout.php" class="btn btn-success">Checkout</a>
</div>

            <?php endif; ?>
        </div>
    </section>
</div>

<?php require "template-customer/footer-customer.php"; ?>
