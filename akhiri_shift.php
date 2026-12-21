<?php
include 'koneksi.php';
$idShift = cek_shift($koneksi);
$stmt = $koneksi->prepare('SELECT * FROM shift WHERE id_shift=?');
$stmt->bind_param('i', $idShift); $stmt->execute(); $shift = $stmt->get_result()->fetch_assoc(); $stmt->close();
$r = ringkasan_shift($koneksi, $idShift);
$stmt = $koneksi->prepare('SELECT * FROM pengeluaran WHERE id_shift=? ORDER BY id_pengeluaran DESC');
$stmt->bind_param('i', $idShift); $stmt->execute(); $pengeluaran = $stmt->get_result();
$judul = 'Akhiri Shift'; $kembali = 'dasbor.php';
include 'header.php';
?>
<?php if (!empty($_SESSION['error_shift'])): ?><div class="alert"><?= e($_SESSION['error_shift']) ?></div><?php unset($_SESSION['error_shift']); endif; ?>
<?php if (!empty($_SESSION['pesan_pengeluaran'])): ?><div class="alert"><?= e($_SESSION['pesan_pengeluaran']) ?></div><?php unset($_SESSION['pesan_pengeluaran']); endif; ?>
<div class="page-heading"><h3>Akhiri Shift</h3><p class="muted small">Periksa ringkasan penjualan dan pengeluaran sebelum menutup shift.</p></div>
<div class="box">
  <div class="row"><span class="muted small">Kasir</span><b><?= e($_SESSION['nama'] ?? '') ?></b></div>
  <div class="row"><span class="muted small">Waktu shift</span><b><?= e(jam($shift['waktu_mulai'])) ?> – <?= e(jam(sekarang())) ?></b></div>
  <div class="row"><b>Omset</b><strong class="summary-value"><?= rp($r['omset']) ?></strong></div>
</div>
<div class="box">
  <div class="row"><span class="muted">Penjualan tunai</span><b><?= rp($r['tunai']) ?></b></div>
  <div class="row"><span class="muted">Penjualan QRIS</span><b><?= rp($r['qris']) ?></b></div>
</div>
<div class="box">
  <div class="row"><b>Pengeluaran</b><span class="small muted">Shift ini</span></div>
  <?php if ($pengeluaran->num_rows): while ($item = $pengeluaran->fetch_assoc()): ?>
    <div class="expense-row"><div><b><?= e($item['keterangan']) ?></b><span class="small muted"><?= e(date('d/m H:i', strtotime($item['created_at']))) ?></span></div><div class="expense-actions"><b><?= rp($item['jumlah']) ?></b><form method="post" action="hapus_pengeluaran.php" onsubmit="return confirm('Hapus pengeluaran ini?')"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int)$item['id_pengeluaran'] ?>"><button class="hapus" type="submit">Hapus</button></form></div></div>
  <?php endwhile; else: ?><p class="small muted">Belum ada pengeluaran.</p><?php endif; ?>
  <div class="row expense-total"><b>Total pengeluaran</b><strong><?= rp($r['pengeluaran']) ?></strong></div>
  <hr>
  <details class="expense-form-details"><summary>+ Tambah pengeluaran</summary>
    <form method="post" action="tambah_aksi_pengeluaran.php">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <label for="keterangan">Keterangan</label><input id="keterangan" type="text" name="keterangan" maxlength="100" placeholder="Contoh: Es batu" required>
      <label for="jumlah">Nominal (Rp)</label><input id="jumlah" type="number" name="jumlah" min="1" step="1" placeholder="Contoh: 20000" required>
      <button class="btn" type="submit">Simpan Pengeluaran</button>
    </form>
  </details>
</div>

<div class="box cash-result">

    <h4>Perhitungan Uang Tunai</h4>

    <div class="row small">
        <span class="muted">Modal kas awal (uang tetap)</span>
        <b><?= rp($r['modal_awal']) ?></b>
    </div>

    <div class="row small">
        <span class="muted">Penjualan tunai</span>
        <span>+ <?= rp($r['tunai']) ?></span>
    </div>

    <div class="row small">
        <span class="muted">Pengeluaran</span>
        <span>− <?= rp($r['pengeluaran']) ?></span>
    </div>

    <div class="row">
        <b>Uang tunai yang disetor</b>
        <strong><?= rp($r['uang_tunai_disetor']) ?></strong>
    </div>

    <p class="small muted">
        Modal kas awal Rp100.000 tetap menjadi uang
        di laci. Penjualan QRIS tidak termasuk setoran tunai.
    </p>

</div>

<form method="post" action="akhiri_aksi_shift.php" onsubmit="return confirm('Yakin ingin mengakhiri shift dan membuat laporan?')">
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
  <button class="btn" type="submit">Akhiri Shift &amp; Buat Laporan</button>
</form>
<?php $stmt->close(); include 'footer.php'; ?>
