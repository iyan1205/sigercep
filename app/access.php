<?php
$menu = [
    'komplain' => true,
    'reservasi' => true,
    'desain_grafis' => true,
    'k3rs' => true,
    'komite_mutu' => true,
    'komite_medik' => true,
    'sdm_hukum' => true,
    'kesiapan_ambulance' => true,
    'toner' => true,
    'visitasi' => true,
    'peminjaman' => true,
    'pengadaan_aset' => true,
    'hardware' => true,
    'upload-spo' => true,
    'upload-sdm' => true,
    'upload-komite-medik' => true,
];

if ($_SESSION['level'] == 'SUPER ADMIN') {
} else if ($_SESSION['level'] == 'ADMIN') {
    $menu['toner'] = false;
    $menu['visitasi'] = false;
    $menu['peminjaman'] = false;
    $menu['hardware'] = false;
    $menu['upload-spo'] = false;
    $menu['upload-sdm'] = false;
} else if ($_SESSION['level'] == 'USER') {
    $menu['toner'] = false;
    $menu['visitasi'] = false;
    $menu['peminjaman'] = false;
    $menu['hardware'] = false;
    $menu['upload-spo'] = false;
    $menu['upload-sdm'] = false;
    $menu['upload-komite-medik'] = false;
}

if ($_SESSION['level'] == 'ADMIN' && $_SESSION['nama'] == 'MUTU') {
    $menu['upload-spo'] = true;
}

if ($_SESSION['level'] == 'ADMIN' && $_SESSION['nama'] == 'SDM') {
    $menu['upload-sdm'] = true;
}

if ($_SESSION['level'] == 'ADMIN' && $_SESSION['nama'] == 'KOMITE MEDIK') {
    $menu['upload-komite-medik'] = true;
}