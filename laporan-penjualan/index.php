<?php

session_start();

if (!isset($_SESSION["userid"])) {
    header("location: ../auth/login.php");
    exit();
}

require "../config/config.php";
require "../config/functions.php";

$title = "Laporan Penjualan - Bakso Tulang Rangu";
require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";

$penjualan = getData("SELECT * FROM orders ORDER BY placed_on DESC");
?>

<div class="content-wrapper">
  <section class="content pt-4">
    <div class="container-fluid">

      <style>
        .report-header {
          background: linear-gradient(135deg, #1e88e5, #42a5f5);
          color: white;
          border-radius: 12px;
          padding: 30px;
          text-align: center;
          margin-bottom: 25px;
          box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .report-header h2 {
          font-weight: 700;
          margin-bottom: 10px;
        }

        .report-table th {
          background-color: #f5f5f5;
        }

        .btn-cetak {
          float: right;
        }
      </style>

      <div class="report-header">
        <h2>Laporan Penjualan</h2>
        <p>Lihat dan cetak riwayat penjualan dari pelanggan</p>
      </div>

      <div class="card">
        <div class="card-body table-responsive">
          <div class="mb-3">
            <button type="button" class="btn btn-outline-primary btn-sm btn-cetak" data-toggle="modal" data-target="#mdlPeriodeJual">
              <i class="fas fa-print"></i> Cetak Periode
            </button>
          </div>

          <table class="table table-hover table-bordered report-table" id="tbl_jual">
            <thead class="text-center">
              <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Total Produk</th>
                <th>Total Harga</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach($penjualan as $jual): ?>
              <tr class="text-center">
                <td><?= $no++ ?></td>
                <td><?= date("d-m-Y H:i", strtotime($jual['placed_on'])) ?></td>
                <td><?= htmlspecialchars($jual['name']) ?></td>
                <td><?= htmlspecialchars($jual['email']) ?></td>
                <td><?= htmlspecialchars($jual['total_products']) ?></td>
                <td>Rp <?= number_format($jual['total_price'], 0, ',', '.') ?></td>
                <td><span class="badge badge-success"><?= ucfirst($jual['payment_status']) ?></span></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </section>
</div>

<!-- Modal Cetak Periode -->
<div class="modal fade" id="mdlPeriodeJual">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="../report/r-jual.php" method="get" target="_blank">
        <div class="modal-header">
          <h5 class="modal-title">Cetak Laporan Per Periode</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Dari Tanggal</label>
            <input type="date" name="tanggal1" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Sampai Tanggal</label>
            <input type="date" name="tanggal2" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary"><i class="fas fa-print"></i> Cetak</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function() {
  $('#tbl_jual').DataTable({
    "language": {
      "search": "Cari :",
      "zeroRecords": "Tidak ada data ditemukan",
      "info": "Menampilkan _PAGE_ dari _PAGES_ halaman",
      "infoEmpty": "Data tidak tersedia",
      "infoFiltered": "(difilter dari total _MAX_ data)"
    }
  });
});
</script>

<?php require "../template/footer.php"; ?>
