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
                                <li class="breadcrumb-item active">Mutu</li>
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
                                    <h3 class="card-title">Bank SPO</h3>
                                </div>

                                <!-- /.card-header -->
                                <div class="card-body">
                                    <?php if ($menu['upload-spo']) : ?>
                                        <div class="d-flex justify-content-center align-items-center">
                                            <a href="upload.php" class="btn btn-app">
                                                <i class="fas fa-upload"></i> Upload
                                            </a>
                                            <a href="search.php" class="btn btn-app ml-2">
                                                <i class="fas fa-search"></i> Search
                                            </a>
                                            <a href="https://docs.google.com/forms/d/1ispdDXwXA6-LrdHH1-AaYzIhKaCvyXa6vLHysolJp70/viewform?edit_requested=true" class="btn btn-app ml-2">
                                                <i class="fas fa-paper-plane"></i> Pengajuan SPO
                                            </a>
                                            <a href="https://docs.google.com/forms/d/13rkH6StaPQSfuPMm4hXgr6heEdkZwBslfe05B8ADIwI/viewform?edit_requested=true" class="btn btn-app ml-2">
                                                <i class="far fa-paper-plane"></i> Pelaporan IKP
                                            </a>
                                        </div>
                                    <?php else : ?>
                                        <div class="d-flex justify-content-center align-items-center">
                                            <a href="search.php" class="btn btn-app">
                                                <i class="fas fa-search"></i> Search
                                            </a>
                                            <a href="https://docs.google.com/forms/d/1ispdDXwXA6-LrdHH1-AaYzIhKaCvyXa6vLHysolJp70/viewform?edit_requested=true" class="btn btn-app ml-2">
                                                <i class="fas fa-paper-plane"></i> Pengajuan SPO
                                            </a>
                                            <a href="https://docs.google.com/forms/d/13rkH6StaPQSfuPMm4hXgr6heEdkZwBslfe05B8ADIwI/viewform?edit_requested=true" class="btn btn-app ml-2">
                                                <i class="far fa-paper-plane"></i> Pelaporan IKP
                                            </a>
                                        </div>
                                    <?php endif; ?>

                                    <table class="table table-head-fixed text-nowrap">
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Div. Akuntansi
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/akuntansi/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/akuntansi/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Div. Keuangan
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/keuangan/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/keuangan/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Div. HLC
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/hlc/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/hlc/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Duty Manajer
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/duty-manager/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/duty-manager/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Div. Teknologi Informasi
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/teknologi-informasi/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/teknologi-informasi/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Dept. Casemix
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/casemix/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/casemix/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Dept. Penunjang Medis
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/dept.jangmed/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/dept.jangmed/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Dept. Keperawatan
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <div class="btn-group dropright">
                                                                <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 210px;" href="#">Asuhan Mutu</a>
                                                                <div class="dropdown-menu">
                                                                    <a class="dropdown-item" style="width: 185px;" href="files/dept.keperawatan/asuhan-mutu/spo-utama.php">SPO Utama</a>
                                                                    <div class="dropdown-divider"></div>
                                                                    <a class="dropdown-item" href="files/dept.keperawatan/asuhan-mutu/spo-terkait.php">SPO Terkait</a>
                                                                </div>
                                                            </div>
                                                            <div class="dropdown-divider"></div>
                                                            <div class="btn-group dropright">
                                                                <a class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="width: 210px;" href="#">Logistik & Pengembangan</a>
                                                                <div class="dropdown-menu">
                                                                    <a class="dropdown-item" style="width: 185px;" href="files/dept.keperawatan/logistik&pengembangan/spo-utama.php">SPO Utama</a>
                                                                    <div class="dropdown-divider"></div>
                                                                    <a class="dropdown-item" href="files/dept.keperawatan/logistik&pengembangan/spo-terkait.php">SPO Terkait</a>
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
                                                            <a class="dropdown-item" style="width: 185px;" href="files/dept.sdm&hukum/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/dept.sdm&hukum/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Dept. Pelayanan Medis
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/dept.yanmed/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/dept.yanmed/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Dialisis
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/dialisis/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/dialisis/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Farmasi
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/farmasi/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/farmasi/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Gizi
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/gizi/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/gizi/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            IGD
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/igd/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/igd/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Intensif
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/intensif/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/intensif/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Kamar Operasi & CSSD
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/cssd/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/cssd/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Komite Etik & Hukum
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/komite-etik&hukum/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/komite-etik&hukum/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Komite Keperawatan
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/komite-keperawatan/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/komite-keperawatan/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Komite Medik
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/komite-medik/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/komite-medik/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Komite Mutu
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/komite-mutu/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/komite-mutu/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Komite PPI
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/komite-ppi/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/komite-ppi/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Komite PPRA
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/komite-ppra/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/komite-ppra/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Komite Nakes Lain
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/komite-nakes/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/komite-nakes/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Komite K3RS
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/komite-k3rs/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/komite-k3rs/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Komite Farmasi Terapi
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/komite-farmasi/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/komite-farmasi/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Laboratorium
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/laboratorium/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/laboratorium/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Layanan Pelanggan
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/layanan-pelanggan/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/layanan-pelanggan/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Pemeliharaan
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/pemeliharaan/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/pemeliharaan/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Pemasaran
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/pemasaran/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/pemasaran/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Pengadaan & Aset
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/pengadaan&aset/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/pengadaan&aset/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Poliklinik
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/poliklinik/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/poliklinik/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Rawat Inap
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/rawat-inap/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/rawat-inap/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Radiologi
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/radiologi/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/radiologi/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Rehabilitasi Medik
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/rehabilitasi-medik/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/rehabilitasi-medik/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Rekam Medik
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/rekam-medik/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/rekam-medik/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Ruang Bersalin
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/ruang-bersalin/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/ruang-bersalin/spo-terkait.php">SPO Terkait</a>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="btn-group">
                                                        <button type="button" style="width: 185px;" class="btn btn-default dropdown-toggle" data-toggle="dropdown">
                                                            Tata Graha
                                                        </button>
                                                        <div class="dropdown-menu" role="menu">
                                                            <a class="dropdown-item" style="width: 185px;" href="files/tata-graha/spo-utama.php">SPO Utama</a>
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item" href="files/tata-graha/spo-terkait.php">SPO Terkait</a>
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