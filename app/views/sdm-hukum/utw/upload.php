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
    <!-- BS Stepper -->
    <link rel="stylesheet" href="../../../plugins/bs-stepper/css/bs-stepper.min.css">
    <!-- dropzonejs -->
    <link rel="stylesheet" href="../../../plugins/dropzone/min/dropzone.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="../../../dist/css/adminlte.min.css">
    <!-- Sweat Alert -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.css">

    <style>
        .alert-sm {
            padding: 0.10rem 0.25rem;
            font-size: 0.875rem;
            text-align: center;
        }

        input[type="file"] {
            display: none;
        }

        button {
            display: none;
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
                                <!-- Card header -->
                                <div class="card-header">
                                    <h3 class="card-title">Upload Data UTW</h3>
                                </div>
                                <!-- /.card-header -->

                                <!-- form start -->
                                <form id="uploadForm" action="proses-upload.php" method="POST" enctype="multipart/form-data">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-center align-items-center">
                                            <label for="pdf_file" class="btn btn-app" style="width: 150px;">
                                                <i class="fas fa-upload"></i> Pilih file PDF
                                            </label>
                                            <input type="file" name="pdf_file" id="pdf_file" accept=".pdf">
                                            <label for="uploadButton" class="btn btn-app">
                                                <i class="fas fa-paper-plane"></i>Upload
                                            </label>
                                            <button name="uploadButton" id="uploadButton" type="submit">Upload</button>
                                            <input type="hidden" name="upload_destination" value="">
                                        </div>

                                        <div class="d-flex justify-content-center align-items-center">
                                            <div id="file-name"></div>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-head-fixed text-nowrap d-flex">
                                                <tbody>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <div class='alert alert-warning alert-sm' role='alert'>
                                                                    <label>
                                                                        DEPARTEMEN PELAYANAN MEDIS
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <div class='alert alert-warning alert-sm' role='alert' style="width: 278px;">
                                                                    <label>
                                                                        DEPARTEMEN PENUNJANG MEDIS
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <div class='alert alert-warning alert-sm' role='alert' style="width: 368px;">
                                                                    <label>
                                                                        DEPARTEMEN KEPERAWATAN
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <div class='alert alert-warning alert-sm' role='alert'>
                                                                    <label>
                                                                        DEPARTEMEN PEMASARAN & LAYANAN PELANGGAN
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <div class='alert alert-warning alert-sm' role='alert'>
                                                                    <label>
                                                                        DEPARTEMEN SDM & HUKUM
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <div class='alert alert-warning alert-sm' role='alert' style="width: 275px;">
                                                                    <label>
                                                                        DEPARTEMEN UMUM
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <div class='alert alert-warning alert-sm' role='alert' style="width: 340px;">
                                                                    <label>
                                                                        DEPARTEMEN AKUNTANSI & KEUANGAN
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <div class='alert alert-warning alert-sm' role='alert' style="width: 217px;">
                                                                    <label>
                                                                        DEPARTEMEN CASEMIX
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="ManajerYanmed" value="on">
                                                                    Manajer Pelayanan Medis
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="ManajerJangmed" value="on">
                                                                    Manajer Penunjang Medis
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="ManajerKeperawatan" value="on">
                                                                    Manajer Keperawatan
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="ManajerMarketing" value="on">
                                                                    Manajer Pemasaran & Layanan Pelanggan
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="ManajerSDMHukum" value="on">
                                                                    Manajer SDM & Hukum
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="ManajerUmum" value="on">
                                                                    Manajer Umum
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="ManajerKeuanganAkuntansi" value="on">
                                                                    Manajer Keuangan & Akuntansi
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="ManajerCasemix" value="on">
                                                                    Manajer Casemix
                                                                </label>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="SPVRanap" value="on">
                                                                    SPV Rawat Inap
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="SPVFarmasi" value="on">
                                                                    SPV Farmasi
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="DivAsuhanMutu" value="on">
                                                                    Divisi Asuhan & Mutu Keperawatan
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="SPVPemasaran" value="on">
                                                                    SPV Pemasaran
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="SPVSDMHukum" value="on">
                                                                    SPV SDM & Hukum
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="SPVUmum" value="on">
                                                                    SPV Umum
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="SPVKeuangan" value="on">
                                                                    SPV Keuangan
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="SPVPelayananMutuJKN" value="on">
                                                                    SPV Pelayanan Mutu & JKN
                                                                </label>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="SPVRajal" value="on">
                                                                    SPV Rawat Jalan
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="Apoteker" value="on">
                                                                    Apoteker
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="DivLogistikPengembangan" value="on">
                                                                    Divisi Logistik & Pengembangan SDM Keperawatan
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="SPVPenjualan" value="on">
                                                                    SPV Penjualan
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="StafSDM" value="on">
                                                                    Staf SDM
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <diV class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="KanitTataGraha" value="on">
                                                                    Kanit Tata Graha
                                                                </label>
                                                            </diV>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="KanitAdmisiBilling" value="on">
                                                                    Kanit Admisi Billing
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="AdmisiJKN" value="on">
                                                                    Admisi JKN
                                                                </label>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="KanitIGD" value="on">
                                                                    Kanit IGD
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="TeknikFarmasi" value="on">
                                                                    Tenaga Teknik Kefarmasian
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="StafPenjualan" value="on">
                                                                    Staf Penjualan
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="StafDiklat" value="on">
                                                                    Staf Diklat
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="StafBimroh" value="on">
                                                                    Staf Bimroh & Pemulasaran Jenazah
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="Admisi" value="on">
                                                                    Admisi
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="StafJKN" value="on">
                                                                    Staf JKN
                                                                </label>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="PerawatIGD" value="on">
                                                                    Perawat IGD
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="GudangFarmasi" value="on">
                                                                    Gudang Farmasi
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="SPVLayananPelanggan" value="on">
                                                                    SPV Layanan Pelanggan
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="StafHukum" value="on">
                                                                    Staf Hukum
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="Driver" value="on">
                                                                    Driver
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="Billing" value="on">
                                                                    Billing
                                                                </label>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="KanitPoli" value="on">
                                                                    Kanit Poliklinik
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="DivHLC" value="on">
                                                                    Divisi HLC
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="CustomerService" value="on">
                                                                    Customer Service
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="Helper" value="on">
                                                                    Helper
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="PenagihanTarif" value="on">
                                                                    Penagihan & Tarif
                                                                </label>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="PerawatPoli" value="on">
                                                                    Perawat Poliklinik
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="KanitLab" value="on">
                                                                    Kanit Analis Kesehatan/Laboratorium
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="CallCenter" value="on">
                                                                    Call Center
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="KanitPengadaanAset" value="on">
                                                                    Kanit Pengadaan & Aset
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="JasaMedis" value="on">
                                                                    Jasa Medis
                                                                </label>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="Bidan" value="on">
                                                                    Bidan
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="Lab" value="on">
                                                                    Analis Kesehatan/laboratorium
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="StafPengadaan" value="on">
                                                                    Staf Pengadaan
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="Bendahara" value="on">
                                                                    Bendahara
                                                                </label>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="PerawatGigi" value="on">
                                                                    Perawat Gigi/Terapis Gigi
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="KanitRehabMedik" value="on">
                                                                    Kanit Rehabilitasi Medik
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="KanitPemeliharaan" value="on">
                                                                    Kanit Pemeliharaan
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="SPVAkuntansi" value="on">
                                                                    SPV Akuntansi
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="RefraksiOptical" value="on">
                                                                    Refraksi Optical
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="Fisioterapi" value="on">
                                                                    Fisioterapi
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="Kesling" value="on">
                                                                    Kesehatan Lingkungan
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="StafPendapatan" value="on">
                                                                    Staf Pendapatan, Piutang, Asset & Persediaan
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="KanitHD" value="on">
                                                                    Kanit HD
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="TerapisWicara" value="on">
                                                                    Terapis Wicara
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="StafElektromedis" value="on">
                                                                    Staf Elektromedis
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="StafBeban" value="on">
                                                                    Staf Beban & Hutang Dagang
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="PerawatHD" value="on">
                                                                    Perawat HD
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="KanitRM" value="on">
                                                                    Kanit Rekam Medis
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="TeknisiMEP" value="on">
                                                                    Operator Teknisi MEP
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="StafVerifikasi" value="on">
                                                                    Staf Verifikasi, Anggaran, Pajak
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="KanitRanap" value="on">
                                                                    Kanit Rawat Inap
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="RM" value="on">
                                                                    Rekam Medis
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="SPVIT" value="on">
                                                                    SPV Teknologi Informasi
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="PerawatRanap" value="on">
                                                                    Perawat Rawat Inap
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="TransporterRM" value="on">
                                                                    Transporter Rekam Medis
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="OperasionalIT" value="on">
                                                                    Operasional IT
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="KanitIntensif" value="on">
                                                                    Kanit Intensif
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="KanitRadiologi" value="on">
                                                                    Kanit Radiologi
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="PerawatICU" value="on">
                                                                    Perawat Intensif (ICU)
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="Radiografer" value="on">
                                                                    Radiografer
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="PerawatNicuPicu" value="on">
                                                                    Perawat NICU/PICU
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="KanitGizi" value="on">
                                                                    Kanit Gizi
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="KanitCSSD" value="on">
                                                                    Kanit Kamar Operasi & CSSD
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="AhliGizi" value="on">
                                                                    Ahli Gizi
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="PerawatOK" value="on">
                                                                    Perawat OK
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="SterilisasiCSSD" value="on">
                                                                    Sterilisasi/CSSD
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="KanitVK" value="on">
                                                                    Kanit Ruang Bersalin (VK)
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            <div class="btn-group">
                                                                <label>
                                                                    <input type="checkbox" class="checkItem" name="BidanVK" value="on">
                                                                    Bidan - VK
                                                                </label>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                        <td>
                                                            <!-- SPACE -->
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <input type="hidden" name="waktu_input" id="waktu_input">
                                    <td>
                                        <div class="btn-group mt-2 ml-5">
                                            <label>
                                                <input type="checkbox" id="checkAll" class="checkall">
                                                Check All
                                            </label>
                                        </div>
                                    </td>
                                    <!-- /.card-body -->
                                </form>
                            </div> <!-- /.card -->
                        </div> <!-- /.col -->
                    </div> <!-- /.row -->
                </div> <!-- /.container-fluid -->
            </section> <!-- /.content -->
            <!-- Main content -->
        </div> <!-- /.content-Wrapper -->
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
    <script src="../../../dist/js/script-spo.js"></script>
    <script src="../../../dist/js/upload-spo.js"></script>
</body>

</html>