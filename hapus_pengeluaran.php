<?php
include 'koneksi.php';
$idShift = cek_shift($koneksi);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) { http_response_code(400); exit('Permintaan tidak valid.'); }
$id = (int)($_POST['id'] ?? 0);
$stmt = $koneksi->prepare('DELETE FROM pengeluaran WHERE id_pengeluaran=? AND id_shift=?');
$stmt->bind_param('ii', $id, $idShift); $stmt->execute(); $stmt->close();
header('Location: akhiri_shift.php'); exit;
