<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: ../../../index.php?session=expired");
    exit();
}

include('../../../access.php')
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>SIGERCEP</title>

    <!-- Icon Shortcut -->
    <link rel="shortcut icon" href="../../../dist/img/rs.png">
    <!-- Style CSS -->
    <link rel="stylesheet" href="../../../dist/css/style.css">
    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Ionicons -->
    <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css" />
    <!-- daterange picker -->
    <link rel="stylesheet" href="../../../plugins/daterangepicker/daterangepicker.css">
    <!-- iCheck for checkboxes and radio inputs -->
    <link rel="stylesheet" href="../../../plugins/icheck-bootstrap/icheck-bootstrap.min.css">
    <!-- Bootstrap Color Picker -->
    <link rel="stylesheet" href="../../../plugins/bootstrap-colorpicker/css/bootstrap-colorpicker.min.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="../../../plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="../../../plugins/select2/css/select2.min.css">
    <link rel="stylesheet" href="../../../plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css">
    <!-- Bootstrap4 Duallistbox -->
    <link rel="stylesheet" href="../../../plugins/bootstrap4-duallistbox/bootstrap-duallistbox.min.css">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KK94CHFLLe+nY2dmCWGMq91rCGa5gtU4mk92HdvYe+M/SXH301p5ILy+dN9+nJOZ" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ENjdO4Dr2bkBIFxQpeoTz1HIcje39Wm4jDKdf19U8gI4ddQ3GYNS7NTKfAdVQSZe" crossorigin="anonymous"></script>
    <!-- BS Stepper -->
    <link rel="stylesheet" href="../../../plugins/bs-stepper/css/bs-stepper.min.css">
    <!-- dropzonejs -->
    <link rel="stylesheet" href="../../../plugins/dropzone/min/dropzone.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="../../../dist/css/adminlte.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="../../../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="../../../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="../../../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <!-- Sweat Alert -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.css">

    <style>
        .dropdown-menu {
            text-align: center;
        }

        .dropdown-menu .dropdown-item {
            display: flex;
            justify-content: center;
            align-items: center;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Left navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
            </ul>

            <!-- Right navbar links -->
            <ul class="navbar-nav ml-auto">
                <!-- Notifications Dropdown Menu -->
                <li class="nav-item dropdown">
                    <a class="nav-link" data-toggle="dropdown" href="#">
                        <i class="far fa-user"></i>
                        <?php echo $_SESSION['nama'] . ' | ' . $_SESSION['level']; ?> </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                        <div class="dropdown-divider"></div>
                        <a href="../../../logout.php" class="dropdown-item">
                            <i class="fas fa-arrow-right mr-2"></i>Log Out
                        </a>
                    </div>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <a href="../../../index.php" class="brand-link">
                <img src="../../../dist/img/rs.png" alt="Logo Hamori" class="brand-image" style="border-style: solid 1px white" />
                <span class="brand-text font-weight">SIGERCEP</span>
            </a>
            <!-- Brand Logo -->

            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar Menu -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <li class="nav-header">Menu</li>

                        <?php if ($menu['komplain']) : ?>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-wrench"></i>
                                    <p>
                                        Komplain
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="../../komplain/ipsrs/komplain-ipsrs.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>IPSRS</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="../../komplain/outsourcing-vendor/outsourcing-vendor.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Outsourcing & Vendor</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="../../komplain/kesehatan-lingkungan/kesehatan-lingkungan.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Kesehatan Lingkungan</p>
                                        </a>
                                    </li>
                                    <!-- <li class="nav-item">
                                        <a href="../../komplain/makanan/komplain-makanan.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Makanan</p>
                                        </a>
                                    </li> -->
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if ($menu['reservasi']) : ?>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-paperclip"></i>
                                    <p>
                                        Reservasi
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="../../reservasi/ruangan/reservasi-ruangan.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Ruangan</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="../../reservasi/kendaraan/reservasi-kendaraan.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Kendaraan</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if ($menu['desain_grafis']) : ?>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-palette"></i>
                                    <p>
                                        Desain Grafis
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="../../desain-grafis/desain-grafis.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Desain Grafis</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if ($menu['k3rs']) : ?>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-radiation"></i>
                                    <p>
                                        K3RS
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="../../kecelakaan-kerja/kecelakaan-kerja.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Kecelakaan Kerja</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if ($menu['komite_mutu']) : ?>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-leaf"></i>
                                    <p>
                                        Komite Mutu
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="../../komite-mutu/mutu/mutu.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Mutu</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="../../komite-mutu/bank-spo/bank-spo.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Bank SPO</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="../../komite-mutu/manajemen-risiko/manajemen-resiko.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Manajemen Resiko</p>
                                        </a>
                                    </li>
                                    <!-- <li class="nav-item">
                                        <a href="../../komite-mutu/pengajuan-dokumen/pengajuan-dokumen.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Pengajuan Dokumen</p>
                                        </a>
                                    </li> -->
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if ($menu['komite_medik']) : ?>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-laptop-medical"></i>
                                    <p>
                                        Komite Medik
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="../../komite-medik/komite-medik.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Komite Medik</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if ($menu['sdm_hukum']) : ?>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-balance-scale"></i>
                                    <p>
                                        SDM & Hukum
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="../../sdm-hukum/utw/utw.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>UTW</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="../../sdm-hukum/struktur-organisasi/struktur-organisasi.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Struktur Organisasi</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="../../sdm-hukum/peraturan-perusahaan/peraturan-perusahaan.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Peraturan Perusahaan</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="../../sdm-hukum/surat-keputusan/surat-keputusan.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Surat Keputusan</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="../../sdm-hukum/buku-panduan/buku-panduan.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Buku Panduan Mandatory Training</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if ($menu['pengadaan_aset']) : ?>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-warehouse"></i>
                                    <p>
                                        Pengadaan & Aset
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="../../pengadaan-aset/peminjaman-aset/peminjaman-aset.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Peminjaman Aset</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="../../pengadaan-aset/pengembalian-aset/pengembalian-aset.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Pengembalian Aset</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="../../pengadaan-aset/pemindahan-aset/pemindahan-aset.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Pemindahan Aset</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="../../pengadaan-aset/laporan-aset-rusak/laporan-aset-rusak.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Laporan Aset Rusak</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if ($menu['kesiapan_ambulance']) : ?>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-notes-medical"></i>
                                    <p>
                                        Kesiapan Ambulance
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="../../kesiapan-ambulance/kesiapan-ambulance.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Kesiapan Ambulance</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if ($menu['toner']) : ?>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-print"></i>
                                    <p>
                                        Toner
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="../../toner/toner.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Toner</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if ($menu['visitasi']) : ?>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-paper-plane"></i>
                                    <p>
                                        Visitasi
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="../../visitasi/visitasi.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Visitasi</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if ($menu['peminjaman']) : ?>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-hand-holding"></i>
                                    <p>
                                        Peminjaman
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="../../peminjaman/peminjaman.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Peminjaman</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <?php if ($menu['hardware']) : ?>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-server"></i>
                                    <p>
                                        Hardware
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="../../form-ceklis/hardware.php" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Hardware</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        <?php endif; ?>
                </nav>
                <!-- /.sidebar-menu -->
            </div>
            <!-- /.sidebar -->
        </aside>
        <!-- /.main-sidebar -->

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-12">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="../../../index.php">Home</a></li>
                                <li class="breadcrumb-item active">SDM & Hukum</li>
                            </ol>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <!-- left column -->
                        <div class="col-md-12">
                            <!-- general form elements -->
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">UTW</h3>
                                </div>

                                <!-- /.card-header -->
                                <div class="card-body">
                                    <?php if ($menu['upload-sdm']) : ?>
                                        <div class="d-flex justify-content-center align-items-center">
                                            <a href="upload.php" class="btn btn-app">
                                                <i class="fas fa-upload"></i> Upload
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    <table class="table table-head-fixed text-nowrap">
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Dept. Pelayanan Medis
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" href="files/dept.yanmed/manajer-yanmed.php">Manajer Pelayanan Medis</a>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group dropright">
                                                                <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 210px;" href="#">Div. Pelayanan Medis</a>
                                                                <div class="dropdown-menu">
                                                                    <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/spv-rawat-inap.php">SPV Rawat Inap</a>
                                                                    <div class="dropdown-divider"></div>
                                                                    <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/spv-rawat-jalan.php">SPV Rawat Jalan</a>
                                                                    <div class="dropdown-divider"></div>
                                                                    <div class="btn-group dropright">
                                                                        <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 180px;" href="#">IGD</a>
                                                                        <div class="dropdown-menu">
                                                                            <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/igd/kanit-igd.php">Kanit IGD</a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/igd/perawat-igd.php">Perawat IGD</a>
                                                                        </div>
                                                                    </div>
                                                                    <div class="dropdown-divider"></div>
                                                                    <div class="btn-group dropright">
                                                                        <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 180px;" href="#">Poliklinik</a>
                                                                        <div class="dropdown-menu">
                                                                            <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/poliklinik/kanit-poliklinik.php">Kanit Poliklinik</a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/poliklinik/perawat-poliklinik.php">Perawat Poliklinik</a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/poliklinik/bidan.php">Bidan</a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/poliklinik/perawat-gigi.php">Perawat Gigi/Terapis Gigi</a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/poliklinik/refraksi-optical.php">Refraksi Optical</a>
                                                                        </div>
                                                                    </div>
                                                                    <div class="dropdown-divider"></div>
                                                                    <div class="btn-group dropright">
                                                                        <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 180px;" href="#">Hemodialisa</a>
                                                                        <div class="dropdown-menu">
                                                                            <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/hd/kanit-hd.php">Kanit HD</a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/hd/perawat-hd.php">Perawat HD</a>
                                                                        </div>
                                                                    </div>
                                                                    <div class="dropdown-divider"></div>
                                                                    <div class="btn-group dropright">
                                                                        <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 180px;" href="#">Rawat Inap</a>
                                                                        <div class="dropdown-menu">
                                                                            <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/ranap/kanit-ranap.php">Kanit Rawat Inap</a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/ranap/perawat-ranap.php">Perawat Rawat Inap</a>
                                                                        </div>
                                                                    </div>
                                                                    <div class="dropdown-divider"></div>
                                                                    <div class="btn-group dropright">
                                                                        <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 180px;" href="#">Intensif</a>
                                                                        <div class="dropdown-menu">
                                                                            <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/intensif/kanit-intensif.php">Kanit Intensif</a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/intensif/perawat-intensif.php">Perawat Intensif (ICU)</a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/intensif/perawat-nicu-picu.php">Perawat NICU/PICU</a>
                                                                        </div>
                                                                    </div>
                                                                    <div class="dropdown-divider"></div>
                                                                    <div class="btn-group dropright">
                                                                        <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 180px;" href="#">Kamar Operasi & CSSD</a>
                                                                        <div class="dropdown-menu">
                                                                            <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/cssd/kanit-cssd.php">Kanit Kamar Operasi & CSSD</a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/cssd/perawat-ok.php">Perawat OK</a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/cssd/sterilisasi-cssd.php">Sterilisasi/CSSD</a>
                                                                        </div>
                                                                    </div>
                                                                    <div class="dropdown-divider"></div>
                                                                    <div class="btn-group dropright">
                                                                        <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 180px;" href="#">Ruang Bersalin</a>
                                                                        <div class="dropdown-menu">
                                                                            <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/vk/kanit-vk.php">Kanit Ruang Bersalin (VK)</a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="files/dept.yanmed/div.yanmed/vk/bidan-vk.php">Bidan - VK</a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 225px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Dept. Penunjang Medis
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" href="files/dept.jangmed/manajer-jangmed.php">Manajer Penunjang Medis</a>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group dropright">
                                                                <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 210px;" href="#">Div. Farmasi</a>
                                                                <div class="dropdown-menu">
                                                                    <a class="dropdown-item" href="files/dept.jangmed/div.farmasi/spv-farmasi.php">SPV Farmasi</a>
                                                                    <div class="dropdown-divider"></div>
                                                                    <a class="dropdown-item" href="files/dept.jangmed/div.farmasi/apoteker.php">Apoteker</a>
                                                                    <div class="dropdown-divider"></div>
                                                                    <a class="dropdown-item" href="files/dept.jangmed/div.farmasi/teknik-farmasi.php">Tenaga Teknis Kefarmasian</a>
                                                                    <div class="dropdown-divider"></div>
                                                                    <a class="dropdown-item" href="files/dept.jangmed/div.farmasi/gudang-farmasi.php">Gudang Farmasi</a>
                                                                </div>
                                                            </div>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group">
                                                                <a class="dropdown-item" style="width: 210px;" href="files/dept.jangmed/div.hlc/div-hlc.php">Div. HLC</a>
                                                            </div>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group dropright">
                                                                <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 210px;" href="#">Div. Penunjang Medis</a>
                                                                <div class="dropdown-menu">
                                                                    <div class="btn-group dropright">
                                                                        <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 250px;" href="#">Analis Kesehatan/Laboratorium</a>
                                                                        <div class="dropdown-menu">
                                                                            <a class="dropdown-item" href="files/dept.jangmed/div.jangmed/lab/kanit-lab.php">Kanit Analis Kesehatan/Laboratorium</a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="files/dept.jangmed/div.jangmed/lab/lab.php">Analis Kesehatan/Laboratorium</a>
                                                                        </div>
                                                                    </div>
                                                                    <div class="dropdown-divider"></div>
                                                                    <div class="btn-group dropright">
                                                                        <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 250px;" href="#">Rehabilitasi Medik</a>
                                                                        <div class="dropdown-menu">
                                                                            <a class="dropdown-item" href="files/dept.jangmed/div.jangmed/rehab-medik/kanit-rehab-medik.php">Kanit Rehabilitasi Medik</a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="files/dept.jangmed/div.jangmed/rehab-medik/fisioterapi.php">Fisioterapi</a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="files/dept.jangmed/div.jangmed/rehab-medik/terapis-wicara.php">Terapis Wicara</a>
                                                                        </div>
                                                                    </div>
                                                                    <div class="dropdown-divider"></div>
                                                                    <div class="btn-group dropright">
                                                                        <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 250px;" href="#">Rekam Medis</a>
                                                                        <div class="dropdown-menu">
                                                                            <a class="dropdown-item" href="files/dept.jangmed/div.jangmed/rm/kanit-rm.php">Kanit Rekam Medis</a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="files/dept.jangmed/div.jangmed/rm/rekam-medis.php">Rekam Medis</a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="files/dept.jangmed/div.jangmed/rm/transporter-rm.php">Transporter Rekam Medis</a>
                                                                        </div>
                                                                    </div>
                                                                    <div class="dropdown-divider"></div>
                                                                    <div class="btn-group dropright">
                                                                        <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 250px;" href="#">Radiologi</a>
                                                                        <div class="dropdown-menu">
                                                                            <a class="dropdown-item" href="files/dept.jangmed/div.jangmed/radiologi/kanit-radiologi.php">Kanit Radiologi</a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="files/dept.jangmed/div.jangmed/radiologi/radiografer.php">Radiografer</a>
                                                                        </div>
                                                                    </div>
                                                                    <div class="dropdown-divider"></div>
                                                                    <div class="btn-group dropright">
                                                                        <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 250px;" href="#">Gizi</a>
                                                                        <div class="dropdown-menu">
                                                                            <a class="dropdown-item" href="files/dept.jangmed/div.jangmed/gizi/kanit-gizi.php">Kanit Gizi</a>
                                                                            <div class="dropdown-divider"></div>
                                                                            <a class="dropdown-item" href="files/dept.jangmed/div.jangmed/gizi/ahli-gizi.php">Ahli Gizi</a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 300px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Dept. Pemasaran & Layanan Pelanggan
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" href="files/dept.marketing/manajer-marketing.php">Manajer Pemasaran & Layanan Pelanggan</a>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group dropright">
                                                                <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 310px;" href="#">Div. Pemasaran</a>
                                                                <div class="dropdown-menu">
                                                                    <div class="btn-group">
                                                                        <a class="dropdown-item" href="files/dept.marketing/div.pemasaran/spv-pemasaran.php">SPV Pemasaran</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group dropright">
                                                                <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 310px;" href="#">Div. Penjualan</a>
                                                                <div class="dropdown-menu">
                                                                    <a class="dropdown-item" href="files/dept.marketing/div.penjualan/spv-penjualan.php">SPV Penjualan</a>
                                                                    <div class="dropdown-divider"></div>
                                                                    <a class="dropdown-item" href="files/dept.marketing/div.penjualan/staf-penjualan.php">Staf Penjualan</a>
                                                                </div>
                                                            </div>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group dropright">
                                                                <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 310px;" href="#">Div. Layanan Pelanggan</a>
                                                                <div class="dropdown-menu">
                                                                    <a class="dropdown-item" href="files/dept.marketing/div.layanan-pelanggan/spv-layanan-pelanggan.php">SPV Layanan Pelanggan</a>
                                                                    <div class="dropdown-divider"></div>
                                                                    <a class="dropdown-item" href="files/dept.marketing/div.layanan-pelanggan/customer-service.php">Customer Service</a>
                                                                    <div class="dropdown-divider"></div>
                                                                    <a class="dropdown-item" href="files/dept.marketing/div.layanan-pelanggan/call-center.php">Call Center</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Dept. Keperawatan
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <div class="btn-group">
                                                                <a class="dropdown-item" style="width: 365px;" href="files/dept.keperawatan/manajer-keperawatan.php">Manajer Keperawatan</a>
                                                            </div>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group">
                                                                <a class="dropdown-item" style="width: 365px;" href="files/dept.keperawatan/div.asuhan&mutu-keperawatan.php">Div. Asuhan & Mutu Keperawatan</a>
                                                            </div>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group">
                                                                <a class="dropdown-item" style="width: 365px;" href="files/dept.keperawatan/div.logistik&pengembangan-sdm-kep.php">Div. Logistik & Pengembangan SDM Keperawatan</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Dept. Umum
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" href="files/dept.umum/manajer-umum.php">Manajer Umum</a>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group dropright">
                                                                <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 210px;" href="#">Div. Umum</a>
                                                                <div class="dropdown-menu">
                                                                    <div class="btn-group">
                                                                        <a class="dropdown-item" style="width: 180px;" href="files/dept.umum/div.umum/spv-umum.php">SPV Umum</a>
                                                                    </div>
                                                                    <div class="dropdown-divider"></div>
                                                                    <div class="btn-group dropright">
                                                                        <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 180px;" href="#">Tata Graha</a>
                                                                        <div class="dropdown-menu">
                                                                            <div class="btn-group">
                                                                                <a class="dropdown-item" style="width: 280px;" href="files/dept.umum/div.umum/tata-graha/kanit-tata-graha.php">Kanit Tata Graha</a>
                                                                            </div>
                                                                            <div class="dropdown-divider"></div>
                                                                            <div class="btn-group">
                                                                                <a class="dropdown-item" style="width: 280px;" href="files/dept.umum/div.umum/tata-graha/staf-bimroh.php">Staf Bimroh & Pemulasaran Jenazah</a>
                                                                            </div>
                                                                            <div class="dropdown-divider"></div>
                                                                            <div class="btn-group">
                                                                                <a class="dropdown-item" style="width: 280px;" href="files/dept.umum/div.umum/tata-graha/driver.php">Driver</a>
                                                                            </div>
                                                                            <div class="dropdown-divider"></div>
                                                                            <div class="btn-group">
                                                                                <a class="dropdown-item" style="width: 280px;" href="files/dept.umum/div.umum/tata-graha/helper.php">Helper</a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="dropdown-divider"></div>
                                                                    <div class="btn-group dropright">
                                                                        <div class="btn-group">
                                                                            <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 180px;" href="#">Pengadaan & Aset</a>
                                                                            <div class="dropdown-menu">
                                                                                <a class="dropdown-item" style="width: 185px;" href="files/dept.umum/div.umum/pengadaan-aset/kanit-pengadaan-aset.php">Kanit Pengadaan & Aset</a>
                                                                                <div class="dropdown-divider"></div>
                                                                                <a class="dropdown-item" style="width: 185px;" href="files/dept.umum/div.umum/pengadaan-aset/staf-pengadaan-aset.php">Staf Pengadaan & Aset</a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="dropdown-divider"></div>
                                                                    <div class="btn-group dropright">
                                                                        <div class="btn-group">
                                                                            <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 180px;" href="#">Pemeliharaan</a>
                                                                            <div class="dropdown-menu">
                                                                                <a class="dropdown-item" style="width: 200px;" href="files/dept.umum/div.umum/pemeliharaan/kanit-pemeliharaan.php">Kanit Pemeliharaan</a>
                                                                                <div class="dropdown-divider"></div>
                                                                                <a class="dropdown-item" style="width: 200px;" href="files/dept.umum/div.umum/pemeliharaan/kesling.php">Staf Kesehatan Lingkungan</a>
                                                                                <div class="dropdown-divider"></div>
                                                                                <a class="dropdown-item" style="width: 200px;" href="files/dept.umum/div.umum/pemeliharaan/staf-elektromedis.php">Staf Elektromedis</a>
                                                                                <div class="dropdown-divider"></div>
                                                                                <a class="dropdown-item" style="width: 200px;" href="files/dept.umum/div.umum/pemeliharaan/teknisi-mep.php">Operator Teknisi MEP</a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group dropright">
                                                                <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 210px;" href="#">Div. Teknologi Informasi</a>
                                                                <div class="dropdown-menu">
                                                                    <a class="dropdown-item" style="width: 200px;" href="files/dept.umum/div.it/spv-it.php">SPV Teknologi Informasi</a>
                                                                    <div class="dropdown-divider"></div>
                                                                    <a class="dropdown-item" style="width: 200px;" href="files/dept.umum/div.it/operasional-it.php">Operasional IT</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 225px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Dept. Keuangan & Akuntansi
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" href="files/dept.keuangan-akuntansi/manajer-keuangan-akuntansi.php">Manajer Keuangan & Akuntansi</a>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group dropright">
                                                                <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 240px;" href="#">Div. Keuangan</a>
                                                                <div class="dropdown-menu">
                                                                    <div class="btn-group">
                                                                        <a class="dropdown-item" style="width: 180px;" href="files/dept.keuangan-akuntansi/div.keuangan/spv-keuangan.php">SPV Keuangan</a>
                                                                    </div>
                                                                    <div class="dropdown-divider"></div>
                                                                    <div class="btn-group dropright">
                                                                        <div class="btn-group">
                                                                            <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 180px;" href="#">Admisi & Billing</a>
                                                                            <div class="dropdown-menu">
                                                                                <a class="dropdown-item" style="width: 180px;" href="files/dept.keuangan-akuntansi/div.keuangan/admisi-billing/kanit-admisi-billing.php">Kanit Admisi & Billing</a>
                                                                                <div class="dropdown-divider"></div>
                                                                                <a class="dropdown-item" style="width: 180px;" href="files/dept.keuangan-akuntansi/div.keuangan/admisi-billing/admisi.php">Admisi</a>
                                                                                <div class="dropdown-divider"></div>
                                                                                <a class="dropdown-item" style="width: 180px;" href="files/dept.keuangan-akuntansi/div.keuangan/admisi-billing/billing.php">Billing</a>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="dropdown-divider"></div>
                                                                    <div class="btn-group">
                                                                        <a class="dropdown-item" style="width: 180px;" href="files/dept.keuangan-akuntansi/div.keuangan/penagihan-tarif.php">Penagihan & Tarif</a>
                                                                    </div>
                                                                    <div class="dropdown-divider"></div>
                                                                    <div class="btn-group">
                                                                        <a class="dropdown-item" style="width: 180px;" href="files/dept.keuangan-akuntansi/div.keuangan/jasa-medis.php">Jasa Medis</a>
                                                                    </div>
                                                                    <div class="dropdown-divider"></div>
                                                                    <div class="btn-group">
                                                                        <a class="dropdown-item" style="width: 180px;" href="files/dept.keuangan-akuntansi/div.keuangan/bendahara.php">Bendahara</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group dropright">
                                                                <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 240px;" href="#">Div. Akuntansi</a>
                                                                <div class="dropdown-menu">
                                                                    <a class="dropdown-item" style="width: 320px;" href="files/dept.keuangan-akuntansi/div.akuntansi/spv-akuntansi.php">SPV Akuntansi</a>
                                                                    <div class="dropdown-divider"></div>
                                                                    <a class="dropdown-item" style="width: 320px;" href="files/dept.keuangan-akuntansi/div.akuntansi/staf-pendapatan-piutang.php">Staf Pendapatan, Piutang, Asset & Persediaan</a>
                                                                    <div class="dropdown-divider"></div>
                                                                    <a class="dropdown-item" style="width: 320px;" href="files/dept.keuangan-akuntansi/div.akuntansi/staf-beban-hutang-dagang.php">Staf Beban & Hutang Dagang</a>
                                                                    <div class="dropdown-divider"></div>
                                                                    <a class="dropdown-item" style="width: 320px;" href="files/dept.keuangan-akuntansi/div.akuntansi/staf-verifikasi.php">Staf Verifikasi, Anggaran, Pajak</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 300px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Dept. Casemix
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" href="files/dept.casemix/manajer-casemix.php">Manajer Casemix</a>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group dropright">
                                                                <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 215px;" href="#">Div. Pelayanan & Mutu JKN</a>
                                                                <div class="dropdown-menu">
                                                                    <div class="btn-group">
                                                                        <a class="dropdown-item" style="width: 200px;" href="files/dept.casemix/div.pelayanan-mutu-jkn/spv-pelayanan-mutu-jkn.php">SPV Pelayanan & Mutu JKN</a>
                                                                    </div>
                                                                    <div class="dropdown-divider"></div>
                                                                    <div class="btn-group">
                                                                        <a class="dropdown-item" style="width: 200px;" href="files/dept.casemix/div.pelayanan-mutu-jkn/admisi-jkn.php">Admisi JKN</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group dropright">
                                                                <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 215px;" href="#">Div. Administrasi Klaim</a>
                                                                <div class="dropdown-menu">
                                                                    <div class="btn-group">
                                                                        <a class="dropdown-item" style="width: 180px;" href="files/dept.casemix/div.administrasi-klaim/staf-jkn.php">Staf JKN</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Dept. SDM & Hukum
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <div class="btn-group">
                                                                <a class="dropdown-item" style="width: 200px;" href="files/dept.sdm-hukum/manajer-sdm-hukum.php">Manajer SDM & Hukum</a>
                                                            </div>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group">
                                                                <a class="dropdown-item" style="width: 200px;" href="files/dept.sdm-hukum/spv-sdm-hukum.php">SPV SDM & Hukum</a>
                                                            </div>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group">
                                                                <a class="dropdown-item" style="width: 200px;" href="files/dept.sdm-hukum/staf-sdm.php">Staf SDM</a>
                                                            </div>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group">
                                                                <a class="dropdown-item" style="width: 200px;" href="files/dept.sdm-hukum/staf-diklat.php">Staf Diklat</a>
                                                            </div>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group">
                                                                <a class="dropdown-item" style="width: 200px;" href="files/dept.sdm-hukum/staf-hukum.php">Staf Hukum</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div> <!-- /.card-body -->
                        </div> <!-- /.card-body -->
                    </div> <!-- /.card -->
                </div> <!-- /.col -->
        </div> <!-- /.row -->
    </div> <!-- /.container-fluid -->
    </section> <!-- /.content -->
    </div> <!-- /.content-wrapper -->
    </div> <!-- /.wrapper -->

    <!-- jQuery -->
    <script src="../../../plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="../../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables  & Plugins -->
    <script src="../../../plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="../../../plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="../../../plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="../../../plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="../../../plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="../../../plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="../../../plugins/jszip/jszip.min.js"></script>
    <script src="../../../plugins/pdfmake/pdfmake.min.js"></script>
    <script src="../../../plugins/pdfmake/vfs_fonts.js"></script>
    <script src="../../../plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="../../../plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="../../../plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
    <!-- AdminLTE App -->
    <script src="../../../dist/js/adminlte.min.js"></script>
    <!-- Sweat Alert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.js"></script>
    <!-- Page specific script -->
    <script src="../../../dist/js/script.js"></script>
</body>

</html>