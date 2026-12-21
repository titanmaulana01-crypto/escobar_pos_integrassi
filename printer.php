<?php
include 'koneksi.php';
cek_login();
$aktif = $koneksi->query('SELECT * FROM printer WHERE terhubung=1 ORDER BY id_printer LIMIT 1')->fetch_assoc();
$lain = $koneksi->query('SELECT * FROM printer WHERE terhubung=0 ORDER BY id_printer');
$judul = 'Printer'; $kembali = 'dasbor.php';
include 'header.php';
?>
<div class="page-heading"><h3>Printer</h3><p class="muted small">Pilih printer yang digunakan untuk mencetak struk.</p></div>
<div class="box printer-active">
  <?php if ($aktif): ?>
    <div class="row"><div><b><?= e($aktif['nama']) ?></b><p class="small muted">Kertas <?= e($aktif['kertas']) ?></p></div><span class="pr">Dipilih</span></div>
    <p class="small muted printer-note">Status ini menunjukkan printer yang dipilih di aplikasi, bukan verifikasi koneksi Bluetooth fisik.</p>
    <a class="btn" href="cetak_tes.php" target="_blank">Cetak Tes</a>
  <?php else: ?>
    <p class="muted">Belum ada printer yang dipilih.</p>
  <?php endif; ?>
</div>
<div class="box">
  <b>Perangkat tersedia</b>
  <?php if ($lain->num_rows): while ($pr = $lain->fetch_assoc()): ?>
    <form method="post" action="printer_aksi.php" class="printer-row">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id_printer" value="<?= (int)$pr['id_printer'] ?>">
      <span><?= e($pr['nama']) ?><small class="muted"><?= e($pr['kertas']) ?></small></span><button class="btn outline sm" type="submit">Pilih</button>
    </form>
  <?php endwhile; else: ?><p class="small muted">Tidak ada perangkat lain yang tercatat.</p><?php endif; ?>
</div>
<a class="btn outline" href="printer.php">Muat Ulang Daftar</a>
<?php include 'footer.php'; ?>
