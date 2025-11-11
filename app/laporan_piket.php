<?php
include 'koneksi.php';
session_start();
$daftarHari = ['Senin','Selasa','Rabu','Kamis','Jumat'];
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
<title>Laporan Piket Bulanan</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body { 
    background: #f0f4f8; 
    font-family: 'Poppins', sans-serif; 
}

.containerr { 
    margin-top: 40px;
    text-align: left;
}

/* Judul */
h2 { color: #1e3a8a; text-align:center; }

/* Wrapper tabel center */
.table-wrapper {
    display: flex;
    justify-content: center;
    margin-bottom: 40px;
}

/* Tabel compact */
table { 
    background: #fff; 
    border-radius: 12px; 
    overflow: hidden; 
    box-shadow: 0 4px 12px rgba(0,0,0,0.08); 
    font-size: 0.9rem; 
    table-layout: fixed; 
}

th { 
    background: linear-gradient(90deg, #3b82f6, #60a5fa); 
    color: #fff; 
    text-align: center; 
    font-weight: 600; 
    padding: 6px 8px;
}

td { 
    text-align: center; 
    vertical-align: middle;
    padding: 6px 8px;
    white-space: nowrap;
}

/* Kolom minggu sempit */
td:nth-child(3), td:nth-child(4), td:nth-child(5), td:nth-child(6) { width: 50px; }

/* Tombol ✅ / ☐ */
button { 
    border: none; 
    background: none; 
    font-size: 18px; 
    cursor: pointer; 
    transition: transform 0.2s;
}

button.filled { color: #16a34a; }
button.filled:hover { transform: scale(1.2); }

button.empty { color: #94a3b8; }
button.empty:hover { transform: scale(1.2); }

/* Modal */
.modal-content { border-radius: 12px; }
.modal-header { background: #3b82f6; color: #fff; border-top-left-radius: 12px; border-top-right-radius: 12px; }
.modal-footer { border-top: none; }
</style>
</head>
<body>

<div class="containerr">
  <h2 class="mb-4">📅 Laporan Piket</h2>

  <?php foreach ($daftarHari as $hari): ?>
    <h5 class="text-primary mt-4" style="margin-left: 115px;"><?= $hari ?></h5>
    <div class="table-wrapper">
      <table class="table table-bordered align-middle" style="max-width:900px;">
        <thead>
          <tr>
            <th>Nama</th>
            <th>Tugas</th>
            <th>M1</th>
            <th>M2</th>
            <th>M3</th>
            <th>M4</th>
          </tr>
        </thead>
        <tbody>
        <?php
          $result = mysqli_query($koneksi, "
            SELECT p.id AS id_piket, s.nama AS nama_siswa, t.nama_tugas
            FROM piket p
            JOIN siswa s ON p.id_siswa = s.id
            JOIN tugas t ON p.id_tugas = t.id
            WHERE p.hari = '$hari'
            ORDER BY s.nama
          ");

          while ($row = mysqli_fetch_assoc($result)) {
              echo "<tr>";
              echo "<td>{$row['nama_siswa']}</td>";
              echo "<td>{$row['nama_tugas']}</td>";

              for ($i = 1; $i <= 4; $i++) {
                  $cek = mysqli_query($koneksi, "
                      SELECT id FROM laporan_piket 
                      WHERE id_piket = {$row['id_piket']} 
                        AND minggu = $i
                        AND MONTH(tanggal) = MONTH(CURDATE())
                        AND YEAR(tanggal) = YEAR(CURDATE())
                  ");
                  $sudah = mysqli_num_rows($cek) > 0;

                  if ($sudah) {
                      echo "<td><button class='filled' data-id='{$row['id_piket']}' data-minggu='{$i}' data-bs-toggle='modal' data-bs-target='#detailModal'>✅</button></td>";
                  } else {
                      echo "<td><button class='empty' data-id='{$row['id_piket']}' data-minggu='{$i}' data-bs-toggle='modal' data-bs-target='#inputModal'>☐</button></td>";
                  }
              }

              echo "</tr>";
          }
        ?>
        </tbody>
      </table>
    </div>
  <?php endforeach; ?>
</div>

<!-- Modal Input -->
<div class="modal fade" id="inputModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="proses_laporan.php" method="POST" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">Isi Laporan Piket</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="id_piket" id="inputIdPiket">
          <input type="hidden" name="minggu" id="inputMinggu">

          <div class="mb-3">
            <label class="form-label">Foto Dokumentasi</label>
            <input type="file" name="foto" class="form-control">
          </div>
          <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="keterangan" class="form-control" rows="3" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="detailModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Detail Laporan</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="detailContent">Memuat data...</div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// modal input laporan
document.querySelectorAll('button.empty').forEach(btn => {
  btn.addEventListener('click', () => {
    document.getElementById('inputIdPiket').value = btn.dataset.id;
    document.getElementById('inputMinggu').value = btn.dataset.minggu;
  });
});

// modal detail laporan
document.querySelectorAll('button.filled').forEach(btn => {
  btn.addEventListener('click', () => {
    const id = btn.dataset.id;
    const minggu = btn.dataset.minggu;
    fetch(`lihat_laporan.php?id_piket=${id}&minggu=${minggu}`)
      .then(res => res.text())
      .then(data => document.getElementById('detailContent').innerHTML = data);
  });
});
</script>

</body>
</html>
