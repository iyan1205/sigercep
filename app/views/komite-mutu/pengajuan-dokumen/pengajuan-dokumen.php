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
                                    <h3 class="card-title">Form Usulan Pembuatan atau Perubahan Dokumen</h3>
                                </div>
                                <!-- /.card-header -->
                                <!-- form start -->
                                <form id="form" method="post" enctype="multipart/form-data" action="proses-pengajuan-dokumen.php">
                                    <div class="card-body">
                                        <div class="form-group">
                                            <label for="nama">Nama Pemohon:</label>
                                            <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan Nama" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="unit">Unit:</label>
                                            <select class="form-control select2bs4" id="unit" name="unit" style="width: 100%;" required>
                                                <option selected disabled>Pilih Unit</option>
                                                <option value="Admisi & Billing">Admisi & Billing</option>
                                                <option value="Asuhan Mutu">Asuhan Mutu</option>
                                                <option value="Div. Akuntansi">Div. Akuntansi</option>
                                                <option value="Div. Keuangan">Div. Keuangan</option>
                                                <option value="Div. HLC">Div. HLC</option>
                                                <option value="Duty Manajer">Duty Manajer</option>
                                                <option value="Div. Teknologi Informasi">Div. Teknologi Informasi</option>
                                                <option value="Dept. Casemix">Dept. Casemix</option>
                                                <option value="Dept. Penunjang Medis">Dept. Penunjang Medis</option>
                                                <option value="Dept. Keperawatan">Dept. Keperawatan</option>
                                                <option value="Dept. SDM & Hukum">Dept. SDM & Hukum</option>
                                                <option value="Dept. Pelayanan Medis">Dept. Pelayanan Medis</option>
                                                <option value="Dialisis">Dialisis</option>
                                                <option value="Farmasi">Farmasi</option>
                                                <option value="Gizi">Gizi</option>
                                                <option value="IGD">IGD</option>
                                                <option value="Intensif">Intensif</option>
                                                <option value="Kamar Operasi & CSSD">Kamar Operasi & CSSD</option>
                                                <option value="Komite Etik & Hukum">Komite Etik & Hukum</option>
                                                <option value="Komite Keperawatan">Komite Keperawatan</option>
                                                <option value="Komite Medik">Komite Medik</option>
                                                <option value="Komite Mutu">Komite Mutu</option>
                                                <option value="Komite PPI">Komite PPI</option>
                                                <option value="Komite PPRA">Komite PPRA</option>
                                                <option value="Komite Nakes Lain">Komite Nakes Lain</option>
                                                <option value="Komite K3RS">Komite K3RS</option>
                                                <option value="Komite Farmasi Terapi">Komite Farmasi Terapi</option>
                                                <option value="Laboratorium">Laboratorium</option>
                                                <option value="Layanan Pelanggan">Layanan Pelanggan</option>
                                                <option value="Logistik & Pengembangan">Logistik & Pengembangan</option>
                                                <option value="Pemeliharaan">Pemeliharaan</option>
                                                <option value="Pemasaran">Pemasaran</option>
                                                <option value="Pengadaan & Aset">Pengadaan & Aset</option>
                                                <option value="Poliklinik">Poliklinik</option>
                                                <option value="Rawat Inap">Rawat Inap</option>
                                                <option value="Radiologi">Radiologi</option>
                                                <option value="Rehabilitasi Medik">Rehabilitasi Medik</option>
                                                <option value="Rekam Medik">Rekam Medik</option>
                                                <option value="Ruang Bersalin">Ruang Bersalin</option>
                                                <option value="Tata Graha">Tata Graha</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="tanggal">Tanggal:</label>
                                            <input type="date" class="form-control" id="tanggal" name="tanggal" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="jenis">Jenis Dokumen:</label>
                                            <select class="form-control select2bs4" id="jenis" name="jenis" style="width: 100%;" required>
                                                <option selected disabled>Pilih Jenis Dokumen</option>
                                                <option value="SPO">SPO</option>
                                                <option value="Formulir">Formulir</option>
                                                <option value="PPK">PPK</option>
                                                <option value="UTW">UTW</option>
                                                <option value="Clinical Pathway">Clinical Pathway</option>
                                                <option value="Lainnya">Lainnya</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="perubahan">Perubahan Yang Diminta:</label>
                                            <select class="form-control select2bs4" id="perubahan" name="perubahan" style="width: 100%;" required>
                                                <option selected disabled>Pilih Perubahan Yang Diminta</option>
                                                <option value="Penerbitan Dokumen Baru">Penerbitan Dokumen Baru</option>
                                                <option value="Penghapusan">Penghapusan</option>
                                                <option value="Revisi Dokumen">Revisi Dokumen</option>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label for="no_dokumen">No Dokumen:</label>
                                            <input type="text" class="form-control" id="no_dokumen" name="no_dokumen" placeholder="Masukkan No Dokumen" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="judul_dokumen">Judul Dokumen:</label>
                                            <input type="text" class="form-control" id="judul_dokumen" name="judul_dokumen" placeholder="Masukkan Judul Dokumen" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="no_revisi">No Revisi:</label>
                                            <input type="text" class="form-control" id="no_revisi" name="no_revisi" placeholder="Masukkan No Revisi" required>
                                        </div>

                                        <div class="form-group">
                                            <label for="alasan_dokumen">Alasan Penerbitan/Perubahan/Penghapusan:</label>
                                            <select class="form-control select2bs4" id="alasan_dokumen" name="alasan_dokumen" style="width: 100%;" required>
                                                <option selected disabled>Pilih Salah Satu</option>
                                                <option value="Penerbitan">Penerbitan</option>
                                                <option value="Perubahan">Perubahan</option>
                                                <option value="Penghapusan">Penghapusan</option>
                                            </select>
                                            <textarea type="text" class="form-control" id="alasan" name="alasan" row="3" required></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="usulan_perubahan">Usulan Perubahan:</label>
                                            <textarea type="text" class="form-control" id="usulan_perubahan" name="usulan_perubahan" row="3" required></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="bagian_revisi">Bagian Yang Direvisi:</label>
                                            <textarea type="text" class="form-control" id="bagian_revisi" name="bagian_revisi" row="3" required></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="sebelum">Sebelum:</label>
                                            <textarea type="text" class="form-control" id="sebelum" name="sebelum" row="3" required></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label for="usulan">Usulan:</label>
                                            <textarea type="text" class="form-control" id="usulan" name="usulan" row="3" required></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="file_pdf">Upload File:</label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input" id="file_pdf" name="file_pdf" accept=".pdf">
                                                <label class="custom-file-label" for="file_pdf">Choose file</label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <i>Ket: Jika sudah mengisi form harap konfirmasi ke sekretaris komite mutu</i>
                                        </div>
                                        <!-- /.card-body -->
                                        <input type="hidden" name="waktu_input" id="waktu_input">
                                        <div class="card-footer">
                                            <button type="submit" class="btn btn-primary" style="margin-left: -17px;">Submit</button>
                                            <a href="data-pengajuan-dokumen.php" class="btn btn-primary">Tampilkan Data</a>
                                        </div>
                                </form>
                            </div>
                            <!-- /.card -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.card-body -->
                </div>
                <!-- /.card -->
            </section> <!-- /.content -->
        </div> <!-- /.row -->
    </div><!-- /.container-fluid -->

    <!-- jQuery -->
    <script src="../../../plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="../../../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- Select2 -->
    <script src="../../../plugins/select2/js/select2.full.min.js"></script>
    <!-- Bootstrap4 Duallistbox -->
    <script src="../../../plugins/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js"></script>
    <!-- InputMask -->
    <script src="../../../plugins/moment/moment.min.js"></script>
    <script src="../../../plugins/inputmask/jquery.inputmask.min.js"></script>
    <!-- date-range-picker -->
    <script src="../../../plugins/daterangepicker/daterangepicker.js"></script>
    <!-- bootstrap color picker -->
    <script src="../../../plugins/bootstrap-colorpicker/js/bootstrap-colorpicker.min.js"></script>
    <!-- Tempusdominus Bootstrap 4 -->
    <script src="../../../plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
    <!-- Bootstrap Switch -->
    <script src="../../../plugins/bootstrap-switch/js/bootstrap-switch.min.js"></script>
    <!-- BS-Stepper -->
    <script src="../../../plugins/bs-stepper/js/bs-stepper.min.js"></script>
    <!-- dropzonejs -->
    <script src="../../../plugins/dropzone/min/dropzone.min.js"></script>
    <!-- AdminLTE App -->
    <script src="../../../dist/js/adminlte.min.js"></script>
    <!-- Sweat Alert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.js"></script>
    <!-- Page specific script -->
    <script src="../../../dist/js/script.js"></script>
    <script src="../../../dist/js/validasi-form2.js"></script>
</body>

</html>