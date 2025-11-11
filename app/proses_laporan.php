<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_piket = $_POST['id_piket'] ?? null;
    $minggu = $_POST['minggu'] ?? null; // 1-4
    $keterangan = $_POST['keterangan'] ?? '';
    $tanggal = date('Y-m-d');
    $waktu = date('H:i:s');

    if (!$id_piket || !$minggu) {
        echo "<p>Data tidak lengkap.</p>";
        exit;
    }

    // Upload foto jika ada
    $fotoPath = null;
    if (!empty($_FILES['foto']['name'])) {
        $folder = 'uploads/';
        if (!is_dir($folder)) mkdir($folder, 0777, true);

        $filename = time() . '_' . basename($_FILES['foto']['name']);
        $targetFile = $folder . $filename;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $targetFile)) {
            $fotoPath = $targetFile;
        }
    }

    // Cek apakah laporan minggu ini sudah ada
    $stmtCheck = mysqli_prepare($koneksi, "
        SELECT id FROM laporan_piket 
        WHERE id_piket = ? AND minggu = ? AND MONTH(tanggal)=MONTH(CURDATE()) AND YEAR(tanggal)=YEAR(CURDATE())
    ");
    mysqli_stmt_bind_param($stmtCheck, "ii", $id_piket, $minggu);
    mysqli_stmt_execute($stmtCheck);
    $resCheck = mysqli_stmt_get_result($stmtCheck);

    if (mysqli_num_rows($resCheck) > 0) {
        echo "<p>Laporan minggu ini sudah ada.</p>";
        echo "<a href='laporan_piket.php'>Kembali</a>";
        exit;
    }

    // Insert laporan
    $stmt = mysqli_prepare($koneksi, "
        INSERT INTO laporan_piket (id_piket, minggu, tanggal, waktu, keterangan, foto)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    mysqli_stmt_bind_param($stmt, "iissss", $id_piket, $minggu, $tanggal, $waktu, $keterangan, $fotoPath);
    mysqli_stmt_execute($stmt);

    header("Location: laporan_piket.php");
    exit;
} else {
    echo "<p>Metode request tidak valid.</p>";
}
