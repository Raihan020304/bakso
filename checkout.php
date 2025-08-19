<?php
session_start();
require "config/config.php";
require "config/functions.php";

if (!isset($_SESSION['userid'])) {
    header("Location: auth/login.php");
    exit();
}

if (!isset($_SESSION['keranjang']) || count($_SESSION['keranjang']) == 0) {
    echo "<script>
        window.onload = function() {
            Swal.fire({
                icon: 'info',
                title: 'Keranjang kosong!',
                text: 'Silakan tambahkan makanan terlebih dahulu.',
                confirmButtonText: 'OK',
                allowOutsideClick: false
            }).then(() => {
                window.location.href = 'makanan.php';
            });
        };
    </script>";
    exit();
}

$user_id = $_SESSION['userid'];
$keranjang = $_SESSION['keranjang'];
$user = userLogin();

$total_products = "";
$total_price = 0;

foreach ($keranjang as $id => $qty) {
    $result = mysqli_query($koneksi, "SELECT * FROM tbl_barang WHERE id_barang = '$id'");
    $row = mysqli_fetch_assoc($result);
    $total_products .= $row['nama_barang'] . " ($qty), ";
    $total_price += $row['harga_jual'] * $qty;
}

$showSuccess = false;
$showError = false;

if (isset($_POST['submit'])) {
    $name    = mysqli_real_escape_string($koneksi, $_POST['name']);
    $number  = mysqli_real_escape_string($koneksi, $_POST['number']);
    $email   = mysqli_real_escape_string($koneksi, $_POST['email']);
    $method  = $_POST['method'] ?? 'QRIS';
    $bank    = $_POST['bank'] ?? '';
    $address = mysqli_real_escape_string($koneksi, $_POST['address']);
    $placed_on = date("Y-m-d H:i:s");

    if ($method === 'Transfer' && $bank !== '') {
        $method .= " - $bank";
    }

    $query = "INSERT INTO orders (user_id, name, number, email, method, address, total_products, total_price, placed_on, payment_status)
              VALUES ('$user_id', '$name', '$number', '$email', '$method', '$address', '$total_products', '$total_price', '$placed_on', 'success')";

    if (mysqli_query($koneksi, $query)) {
        // ✅ Kurangi stok tiap barang yang dipesan
        foreach ($keranjang as $id_barang => $qty) {
            $cek = mysqli_query($koneksi, "SELECT stock FROM tbl_barang WHERE id_barang = '$id_barang'");
            $data = mysqli_fetch_assoc($cek);
            if ($data && $data['stock'] >= $qty) {
                mysqli_query($koneksi, "UPDATE tbl_barang SET stock = stock - $qty WHERE id_barang = '$id_barang'");
            }
        }

        unset($_SESSION['keranjang']);
        $showSuccess = true;
    } else {
        $showError = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa, #c3cfe2);
        }

        .checkout-wrapper {
            max-width: 600px;
            margin: 60px auto;
            padding: 40px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .checkout-wrapper h2 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 600;
            color: #2c3e50;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            font-weight: 500;
            margin-bottom: 6px;
            display: block;
            color: #333;
        }

        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 12px;
            background-color: #fdfdfd;
            font-size: 15px;
            transition: border-color 0.3s;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #1e88e5;
        }

        button[type="submit"] {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background-color: #1e88e5;
            color: white;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
            margin-top: 10px;
        }

        button[type="submit"]:hover {
            background-color: #1565c0;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 25px;
            color: #1e88e5;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .back-btn:hover {
            color: #1565c0;
        }

        .order-summary {
            margin-bottom: 25px;
            padding: 15px;
            background: #f0f7ff;
            border-left: 5px solid #1e88e5;
            border-radius: 12px;
        }

        .order-summary span {
            font-size: 20px;
            font-weight: bold;
            color: #e74c3c;
        }

        .qris-box {
            text-align: center;
            margin-top: 10px;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: 12px;
            border: 1px solid #eee;
        }

        .qris-image {
            width: 180px;
            margin-bottom: 10px;
        }

        .qris-desc {
            font-size: 14px;
            color: #555;
        }

        .d-none { display: none; }

        @media screen and (max-width: 600px) {
            .checkout-wrapper {
                margin: 40px 20px;
                padding: 30px;
            }
        }
    </style>
</head>
<body>

<div class="checkout-wrapper">
    <a href="makanan.php" class="back-btn">← Kembali ke Menu</a>
    <h2>Checkout Pesanan</h2>

    <div class="order-summary">
        <strong>Total Belanja:</strong><br>
        <span>Rp <?= number_format($total_price, 0, ',', '.') ?></span>
    </div>

    <form method="post">
        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="name" value="<?= $user['name'] ?? '' ?>" required>
        </div>
        <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="number" required>
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" value="<?= $user['email'] ?? '' ?>" required>
        </div>

        <div class="form-group">
            <label>Pilih Transaksi</label>
            <select name="method" id="payment-method" required>
                <option value="QRIS" selected>QRIS (Scan Barcode)</option>
                <option value="Transfer">Transfer Bank</option>
            </select>
        </div>

        <div class="form-group d-none" id="bank-group">
            <label>Pilih Bank</label>
            <select name="bank" id="bank">
                <option value="">-- Pilih Bank --</option>
                <option value="BCA">BCA - xxxxxxx</option>
                <option value="BRI">BRI - xxxxxxx</option>
                <option value="Mandiri">Mandiri - xxxxxxx</option>
                <option value="BNI">BNI - xxxxxxx</option>
            </select>
        </div>

        <div class="form-group" id="qris-group">
            <label>Scan QRIS</label>
            <div class="qris-box">
                <img src="asset/image/frame.png" alt="QRIS" class="qris-image">
                <p class="qris-desc">Silakan scan barcode ini menggunakan aplikasi pembayaran digital yang mendukung QRIS.</p>
            </div>
        </div>

        <div class="form-group">
            <label>Alamat Lengkap</label>
            <textarea name="address" rows="4" required></textarea>
        </div>
        <button type="submit" name="submit">Proses Pesanan</button>
    </form>
</div>

<?php if ($showSuccess): ?>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Pesanan berhasil dibuat!',
        confirmButtonText: 'OK',
        allowOutsideClick: false
    }).then(() => {
        window.location.href = 'pesanan.php';
    });
</script>
<?php elseif ($showError): ?>
<script>
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: 'Gagal menyimpan pesanan. Silakan coba lagi.',
        confirmButtonText: 'OK',
        allowOutsideClick: false
    });
</script>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const methodSelect = document.getElementById('payment-method');
    const qrisGroup = document.getElementById('qris-group');
    const bankGroup = document.getElementById('bank-group');

    methodSelect.addEventListener('change', function () {
        if (this.value === 'QRIS') {
            qrisGroup.classList.remove('d-none');
            bankGroup.classList.add('d-none');
        } else {
            qrisGroup.classList.add('d-none');
            bankGroup.classList.remove('d-none');
        }
    });
});
</script>

</body>
</html>
