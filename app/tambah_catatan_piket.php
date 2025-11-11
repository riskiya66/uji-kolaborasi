<?php
include 'koneksi.php';
session_start();

// Cek role, hanya guru yang boleh akses
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='guru') {
    die("Hanya guru yang bisa menambah catatan!");
}

// Ambil daftar siswa dari tabel siswa
$siswa_result = mysqli_query($koneksi, "SELECT id, nama FROM siswa ORDER BY nama ASC");

// Proses form ketika submit
if($_SERVER['REQUEST_METHOD']=='POST'){
    $id_siswa = $_POST['id_siswa'];
    $hari = $_POST['hari'];
    $keterangan = $_POST['keterangan'];

    $sql = "INSERT INTO catatan_piket (nama_siswa,hari,keterangan) VALUES (?,?,?)";
    $stmt = mysqli_prepare($koneksi,$sql);
    mysqli_stmt_bind_param($stmt,"iss",$id_siswa,$hari,$keterangan);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    header('Location: catatan_guru.php');
    exit;
}
?>

<?php include 'header.php'; ?>
<?php include('navbar.php'); ?>

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <?php include('logo.php'); ?>
    <?php include('sidebar.php'); ?>
</aside>

<div class="content-wrapper">
    <?php include('content_header.php'); ?>

<div class="container my-5" style="max-width:600px;">
    <div class="card shadow-sm p-4">
        <h2 class="text-center mb-4" style="color:#1e3a8a;">Tambah Catatan Piket</h2>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Nama Siswa:</label>
                <select name="id_siswa" class="form-control" required>
                    <option value="">-- Pilih Siswa --</option>
                    <?php while($siswa = mysqli_fetch_assoc($siswa_result)): ?>
                        <option value="<?= $siswa['id'] ?>"><?= htmlspecialchars($siswa['nama']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Hari:</label>
                <select name="hari" class="form-control" required>
                    <option value="Senin">Senin</option>
                    <option value="Selasa">Selasa</option>
                    <option value="Rabu">Rabu</option>
                    <option value="Kamis">Kamis</option>
                    <option value="Jumat">Jumat</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan:</label>
                <textarea name="keterangan" class="form-control" rows="4" placeholder="Tulis catatan siswa..." required></textarea>
            </div>

            <button type="submit" class="btn btn-primary w-100">Simpan</button>
        </form>
        <a href="catatan_guru.php" class="btn btn-secondary w-100 mt-3">Kembali</a>
    </div>
</div>

</div>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
