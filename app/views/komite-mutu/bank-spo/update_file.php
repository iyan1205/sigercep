<?php
include '../../koneksi.php';

// Fungsi untuk menambahkan spasi sebelum huruf besar kedua dan seterusnya
function tambahSpasi($text) {
    $text = preg_replace('/([a-z])([A-Z])/', '$1 $2', $text);
    $text = str_replace('&', ' & ', $text);
    return $text;
}

// Ambil semua data dari kolom 'unit' yang perlu diperbaiki
$sql = "SELECT id, unit FROM data_bank_spo";
$result = mysqli_query($koneksi, $sql);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $id = $row['id'];
        $unit_lama = $row['unit'];
        $unit_baru = tambahSpasi($unit_lama); // Format ulang dengan spasi

        // Update hanya jika data berubah
        if ($unit_lama !== $unit_baru) {
            $update_sql = "UPDATE data_bank_spo SET unit = '$unit_baru' WHERE id = $id";
            mysqli_query($koneksi, $update_sql);
        }
    }
    echo "Update nama unit berhasil!";
} else {
    echo "Error mengambil data: " . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>
