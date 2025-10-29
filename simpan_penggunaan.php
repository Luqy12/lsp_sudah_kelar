<?php
$start = microtime(true);
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Status Simpan Penggunaan</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* ... (style tetap sama seperti sebelumnya) ... */
    </style>
</head>
<body>
<div class="result-box">
    <h2>Hasil Simpan Penggunaan</h2>
    <?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id_pelanggan = $_POST['id_pelanggan'] ?? '';
        $bulan = $_POST['bulan'] ?? '';
        $tahun = $_POST['tahun'] ?? '';
        $meter_awal = $_POST['meter_awal'] ?? '';
        $meter_akhir = $_POST['meter_akhir'] ?? '';
        $tanggal = $_POST['tanggal'] ?? date('Y-m-d');

        if (empty($id_pelanggan) || empty($bulan) || empty($tahun) || empty($meter_awal) || empty($meter_akhir)) {
            echo "<p style='color:red;'>❌ Semua data harus diisi lengkap.</p>";
        } elseif (!is_numeric($meter_awal) || !is_numeric($meter_akhir)) {
            echo "<p style='color:red;'>❌ Meter awal dan akhir harus berupa angka.</p>";
        } elseif ((int)$meter_akhir < (int)$meter_awal) {
            echo "<p style='color:red;'>❌ Meter akhir tidak boleh lebih kecil dari meter awal.</p>";
        } else {
            $cek = $pdo->prepare("SELECT COUNT(*) FROM pelanggan WHERE id_pelanggan = ?");
            $cek->execute([$id_pelanggan]);
            $jumlah = $cek->fetchColumn();

            if ($jumlah == 0) {
                echo "<p style='color:red;'>❌ ID Pelanggan tidak ditemukan di database.</p>";
            } else {
                try {
                    // Simpan ke tabel penggunaan
                    $stmt = $pdo->prepare("INSERT INTO penggunaan (id_pelanggan, bulan, tahun, meter_awal, meter_akhir, tanggal)
                        VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$id_pelanggan, $bulan, $tahun, $meter_awal, $meter_akhir, $tanggal]);

                    // Gunakan tarif tetap (misalnya 1352)
                    $tarif = 1352;
                    $total_meter = $meter_akhir - $meter_awal;
                    $total_tagihan = $total_meter * $tarif;

                    // Simpan ke tabel tagihan
                    $tagihan_stmt = $pdo->prepare("
                        INSERT INTO tagihan (id_pelanggan, bulan, tahun, jumlah_tagihan, tanggal)
                        VALUES (?, ?, ?, ?, ?)
                    ");
                    $tagihan_stmt->execute([$id_pelanggan, $bulan, $tahun, $total_tagihan, $tanggal]);

                    echo "<p style='color:green;'>✅ Data penggunaan dan tagihan berhasil disimpan.</p>";
                } catch (PDOException $e) {
                    echo "<p style='color:red;'>❌ Gagal menyimpan data: " . $e->getMessage() . "</p>";
                }
            }
        }
    } else {
        echo "<p style='color:red;'>Akses tidak valid.</p>";
    }

    $end = microtime(true);
    $execution_time = number_format($end - $start, 6);
    $memory_usage = number_format(memory_get_usage() / 1024, 2);
    ?>
    <div class="profiling">
        <h3>📊 Profil Eksekusi Program</h3>
        <ul>
            <li><strong>⏱️ Waktu Eksekusi:</strong> <?= $execution_time ?> detik</li>
            <li><strong>🧠 Memori Digunakan:</strong> <?= $memory_usage ?> KB</li>
        </ul>
    </div>
    <a class="btn-back" href="form_penggunaan.php">⬅️ Kembali ke Form</a>
</div>
</body>
</html>
