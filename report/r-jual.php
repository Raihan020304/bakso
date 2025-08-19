<?php
session_start();

if (!isset($_SESSION["userid"])) {
    header("location: ../auth/login-admin.php");
    exit();
}

require "../config/config.php";
require "../config/functions.php";

$tanggal1 = $_GET['tanggal1'] ?? '';
$tanggal2 = $_GET['tanggal2'] ?? '';

$dataJual = getData("
    SELECT * FROM orders 
    WHERE placed_on BETWEEN '$tanggal1 00:00:00' AND '$tanggal2 23:59:59'
    ORDER BY placed_on ASC
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 40px;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        .periode {
            text-align: center;
            margin-bottom: 20px;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        table, th, td {
            border: 1px solid #444;
        }

        th, td {
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
        }

        tfoot td {
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>

<h2>Laporan Penjualan<br>Bakso Tulang Rangu</h2>
<p class="periode">Periode: <?= date("d-m-Y", strtotime($tanggal1)) ?> s/d <?= date("d-m-Y", strtotime($tanggal2)) ?></p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>ID Pesanan</th>
            <th>Tanggal</th>
            <th>Nama Pelanggan</th>
            <th class="text-right">Total</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        $totalAll = 0;
        if (!empty($dataJual)) :
            foreach ($dataJual as $jual) :
                $totalAll += $jual['total_price'];
        ?>
        <tr>
            <td class="text-center"><?= $no++ ?></td>
            <td><?= $jual['id'] ?></td>
            <td><?= date("d-m-Y H:i", strtotime($jual['placed_on'])) ?></td>
            <td><?= htmlspecialchars($jual['name']) ?></td>
            <td class="text-right">Rp <?= number_format($jual['total_price'], 0, ',', '.') ?></td>
            <td><?= ucfirst($jual['payment_status']) ?></td>
        </tr>
        <?php endforeach; else: ?>
        <tr>
            <td colspan="6" class="text-center">Tidak ada data penjualan pada periode ini.</td>
        </tr>
        <?php endif; ?>
    </tbody>
    <tfoot>
        <tr>
            <td colspan="4" class="text-right">Total Keseluruhan</td>
            <td class="text-right">Rp <?= number_format($totalAll, 0, ',', '.') ?></td>
            <td></td>
        </tr>
    </tfoot>
</table>

<script>
    window.onload = function() {
        window.print();
    };
</script>

</body>
</html>
