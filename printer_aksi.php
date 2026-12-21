<?php
include 'koneksi.php';
cek_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) { http_response_code(400); exit('Permintaan tidak valid.'); }
$idPrinter = (int)($_POST['id_printer'] ?? 0);
$stmt = $koneksi->prepare('SELECT id_printer FROM printer WHERE id_printer=?');
$stmt->bind_param('i', $idPrinter); $stmt->execute(); $exists = $stmt->get_result()->fetch_assoc(); $stmt->close();
if ($exists) {
    $koneksi->begin_transaction();
    $koneksi->query('UPDATE printer SET terhubung=0');
    $stmt = $koneksi->prepare('UPDATE printer SET terhubung=1 WHERE id_printer=?');
    $stmt->bind_param('i', $idPrinter); $stmt->execute(); $stmt->close();
    $koneksi->commit();
}
header('Location: printer.php'); exit;
