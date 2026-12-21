<?php
include 'koneksi.php';
cek_login();
if (id_shift_aktif($koneksi)) { header('Location: dasbor.php'); exit; }
$judul = 'Buka shift';
include 'header.php';
?>
<div class="page-heading"><h3>Buka Shift</h3><p class="muted small">Pastikan kas awal sudah disiapkan sebelum mulai bertugas.</p></div>
<div class="box">
  <div class="row"><span class="muted">Kasir</span><b><?= e($_SESSION['nama'] ?? '') ?></b></div>
  <div class="row"><span class="muted">Waktu mulai</span><b><?= jam(sekarang()) ?></b></div>
</div>
<div class="cash-reminder">
  <span class="cash-icon">💵</span>
  <div><span class="small">Pengingat modal kas awal</span><strong><?= rp(100000) ?></strong><p class="small muted">Siapkan uang kas awal sebesar Rp100.000.</p></div>
</div>
<form method="post" action="buka_aksi_shift.php">
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
  <button class="btn" type="submit">Mulai Shift</button>
</form>
<?php include 'footer.php'; ?>
