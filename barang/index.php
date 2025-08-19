<?php

session_start();

if (!isset($_SESSION['userid'])) {
    header("location: ../auth/login.php");
    exit();
}

require "../config/config.php";
require "../config/functions.php";

$title = "Barang - Bakso";
require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";

if (isset($_GET['msg'])) {
    $msg = $_GET['msg'];
} else {
    $msg = '';
}


$alertScript = '';

if ($msg == 'deleted') {
    $id_barang = $_GET['id_barang'];
    $gbr = $_GET['gbr'];
    delete($id_barang, $gbr);
    $alertScript = "<script>
        $(document).ready(function(){
            $(document).Toasts('create',{
                title : 'Sukses',
                body : 'Data Barang Berhasil dihapus',
                class : 'bg-success',
                icon : 'fas fa-check-circle'
            });
        });
    </script>";
}

if ($msg == 'inserted') {
    $user = userLogin()['username'];
    $gbrUser = userLogin()['foto'];
    $alertScript = "<script>
        $(document).ready(function(){
            $(document).Toasts('create',{
                title : '$user',
                body : 'Data Barang Berhasil ditambahkan',
                class : 'bg-success',
                img : '../asset/image/$gbrUser',
                position: 'bottomRight',
                autohide: true,
                delay: 5000
            });
        });
    </script>";
}

if ($msg == 'updated') {
    $user = userLogin()['username'];
    $gbrUser = userLogin()['foto'];
    $alertScript = "<script>
        $(document).ready(function(){
            $(document).Toasts('create',{
                title : '$user',
                body : 'Data Barang Berhasil diperbarui',
                class : 'bg-success',
                img : '../asset/image/$gbrUser',
                position: 'bottomRight',
                autohide: true,
                delay: 5000
            });
        });
    </script>";
}


?>

<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0">Produk</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?= $main_url ?>dashboard.php">Home</a></li>
              <li class="breadcrumb-item active">Tambah Produk</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <?php
    
if (isset($alertScript) && $alertScript != '') {
    echo $alertScript;
}
?>

                <div class="card-header">
                <h3 class="card-title"><i class="fas fa-list fa-sm"></i> Data Barang</h3>
                <a href="<?= $main_url ?>barang/form-barang.php" class="mr-2 btn btn-sm btn-primary float-right">
                <i class="fas fa-plus fa-sm"></i> Tambah Barang</a>
                </div>
                <div class="card-body table-responsive p-3">
    <table class="table table-hover text-nowrap" id="tblbarang">
        <thead>
            <tr>
                <th>Gambar</th>
                <th>Id_Barang</th>
                <th>Nama Barang</th>
                <th>Stok</th>
                <th>Harga Jual</th>
                <th style="width: 10%;" class="text-center">Operasi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $barang = getData("SELECT * FROM tbl_barang");
            foreach ($barang as $brg) { 
                ?>
                <tr>
                    <td>
                    <img src="../asset/image/<?= $brg['gambar']?>" alt="gambar barang" class="img-kotak" width="60px">
                    </td>
                    <td><?= $brg['id_barang'] ?></td>
                    <td><?= $brg['nama_barang'] ?></td>
                    <td><?= $brg['stock'] ?></td>
                    <td><?= number_format($brg['harga_jual'],0,',','.') ?></td>
                    <td>
                    <a href="form-barang.php?id_barang=<?= $brg['id_barang']?>&gbr=<?= $brg['gambar'] ?>&msg=editing" class="btn btn-warning btn-sm" 
                    title="edit barang">
    <i class="fas fa-pen"></i>
</a>
                        <a href="?id_barang=<?= $brg['id_barang'] ?>&gbr=<?= $brg['gambar'] ?>&msg=deleted" class="tombol-hapus btn btn-danger btn-sm" 
                    title="hapus barang" >
    <i class="fas fa-trash"></i>
</a>

            </td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>
</div>

            </div>
        </div>
    </section>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  const hapusButtons = document.querySelectorAll('.tombol-hapus');

  hapusButtons.forEach(function (btn) {
    btn.addEventListener('click', function (e) {
      e.preventDefault();

      const id = this.dataset.id;
      const gambar = this.dataset.gambar;

      Swal.fire({
        title: 'Yakin hapus?',
        text: "Data tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          // Redirect ke file PHP untuk proses hapus
          window.location.href = `?id_barang=${id}&gbr=${gambar}&msg=deleted`;
        }
      });
    });
  });
});
</script>
<?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted') :

    
if (isset($_GET['id_barang'])) {
    $id = $_GET['id_barang'];
    $gambar = $_GET['gbr'];

    // (Opsional) Hapus file gambar dari folder
    if (file_exists("../asset/image/$gambar")) {
        unlink("../asset/image//$gambar");
    }

     $query = "DELETE FROM tbl_barang WHERE id_barang = '$id'";
        if (mysqli_query($koneksi, $query)) {
            ?>
<script>
  Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: 'Barang berhasil dihapus.',
    showConfirmButton: false,
    timer: 1500
  });
</script>
            <?php
        } else {
            echo "Gagal menghapus data: " . mysqli_error($koneksi);
            return false;
        }


}
?>
<?php endif; ?>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.5/css/jquery.dataTables.min.css">


<script>
$(document).ready(function() {
  $('#tblbarang').DataTable({
    language: {
      search: "Cari Barang:",
      lengthMenu: "Tampilkan _MENU_ data per halaman",
      zeroRecords: "Data tidak ditemukan",
      info: "Menampilkan halaman _PAGE_ dari _PAGES_",
      infoEmpty: "Data kosong",
      infoFiltered: "(difilter dari total _MAX_ data)"
    }
  });
});

</script>



<?php
require "../template/footer.php";
?>

