<?php
include 'koneksi.php';
cek_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) { http_response_code(400); exit('Permintaan tidak valid. Muat ulang halaman.'); }
if (!id_shift_aktif($koneksi)) {
    $idKasir = (int)$_SESSION['id_kasir'];
    $waktu = sekarang();
    $stmt = $koneksi->prepare("INSERT INTO shift(id_kasir,waktu_mulai,catatan_angsulan,status) VALUES(?,?,NULL,'aktif')");
    $stmt->bind_param('is', $idKasir, $waktu);
    $stmt->execute();
    $stmt->close();
}
header('Location: dasbor.php');
exit;
