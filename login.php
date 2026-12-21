<?php
include "koneksi.php";
if (!empty($_SESSION['id_kasir'])) { header("Location: dasbor.php"); exit; }
$gagal = (isset($_GET['pesan']) && $_GET['pesan'] == "gagal");
$judul = "Login";
include "header.php";
?>
<div class="login">
  <div class="logo">E</div>
  <h2>Escobar POS</h2>
  <p class="muted">Masuk sebagai kasir</p>
  <form method="post" action="login_aksi.php">
    <label>ID kasir</label>
    <input type="text" name="kode_kasir" class="<?= $gagal ? 'err' : '' ?>" placeholder="Masukkan ID" required>
    <label>Password</label>
    <input type="password" name="password" class="<?= $gagal ? 'err' : '' ?>" placeholder="Masukkan password" required>
    <?php if ($gagal) { ?><div class="alert">ID kasir atau password salah</div><?php } ?>
    <button class="btn" type="submit">Masuk</button>
  </form>
</div>
<?php include "footer.php"; ?>
