<?php
// Memulai koneksi ke database
require_once 'config.php';

// Ambil data dari form input user
$id_user = $_POST['id_user'];
$username = $_POST['username'];
$password_plain = $_POST['password']; // Password asli dari form
$id_level = $_POST['id_level'];

// Enkripsi password menggunakan password_hash (keamanan tinggi)
$password = password_hash($password_plain, PASSWORD_DEFAULT);

// Persiapkan query simpan ke database
$stmt = $pdo->prepare("INSERT INTO user (id_user, username, password, id_level) VALUES (?, ?, ?, ?)");

// Eksekusi query dengan data yang sudah disiapkan
$berhasil = $stmt->execute([$id_user, $username, $password, $id_level]);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Simpan User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <h1>⚡ Listrik Pascabayar</h1>
        <div>
            <a href="index.php">Dashboard</a>
            <a href="form_user.php">Input User</a>
        </div>
    </div>

    <div class="container">
        <?php if ($berhasil): ?>
            <h2 style="color:green;">✅ User berhasil ditambahkan.</h2>
        <?php else: ?>
            <h2 style="color:red;">❌ Gagal menambahkan user.</h2>
        <?php endif; ?>

        <p>
            <a href="form_user.php"><button>Tambah Lagi</button></a>
            <a href="index.php"><button style="background:#6c757d;">Kembali</button></a>
        </p>
    </div>
</body>
</html>
