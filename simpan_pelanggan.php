<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $daya = $_POST['daya'];

    $stmt = $pdo->prepare("INSERT INTO pelanggan (id_pelanggan, nama, alamat, daya) VALUES (?, ?, ?, ?)");
    if ($stmt->execute([$id, $nama, $alamat, $daya])) {
        echo "Data berhasil disimpan. <a href='form_pelanggan.php'>Kembali</a>";
    } else {
        echo "Gagal menyimpan data.";
    }
}
?>
