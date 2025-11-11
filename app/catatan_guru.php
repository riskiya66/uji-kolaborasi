<?php
include 'koneksi.php';
session_start();

if(!isset($_SESSION['user'])){
    header('Location: register.php');
    exit;
}

$role = $_SESSION['user']['role'];

$query = "SELECT c.id_catatan, s.nama AS nama_siswa, c.hari, c.keterangan, c.tanggal
          FROM catatan_piket c
          JOIN siswa s ON c.nama_siswa = s.id
          ORDER BY FIELD(c.hari,'Senin','Selasa','Rabu','Kamis','Jumat'), c.tanggal DESC";
$result = mysqli_query($koneksi, $query);

$catatan_per_hari = [];
while($row = mysqli_fetch_assoc($result)){
    $catatan_per_hari[$row['hari']][] = $row;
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

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Catatan Piket</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
body { 
    background: #f0f4f8; 
    font-family: 'Poppins', sans-serif; 
}
.container-wrapper{ 
    max-width: 950px; 
    margin: auto;
    padding: 30px 15px; 
}
h1{ 
    color: #1e3a8a; 
    margin-bottom: 20px; 
}
p { 
    font-size: 0.95rem; 
    margin-bottom: 20px; 
}

.button-add{ 
    padding: 8px 20px; 
    border-radius:8px; 
    background: #0d47a1; 
    color:#fff;  
    text-decoration: none; 
    display:inline-block; 
    transition: 0.3s;  
    margin-bottom: 25px; 
    margin-top: 10px;
}
.button-add:hover{ background:#1565c0; }

.day-section{ margin-bottom:40px; }
.day-header{ font-size:1.2rem; font-weight:bold; color:#fff; padding:8px 15px; border-radius:8px; background: linear-gradient(90deg,#3b82f6,#60a5fa); margin-bottom:15px; display:inline-block; }

.card{ margin-bottom:15px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.08); transition:0.3s; }
.card:hover{ transform: translateY(-2px); box-shadow:0 6px 16px rgba(0,0,0,0.15); }
.card-body h5{ margin-bottom:8px; color:#0d1a80; font-weight:600; }
.card-body p{ margin-bottom:8px; }
.card-body small{ color:#666; }

.buttonn{ text-decoration:none; margin-right:5px; padding:5px 12px; border-radius:6px; color:#fff; background-color:#0d47a1; font-size:0.9rem; display:inline-block; transition:0.3s; }
.buttonn:hover{ background-color:#1565c0; }

.badge-new{ background:#16a34a; color:#fff; font-size:0.8rem; padding:3px 6px; border-radius:6px; margin-left:5px; }

@media(max-width:768px){
    .container-wrapper{ padding:15px; }
    .day-header{ font-size:1rem; }
    .buttonn, .button-add{ font-size:0.8rem; padding:4px 10px; }
}
</style>
</head>
<body>

<div class="container-wrapper">
    <h1 class="text-center">📘 Catatan Wali Kelas</h1>

    <?php if($role=='guru'): ?>
        <div class="text-center mb-4">
            <a href="tambah_catatan_piket.php" class="button-add"><i class="bi bi-plus-circle"></i> Tambah Catatan</a>
        </div>
    <?php endif; ?>

    <?php foreach($catatan_per_hari as $hari=>$catatans): ?>
        <div class="day-section">
            <div class="day-header"><?= $hari ?></div>

            <?php foreach($catatans as $catatan): ?>
                <div class="card">
                    <div class="card-body">
                        <h5><?= htmlspecialchars($catatan['nama_siswa']) ?>
                        <?php if(date('Y-m-d', strtotime($catatan['tanggal'])) == date('Y-m-d')): ?>
                            <span class="badge-new">Baru</span>
                        <?php endif; ?>
                        </h5>
                        <p><?= htmlspecialchars($catatan['keterangan']) ?></p>
                        <small><i class="bi bi-clock"></i> <?= $catatan['tanggal'] ?></small><br><br>
                        <?php if($role=='guru'): ?>
                            <a href="edit_catatan_piket.php?id=<?= $catatan['id_catatan'] ?>" class="buttonn"><i class="bi bi-pencil"></i> Edit</a>
                            <a href="hapus_catatan.php?id=<?= $catatan['id_catatan'] ?>" class="buttonn" onclick="return confirm('Yakin ingin hapus catatan?')"><i class="bi bi-trash"></i> Hapus</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endforeach; ?>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>


