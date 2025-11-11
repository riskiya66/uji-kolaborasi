<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hari   = $_POST['hari'];
    $tugas  = $_POST['tugas'];
    $waktu  = $_POST['waktu'];
    $user_id = $_POST['user_id']; // ambil user_id dari dropdown

    $stmt = $koneksi->prepare("INSERT INTO piket (hari, tugas, waktu, user_id) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $hari, $tugas, $waktu, $user_id);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan data piket!');</script>";
    }
}
?>

<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Form Data Piket</title>
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #89f7fe, #66a6ff);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}
.container {
    background: #fff;
    padding: 30px 40px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    width: 380px;
}
h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #333;
}
input, select {
    width: 100%;
    padding: 10px;
    margin-top: 8px;
    border: 1px solid #ccc;
    border-radius: 8px;
    box-sizing: border-box;
}
button {
    width: 100%;
    background: #3498db;
    color: white;
    border: none;
    padding: 10px;
    margin-top: 15px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}
button:hover {
    background: #2980b9;
}
label {
    font-weight: 500;
}
</style>
</head>
<body>
<div class="container">
    <h2>Form Piket Kelas</h2>
    <form method="post" action="">

        <label>Hari</label><br>
        <select name="hari" required>
            <option value="">-- Pilih Hari --</option>
            <option value="Senin">Senin</option>
            <option value="Selasa">Selasa</option>
            <option value="Rabu">Rabu</option>
            <option value="Kamis">Kamis</option>
            <option value="Jumat">Jumat</option>
        </select><br>

        <label>Tugas</label><br>
        <input type="text" name="tugas" placeholder="Contoh: Menyapu kelas" required><br>

        <label>Waktu</label><br>
        <select name="waktu" required>
            <option value="">-- Pilih Waktu --</option>
            <option value="pagi">Pagi</option>
            <option value="sore">Sore</option>
        </select><br>

        <label>Petugas Piket</label><br>
        <select name="user_id" required>
            <option value="">-- Pilih Siswa / Guru --</option>
            <?php
            $result = mysqli_query($koneksi, "SELECT id, nama, role FROM role_pengguna");
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<option value='{$row['id']}'>{$row['nama']} ({$row['role']})</option>";
            }
            ?>
        </select><br>

        <button type="submit">Simpan Data</button>
    </form>
</div>
</body>
</html>
