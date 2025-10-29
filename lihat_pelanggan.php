<?php
require_once 'config.php';
$stmt = $pdo->query("SELECT * FROM pelanggan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pelanggan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            transition: background-color 0.4s ease, color 0.4s ease;
        }

        .dark-mode {
            background-color: #121212 !important;
            color: #e0e0e0 !important;
        }

        .dark-mode .table {
            color: #e0e0e0;
        }

        .dark-mode .table thead {
            background-color: #343a40;
            color: white;
        }

        .dark-mode .table-striped tbody tr:nth-of-type(odd) {
            background-color: #1f1f1f;
        }

        .toggle-mode-btn {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 999;
        }

        .btn-kembali {
            margin-top: 30px;
        }
    </style>
</head>
<body id="page-body" class="bg-light">

    <!-- Tombol Toggle Mode -->
    <div class="toggle-mode-btn">
        <button id="toggle-btn" class="btn btn-dark btn-sm" onclick="toggleDarkMode()">🌙 Dark Mode</button>
    </div>

    <div class="container mt-5">
        <h2 class="text-center mb-4">Data Pelanggan</h2>

        <div class="table-responsive">
            <table class="table table-bordered table-striped shadow">
                <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Daya (Watt)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = $stmt->fetch()): ?>
                    <tr>
                        <td><?= $row['id_pelanggan'] ?></td>
                        <td><?= $row['nama'] ?></td>
                        <td><?= $row['alamat'] ?></td>
                        <td><?= $row['daya'] ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Tombol Kembali -->
        <div class="text-center">
            <a href="index.php" class="btn btn-success btn-kembali">← Kembali ke Dashboard</a>
        </div>
    </div>

    <!-- Script Toggle Mode -->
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
