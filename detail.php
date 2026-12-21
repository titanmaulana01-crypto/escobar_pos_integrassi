<?php
include 'koneksi.php';
cek_shift($koneksi);
$id = (int)($_GET['id'] ?? 0);
$stmt = $koneksi->prepare('SELECT * FROM menu WHERE id_menu=? AND aktif=1 LIMIT 1');
$stmt->bind_param('i', $id); $stmt->execute(); $menu = $stmt->get_result()->fetch_assoc(); $stmt->close();
if (!$menu) { header('Location: home.php'); exit; }
$ukuran = ['M'=>'harga_m','L'=>'harga_l','250ml'=>'harga_250ml','1L'=>'harga_1l'];
$tersedia = [];
foreach ($ukuran as $label=>$kolom) if ($menu[$kolom] !== null) $tersedia[$label] = (int)$menu[$kolom];
$judul = 'Detail Menu'; $kembali = 'home.php';
include 'header.php';
?>
<?php if (!empty($_SESSION['error_keranjang'])): ?><div class="alert"><?= e($_SESSION['error_keranjang']) ?></div><?php unset($_SESSION['error_keranjang']); endif; ?>
<div class="detail-product">
  <?php if (!empty($menu['gambar']) && is_file(__DIR__ . '/assets/img/' . basename($menu['gambar']))): ?><img class="detail-img" src="assets/img/<?= e(basename($menu['gambar'])) ?>" alt="<?= e($menu['nama']) ?>"><?php else: ?><div class="detail-img img-placeholder">☕</div><?php endif; ?>
  <h3><?= e($menu['nama']) ?></h3><p class="muted small">Pilih satu atau beberapa ukuran. Setiap gelas dapat memiliki catatan berbeda.</p><p class="small muted">Stok tersedia: <?= (int)($menu['stok'] ?? 0) ?> gelas</p>
</div>
<form method="post" action="tambah_aksi_keranjang.php" id="formDetail">
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
  <input type="hidden" name="id_menu" value="<?= (int)$menu['id_menu'] ?>">
  <div class="section-heading"><h3>Pilihan Ukuran</h3><span class="small muted">Jumlah 0 = tidak dipilih</span></div>
  <?php foreach ($tersedia as $label=>$harga): ?>
    <section class="size-order box">
      <div class="row"><div><b><?= e($label) ?></b><div class="muted small"><?= rp($harga) ?> / gelas</div></div>
        <div class="qty-control"><button type="button" onclick="ubahJumlah('<?= e($label) ?>',-1)">−</button><input type="number" min="0" max="20" step="1" value="0" name="jumlah[<?= e($label) ?>]" id="jumlah-<?= e($label) ?>" aria-label="Jumlah ukuran <?= e($label) ?>" onchange="renderCatatan('<?= e($label) ?>')"><button type="button" onclick="ubahJumlah('<?= e($label) ?>',1)">+</button></div>
      </div>
      <div id="catatan-<?= e($label) ?>" class="notes-per-cup"></div>
    </section>
  <?php endforeach; ?>
  <div class="detail-actions"><a class="btn outline" href="home.php">Kembali ke Menu</a><button class="btn" type="submit" <?= (int)($menu['stok'] ?? 0) <= 0 ? 'disabled' : '' ?>>Tambah ke Keranjang</button></div>
</form>
<script>
const labels = <?= json_encode(array_keys($tersedia), JSON_UNESCAPED_UNICODE) ?>;
function ubahJumlah(label, delta) {
  const input = document.getElementById('jumlah-' + label);
  input.value = Math.max(0, Math.min(20, (parseInt(input.value || '0', 10) + delta)));
  renderCatatan(label);
}
function renderCatatan(label) {
  const qty = Math.max(0, Math.min(20, parseInt(document.getElementById('jumlah-' + label).value || '0', 10)));
  const wrap = document.getElementById('catatan-' + label);
  const lama = Array.from(wrap.querySelectorAll('textarea')).map(x => x.value);
  wrap.innerHTML = '';
  for (let i = 0; i < qty; i++) {
    const group = document.createElement('label');
    group.className = 'cup-note';
    group.textContent = 'Catatan gelas ' + (i + 1);
    const area = document.createElement('textarea');
    area.name = 'catatan[' + label + '][]';
    area.maxLength = 255;
    area.placeholder = 'Contoh: Less Sugar, Extra Ice';
    area.value = lama[i] || '';
    group.appendChild(area); wrap.appendChild(group);
  }
}
labels.forEach(renderCatatan);
document.getElementById('formDetail').addEventListener('submit', function(ev) {
  const total = labels.reduce((n, label) => n + (parseInt(document.getElementById('jumlah-' + label).value || '0', 10) || 0), 0);
  if (total < 1) { ev.preventDefault(); alert('Pilih minimal satu gelas terlebih dahulu.'); }
});
</script>
<?php include 'footer.php'; ?>
