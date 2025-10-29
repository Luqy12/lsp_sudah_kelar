<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Penggunaan Listrik</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
            margin: 0;
            transition: background-color 0.3s, color 0.3s;
        }
        .dark-mode {
            background-color: #121212;
            color: #e0e0e0;
        }
        .container {
            background: #fff;
            padding: 20px;
            max-width: 500px;
            margin: auto;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            transition: background-color 0.3s, color 0.3s;
        }
        .dark-mode .container {
            background-color: #1e1e1e;
            color: #e0e0e0;
            box-shadow: 0 0 15px rgba(255,255,255,0.05);
        }
        h2 {
            text-align: center;
            color: #333;
            transition: color 0.3s;
        }
        .dark-mode h2 {
            color: #ffffff;
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input[type="text"],
        input[type="number"],
        input[type="date"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-top: 5px;
            transition: background-color 0.3s, color 0.3s;
        }
        .dark-mode input {
            background-color: #2c2c2c;
            color: #fff;
            border: 1px solid #555;
        }
        button {
            margin-top: 15px;
            background: #28a745;
            color: white;
            padding: 10px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
        }
        button:hover {
            background: #218838;
        }

        .dark-mode button {
            background: #388e3c;
        }

        .dark-mode a {
            color: #90caf9;
        }

        .dark-toggle-btn {
            position: absolute;
            top: 15px;
            right: 20px;
            z-index: 999;
        }

        .toggle-mode-btn {
            padding: 8px 15px;
            background: #343a40;
            color: #fff;
            border: none;
            border-radius: 20px;
            cursor: pointer;
        }

        .toggle-mode-btn:hover {
            background: #495057;
        }

        #info_pelanggan {
            margin-top: 10px;
            padding: 10px;
            background: #f1f1f1;
            border-radius: 5px;
        }

        .dark-mode #info_pelanggan {
            background: #2a2a2a;
        }
    </style>
</head>
<body id="body">

    <!-- Tombol Toggle Mode -->
    <div class="dark-toggle-btn">
        <button id="modeButton" class="toggle-mode-btn" onclick="toggleDarkMode()">🌙 Dark Mode</button>
    </div>

    <div class="container">
        <h2>Form Input Penggunaan Listrik</h2>
        <form action="simpan_penggunaan.php" method="post">
            <label>ID Pelanggan:</label>
            <input type="number" name="id_pelanggan" id="id_pelanggan" required>

            <div id="info_pelanggan"></div>

            <label>Bulan:</label>
            <input type="text" name="bulan" required>

            <label>Tahun:</label>
            <input type="number" name="tahun" required>

            <label>Meter Awal:</label>
            <input type="number" name="meter_awal" required>

            <label>Meter Akhir:</label>
            <input type="number" name="meter_akhir" required>

            <label>Tanggal Pencatatan:</label>
            <input type="date" name="tanggal" required>

            <button type="submit">Simpan</button>
        </form>

        <div style="text-align:center; margin-top: 15px;">
            <a href="index.php">⬅️ Kembali ke Dashboard</a>
        </div>
    </div>

    <script>
        function toggleDarkMode() {
            const body = document.body;
            const btn = document.getElementById('modeButton');

            body.classList.toggle("dark-mode");

            if (body.classList.contains("dark-mode")) {
                btn.textContent = "☀️ Light Mode";
            } else {
                btn.textContent = "🌙 Dark Mode";
            }
        }

        // AJAX ambil info pelanggan
        $(document).ready(function () {
            $('#id_pelanggan').on('change', function () {
                var id = $(this).val();
                if (id !== '') {
                    $.ajax({
                        url: 'get_pelanggan.php',
                        type: 'POST',
                        data: { id_pelanggan: id },
                        success: function (data) {
                            $('#info_pelanggan').html(data);
                        }
                    });
                } else {
                    $('#info_pelanggan').html('');
                }
            });
        });
    </script>
</body>
</html>
