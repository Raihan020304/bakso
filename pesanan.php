<?php
session_start();
require "config/config.php";
require "config/functions.php";

if (!isset($_SESSION['userid'])) {
    header("Location: auth/login.php");
    exit();
}

$title = "Pesanan Saya";
$user_id = $_SESSION['userid'];
$user = userLogin();

require "template-customer/header-customer.php";
require "template-customer/sidebar-customer.php";

$orders = mysqli_query($koneksi, "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY placed_on DESC");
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
  
<!-- CONTENT -->
<div class="content-wrapper">
  <section class="content pt-4">
    <div class="container" style="max-width: 1100px;">
      <h3 class="mb-4 text-center font-weight-bold">Riwayat Pesanan</h3>

      <style>
        .order-card {
          background: #ffffff;
          border-radius: 12px;
          padding: 20px;
          margin-bottom: 20px;
          box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .order-card h5 {
          font-size: 18px;
          font-weight: bold;
          color: #1e88e5;
          margin-bottom: 10px;
        }

        .order-detail {
          font-size: 14px;
          color: #444;
          margin-bottom: 6px;
        }

        .order-status {
          font-weight: 600;
          padding: 6px 12px;
          border-radius: 8px;
          display: inline-block;
          font-size: 13px;
        }

        .pending {
          background-color: #ffe0b2;
          color: #2e7d32;
        }

        .completed {
          background-color: #c8e6c9;
          color: #2e7d32;
        }

        .failed {
          background-color: #ffcdd2;
          color: #c62828;
        }

        .no-order {
          background: #e3f2fd;
          padding: 20px;
          text-align: center;
          border-radius: 12px;
          font-size: 16px;
          color: #1565c0;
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

      <?php if (mysqli_num_rows($orders) == 0): ?>
        <div class="no-order">
          Belum ada pesanan yang dibuat.
        </div>
      <?php else: ?>
        <?php while ($order = mysqli_fetch_assoc($orders)) : ?>
          <div class="order-card">
            <h5>#<?= $order['id'] ?> • <?= date('d M Y H:i', strtotime($order['placed_on'])) ?></h5>
            <div class="order-detail"><strong>Nama:</strong> <?= htmlspecialchars($order['name']) ?></div>
            <div class="order-detail"><strong>Alamat:</strong> <?= htmlspecialchars($order['address']) ?></div>
            <div class="order-detail"><strong>Produk:</strong> <?= htmlspecialchars($order['total_products']) ?></div>
            <div class="order-detail"><strong>Total:</strong> Rp <?= number_format($order['total_price'], 0, ',', '.') ?></div>
            <div class="order-detail"><strong>Pembayaran:</strong> <?= $order['method'] ?></div>
            <div class="order-detail">
              <strong>Status:</strong>
              <span class="order-status 
                <?= $order['payment_status'] === 'completed' ? 'completed' : 
                    ($order['payment_status'] === 'failed' ? 'failed' : 'pending') ?>">
                <?= ucfirst($order['payment_status']) ?>
              </span>
            </div>
          </div>
        <?php endwhile; ?>
      <?php endif; ?>
    </div>
  </section>
</div>

<?php require "template-customer/footer-customer.php"; ?>
