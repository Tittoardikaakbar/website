<?php
include 'header.php';
session_start();

// cek apakah yang mengakses halaman ini sudah login
$sqluser = $koneksi->query("select * from siswa where id_siswa='$_SESSION[id_siswa]'");

$datauser = $sqluser->fetch_assoc();

if ($_GET['satu'] == 'penjualan' && $_GET['aksi'] == 'tambah') {
    $klas = 'show menu-toggle';
} elseif ($_GET['satu'] == 'penjualan' && $_GET['aksi'] == 'cekout') {
    $klas = 'show menu-toggle';
} elseif ($_GET['satu'] == 'pembelian' && $_GET['aksi'] == 'tambah') {
    $klas = 'show menu-toggle';
} elseif ($_GET['satu'] == 'pembelian' && $_GET['aksi'] == 'cekout') {
    $klas = 'show menu-toggle';
} else {
    $klas = '';
}
?>



<!--**********************************
        Main wrapper start
    ***********************************-->
<!-- <div id="main-wrapper" class="<?php echo $klas; ?>"> -->
<div id="main-wrapper" class="<?php echo $klas; ?>">

    <!--**********************************
            Sidebar end
        ***********************************-->

    <!--**********************************
            Content body start
        ***********************************-->
    <div class="content-body" style="background-image: url('bg.jpg');
    background-position: center center;
    background-attachment: fixed;
    background-repeat: no-repeat;
    background-size: cover;">
        <!-- row -->
        <div class="container-fluid">
            <?php
            error_reporting(0);
            $satu = $_GET['satu'];
            $aksi = $_GET['aksi'];
            if ($satu == "dashboard") {
                if ($aksi == "") {
                    include "satu/dashboard/dashboard.php";
                }
            }
            if ($satu == "admin") {
                if ($aksi == "") {
                    include "satu/admin/admin.php";
                } elseif ($aksi == "tambah") {
                    include "satu/admin/tambah.php";
                } elseif ($aksi == "ubah") {
                    include "satu/admin/ubah.php";
                } elseif ($aksi == "hapus") {
                    include "satu/admin/hapus.php";
                }
            }
            if ($satu == "kehadiran") {
                if ($aksi == "") {
                    include "satu/kehadiran/kehadiran.php";
                } elseif ($aksi == "tambah") {
                    include "satu/kehadiran/tambah.php";
                } elseif ($aksi == "ubah") {
                    include "satu/kehadiran/ubah.php";
                } elseif ($aksi == "hapus") {
                    include "satu/kehadiran/hapus.php";
                } elseif ($aksi == "masuk") {
                    include "satu/kehadiran/masuk.php";
                } elseif ($aksi == "pulang") {
                    include "satu/kehadiran/pulang.php";
                }
            }
            if ($satu == "kegiatan") {
                if ($aksi == "") {
                    include "satu/kegiatan/kegiatan.php";
                } elseif ($aksi == "tambah") {
                    include "satu/kegiatan/tambah.php";
                } elseif ($aksi == "ubah") {
                    include "satu/kegiatan/ubah.php";
                } elseif ($aksi == "hapus") {
                    include "satu/kegiatan/hapus.php";
                }
            }
            if ($satu == "historikehadiran") {
                if ($aksi == "") {
                    include "satu/historikehadiran/historikehadiran.php";
                } elseif ($aksi == "tambah") {
                    include "satu/historikehadiran/tambah.php";
                } elseif ($aksi == "ubah") {
                    include "satu/historikehadiran/ubah.php";
                } elseif ($aksi == "hapus") {
                    include "satu/historikehadiran/hapus.php";
                }
            }
            if ($satu == "historikegiatan") {
                if ($aksi == "") {
                    include "satu/historikegiatan/historikegiatan.php";
                } elseif ($aksi == "tambah") {
                    include "satu/historikegiatan/tambah.php";
                } elseif ($aksi == "ubah") {
                    include "satu/historikegiatan/ubah.php";
                } elseif ($aksi == "hapus") {
                    include "satu/historikegiatan/hapus.php";
                }
            }
            if ($satu == "kinerja") {
                if ($aksi == "") {
                    include "satu/kinerja/kinerja.php";
                } elseif ($aksi == "tambah") {
                    include "satu/kinerja/tambah.php";
                } elseif ($aksi == "ubah") {
                    include "satu/kinerja/ubah.php";
                } elseif ($aksi == "hapus") {
                    include "satu/kinerja/hapus.php";
                }
            }
            if ($satu == "kegiatan2") {
                if ($aksi == "") {
                    include "satu/kegiatan2/kegiatan2.php";
                } elseif ($aksi == "tambah") {
                    include "satu/kegiatan2/tambah.php";
                } elseif ($aksi == "ubah") {
                    include "satu/kegiatan2/ubah.php";
                } elseif ($aksi == "hapus") {
                    include "satu/kegiatan2/hapus.php";
                }
            }
            if ($satu == "historikegiatan2") {
                if ($aksi == "") {
                    include "satu/historikegiatan2/historikegiatan2.php";
                } elseif ($aksi == "tambah") {
                    include "satu/historikegiatan2/tambah.php";
                } elseif ($aksi == "ubah") {
                    include "satu/historikegiatan2/ubah.php";
                } elseif ($aksi == "hapus") {
                    include "satu/historikegiatan2/hapus.php";
                }
            }
            ?>
        </div>
    </div>
    <?php include 'footer.php'; ?>