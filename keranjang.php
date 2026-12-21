<?php
include 'koneksi.php';
$idShift = cek_shift($koneksi);
$idPesanan = id_keranjang($koneksi);
$stmt = $koneksi->prepare('SELECT * FROM pesanan WHERE id_pesanan=? AND id_kasir=? AND id_shift=?');
$idKasir = (int)$_SESSION['id_kasir'];
$stmt->bind_param('iii', $idPesanan, $idKasir, $idShift); $stmt->execute(); $pesanan = $stmt->get_result()->fetch_assoc(); $stmt->close();
$stmt = $koneksi->prepare('SELECT * FROM detail_pesanan WHERE id_pesanan=? ORDER BY id_detail');
$stmt->bind_param('i', $idPesanan); $stmt->execute(); $items = $stmt->get_result();
$judul = 'Keranjang'; $kembali = 'home.php';
include 'header.php';
?>
<div class="box order-number"><span class="muted small">Nomor antrean otomatis</span><strong><?= e(antrian($pesanan['no_antrian'])) ?></strong></div>
<?php if (!empty($_SESSION['error_keranjang'])): ?><div class="alert"><?= e($_SESSION['error_keranjang']) ?></div><?php unset($_SESSION['error_keranjang']); endif; ?>
<?php if (isset($_GET['berhasil'])): ?><div class="success-message">Menu berhasil ditambahkan ke keranjang.</div><?php endif; ?>
<div class="section-heading"><h3>Pesanan</h3><span class="small muted"><?= (int)($pesanan['jumlah_item'] ?? 0) ?> gelas</span></div>
<?php if ($items->num_rows > 0): while ($item = $items->fetch_assoc()): ?>
  <div class="box cart-item">
    <div class="row cart-item-head"><div><b><?= e($item['nama_menu']) ?> (<?= e($item['ukuran']) ?>)</b><span class="small muted"><?= (int)$item['jumlah'] ?> gelas · <?= rp($item['harga_satuan']) ?> / gelas</span></div>
      <form method="post" action="ubah_aksi_keranjang.php" onsubmit="return confirm('Hapus gelas ini dari keranjang?')">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id_detail" value="<?= (int)$item['id_detail'] ?>"><button class="hapus" name="aksi" value="hapus" type="submit">Hapus</button>
      </form>
    </div>
    <?php if (trim((string)$item['catatan']) !== ''): ?><p class="small muted cart-note">Catatan: <?= e($item['catatan']) ?></p><?php else: ?><p class="small muted cart-note">Tanpa catatan</p><?php endif; ?>
    <div class="row"><span class="small muted">Subtotal</span><b><?= rp($item['subtotal']) ?></b></div>
  </div>
<?php endwhile; else: ?>
  <div class="box empty-state"><div class="empty-icon">🛒</div><b>Keranjang masih kosong</b><p class="small muted">Pilih menu untuk mulai membuat pesanan.</p></div>
<?php endif; ?>
<div class="box total-box"><span>Total pembayaran</span><strong><?= rp($pesanan['total']) ?></strong></div>
<div class="detail-actions">
  <a class="btn outline" href="home.php">+ Tambah Menu</a>
  <?php if ($items->num_rows > 0): ?><a class="btn" href="pembayaran.php">Lanjut ke Pembayaran</a><?php else: ?><a class="btn" href="home.php">Pilih Menu</a><?php endif; ?>
</div>
<?php $stmt->close(); include 'footer.php'; ?>
