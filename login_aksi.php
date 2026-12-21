<?php
include 'koneksi.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: login.php'); exit; }
$kode = trim((string)($_POST['kode_kasir'] ?? ''));
$password = (string)($_POST['password'] ?? '');
$stmt = $koneksi->prepare('SELECT id_kasir,nama FROM kasir WHERE kode_kasir=? AND password_hash=SHA2(?,256) AND aktif=1 LIMIT 1');
$stmt->bind_param('ss', $kode, $password); $stmt->execute(); $data = $stmt->get_result()->fetch_assoc(); $stmt->close();
if ($data) {
    session_regenerate_id(true);
    $_SESSION['id_kasir'] = (int)$data['id_kasir'];
    $_SESSION['nama'] = $data['nama'];
    if (id_shift_aktif($koneksi)) { header('Location: dasbor.php'); }
    else { header('Location: buka_shift.php'); }
    exit;
}
header('Location: login.php?pesan=gagal'); exit;
