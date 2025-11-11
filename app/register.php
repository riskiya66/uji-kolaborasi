<?php
session_start();
include 'koneksi.php'; // koneksi ke database

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // hashing md5 sesuai data di DB

    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($koneksi, $query);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        $_SESSION['user'] = $user;
        header('Location: index.php');
        exit;
    } else {
        $error = "❌ Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Siswa</title>
<style>
    * {
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }
    body {
        margin: 0;
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(135deg, #3a7bd5, #00d2ff);
    }
    .login-box {
        background: #ffffff;
        width: 340px;
        padding: 35px 40px;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        animation: fadeIn 0.8s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    h2 {
        text-align: center;
        color: #1e3c72;
        margin-bottom: 25px;
        font-size: 1.8em;
        letter-spacing: 1px;
    }
    input[type="text"], input[type="password"] {
        width: 100%;
        padding: 12px;
        margin: 8px 0 15px 0;
        border: 1px solid #ccc;
        border-radius: 8px;
        transition: 0.3s;
    }
    input[type="text"]:focus, input[type="password"]:focus {
        border-color: #00aaff;
        box-shadow: 0 0 5px rgba(0,170,255,0.3);
        outline: none;
    }
    button {
        width: 100%;
        padding: 12px;
        background: linear-gradient(135deg, #0072ff, #00c6ff);
        color: #fff;
        font-weight: bold;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s;
    }
    button:hover {
        background: linear-gradient(135deg, #005bea, #00b4db);
        transform: translateY(-2px);
    }
    .error {
        color: #d8000c;
        background-color: #ffd2d2;
        padding: 10px;
        border-radius: 5px;
        text-align: center;
        margin-top: 15px;
        font-size: 0.9em;
    }
    .footer {
        text-align: center;
        margin-top: 25px;
        color: #666;
        font-size: 0.85em;
    }
</style>
</head>
<body>

<div class="login-box">
    <h2>Login Siswa</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="Masukkan username" required autofocus>
        <input type="password" name="password" placeholder="Masukkan password" required>
        <button type="submit">Masuk</button>
    </form>
    <?php if (!empty($error)): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>
    <div class="footer">
        © 2025 GoClean
    </div>
</div>

</body>
</html>