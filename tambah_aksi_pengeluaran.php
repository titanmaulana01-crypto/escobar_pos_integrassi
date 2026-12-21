<?php
include 'koneksi.php';
$idShift = cek_shift($koneksi);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) { http_response_code(400); exit('Permintaan tidak valid.'); }
$keterangan = trim((string)($_POST['keterangan'] ?? ''));
$jumlah = (int)($_POST['jumlah'] ?? 0);
if ($keterangan === '' || mb_strlen($keterangan) > 100 || $jumlah <= 0) {
    $_SESSION['pesan_pengeluaran'] = 'Keterangan dan nominal pengeluaran wajib diisi dengan benar.';
    header('Location: akhiri_shift.php'); exit;
}
$waktu = sekarang();
$stmt = $koneksi->prepare('INSERT INTO pengeluaran(id_shift,keterangan,jumlah,created_at) VALUES(?,?,?,?)');
$stmt->bind_param('isis', $idShift, $keterangan, $jumlah, $waktu); $stmt->execute(); $stmt->close();
header('Location: akhiri_shift.php'); exit;
