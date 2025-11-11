<?php
include 'koneksi.php';
session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'guru'){
    header('Location: register.php');
    exit;
}

// Ambil daftar siswa
$siswaResult = mysqli_query($koneksi, "SELECT id, nama FROM siswa ORDER BY nama");
$siswa = [];
while($row = mysqli_fetch_assoc($siswaResult)){
    $siswa[$row['id']] = $row['nama'];
}

// Hitung catatan tiap siswa per minggu
$bulan = date('m');
$tahun = date('Y');
$aktivitas = [];
foreach($siswa as $id => $nama){
    $aktivitas[$nama] = [0,0,0,0]; // minggu 1-4
    $res = mysqli_query($koneksi, "
        SELECT minggu, COUNT(*) AS total 
        FROM laporan_piket lp
        JOIN piket p ON lp.id_piket = p.id
        WHERE p.id_siswa = $id AND MONTH(lp.tanggal) = $bulan AND YEAR(lp.tanggal) = $tahun
        GROUP BY minggu
    ");
    while($r = mysqli_fetch_assoc($res)){
        $minggu = (int)$r['minggu'];
        if($minggu >= 1 && $minggu <=4){
            $aktivitas[$nama][$minggu-1] = (int)$r['total'];
        }
    }
}

// Warna berbeda tiap siswa
$colors = ['#3b82f6','#2563eb','#60a5fa','#1e40af','#93c5fd','#1e3a8a'];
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
<title>Grafik Aktivitas Piket</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>

.container { max-width:900px; margin:auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 4px 16px rgba(0,0,0,0.1); }
h2 { text-align:center; color:#1e3a8a; margin-bottom:30px; }
</style>
</head>
<body>

<div class="container">
<h2>📈 Grafik Aktivitas Piket</h2>
<canvas id="grafikAktivitas"></canvas>
</div>

<script>
const ctx = document.getElementById('grafikAktivitas').getContext('2d');

const data = {
    labels: ['Minggu 1','Minggu 2','Minggu 3','Minggu 4'],
    datasets: [
        <?php 
        $i=0;
        foreach($aktivitas as $nama => $dataMinggu): 
            $color = $colors[$i % count($colors)];
        ?>
        {
            label: '<?= addslashes($nama) ?>',
            data: <?= json_encode($dataMinggu) ?>,
            fill: false,
            borderColor: '<?= $color ?>',
            backgroundColor: '<?= $color ?>',
            tension: 0.3,
            pointStyle: 'circle',
            pointRadius: 6
        },
        <?php $i++; endforeach; ?>
    ]
};

const config = {
    type: 'line',
    data: data,
    options: {
        responsive:true,
        plugins: {
            legend: { position: 'top', labels: { boxWidth:12, padding:15 } },
            tooltip: { mode:'nearest', intersect:true }
        },
        scales: {
            y: {
                beginAtZero: true,
                stepSize: 1,
                title: { display:true, text:'Jumlah Kehadiran' }
            },
            x: {
                title: { display:true, text:'Minggu' }
            }
        }
    }
};

new Chart(ctx, config);
</script>

</body>
</html>
