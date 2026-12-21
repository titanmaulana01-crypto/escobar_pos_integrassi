<?php
include 'koneksi.php';
$idShift = cek_shift($koneksi);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) { http_response_code(400); exit('Permintaan tidak valid.'); }
try {
    $koneksi->begin_transaction();
    // Pesanan yang belum dibayar ditutup sebagai batal agar tidak ikut ke transaksi berikutnya.
    $stmt = $koneksi->prepare("UPDATE pesanan SET status='batal' WHERE id_shift=? AND status='keranjang'");
    $stmt->bind_param('i', $idShift); $stmt->execute(); $stmt->close();
    $waktu = sekarang();
    $stmt = $koneksi->prepare("UPDATE shift SET status='selesai', waktu_selesai=? WHERE id_shift=? AND status='aktif'");
    $stmt->bind_param('si', $waktu, $idShift); $stmt->execute();
    if ($stmt->affected_rows !== 1) throw new RuntimeException('Shift sudah ditutup atau tidak ditemukan.');
    $stmt->close();
    $koneksi->commit();
    header('Location: laporan.php?id=' . $idShift); exit;
} catch (Throwable $e) {
    $koneksi->rollback();
    $_SESSION['error_shift'] = $e->getMessage();
    header('Location: dasbor.php'); exit;
}
