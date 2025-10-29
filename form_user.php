<?php
require_once 'config.php';
$level = $pdo->query("SELECT id_level, nama_level FROM level")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input User</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body.dark-mode {
            background-color: #121212;
            color: #f0f0f0ff;
        }
        .dark-mode .navbar,
        .dark-mode .card-header {
            background-color: #1f1f1f !important;
        }
        .dark-mode .card {
            background-color: #2c2c2c;
            color: #f0f0f0;
        }
        .dark-mode .form-control,
        .dark-mode .form-select {
            background-color: #3a3a3a;
            color: #fff;
            border-color: #555;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary px-4">
    <a class="navbar-brand fw-bold" href="#"><i class="bi bi-lightning-charge-fill"></i> Listrik Pascabayar</a>
    <div class="collapse navbar-collapse justify-content-between">
        <div class="navbar-nav">
            <a class="nav-link" href="index.php">Dashboard</a>
            <a class="nav-link" href="form_user.php">Input User</a>
            <a class="nav-link" href="lihat_user.php">Data User</a>
        </div>
        <button id="darkToggle" class="btn btn-sm btn-light">
            <i class="bi bi-moon"></i> Dark Mode
        </button>
    </div>
</nav>

<!-- Form Input -->
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header">
            <h4 class="mb-0">Form Input User</h4>
        </div>
        <div class="card-body">
            <form action="simpan_user.php" method="post">
                <div class="mb-3">
                    <label class="form-label">ID User</label>
                    <input type="number" name="id_user" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="text" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Level</label>
                    <select name="id_level" class="form-select" required>
                        <option disabled selected>-- Pilih Level --</option>
                        <?php foreach ($level as $l): ?>
                            <option value="<?= $l['id_level'] ?>"><?= $l['nama_level'] ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-success"><i class="bi bi-check-circle"></i> Simpan</button>
                <a href="index.php" class="btn btn-secondary"><i class="bi bi-arrow-left-circle"></i> Kembali</a>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Dark Mode Script -->
<script>
    const toggle = document.getElementById("darkToggle");
    toggle.addEventListener("click", () => {
        document.body.classList.toggle("dark-mode");
        const isDark = document.body.classList.contains("dark-mode");
        toggle.innerHTML = isDark 
            ? '<i class="bi bi-brightness-high"></i> Light Mode'
            : '<i class="bi bi-moon"></i> Dark Mode';
    });
</script>

</body>
</html>
