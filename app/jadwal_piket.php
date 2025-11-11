<?php
include 'koneksi.php';
session_start();

// ambil data dari tiga tabel: piket, siswa, tugas
$query = "
SELECT 
    piket.id AS id_piket,
    siswa.nama AS nama_siswa,
    tugas.nama_tugas,
    piket.hari,
    piket.waktu
FROM piket
JOIN siswa ON piket.id_siswa = siswa.id
JOIN tugas ON piket.id_tugas = tugas.id
ORDER BY FIELD(piket.hari, 'Senin','Selasa','Rabu','Kamis','Jumat'), siswa.nama
";
$result = mysqli_query($koneksi, $query);
if (!$result) {
    die('Query error: ' . mysqli_error($koneksi));
}

// kelompokkan data berdasarkan hari
$jadwal = [];
while ($row = mysqli_fetch_assoc($result)) {
    $jadwal[$row['hari']][] = $row;
}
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
<title>Jadwal Piket Kelas</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f1f5f9;
    margin: 0;
    padding: 0;
}
h2 {
    text-align: center;
    color: #333;
    margin-top: 40px;
}
.btn-tambah {
    display: block;
    width: fit-content;
    margin: 0 auto 30px auto;
    background: linear-gradient(90deg, #1e90ff, #007bff);
    color: #fff;
    padding: 10px 18px;
    border: none;
    border-radius: 8px;
    font-size: 15px;
    text-decoration: none;
    transition: 0.3s;
}
.btn-tambah:hover {
    background: linear-gradient(90deg, #007bff, #0056b3);
}
.container {
    width: 90%;
    max-width: 1000px;
    margin: 30px auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 25px;
}
.card {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    padding: 20px;
    transition: 0.3s;
}
.card:hover {
    transform: translateY(-3px);
}
.card h3 {
    text-align: center;
    background: #1e90ff;
    color: white;
    padding: 6px;
    border-radius: 10px;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
th, td {
    padding: 8px 10px;
    border-bottom: 1px solid #eee;
    text-align: left;
}
th {
    background: #ecf6ff;
    color: #333;
}
td {
    color: #444;
}
.empty {
    text-align: center;
    color: #aaa;
    font-style: italic;
}
a.fas {
    text-decoration: none;
    color: #007bff;
    margin-right: 8px;
    transition: 0.2s;
}
a.fas:hover {
    color: #0056b3;
}
</style>
</head>
<body>

<h2>🧹 Jadwal Piket Mingguan</h2>
<a href="tambah_jadwal.php" class="btn-tambah">+ Tambah Jadwal</a>

<div class="container">
<?php 
$hariList = ['Senin','Selasa','Rabu','Kamis','Jumat'];
foreach ($hariList as $hari): 
?>
    <div class="card">
        <h3><?= $hari ?></h3>
        <table>
            <tr>
                <th>Nama</th>
                <th>Tugas</th>
                <th>Waktu</th>
                <th>Aksi</th>
            </tr>
            <?php if (!empty($jadwal[$hari])): ?>
                <?php foreach ($jadwal[$hari] as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nama_siswa']) ?></td>
                    <td><?= htmlspecialchars($row['nama_tugas']) ?></td>
                    <td><?= htmlspecialchars($row['waktu']) ?></td>
                    <td>
                        <a href="edit_jadwal.php?id_piket=<?= $row['id_piket'] ?>" class="fas fa-edit" title="Edit"></a>
                        <a href="hapus_jadwal.php?id_piket=<?= $row['id_piket'] ?>" class="fas fa-trash-alt" title="Hapus" onclick="return confirm('Yakin hapus data ini?')"></a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="4" class="empty">Belum ada jadwal</td></tr>
            <?php endif; ?>
        </table>
    </div>
<?php endforeach; ?>
</div>

</body>
</html>
