<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Input Pelanggan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            transition: background-color 0.4s ease, color 0.4s ease;
            background-color: #f0f0f0;
        }
        .dark-mode {
            background-color: #121212 !important;
            color: #e0e0e0 !important;
        }
        .dark-mode .form-control {
            background-color: #1f1f1f;
            color: #e0e0e0;
            border-color: #444;
        }
        .dark-mode .form-label {
            color: #ddd;
        }
        .dark-mode .btn-primary {
            background-color: #1976d2;
            border-color: #1976d2;
        }
        .dark-mode a {
            color: #90caf9;
        }
        .card {
            transition: background-color 0.4s ease, color 0.4s ease;
        }
        .dark-mode .card {
            background-color: #1e1e1e;
            color: #ffffff;
        }
        .toggle-mode-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }
    </style>
</head>
<body class="bg-light" id="page-body">

    <!-- Tombol Toggle Dark Mode -->
    <div class="toggle-mode-btn">
        <button id="modeToggleBtn" class="btn btn-sm btn-dark" onclick="toggleDarkMode()">🌙 Dark Mode</button>
    </div>

    <div class="container mt-5">
        <div class="col-md-6 mx-auto">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h3 class="text-center mb-4">Form Input Pelanggan</h3>

                    <form action="simpan_pelanggan.php" method="post">
                        <div class="mb-3">
                            <label for="id" class="form-label">ID Pelanggan</label>
                            <input type="number" class="form-control" name="id" required>
                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" name="nama" required>
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <input type="text" class="form-control" name="alamat" required>
                        </div>

                        <div class="mb-3">
                            <label for="daya" class="form-label">Daya (watt)</label>
                            <input type="number" class="form-control" name="daya" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <a href="index.php" class="text-decoration-none me-3">⬅️ Kembali ke Dashboard</a>
                        <a href="lihat_pelanggan.php" class="text-decoration-none">📋 Lihat Data Pelanggan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script Toggle Dark Mode -->
    <script>
        function toggleDarkMode() {
            const body = document.getElementById("page-body");
            const toggleBtn = document.getElementById("modeToggleBtn");
            body.classList.toggle('dark-mode');

            if (body.classList.contains('dark-mode')) {
                toggleBtn.innerHTML = "☀️ Light Mode";
            } else {
                toggleBtn.innerHTML = "🌙 Dark Mode";
            }
        }
    </script>

</body>
</html>
