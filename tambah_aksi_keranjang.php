<?php
include 'koneksi.php';
$idShift = cek_shift($koneksi);
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) { http_response_code(400); exit('Permintaan tidak valid. Muat ulang halaman.'); }
$idMenu = (int)($_POST['id_menu'] ?? 0);
$qtyInput = $_POST['jumlah'] ?? [];
$notesInput = $_POST['catatan'] ?? [];
$kolomUkuran = ['M'=>'harga_m','L'=>'harga_l','250ml'=>'harga_250ml','1L'=>'harga_1l'];
if (!is_array($qtyInput) || !is_array($notesInput)) { header('Location: home.php'); exit; }

$menuStmt = $koneksi->prepare('SELECT nama, harga_m, harga_l, harga_250ml, harga_1l, stok FROM menu WHERE id_menu=? AND aktif=1 FOR UPDATE');
$idPesanan = id_keranjang($koneksi);
try {
    $koneksi->begin_transaction();
    $menuStmt->bind_param('i', $idMenu); $menuStmt->execute(); $menu = $menuStmt->get_result()->fetch_assoc();
    if (!$menu) { throw new RuntimeException('Produk tidak ditemukan.'); }

    $rincian = []; $jumlahBaru = 0;
    foreach ($kolomUkuran as $ukuran=>$kolom) {
        $jumlah = isset($qtyInput[$ukuran]) ? (int)$qtyInput[$ukuran] : 0;
        if ($jumlah < 0 || $jumlah > 20) throw new RuntimeException('Jumlah pesanan tidak valid.');
        if ($jumlah === 0) continue;
        if ($menu[$kolom] === null) throw new RuntimeException('Ukuran ' . $ukuran . ' tidak tersedia untuk produk ini.');
        $jumlahBaru += $jumlah;
        $catatanList = $notesInput[$ukuran] ?? [];
        if (!is_array($catatanList)) $catatanList = [];
        for ($i=0; $i<$jumlah; $i++) {
            $rincian[] = ['ukuran'=>$ukuran, 'harga'=>(int)$menu[$kolom], 'catatan'=>mb_substr(trim((string)($catatanList[$i] ?? '')), 0, 255)];
        }
    }
    if ($jumlahBaru < 1) throw new RuntimeException('Pilih minimal satu gelas.');

    // Stok belum dikurangi saat tambah keranjang, tetapi jumlah di keranjang tetap diperiksa.
    $cekStmt = $koneksi->prepare('SELECT COALESCE(SUM(jumlah),0) AS jumlah FROM detail_pesanan WHERE id_pesanan=? AND id_menu=?');
    $cekStmt->bind_param('ii', $idPesanan, $idMenu); $cekStmt->execute();
    $sudahDiKeranjang = (int)$cekStmt->get_result()->fetch_assoc()['jumlah']; $cekStmt->close();
    $stok = (int)($menu['stok'] ?? 0);
    if ($sudahDiKeranjang + $jumlahBaru > $stok) throw new RuntimeException('Stok tidak mencukupi. Stok tersedia: ' . $stok . ' gelas.');

    $insert = $koneksi->prepare('INSERT INTO detail_pesanan(id_pesanan,id_menu,ukuran,nama_menu,harga_satuan,jumlah,catatan,subtotal) VALUES(?,?,?,?,?,1,?,?)');
    foreach ($rincian as $item) {
        $nama = $menu['nama']; $ukuran = $item['ukuran']; $harga = $item['harga']; $catatan = $item['catatan']; $subtotal = $harga;
        $insert->bind_param('iissisi', $idPesanan, $idMenu, $ukuran, $nama, $harga, $catatan, $subtotal);
        $insert->execute();
    }
    $insert->close();
    hitung($koneksi, $idPesanan);
    $koneksi->commit();
    header('Location: keranjang.php?berhasil=1'); exit;
} catch (Throwable $e) {
    $koneksi->rollback();
    $_SESSION['error_keranjang'] = $e->getMessage();
    header('Location: detail.php?id=' . $idMenu); exit;
}
