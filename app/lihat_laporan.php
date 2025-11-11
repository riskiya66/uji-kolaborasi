<?php
include 'koneksi.php';

$id_piket = $_GET['id_piket'] ?? null;
$minggu = $_GET['minggu'] ?? null;

if (!$id_piket || !$minggu) {
    echo "<p>Data tidak ditemukan.</p>";
    exit;
}

$stmt = mysqli_prepare($koneksi, "
    SELECT s.nama AS nama_siswa, t.nama_tugas, l.tanggal, l.waktu, l.keterangan, l.foto
    FROM laporan_piket l
    JOIN piket p ON l.id_piket = p.id
    JOIN siswa s ON p.id_siswa = s.id
    JOIN tugas t ON p.id_tugas = t.id
    WHERE l.id_piket = ? AND l.minggu = ? AND MONTH(l.tanggal) = MONTH(CURDATE()) AND YEAR(l.tanggal) = YEAR(CURDATE())
    ORDER BY l.tanggal ASC
");
mysqli_stmt_bind_param($stmt, "ii", $id_piket, $minggu);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    echo "<p>Tidak ada laporan minggu ini.</p>";
    exit;
}

while ($data = mysqli_fetch_assoc($result)) {
    echo "<div style='border:1px solid #ddd;padding:8px;margin-bottom:8px;border-radius:6px;'>";
    echo "<p><strong>Nama:</strong> " . htmlspecialchars($data['nama_siswa']) . "</p>";
    echo "<p><strong>Tugas:</strong> " . htmlspecialchars($data['nama_tugas']) . "</p>";
    echo "<p><strong>Tanggal:</strong> " . htmlspecialchars($data['tanggal']) . "</p>";
    echo "<p><strong>Waktu:</strong> " . htmlspecialchars($data['waktu']) . "</p>";
    echo "<p><strong>Keterangan:</strong><br>" . nl2br(htmlspecialchars($data['keterangan'])) . "</p>";
    if (!empty($data['foto'])) {
        echo "<img src='" . htmlspecialchars($data['foto']) . "' style='max-width:100%;border-radius:6px;margin-top:5px;'/>";
    }
    echo "</div>";
}
