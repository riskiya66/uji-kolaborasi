<?php
include 'koneksi.php';
session_start();

// Hanya guru yang bisa akses
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'guru'){
    header('Location: register.php');
    exit;
}

// Ambil ID catatan dari URL
$id_catatan = $_GET['id'] ?? 0;

// Ambil data catatan beserta id_siswa
$sql = "SELECT * FROM catatan_piket WHERE id_catatan=?";
$stmt = mysqli_prepare($koneksi,$sql);
mysqli_stmt_bind_param($stmt,"i",$id_catatan);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$catatan = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if(!$catatan) die("Catatan tidak ditemukan!");

// Ambil data siswa untuk select
$siswa = mysqli_query($koneksi, "SELECT * FROM siswa ORDER BY nama");

// Proses update
if($_SERVER['REQUEST_METHOD']=='POST'){
    $id_siswa = $_POST['id_siswa'];
    $hari = $_POST['hari'];
    $keterangan = $_POST['keterangan'];

    // Ambil nama siswa berdasarkan id
    $siswaData = mysqli_query($koneksi, "SELECT nama FROM siswa WHERE id='$id_siswa'");
    $siswaRow = mysqli_fetch_assoc($siswaData);
    $nama_siswa = $siswaRow['nama'];

    $sql = "UPDATE catatan_piket SET nama_siswa=?, nama_siswa=?, hari=?, keterangan=? WHERE id_catatan=?";
    $stmt = mysqli_prepare($koneksi,$sql);
    mysqli_stmt_bind_param($stmt,"sissi",$nama_siswa,$id_siswa,$hari,$keterangan,$id_catatan);
    $exec = mysqli_stmt_execute($stmt);
    if(!$exec){
        die("Update gagal: " . mysqli_error($koneksi));
    }
    mysqli_stmt_close($stmt);

    header('Location: catatan_guru.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Catatan Piket</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { background: #f0f4f8; font-family: 'Poppins', sans-serif; }
.container { max-width: 700px; margin: 50px auto; background: #fff; padding: 30px 35px; border-radius: 12px; box-shadow: 0 4px 16px rgba(0,0,0,0.1); }
h2 { text-align: center; color: #1e6091; margin-bottom: 25px; }
form label { font-weight: 600; margin-top: 15px; display: block; }
form select, form textarea { width: 100%; padding: 10px; margin-top: 5px; border-radius: 8px; border: 1px solid #ccc; font-size: 15px; }
form select:focus, form textarea:focus { outline: none; border-color: #1e6091; box-shadow: 0 0 5px rgba(30,96,145,0.3); }
button { background: #1e6091; color: white; border: none; padding: 12px; width: 100%; border-radius: 8px; margin-top: 20px; font-weight: 600; cursor: pointer; transition: 0.3s; }
button:hover { background: #155579; }
a.kembali { display: inline-block; margin-top: 15px; color: #1e6091; text-decoration: none; }
a.kembali:hover { text-decoration: underline; }
</style>
</head>
<body>

<div class="container">
<h2>✏️ Edit Catatan Piket</h2>

<form method="POST">
    <label>Nama Siswa</label>
    <select name="id_siswa" required>
        <?php while($s = mysqli_fetch_assoc($siswa)): ?>
            <option value="<?= $s['id']; ?>" <?= ($s['id']==$catatan['nama_siswa'])?'selected':''; ?>>
                <?= htmlspecialchars($s['nama']); ?>
            </option>
        <?php endwhile; ?>
    </select>

    <label>Hari</label>
    <select name="hari" required>
        <?php foreach(['Senin','Selasa','Rabu','Kamis','Jumat'] as $h): ?>
            <option value="<?= $h ?>" <?= ($catatan['hari']==$h)?'selected':''; ?>><?= $h ?></option>
        <?php endforeach; ?>
    </select>

    <label>Keterangan</label>
    <textarea name="keterangan" rows="5" required><?= htmlspecialchars($catatan['keterangan']); ?></textarea>

    <button type="submit">Update Catatan</button>
</form>

<a href="catatan_guru.php" class="kembali">← Kembali ke Catatan</a>
</div>

</body>
</html>
