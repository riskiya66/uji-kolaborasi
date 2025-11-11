<?php
include 'koneksi.php';
session_start();

// Ambil ID dari URL dan validasi
$id_piket = $_GET['id_piket'] ?? null;
if (!$id_piket || !is_numeric($id_piket)) {
    echo "<script>alert('ID tidak valid!'); window.location='jadwal_piket.php';</script>";
    exit;
}

// Siapkan statement hapus (lebih aman)
$stmt = mysqli_prepare($koneksi, "DELETE FROM piket WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id_piket);

// Eksekusi dan beri notifikasi
if (mysqli_stmt_execute($stmt)) {
    echo "<script>
        alert('✅ Data piket berhasil dihapus!');
        window.location='jadwal_piket.php';
    </script>";
} else {
    echo "<script>
        alert('❌ Gagal menghapus data: " . mysqli_error($koneksi) . "');
        window.location='jadwal_piket.php';
    </script>";
}

mysqli_stmt_close($stmt);
mysqli_close($koneksi);
?>
