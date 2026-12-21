<?php
include 'koneksi.php';
$idShift = cek_shift($koneksi);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) { http_response_code(400); exit('Permintaan tidak valid. Muat ulang halaman.'); }
$metode = ($_POST['metode'] ?? '') === 'qris' ? 'qris' : 'tunai';
$idPesanan = id_keranjang($koneksi);
$uang = $metode === 'qris' ? 0 : (int)($_POST['uang'] ?? 0);
$waktu = sekarang();
try {
    $koneksi->begin_transaction();
    $stmt = $koneksi->prepare("SELECT total,status FROM pesanan WHERE id_pesanan=? AND id_shift=? AND id_kasir=? FOR UPDATE");
    $idKasir = (int)$_SESSION['id_kasir'];
    $stmt->bind_param('iii', $idPesanan, $idShift, $idKasir); $stmt->execute(); $order = $stmt->get_result()->fetch_assoc(); $stmt->close();
    if (!$order || $order['status'] !== 'keranjang' || (int)$order['total'] <= 0) throw new RuntimeException('Pesanan tidak ditemukan atau sudah dibayar.');
    $total = (int)$order['total'];
    if ($metode === 'tunai' && $uang < $total) throw new RuntimeException('Uang diterima kurang dari total tagihan.');
    if ($metode === 'qris' && ($_POST['qris_diterima'] ?? '') !== '1') throw new RuntimeException('Konfirmasi penerimaan QRIS belum dicentang.');

    $stmt = $koneksi->prepare('SELECT id_menu, COALESCE(SUM(jumlah),0) AS jumlah FROM detail_pesanan WHERE id_pesanan=? GROUP BY id_menu');
    $stmt->bind_param('i', $idPesanan); $stmt->execute(); $stokRows = $stmt->get_result();
    if ($stokRows->num_rows === 0) throw new RuntimeException('Keranjang kosong.');
    $updateStok = $koneksi->prepare('UPDATE menu SET stok=stok-? WHERE id_menu=? AND stok>=?');
    while ($row = $stokRows->fetch_assoc()) {
        $jumlah = (int)$row['jumlah']; $idMenu = (int)$row['id_menu'];
        $updateStok->bind_param('iii', $jumlah, $idMenu, $jumlah); $updateStok->execute();
        if ($updateStok->affected_rows !== 1) throw new RuntimeException('Stok produk tidak mencukupi. Periksa stok sebelum membayar.');
    }
    $stmt->close(); $updateStok->close();

    $uangDiterima = $metode === 'qris' ? $total : $uang;
    $kembalian = $metode === 'qris' ? 0 : ($uang - $total);
    $stmt = $koneksi->prepare("UPDATE pesanan SET status='dibayar', waktu_bayar=?, metode=?, uang_diterima=?, kembalian=? WHERE id_pesanan=? AND status='keranjang'");
    $stmt->bind_param('ssiii', $waktu, $metode, $uangDiterima, $kembalian, $idPesanan); $stmt->execute();
    if ($stmt->affected_rows !== 1) throw new RuntimeException('Pesanan gagal diproses atau sudah dibayar.');
    $stmt->close();
    $koneksi->commit();
    header('Location: struk.php?id=' . $idPesanan); exit;
} catch (Throwable $e) {
    $koneksi->rollback();
    $_SESSION['error_pembayaran'] = $e->getMessage();
    header('Location: pembayaran.php'); exit;
}
