<?php
include 'koneksi.php';
session_start();

// Deteksi hari saat ini
$hariSekarang = date('l');
switch ($hariSekarang) {
    case 'Monday': $hariSekarang = 'Senin'; break;
    case 'Tuesday': $hariSekarang = 'Selasa'; break;
    case 'Wednesday': $hariSekarang = 'Rabu'; break;
    case 'Thursday': $hariSekarang = 'Kamis'; break;
    case 'Friday': $hariSekarang = 'Jumat'; break;
    default: $hariSekarang = null;
}

if (!$hariSekarang) {
    echo "<h2 style='text-align:center;margin-top:50px;'>Hari ini tidak ada jadwal piket 😊</h2>";
    exit;
}

// Ambil data piket hari ini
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
WHERE piket.hari = '$hariSekarang'
ORDER BY siswa.nama
";
$result = mysqli_query($koneksi, $query);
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
<meta charset="utf-8">
<title>Jadwal Piket Hari Ini</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<style>
body { font-family:'Poppins',sans-serif; background:#f0f4f8; margin:0; padding:0; }
h2 { text-align:center; color:#1e3a8a; margin:30px 0; }

.table-container {
    max-width:1000px; 
    margin:0 auto 50px; 
    background:#fff; 
    padding:20px; 
    border-radius:15px; 
    box-shadow:0 8px 25px rgba(0,0,0,0.1);
}

.table thead tr {
    background: linear-gradient(90deg,#3b82f6,#60a5fa);
    color:#fff;
    text-align:left;
}
.table th, .table td { 
    padding:12px; 
    vertical-align:middle;
}
.table tbody tr {
    transition: all 0.2s ease-in-out;
}
.table tbody tr:hover {
    background:#e0f2ff;
    transform: translateY(-2px);
}
.badge { padding:5px 10px; border-radius:8px; font-size:0.85rem; color:#fff; margin-right:5px; }
.badge-pagi { background:#0ea5e9; }
.badge-siang { background:#f59e0b; }
.badge-tugas { background:#10b981; }
.badge-new { background:#f43f5e; }

#searchInput {
    width:100%;
    max-width:400px;
    margin-bottom:15px;
    padding:8px 12px;
    border-radius:8px;
    border:1px solid #ccc;
    font-size:1rem;
}

@media(max-width:768px){
    .table-container{ padding:15px; }
    .table th, .table td{ padding:8px; font-size:0.9rem; }
    #searchInput{ font-size:0.9rem; }
}
</style>
</head>
<body>

<h2>🧹 Jadwal Piket Hari <?= $hariSekarang ?></h2>

<div class="table-container">
    <input type="text" id="searchInput" placeholder="Cari siswa..." onkeyup="filterTable()">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Nama Siswa</th>
                <th>Tugas</th>
                <th>Waktu</th>
            </tr>
        </thead>
        <tbody id="piketTable">
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td>
                    <?= htmlspecialchars($row['nama_siswa']) ?>
                    
                </td>
                <td><span class="badge badge-tugas"><?= htmlspecialchars($row['nama_tugas']) ?></span></td>
                <td><span class="badge <?= $row['waktu']=='Pagi'?'badge-pagi':'badge-siang' ?>"><?= htmlspecialchars($row['waktu']) ?></span></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="3" style="text-align:center;color:#888;">Belum ada jadwal untuk hari ini</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

<script>
function filterTable() {
    var input = document.getElementById("searchInput");
    var filter = input.value.toLowerCase();
    var table = document.getElementById("piketTable");
    var tr = table.getElementsByTagName("tr");
    for(var i=0;i<tr.length;i++){
        var td = tr[i].getElementsByTagName("td")[0];
        if(td){
            var txtValue = td.textContent || td.innerText;
            tr[i].style.display = txtValue.toLowerCase().indexOf(filter) > -1 ? "" : "none";
        }
    }
}
</script>

</body>
</html>
