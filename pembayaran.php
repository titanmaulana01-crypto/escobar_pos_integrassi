<?php
include 'koneksi.php';
$idShift = cek_shift($koneksi);
$idPesanan = id_keranjang($koneksi);
$cart = ambil_keranjang($koneksi, $idPesanan);
if (empty($cart) || (int)$cart['total'] <= 0) { header('Location: keranjang.php'); exit; }
$judul = 'Pembayaran'; $kembali = 'keranjang.php';
include 'header.php';
?>
<?php if (!empty($_SESSION['error_pembayaran'])): ?><div class="alert"><?= e($_SESSION['error_pembayaran']) ?></div><?php unset($_SESSION['error_pembayaran']); endif; ?>
<div class="tagihan"><small>Total tagihan</small><h1><?= rp($cart['total']) ?></h1></div>
<form method="post" action="tambah_aksi_pembayaran.php" id="formBayar">
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
  <label class="field-heading">Metode pembayaran</label>
  <label class="opt payment-option"><input type="radio" name="metode" value="tunai" checked onchange="ubahMetode()"><span><b>Tunai</b><small>Bayar menggunakan uang kas</small></span><span class="radio-dot"></span></label>
  <label class="opt payment-option"><input type="radio" name="metode" value="qris" onchange="ubahMetode()"><span><b>QRIS</b><small>Konfirmasi setelah pembayaran diterima</small></span><span class="radio-dot"></span></label>
  <div class="box cash-field" id="cashField">
    <label for="uang">Uang diterima</label>
    <input type="number" name="uang" id="uang" min="<?= (int)$cart['total'] ?>" step="1" placeholder="Masukkan nominal uang" required>
    <div class="row change-row"><span class="muted small">Kembalian</span><strong id="kembalian">Rp 0</strong></div>
  </div>
  <div class="box qris-field" id="qrisField" hidden>
    <b>Konfirmasi pembayaran QRIS</b><p class="small muted">Pastikan notifikasi pembayaran sudah diterima sebelum menekan tombol Bayar.</p>
    <label class="check-line"><input type="checkbox" name="qris_diterima" value="1"> Pembayaran QRIS sudah diterima.</label>
  </div>
  <button class="btn" type="submit">Bayar</button>
</form>
<script>
const totalTagihan = <?= (int)$cart['total'] ?>;
const uangInput = document.getElementById('uang');
const cashField = document.getElementById('cashField');
const qrisField = document.getElementById('qrisField');
function rupiah(n){return 'Rp ' + Number(n).toLocaleString('id-ID');}
function ubahMetode(){
  const metode = document.querySelector('input[name="metode"]:checked').value;
  const tunai = metode === 'tunai';
  cashField.hidden = !tunai; qrisField.hidden = tunai;
  uangInput.required = tunai;
}
uangInput.addEventListener('input',()=>{
  const kembali = Math.max(0,(parseInt(uangInput.value || '0',10))-totalTagihan);
  document.getElementById('kembalian').textContent = rupiah(kembali);
});
document.getElementById('formBayar').addEventListener('submit',e=>{
  const metode=document.querySelector('input[name="metode"]:checked').value;
  if(metode==='tunai' && parseInt(uangInput.value||'0',10)<totalTagihan){e.preventDefault();alert('Uang diterima belum mencukupi.');}
  if(metode==='qris' && !document.querySelector('[name="qris_diterima"]').checked){e.preventDefault();alert('Konfirmasi pembayaran QRIS terlebih dahulu.');}
});
ubahMetode();
</script>
<?php include 'footer.php'; ?>
