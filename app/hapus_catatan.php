<?php
include 'koneksi.php';
session_start();

// Hanya guru yang bisa menghapus
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'guru'){
    die("Hanya guru yang bisa menghapus catatan!");
}

// Ambil ID catatan dari URL
$id_catatan = $_GET['id'] ?? 0;
if(!$id_catatan){
    die("ID catatan tidak ditemukan!");
}

// Hapus catatan
$sql = "DELETE FROM catatan_piket WHERE id_catatan=?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "i", $id_catatan);
$exec = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);

if($exec){
    // Redirect kembali ke halaman catatan
    header("Location: catatan_guru.php");
    exit;
}else{
    die("Gagal menghapus catatan: ".mysqli_error($koneksi));
}
?>
