
<?php
include 'koneksi.php';
$idShift = cek_shift($koneksi);

$q = trim((string)($_GET['q'] ?? ''));
$kat = trim((string)($_GET['kat'] ?? ''));

$kategoriValid = ['', 'Kopi', 'Non-kopi'];
if (!in_array($kat, $kategoriValid, true)) {
    $kat = '';
}

$sql = "SELECT id_menu,nama,gambar,kategori,harga_m,harga_l,
        harga_250ml,harga_1l,stok,
        COALESCE(harga_m,harga_l,harga_250ml,harga_1l) AS harga_awal
        FROM menu
        WHERE aktif=1 AND nama LIKE ?";

if ($kat !== '') {
    $stmt = $koneksi->prepare($sql . ' AND kategori=? ORDER BY nama');
    $like = '%' . $q . '%';
    $stmt->bind_param('ss', $like, $kat);
} else {
    $stmt = $koneksi->prepare($sql . ' ORDER BY nama');
    $like = '%' . $q . '%';
    $stmt->bind_param('s', $like);
}

$stmt->execute();
$hasilMenu = $stmt->get_result();

/*
 * Hanya tampilkan produk yang memiliki foto.
 * Produk tanpa foto tidak dihapus dari database.
 */
$daftarMenu = [];

while ($m = $hasilMenu->fetch_assoc()) {
    $gambar = trim((string)($m['gambar'] ?? ''));

    if ($gambar === '') {
        continue;
    }

    $namaFile = basename($gambar);
    $lokasiGambar = __DIR__ . '/assets/img/' . $namaFile;

    if (!is_file($lokasiGambar)) {
        continue;
    }

    $m['file_gambar'] = $namaFile;
    $daftarMenu[] = $m;
}

$stmt->close();

$idPesanan = id_keranjang($koneksi);
$cart = ambil_keranjang($koneksi, $idPesanan);

$judul = 'Menu Produk';
$kembali = 'dasbor.php';

include 'header.php';
?>

<div class="page-heading">
    <h3>Halo, <?= e($_SESSION['nama'] ?? 'Kasir') ?></h3>
    <p class="muted small">
        Pilih menu yang ingin dipesan.
    </p>
</div>

<form method="get" class="search-form">
    <input
        type="search"
        name="q"
        value="<?= e($q) ?>"
        placeholder="Cari menu..."
    >

    <?php if ($kat !== ''): ?>
        <input type="hidden" name="kat" value="<?= e($kat) ?>">
    <?php endif; ?>

    <button type="submit" aria-label="Cari">⌕</button>
</form>

<div class="chips">
    <a
        class="chip <?= $kat === '' ? 'on' : '' ?>"
        href="home.php<?= $q !== '' ? '?q=' . urlencode($q) : '' ?>"
    >
        Semua
    </a>

    <a
        class="chip <?= $kat === 'Kopi' ? 'on' : '' ?>"
        href="home.php?kat=Kopi<?= $q !== '' ? '&q=' . urlencode($q) : '' ?>"
    >
        Kopi
    </a>

    <a
        class="chip <?= $kat === 'Non-kopi' ? 'on' : '' ?>"
        href="home.php?kat=Non-kopi<?= $q !== '' ? '&q=' . urlencode($q) : '' ?>"
    >
        Non-Kopi
    </a>
</div>

<div class="section-heading">
    <h3>Daftar Menu</h3>
    <span class="small muted">
        <?= count($daftarMenu) ?> produk
    </span>
</div>

<div class="grid product-grid">

    <?php if (count($daftarMenu) > 0): ?>

        <?php foreach ($daftarMenu as $m): ?>

            <a
                class="card product-card"
                href="detail.php?id=<?= (int)$m['id_menu'] ?>"
            >

                <img
                    class="img"
                    src="assets/img/<?= e($m['file_gambar']) ?>"
                    alt="<?= e($m['nama']) ?>"
                >

                <b><?= e($m['nama']) ?></b>

                <span class="small muted">
                    <?= e($m['kategori']) ?>
                </span>

                <strong class="product-price">
                    <?= rp($m['harga_awal']) ?>
                </strong>

                <?php if ((int)$m['stok'] <= 0): ?>
                    <span class="stock-empty">Stok habis</span>
                <?php endif; ?>

            </a>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="empty-state">
            Tidak ada produk dengan foto yang tersedia.
        </div>

    <?php endif; ?>

</div>

<a class="btn bar cart-bar" href="keranjang.php">
    <span>
        🛒 Keranjang (<?= (int)($cart['jumlah_item'] ?? 0) ?>)
    </span>

    <b><?= rp($cart['total'] ?? 0) ?></b>
</a>

<?php include 'footer.php'; ?>
