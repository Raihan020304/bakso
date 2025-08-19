<?php
session_start();

if (!isset($_SESSION['userid'])) {
    header("location: ../auth/login.php");
    exit();
}

require "config/config.php";
require "config/functions.php";

$user = userLogin();
$title = "Dashboard - Bakso";
$jumlah_keranjang = array_sum($_SESSION['keranjang'] ?? []);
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

<!-- SIDEBAR -->
<aside id="customSidebar" class="custom-sidebar">
  <div class="sidebar-header">
    <img src="<?= $main_url ?>asset/image/bakso.png" alt="Logo" class="brand-logo">
    <div class="brand-name">Bakso Tulang Rangu</div>
  </div>
  <nav class="sidebar-menu">
    <ul>
      <li><a href="dashboard-user.php"><i class="fas fa-home"></i> Dashboard</a></li>
      <li><a href="makanan.php"><i class="fas fa-bowl-food"></i> Menu</a></li>
      <li>
        <a href="keranjang.php">
          <i class="fas fa-shopping-cart"></i> Keranjang
          <?php if ($jumlah_keranjang > 0): ?>
            <span style="background:red;color:white;font-size:12px;padding:2px 8px;border-radius:12px;margin-left:8px;font-weight:bold;"><?= $jumlah_keranjang ?></span>
          <?php endif; ?>
        </a>
      </li>
      <li><a href="pesanan.php"><i class="fas fa-receipt"></i> Pesanan Saya</a></li>
      <li><a href="auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </nav>
</aside>

<!-- TOGGLE -->
<button id="toggleSidebarBtn" class="sidebar-toggle-btn">
  <i class="fas fa-bars"></i>
</button>

<!-- CONTENT -->
<div class="content-wrapper">
  <section class="content pt-4">
    <div class="container" style="max-width: 900px; margin: 0 auto; padding: 0 15px;">


      <style>
        .dashboard-welcome {
          background: #1976d2;
          color: white;
          border-radius: 16px;
          padding: 30px 25px;
          text-align: center;
          margin-bottom: 30px;
          box-shadow: 0 4px 16px rgba(0,0,0,0.1);
        }

        .dashboard-welcome .hero-icon {
          font-size: 64px;
          margin-bottom: 15px;
        }

        .dashboard-welcome h2 {
          font-weight: 600;
          margin-bottom: 10px;
        }

        .dashboard-welcome p {
          font-size: 15px;
          opacity: 0.95;
        }

        .action-grid {
          display: flex;
          gap: 20px;
          flex-wrap: wrap;
          justify-content: center;
        }

        .action-card {
          flex: 1 1 260px;
          background: #fff;
          border-radius: 12px;
          padding: 25px;
          text-align: center;
          box-shadow: 0 4px 12px rgba(0,0,0,0.06);
          transition: 0.2s ease-in-out;
        }

        .action-card:hover {
          transform: translateY(-4px);
          box-shadow: 0 6px 16px rgba(0,0,0,0.1);
        }

        .action-card i {
          font-size: 48px;
          color: #f57c00;
          margin-bottom: 15px;
        }

        .action-card h5 {
          margin: 10px 0 5px;
          font-weight: 600;
          font-size: 18px;
        }

        .action-card p {
          font-size: 14px;
          color: #666;
        }
      </style>

      <div class="dashboard-welcome">
        <div class="hero-icon">🍜</div>
        <h2>Hai, <?= htmlspecialchars($user['name']) ?> </h2>
        <p>Selamat datang di <strong>Bakso Tulang Rangu</strong>.<br>Silakan pilih aksi yang ingin kamu lakukan.</p>
      </div>

      <div class="action-grid">
        <div class="action-card">
          <i class="fas fa-utensils"></i>
          <h5>Pesan Makanan</h5>
          <p>Lihat menu bakso, mie ayam, dan lainnya</p>
          <a href="makanan.php" class="btn btn-sm btn-primary">Lihat Menu</a>
        </div>

        <div class="action-card">
          <i class="fas fa-shopping-cart"></i>
          <h5>Keranjang</h5>
          <p>Lihat pesanan yang sedang kamu pilih</p>
          <a href="keranjang.php" class="btn btn-sm btn-success">Buka Keranjang</a>
        </div>

        <div class="action-card">
          <i class="fas fa-receipt"></i>
          <h5>Pesanan Saya</h5>
          <p>Riwayat & status pemesanan kamu</p>
          <a href="pesanan.php" class="btn btn-sm btn-warning">Lihat Pesanan</a>
        </div>
      </div>

    </div>
  </section>
</div>

<script>
  const toggleBtn = document.getElementById('toggleSidebarBtn');
  const sidebar = document.getElementById('customSidebar');
  const body = document.body;

  toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('closed');
    body.classList.toggle('sidebar-closed');
  });
</script>

</body>
</html>
