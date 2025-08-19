<?php
if (session_status() == PHP_SESSION_NONE) session_start();
require_once(__DIR__ . '/../config/config.php');
require (__DIR__ . '/../config/functions.php');

require "template-customer/header-customer.php";

$user = userLogin();
$jumlah_keranjang = array_sum($_SESSION['keranjang'] ?? []);
?>

<!-- SIDEBAR -->
<aside id="customSidebar" class="custom-sidebar">
  <div class="sidebar-header text-center">
    <img src="<?= $main_url ?>asset/image/bakso.png" alt="Logo" class="brand-logo">
    <div class="brand-name">Bakso Tulang Rangu</div>
  </div>

  <nav class="sidebar-menu">
    <ul>
      <li><a href="<?= $main_url ?>dashboard-user.php"><i class="fas fa-home"></i> Dashboard</a></li>
      <li><a href="<?= $main_url ?>makanan.php"><i class="fas fa-bowl-food"></i> Menu</a></li>
      <li>
        <a href="<?= $main_url ?>keranjang.php">
          <i class="fas fa-shopping-cart"></i> Keranjang
          <?php if ($jumlah_keranjang > 0): ?>
            <span style="
              background: red;
              color: white;
              font-size: 12px;
              padding: 2px 8px;
              border-radius: 12px;
              margin-left: 8px;
              font-weight: bold;
            "><?= $jumlah_keranjang ?></span>
          <?php endif; ?>
        </a>
      </li>
      <li><a href="<?= $main_url ?>pesanan.php"><i class="fas fa-receipt"></i> Pesanan Saya</a></li>
      <li><a href="<?= $main_url ?>auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </nav>
</aside>

<!-- TOGGLE BUTTON -->
<button id="toggleSidebarBtn" class="sidebar-toggle-btn">
  <i class="fas fa-bars"></i>
</button>

<!-- SCRIPT -->
<script>
  const toggleBtn = document.getElementById('toggleSidebarBtn');
  const sidebar = document.getElementById('customSidebar');
  const body = document.body;

  toggleBtn.addEventListener('click', () => {
    sidebar.classList.toggle('closed');
    body.classList.toggle('sidebar-closed');
  });
</script>

<!-- STYLE -->
<style>
  /* SIDEBAR */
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

  /* TOGGLE BUTTON */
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

  /* CONTENT SHIFT */
  body:not(.sidebar-closed) .content-wrapper {
    margin-left: 220px;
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

    body:not(.sidebar-closed) .content-wrapper {
      margin-left: 0;
    }
  }
</style>
