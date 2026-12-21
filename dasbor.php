<?php
include 'koneksi.php';
$idShift = cek_shift($koneksi);
$stmt = $koneksi->prepare('SELECT * FROM shift WHERE id_shift=?');
$stmt->bind_param('i', $idShift); $stmt->execute(); $shift = $stmt->get_result()->fetch_assoc(); $stmt->close();
$r = ringkasan_shift($koneksi, $idShift);
// Angka pada kartu "Omset hari ini" dihitung dari seluruh transaksi yang sudah dibayar hari ini.
$hariIni = $koneksi->query("SELECT COALESCE(SUM(total),0) AS omset, COALESCE(SUM(CASE WHEN metode='tunai' THEN total ELSE 0 END),0) AS tunai, COALESCE(SUM(CASE WHEN metode='qris' THEN total ELSE 0 END),0) AS qris FROM pesanan WHERE status='dibayar' AND DATE(waktu_bayar)=CURDATE()")->fetch_assoc();
$judul = 'Dashboard';
include 'header.php';
?>
<div class="dash-greeting">
  <div><h3>Halo, <?= e($_SESSION['nama'] ?? 'Kasir') ?></h3><p class="muted small">Escobar Coffee · <?= e(tanggal_indo()) ?></p></div>
  <a class="logout-link" href="logout.php" title="Keluar">↗</a>
</div>
<div class="hero shift-hero">
  <div class="row"><span class="small">Shift berjalan</span><span class="pill">Aktif</span></div>
  <div class="big">Sejak <?= e(jam($shift['waktu_mulai'])) ?></div>
  <div class="small">Kasir: <?= e($_SESSION['nama'] ?? '') ?></div>
</div>
<div class="box sales-box">
  <span class="muted small">Omset hari ini</span>
  <div class="big"><?= rp($hariIni['omset']) ?></div>
  <div class="row small"><span class="muted">Tunai</span><b><?= rp($hariIni['tunai']) ?></b></div>
  <div class="row small"><span class="muted">QRIS</span><b><?= rp($hariIni['qris']) ?></b></div>
</div>
<a class="tile" href="home.php"><span class="tile-icon">▣</span><span><b>Transaksi baru</b><small>Mulai pesanan</small></span><span class="tile-arrow">›</span></a>
<div class="two dashboard-actions">
  <a class="box" href="printer.php"><span class="action-icon">▤</span><b>Printer</b><span class="small muted">Cek koneksi</span></a>
  <a class="box" href="akhiri_shift.php"><span class="action-icon">◷</span><b>Akhiri Shift</b><span class="small muted">Laporan &amp; setoran</span></a>
</div>
<?php include 'footer.php'; ?>
