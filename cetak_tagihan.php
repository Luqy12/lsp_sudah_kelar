<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

require 'config.php';
require 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

date_default_timezone_set('Asia/Jakarta');

function formatTanggalJamIndonesia($timestamp)
{
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
             'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];
    $tanggal = date('d', $timestamp);
    $bulanIndo = $bulan[(int)date('m', $timestamp)];
    $tahun = date('Y', $timestamp);
    $jam = date('H:i', $timestamp);
    return "$tanggal $bulanIndo $tahun, Pukul $jam WIB";
}

$tanggalCetak = formatTanggalJamIndonesia(time());

// ✅ Query perhitungan tagihan dinamis
$sql = "SELECT p.nama, pg.bulan, pg.tahun, pg.meter_awal, pg.meter_akhir,
        (pg.meter_akhir - pg.meter_awal) AS pemakaian,
        t.tarif_per_watt,
        (pg.meter_akhir - pg.meter_awal) * t.tarif_per_watt AS tagihan
        FROM pelanggan p
        JOIN penggunaan pg ON p.id_pelanggan = pg.id_pelanggan
        JOIN tarif t ON p.daya = t.daya
        ORDER BY p.nama";
$result = $pdo->query($sql);

$options = new Options();
$options->set('defaultFont', 'Arial');
$dompdf = new Dompdf($options);

$html = '<style>
    body { font-family: Arial, sans-serif; }
    h2 { text-align: center; color: #003366; }
    table { border-collapse: collapse; width: 100%; margin-top: 10px; }
    th {
        background-color: #003366;
        color: white;
        padding: 8px;
        text-align: left;
    }
    td {
        background-color: #f2f6ff;
        padding: 8px;
    }
    tr:nth-child(even) td {
        background-color: #e6f0ff;
    }
    .footer {
        margin-top: 20px;
    }
</style>';

foreach ($result as $data) {
    $isiQR = "Pembayaran tagihan listrik\nNama: {$data['nama']}\nBulan: {$data['bulan']} {$data['tahun']}\nTagihan: Rp " . number_format($data['tagihan'], 0, ',', '.');
    $qr = QrCode::create($isiQR)->setSize(150);
    $writer = new PngWriter();
    $qrResult = $writer->write($qr);
    $qrImage = $qrResult->getDataUri();

    $html .= '
    <div>
        <h2>Tagihan Listrik</h2>
        <p style="text-align: right; font-size: 12px;">Dicetak: ' . $tanggalCetak . '</p>
        <table border="1">
            <tr><th>Nama</th><td>' . $data['nama'] . '</td></tr>
            <tr><th>Bulan</th><td>' . $data['bulan'] . '</td></tr>
            <tr><th>Tahun</th><td>' . $data['tahun'] . '</td></tr>
            <tr><th>Meter Awal</th><td>' . $data['meter_awal'] . '</td></tr>
            <tr><th>Meter Akhir</th><td>' . $data['meter_akhir'] . '</td></tr>
            <tr><th>Pemakaian</th><td>' . $data['pemakaian'] . ' kWh</td></tr>
            <tr><th>Tarif per Watt</th><td>Rp ' . number_format($data['tarif_per_watt'], 0, ',', '.') . '</td></tr>
            <tr><th>Total Tagihan</th><td><strong style="color: red;">Rp ' . number_format($data['tagihan'], 0, ',', '.') . '</strong></td></tr>
        </table>
        <div class="footer">
            <p><strong>QR Pembayaran:</strong></p>
            <img src="' . $qrImage . '" alt="QR Code" width="150" height="150">
        </div>
    </div>
    <div style="page-break-after: always;"></div>
    ';
}

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("Tagihan_Pelanggan.pdf", ["Attachment" => false]);
exit;
