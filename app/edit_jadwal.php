<?php
include 'koneksi.php';
session_start();

// Ambil ID dari URL
$id = $_GET['id_piket'] ?? null;
if (!$id) {
    die("ID tidak ditemukan!");
}

// Ambil data piket berdasarkan ID (ikut relasi siswa & tugas)
$query = "
    SELECT p.*, s.nama AS nama_siswa, t.nama_tugas 
    FROM piket p
    JOIN siswa s ON p.id_siswa = s.id
    JOIN tugas t ON p.id_tugas = t.id
    WHERE p.id = '$id'
";
$result = mysqli_query($koneksi, $query);
if (!$result || mysqli_num_rows($result) == 0) {
    die("Data tidak ditemukan!");
}
$data = mysqli_fetch_assoc($result);

// Ambil data untuk dropdown
$siswa = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY nama");
$tugas = mysqli_query($koneksi, "SELECT * FROM tugas ORDER BY nama_tugas");

// Proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hari     = $_POST['hari'];
    $id_siswa = $_POST['id_siswa'];
    $id_tugas = $_POST['id_tugas'];
    $waktu    = $_POST['waktu'];

    $update = "
        UPDATE piket 
        SET hari='$hari', id_siswa='$id_siswa', id_tugas='$id_tugas', waktu='$waktu' 
        WHERE id='$id'
    ";

    if (mysqli_query($koneksi, $update)) {
        echo "<script>alert('Data berhasil diperbarui!'); window.location='jadwal_piket.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>";
    }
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

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Jadwal Piket</title>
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
    width: 100%;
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
    <h2>✏️ Edit Jadwal Piket</h2>
    <form method="POST">

        <label>Hari</label>
        <select name="hari" required>
            <?php 
            $hariList = ['Senin','Selasa','Rabu','Kamis','Jumat'];
            foreach ($hariList as $hari): 
                $selected = ($hari == $data['hari']) ? 'selected' : '';
                echo "<option value='$hari' $selected>$hari</option>";
            endforeach;
            ?>
        </select>

        <label>Nama Siswa</label>
        <select name="id_siswa" required>
            <?php while ($s = mysqli_fetch_assoc($siswa)): ?>
                <option value="<?= $s['id']; ?>" <?= ($s['id'] == $data['id_siswa']) ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($s['nama']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Tugas</label>
        <select name="id_tugas" required>
            <?php while ($t = mysqli_fetch_assoc($tugas)): ?>
                <option value="<?= $t['id']; ?>" <?= ($t['id'] == $data['id_tugas']) ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($t['nama_tugas']); ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Waktu</label>
        <select name="waktu" required>
            <option value="Pagi" <?= ($data['waktu']=='Pagi')?'selected':''; ?>>Pagi</option>
            <option value="Siang" <?= ($data['waktu']=='Siang')?'selected':''; ?>>Siang</option>
        </select>

        <button type="submit">Simpan Perubahan</button>
        <a href="jadwal_piket.php" class="kembali">← Kembali ke Jadwal</a>
    </form>
</div>

</body>
</html>
