<?php
session_start();

if (!isset($_SESSION['userid'])) {
    header("location: ../auth/login.php");
    exit();
}

require "../config/config.php";
require "../config/functions.php";

$title  = "Produk - Bakso";
require "../template/header.php";
require "../template/navbar.php";
require "../template/sidebar.php";

$alert = '';
$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
$id_barang = isset($_GET['id_barang']) ? mysqli_real_escape_string($koneksi, $_GET['id_barang']) : '';

if ($msg != '') {
    $sqlEdit = getData("SELECT * FROM tbl_barang WHERE id_barang = '$id_barang'");
    $barang = $sqlEdit[0];
}

if (isset($_POST['simpan'])) {
    if ($msg !== '') {
        if (update($_POST)) {
            echo "<script>document.location.href = 'index.php?msg=updated';</script>";
        } else {
            echo "<script>document.location.href = 'index.php';</script>";
        }
    } else {
        if (insertBarang($_POST)) {
    echo "<script>document.location.href = 'index.php?msg=inserted';</script>";
        } else {
            $alert = '<div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                        <h5><i class="icon fas fa-ban"></i> Gagal!</h5>
                        Produk gagal ditambahkan.
                      </div>';
        }
    }
}

?>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6"><h1 class="m-0">Produk</h1></div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="<?= $main_url ?>dashboard.php">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= $main_url ?>barang">Produk</a></li>
                        <li class="breadcrumb-item active"><?= $msg != '' ? 'Edit Produk' : 'Tambah Produk' ?></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="card">
                <form action="" method="post" enctype="multipart/form-data">
                    <?= $alert ?>
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-pen fa-sm"></i> <?= $msg != '' ? 'Edit Barang' : 'Input Produk' ?></h3>
                        <button type="submit" name="simpan" class="btn btn-primary btn-sm float-right">
                            <i class="fas fa-save"></i> Simpan</button>
                        <button type="reset" class="btn btn-danger btn-sm float-right mr-1">
                            <i class="fas fa-times"></i> Hapus</button>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-8 mb-3 pr-3">
                                <div class="form-group">
                                    <label for="id_barang">Id Barang</label>
                                    <input type="text" name="id_barang" class="form-control"
                                           id="barcode" value="<?= $msg != '' ? $barang['id_barang'] : '' ?>"
                                           placeholder="id_barang" autocomplete="off" autofocus required>
                                </div>
                                <div class="form-group">
                                    <label for="nama_barang">Nama</label>
                                    <input type="text" name="nama_barang" class="form-control"
                                           id="nama_barang" placeholder="nama barang"
                                           value="<?= $msg != '' ? $barang['nama_barang'] : '' ?>"
                                           autocomplete="off" required>
                                </div>
                                <div class="form-group">
                                    <label for="harga_jual">Harga Jual</label>
                                    <input type="number" name="harga_jual" class="form-control"
                                           id="harga_jual" placeholder="Rp 0"
                                           value="<?= $msg != '' ? $barang['harga_jual'] : '' ?>"
                                           autocomplete="off" required>
                                </div>

                                <div class="form-group">
                                    <label for="harga_jual">Kategori</label>
                                   <select name="kategori" id="kategori" class="form-control" required>
                                    <?php
                                    if ($msg != "") {
                                        $kategori = ["Bakso", "Mie Ayam", "Minuman"];
                                        foreach ($kategori as $kat) {
                                            if ($barang['kategori'] == $kat) { ?>
                                            <option value="<?= $kat ?>" selected><? $kat ?></option>
                                            <?php }else{ ?>
                                            <option value="<?= $kat ?>"><?= $kat ?></option>
                                        <?php
                                        }
                                            }
                                        }else { ?>
                                            <option value="">--Kategori--</option>
                                             <option value="Bakso">Bakso</option>
                                              <option value="Mie Ayam">Mie Ayam</option>
                                               <option value="Minuman">Minuman</option>
                                               <?php
                                        }
                                        ?>
                                    
                                   </select>
                                </div>

                                <div class="form-group">
                                    <label for="stock">Stok</label>
                                    <input type="text" name="stock" class="form-control"
                                           id="stock" value="<?= $msg != '' ? $barang['stock'] : '' ?>"
                                           placeholder="0" required>
                                </div>
                            </div>
                            <div class="col-lg-4 text-center px-3">
                                <input type="hidden" name="gambar_lama" value="<?= ($msg != '' && !empty($barang['gambar'])) ? htmlspecialchars($barang['gambar']) : 'default_brg.png' ?>">

                                <?php 
                                    $gambar_tampil = ($msg != '' && !empty($barang['gambar'])) ? $barang['gambar'] : 'default_brg.png'; 
                                ?>
                                <img src="<?= $main_url ?>asset/image/<?= htmlspecialchars($gambar_tampil) ?>" class="profile-user-img mb-3 mt-4" alt="Gambar Barang">
                                
                                <input type="file" class="form-control" name="image" accept=".jpg,.jpeg,.png,.gif">
                                <span class="text-sm">Tipe file gambar JPG | PNG | GIF</span>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</div>

<?php require "../template/footer.php"; ?>
