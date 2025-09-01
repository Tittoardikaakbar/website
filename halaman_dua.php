<?php 
include 'header.php';
session_start();

// cek apakah yang mengakses halaman ini sudah login
$sqluser = $koneksi->query("select * from tbl_admin where id_admin='$_SESSION[id_admin]'");

$datauser = $sqluser->fetch_assoc();

if ($_GET['dua'] == 'penjualan' && $_GET['aksi'] == 'tambah') {
  $klas = 'show menu-toggle';
}elseif ($_GET['dua'] == 'penjualan' && $_GET['aksi'] == 'cekout'){
  $klas = 'show menu-toggle';
}elseif ($_GET['dua'] == 'pembelian' && $_GET['aksi'] == 'tambah'){
  $klas = 'show menu-toggle';
}elseif ($_GET['dua'] == 'pembelian' && $_GET['aksi'] == 'cekout'){
  $klas = 'show menu-toggle';
}else{
  $klas = '';
}
?>


    <!--**********************************
        Main wrapper start
    ***********************************-->
    <!-- <div id="main-wrapper" class="<?php echo $klas; ?>"> -->
    <div id="main-wrapper" class="<?php echo $klas; ?>">

        <!--**********************************
            Nav header start
        ***********************************-->
        <div class="nav-header">
            <a href="?dua=dashboard" class="brand-logo">
                <div>Pimpinan</div>
            </a>

            <div class="nav-control">
                <div class="hamburger">
                    <span class="line"></span><span class="line"></span><span class="line"></span>
                </div>
            </div>
        </div>
        <!--**********************************
            Nav header end
        ***********************************-->

        <!--**********************************
            Header start
        ***********************************-->
        <div class="header">
            <div class="header-content">
                <nav class="navbar navbar-expand">
                    <div class="collapse navbar-collapse justify-content-between">
                        <div class="header-left">
                        </div>

                        <ul class="navbar-nav header-right">
                            <li class="nav-item dropdown header-profile">
                                <a class="nav-link" href="#" role="button" data-toggle="dropdown">
                                    <i class="mdi mdi-account"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a href="?dua=admin&aksi=ubah&id_admin=<?php echo $datauser['id_admin'] ?>" class="dropdown-item">
                                        <i class="icon-user"></i>
                                        <span class="ml-2">Profile </span>
                                    </a>
                                    <a href="logout.php" class="dropdown-item">
                                        <i class="icon-key"></i>
                                        <span class="ml-2">Logout </span>
                                    </a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>
        </div>
        <!--**********************************
            Header end ti-comment-alt
        ***********************************-->

        <!--**********************************
            Sidebar start
        ***********************************-->
        <div class="quixnav">
            <div class="quixnav-scroll">
                <ul class="metismenu" id="menu">
                    <li class="nav-label first">Main Menu</li>
                    <li><a href="?dua=dashboard" aria-expanded="false"><i class="icon fas fa-border-all"></i><span class="nav-text">Dashboard</span></a></li>
                    </li>
                    <li><a href="?dua=kegiatan" aria-expanded="false"><i class="fa fa-file"></i><span class="nav-text">Kegiatan</span></a></li>
                    <li><a href="?dua=kinerja" aria-expanded="false"><i class="fa fa-bar-chart"></i><span class="nav-text">Kinerja</span></a></li>
                </ul>
            </div>


        </div>
        <!--**********************************
            Sidebar end
        ***********************************-->

        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <!-- row -->
            <div class="container-fluid">
                <?php 
                error_reporting(0); 
                $dua = $_GET['dua'];
                $aksi = $_GET['aksi'];
                if ($dua == "dashboard") {
                    if ($aksi == "") {
                        include "dua/dashboard/dashboard.php";
                    }
                }if ($dua == "admin") {
                    if ($aksi == "") {
                        include "dua/admin/admin.php";
                    }elseif ($aksi=="tambah") {
                        include "dua/admin/tambah.php";
                    }elseif ($aksi=="ubah") {
                        include "dua/admin/ubah.php";
                    }elseif ($aksi=="hapus") {
                        include "dua/admin/hapus.php";
                    }
                }if ($dua == "kehadiran") {
                    if ($aksi == "") {
                        include "dua/kehadiran/kehadiran.php";
                    }elseif ($aksi=="tambah") {
                        include "dua/kehadiran/tambah.php";
                    }elseif ($aksi=="ubah") {
                        include "dua/kehadiran/ubah.php";
                    }elseif ($aksi=="hapus") {
                        include "dua/kehadiran/hapus.php";
                    }elseif ($aksi=="masuk") {
                        include "dua/kehadiran/masuk.php";
                    }elseif ($aksi=="pulang") {
                        include "dua/kehadiran/pulang.php";
                    }
                }if ($dua == "kegiatan") {
                    if ($aksi == "") {
                        include "dua/kegiatan/kegiatan.php";
                    }elseif ($aksi=="tambah") {
                        include "dua/kegiatan/tambah.php";
                    }elseif ($aksi=="ubah") {
                        include "dua/kegiatan/ubah.php";
                    }elseif ($aksi=="hapus") {
                        include "dua/kegiatan/hapus.php";
                    }
                }if ($dua == "historikegiatan") {
                    if ($aksi == "") {
                        include "dua/historikegiatan/historikegiatan.php";
                    }elseif ($aksi=="tambah") {
                        include "dua/historikegiatan/tambah.php";
                    }elseif ($aksi=="ubah") {
                        include "dua/historikegiatan/ubah.php";
                    }elseif ($aksi=="hapus") {
                        include "dua/historikegiatan/hapus.php";
                    }
                }if ($dua == "kinerja") {
                    if ($aksi == "") {
                        include "dua/kinerja/kinerja.php";
                    }elseif ($aksi=="tambah") {
                        include "dua/kinerja/tambah.php";
                    }elseif ($aksi=="ubah") {
                        include "dua/kinerja/ubah.php";
                    }elseif ($aksi=="hapus") {
                        include "dua/kinerja/hapus.php";
                    }
                }if ($dua == "pegawai") {
                    if ($aksi == "") {
                        include "dua/pegawai/pegawai.php";
                    }elseif ($aksi=="tambah") {
                        include "dua/pegawai/tambah.php";
                    }elseif ($aksi=="ubah") {
                        include "dua/pegawai/ubah.php";
                    }elseif ($aksi=="hapus") {
                        include "dua/pegawai/hapus.php";
                    }
                }if ($dua == "bidang") {
                    if ($aksi == "") {
                        include "dua/bidang/bidang.php";
                    }elseif ($aksi=="tambah") {
                        include "dua/bidang/tambah.php";
                    }elseif ($aksi=="ubah") {
                        include "dua/bidang/ubah.php";
                    }elseif ($aksi=="hapus") {
                        include "dua/bidang/hapus.php";
                    }
                }
                ?>
            </div>
        </div>
  <?php include 'footer.php'; ?>