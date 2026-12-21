<?php
include 'koneksi.php';
$idShift = cek_shift($koneksi);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid() || ($_POST['aksi'] ?? '') !== 'hapus') { http_response_code(400); exit('Permintaan tidak valid.'); }
$idDetail = (int)($_POST['id_detail'] ?? 0);
$idPesanan = id_keranjang($koneksi);
$stmt = $koneksi->prepare('DELETE FROM detail_pesanan WHERE id_detail=? AND id_pesanan=?');
$stmt->bind_param('ii', $idDetail, $idPesanan); $stmt->execute(); $stmt->close();
hitung($koneksi, $idPesanan);
header('Location: keranjang.php'); exit;
