<?php
require_once 'config.php';

$stmt = $pdo->query("SELECT p.nama, pg.bulan, pg.tahun, pg.meter_awal, pg.meter_akhir, 
    (pg.meter_akhir - pg.meter_awal) AS pemakaian,
    (pg.meter_akhir - pg.meter_awal) * 1352 AS tagihan
    FROM pelanggan p JOIN penggunaan pg ON p.id_pelanggan = pg.id_pelanggan");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lihat Tagihan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
            transition: background 0.3s, color 0.3s;
        }

        .dark-mode {
            background-color: #121212;
            color: #f1f1f1;
        }

        table {
            width: 90%;
            margin: auto;
            border-collapse: collapse;
            background: white;
            transition: background 0.3s, color 0.3s;
        }

        .dark-mode table {
            background: #1f1f1f;
            color: #f1f1f1;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ccc;
        }

        th {
            background-color: #17a2b8;
            color: white;
        }

        .dark-mode th {
            background-color: #0d7377;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        .dark-mode tr:hover {
            background-color: #333333;
        }

        h2 {
            text-align: center;
        }

        button {
            margin: 10px;
            padding: 10px 15px;
            border: none;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .top-right {
            position: absolute;
            top: 15px;
            right: 15px;
        }

        .back {
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <button class="top-right" id="toggleModeBtn" onclick="toggleMode()">Dark Mode</button>

    <h2>Daftar Tagihan Listrik</h2>

    <table>
        <tr>
            <th>Nama</th>
            <th>Bulan</th>
            <th>Tahun</th>
            <th>Meter Awal</th>
            <th>Meter Akhir</th>
            <th>Pemakaian</th>
            <th>Total Tagihan (Rp)</th>
        </tr>
        <?php while ($row = $stmt->fetch()): ?>
        <tr>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['bulan'] ?></td>
            <td><?= $row['tahun'] ?></td>
            <td><?= $row['meter_awal'] ?></td>
            <td><?= $row['meter_akhir'] ?></td>
            <td><?= $row['pemakaian'] ?></td>
            <td><?= number_format($row['tagihan'], 0, ',', '.') ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <div class="back">
        <a href="index.php">
            <button>Kembali ke Dashboard</button>
        </a>
        <a href="cetak_tagihan.php" target="_blank">
            <button>Cetak PDF Tagihan</button>
        </a>
    </div>

    <script>
        function toggleMode() {
            document.body.classList.toggle('dark-mode');
            const btn = document.getElementById('toggleModeBtn');
            if (document.body.classList.contains('dark-mode')) {
                btn.textContent = 'Light Mode';
            } else {
                btn.textContent = 'Dark Mode';
            }
        }
    </script>
</body>
</html>
