<?php
// Hak akses unit berdasarkan jabatan dan level
$unit_access = [
    'SUPER ADMIN' => ['all'], // Bisa akses semua unit
    'ADMIN' => [],
    'USER' => ['all'],
];

// Validasi awal $_SESSION
if (!isset($_SESSION['unit']) || !is_array($_SESSION['unit'])) {
    $_SESSION['unit'] = [];
}
if (!isset($_SESSION['jabatan'])) {
    $_SESSION['jabatan'] = '';
}
if (!isset($_SESSION['level'])) {
    $_SESSION['level'] = '';
}

// Atur akses berdasarkan jabatan spesifik
if ($_SESSION['jabatan'] == 'SPV' || $_SESSION['jabatan'] == 'MANAGER') {
    $unit_data = [
        'Marketing' => ['Pemasaran', 'Layanan Pelanggan'],
        'Komite' => ['Duty Manajer', 'Komite Etik & Hukum', 'Komite Keperawatan', 'Komite Medik', 'Komite Mutu', 'Komite PPI', 'Komite PPRA', 'Komite Nakes Lain', 'Komite K3RS', 'Komite Farmasi Terapi'],
        'Pelayanan Medis' => ['IGD', 'Poliklinik', 'Dialisis', 'Rawat Inap', 'Intensif', 'Kamar Operasi & CSSD', 'Ruang Bersalin', 'Dept. Pelayanan Medis'],
        'Penunjang Medis' => ['Farmasi', 'Div. HLC', 'Laboratorium', 'Rehabilitasi Medik', 'Rekam Medik', 'Radiologi', 'Gizi', 'Dept. Penunjang Medis'],
        'Keperawatan' => ['Asuhan Mutu', 'Logistik & Pengembangan'],
        'SDM' => ['Dept. SDM & Hukum'],
        'Umum' => ['Tata Graha', 'Pengadaan & Aset', 'Pemeliharaan', 'Div. Teknologi Informasi'],
        'Akuntansi Keuangan' => ['Div. Akuntansi', 'Div. Keuangan', 'Admisi & Billing'],
        'Casemix' => ['Dept. Casemix']
    ];

    foreach ($unit_data as $unit_name => $unit_values) {
        if (!in_array($unit_name, $_SESSION['unit'])) {
            $_SESSION['unit'][] = $unit_name;
            $unit_access['ADMIN'] = array_merge($unit_access['ADMIN'], $unit_values);
        }
    }

    $_SESSION['unit'] = array_unique($_SESSION['unit']);
}

// Jika level SUPER ADMIN, akses semua unit
if ($_SESSION['level'] == 'SUPER ADMIN') {
    $unit_filter = ''; // Tidak ada filter, akses semua data
} else {
    $allowed_units = isset($unit_access[$_SESSION['level']]) ? $unit_access[$_SESSION['level']] : [];
    if (in_array('all', $allowed_units)) {
        $unit_filter = ''; // Akses semua unit
    } elseif (!empty($allowed_units)) {
        $units = "'" . implode("', '", array_unique($allowed_units)) . "'";
        $unit_filter = "WHERE unit IN ($units)";
    } else {
        $unit_filter = "WHERE 1 = 0"; // Blokir semua data
    }
}

// Query data dengan filter
$stmt = $koneksi->prepare("SELECT * FROM data_pengajuan_dokumen $unit_filter");
$stmt->execute();
$result = $stmt->get_result();
