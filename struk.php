
<?php
include 'koneksi.php';
cek_login();

$id = (int)($_GET['id'] ?? 0);
$idKasir = (int)$_SESSION['id_kasir'];

$stmt = $koneksi->prepare("
    SELECT *
    FROM pesanan
    WHERE id_pesanan=?
      AND id_kasir=?
      AND status='dibayar'
");

$stmt->bind_param('ii', $id, $idKasir);
$stmt->execute();

$pesanan = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$pesanan) {
    header('Location: dasbor.php');
    exit;
}

/* Ambil pengaturan printer aktif */
$hasilPrinter = $koneksi->query("
    SELECT kertas
    FROM printer
    WHERE terhubung=1
    ORDER BY id_printer
    LIMIT 1
");

$printerAktif = $hasilPrinter
    ? $hasilPrinter->fetch_assoc()
    : null;

$kertas = (string)($printerAktif['kertas'] ?? '58 mm');

$kelas = (strpos($kertas, '80') !== false)
    ? 'k80'
    : 'k58';

/* Ambil seluruh detail pesanan */
$stmt = $koneksi->prepare("
    SELECT
        id_menu,
        nama_menu,
        ukuran,
        harga_satuan,
        jumlah,
        catatan,
        subtotal
    FROM detail_pesanan
    WHERE id_pesanan=?
    ORDER BY id_detail
");

$stmt->bind_param('i', $id);
$stmt->execute();

$hasilDetail = $stmt->get_result();

/*
 * Gabungkan produk yang sama berdasarkan:
 * - ID menu
 * - Ukuran
 * - Harga satuan
 *
 * Catatan setiap gelas tetap disimpan.
 */
$kelompokMenu = [];

while ($item = $hasilDetail->fetch_assoc()) {

    $idMenu = (int)$item['id_menu'];
    $ukuran = (string)$item['ukuran'];
    $harga = (int)$item['harga_satuan'];

    $key = $idMenu . '|' . $ukuran . '|' . $harga;

    if (!isset($kelompokMenu[$key])) {

        $kelompokMenu[$key] = [
            'nama_menu' => $item['nama_menu'],
            'ukuran' => $ukuran,
            'harga_satuan' => $harga,
            'jumlah' => 0,
            'subtotal' => 0,
            'catatan_per_gelas' => []
        ];
    }

    $jumlah = max(1, (int)$item['jumlah']);

    $kelompokMenu[$key]['jumlah'] += $jumlah;

    $kelompokMenu[$key]['subtotal'] +=
        (int)$item['subtotal'];

    $catatan = trim((string)($item['catatan'] ?? ''));

    for ($i = 0; $i < $jumlah; $i++) {

        $nomorGelas =
            count($kelompokMenu[$key]['catatan_per_gelas']) + 1;

        $kelompokMenu[$key]['catatan_per_gelas'][] = [
            'nomor' => $nomorGelas,
            'isi' => $catatan
        ];
    }
}

$stmt->close();

$judul = 'Struk Pembayaran';
$kembali = 'dasbor.php';

include 'header.php';
?>

<style>
/* Preview struk di layar */
.app .struk.receipt-preview {
    width: 100% !important;
    max-width: 100% !important;
    box-sizing: border-box !important;
    margin: 14px 0 !important;
    padding: 18px !important;
    font-size: 14px !important;
    line-height: 1.45 !important;
}

.app .receipt-preview .receipt-brand {
    font-size: 22px;
    letter-spacing: 2px;
}

.app .receipt-preview .receipt-queue {
    font-size: 34px;
}

.app .receipt-preview .receipt-group {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    align-items: start;
    gap: 10px;
    padding: 9px 0;
    border-bottom: 1px dashed #d5dfd5;
}

.app .receipt-preview .receipt-group-info {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.app .receipt-preview .receipt-group-name {
    font-weight: 700;
    overflow-wrap: anywhere;
}

.app .receipt-preview .receipt-group-total {
    white-space: nowrap;
}

.app .receipt-preview .receipt-note-list {
    color: #53675a;
    font-size: 12px;
    line-height: 1.4;
    overflow-wrap: anywhere;
}

.app .receipt-preview .row {
    gap: 10px;
    padding: 5px 0;
}

.app .receipt-preview .row > :last-child {
    text-align: right;
}

.receipt-actions {
    display: grid;
    gap: 8px;
}

.receipt-actions .btn {
    margin: 0;
}

/* Ukuran fisik ketika dicetak */
@media print {

    @page {
        margin: 4mm;
    }

    body {
        padding: 0 !important;
        background: #fff !important;
    }

    .app {
        width: auto !important;
        max-width: none !important;
        min-height: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
        border: 0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        background: #fff !important;
    }

    .noprint {
        display: none !important;
    }

    body.k58 .app .struk.receipt-preview {
        width: 58mm !important;
        max-width: 58mm !important;
        margin: 0 auto !important;
        padding: 0 !important;
        border: 0 !important;
        border-radius: 0 !important;
        font-size: 9pt !important;
    }

    body.k80 .app .struk.receipt-preview {
        width: 80mm !important;
        max-width: 80mm !important;
        margin: 0 auto !important;
        padding: 0 !important;
        border: 0 !important;
        border-radius: 0 !important;
        font-size: 10pt !important;
    }

    .app .receipt-preview .receipt-group {
        gap: 5px !important;
        padding: 5px 0 !important;
        break-inside: avoid;
    }

    .app .receipt-preview .receipt-note-list {
        font-size: 8pt !important;
    }
}
</style>

<div class="center receipt-success noprint">
    <div class="ok">✓</div>
    <h3>Pembayaran berhasil</h3>
    <p class="small muted">
        Transaksi telah tersimpan.
    </p>
</div>

<div class="struk receipt receipt-preview">

    <div class="center">
        <b class="receipt-brand">ESCOBAR</b><br>

        <span class="small muted">Coffee Shop</span><br>

        <span class="small muted">
            <?= e(date('d/m/Y', strtotime($pesanan['waktu_bayar']))) ?>
            · <?= e(jam($pesanan['waktu_bayar'])) ?>
        </span>

        <div class="receipt-queue">
            <?= e(antrian($pesanan['no_antrian'])) ?>
        </div>

        <span class="small muted">Nomor antrean</span>
    </div>

    <hr>

    <?php foreach ($kelompokMenu as $kelompok): ?>

        <?php
        $daftarCatatan = [];

        foreach ($kelompok['catatan_per_gelas'] as $catatanGelas) {

            if ($catatanGelas['isi'] !== '') {

                $daftarCatatan[] =
                    'Gelas ' . $catatanGelas['nomor']
                    . ': ' . $catatanGelas['isi'];
            }
        }
        ?>

        <div class="receipt-group">

            <div class="receipt-group-info">

                <span class="receipt-group-name">
                    <?= e($kelompok['nama_menu']) ?>
                    (<?= e($kelompok['ukuran']) ?>)
                    × <?= (int)$kelompok['jumlah'] ?>
                </span>

                <span class="small muted">
                    <?= (int)$kelompok['jumlah'] ?> gelas
                    × <?= rp($kelompok['harga_satuan']) ?>
                </span>

                <?php if (!empty($daftarCatatan)): ?>

                    <span class="receipt-note-list">
                        Catatan:
                        <?= e(implode(' · ', $daftarCatatan)) ?>
                    </span>

                <?php endif; ?>

            </div>

            <b class="receipt-group-total">
                <?= rp($kelompok['subtotal']) ?>
            </b>

        </div>

    <?php endforeach; ?>

    <hr>

    <div class="row">
        <b>Total</b>
        <b><?= rp($pesanan['total']) ?></b>
    </div>

    <div class="row small">
        <span class="muted">Metode pembayaran</span>
        <b><?= strtoupper(e($pesanan['metode'])) ?></b>
    </div>

    <?php if ($pesanan['metode'] === 'tunai'): ?>

        <div class="row small">
            <span class="muted">Uang diterima</span>
            <span><?= rp($pesanan['uang_diterima']) ?></span>
        </div>

        <div class="row small">
            <span class="muted">Kembalian</span>
            <b><?= rp($pesanan['kembalian']) ?></b>
        </div>

    <?php endif; ?>

    <hr>

    <p class="center small">
        Terima kasih telah berkunjung.
    </p>

</div>

<div class="noprint receipt-actions">

    <button
        class="btn"
        type="button"
        onclick="window.print()"
    >
        Cetak Struk
    </button>

    <a class="btn outline" href="home.php">
        Transaksi Baru
    </a>

    <a class="btn text-button" href="dasbor.php">
        Kembali ke Dashboard
    </a>

</div>

<?php include 'footer.php'; ?>
