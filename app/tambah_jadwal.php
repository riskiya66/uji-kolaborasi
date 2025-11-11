<?php
include 'koneksi.php';
session_start();

// Proses tambah data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_siswa = $_POST['id_siswa'];
    $id_tugas = $_POST['id_tugas'];
    $hari     = $_POST['hari'];
    $waktu    = $_POST['waktu'];

    $query = "INSERT INTO piket (id_siswa, id_tugas, hari, waktu)
              VALUES ('$id_siswa', '$id_tugas', '$hari', '$waktu')";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data piket berhasil ditambahkan!'); window.location='jadwal_piket.php';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan data!');</script>";
    }
}

// Ambil data untuk dropdown
$siswa = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY nama");
$tugas = mysqli_query($koneksi, "SELECT * FROM tugas ORDER BY nama_tugas");
?>

<?php include 'header.php'; ?>
<?php include('navbar.php'); ?>

<!-- Sidebar -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <?php include('logo.php'); ?>
    <?php include('sidebar.php'); ?>
</aside>

<!-- Content Wrapper -->
<div class="content-wrapper">
<?php include('content_header.php'); ?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Tambah Jadwal Piket</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #e0f0ff, #f5f9ff);
    margin: 0;
    padding: 0;
}
.container {
    max-width: 800px;
    margin: 50px auto;
    background: #fff;
    padding: 35px 40px;
    border-radius: 12px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.1);
}
h2 {
    text-align: center;
    color: #1e6091;
    margin-bottom: 25px;
    letter-spacing: 0.5px;
}
form label {
    display: block;
    font-weight: 600;
    margin-top: 15px;
    margin-bottom: 5px;
    color: #333;
}
form select, form input {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 15px;
    font-family: 'Poppins', sans-serif;
    transition: 0.2s;
}
form select:focus, form input:focus {
    border-color: #1e6091;
    box-shadow: 0 0 5px rgba(30,96,145,0.3);
    outline: none;
}
button {
    background: #1e6091;
    color: white;
    border: none;
    padding: 10px 20px;
    font-size: 15px;
    border-radius: 8px;
    margin-top: 25px;
    cursor: pointer;
    transition: 0.2s;
}
button:hover {
    background: #155579;
}
a.kembali {
    display: inline-block;
    margin-top: 15px;
    color: #1e6091;
    text-decoration: none;
}
a.kembali:hover {
    text-decoration: underline;
}
</style>
</head>
<body>

<div class="container">
    <h2>➕ Tambah Jadwal Piket</h2>
    <form method="post">

        <label>Hari</label>
        <select name="hari" required>
            <option value="">-- Pilih Hari --</option>
            <option value="Senin">Senin</option>
            <option value="Selasa">Selasa</option>
            <option value="Rabu">Rabu</option>
            <option value="Kamis">Kamis</option>
            <option value="Jumat">Jumat</option>
        </select>

        <label>Waktu</label>
        <select name="waktu" required>
            <option value="">-- Pilih Waktu --</option>
            <option value="Pagi">Pagi</option>
            <option value="Siang">Sore</option>
        </select>

        <label>Nama Siswa</label>
        <select name="id_siswa" required>
            <option value="">-- Pilih Siswa --</option>
            <?php while ($row = mysqli_fetch_assoc($siswa)): ?>
                <option value="<?= $row['id']; ?>">
                    <?= htmlspecialchars($row['nama']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Tugas</label>
        <select name="id_tugas" required>
            <option value="">-- Pilih Tugas --</option>
            <?php while ($row = mysqli_fetch_assoc($tugas)): ?>
                <option value="<?= $row['id']; ?>">
                    <?= htmlspecialchars($row['nama_tugas']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <button type="submit">Simpan</button>
        <a href="jadwal_piket.php" class="kembali">← Kembali ke Jadwal</a>
    </form>
</div>

</body>
</html>
