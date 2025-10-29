<?php
require_once 'config.php';
$stmt = $pdo->query("SELECT u.id_user, u.username, l.nama_level
                     FROM user u JOIN level l ON u.id_level = l.id_level");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data User</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            transition: background-color 0.4s ease, color 0.4s ease;
        }

        .dark-mode {
            background-color: #121212 !important;
            color: #f1f1f1 !important;
        }

        .dark-mode .container {
            background-color: #1e1e1e !important;
            color: #f1f1f1;
            border-radius: 10px;
            padding: 20px;
        }

        .dark-mode .table {
            background-color: #2c2c2c;
            color: #f1f1f1;
        }

        .dark-mode .table th {
            background-color: #343a40 !important;
            color: white;
        }

        .dark-mode .table-striped > tbody > tr:nth-of-type(odd) {
            background-color: #1f1f1f;
        }

        .toggle-mode-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 999;
        }

        .table {
            transition: background-color 0.3s ease, color 0.3s ease;
        }
    </style>
</head>
<body id="page-body" class="bg-light">

    <!-- Tombol Toggle Dark Mode -->
    <div class="toggle-mode-btn">
        <button id="toggle-btn" class="btn btn-sm btn-dark" onclick="toggleDarkMode()">🌙 Dark Mode</button>
    </div>

    <div class="container mt-5 shadow-lg">
        <h2 class="text-center mb-4">Daftar User dan Level</h2>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID User</th>
                        <th>Username</th>
                        <th>Level</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch()): ?>
                    <tr>
                        <td><?= $row['id_user'] ?></td>
                        <td><?= $row['username'] ?></td>
                        <td><?= $row['nama_level'] ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <div class="text-center mt-4">
            <a href="index.php" class="btn btn-outline-primary">⬅️ Kembali ke Dashboard</a>
        </div>
    </div>

    <!-- Script Toggle Dark Mode -->
    <script>
        function toggleDarkMode() {
            const body = document.getElementById("page-body");
            const btn = document.getElementById("toggle-btn");
            body.classList.toggle("dark-mode");

            if (body.classList.contains("dark-mode")) {
                btn.innerHTML = "☀️ Light Mode";
                btn.classList.remove("btn-dark");
                btn.classList.add("btn-light");
            } else {
                btn.innerHTML = "🌙 Dark Mode";
                btn.classList.remove("btn-light");
                btn.classList.add("btn-dark");
            }
        }
    </script>

</body>
</html>
