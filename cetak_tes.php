
<?php
include 'koneksi.php';
cek_login();

$pr = $koneksi->query("
    SELECT * FROM printer
    WHERE terhubung=1
    ORDER BY id_printer LIMIT 1
")->fetch_assoc();

$kertasAktif = (string)($pr['kertas'] ?? '58 mm');
$kelas = (strpos($kertasAktif, '80') !== false) ? 'k80' : 'k58';

$judul = 'Tes Cetak';
$kembali = 'printer.php';

include 'header.php';
?>

<style>
/* Tampilan preview cetak tes */
.app .test-receipt-preview {
    display: block !important;
    width: 100% !important;
    max-width: none !important;
    box-sizing: border-box !important;
    margin: 14px 0 !important;
    padding: 18px !important;
    font-size: 14px !important;
    line-height: 1.5 !important;
}

.app .test-receipt-preview .receipt-brand {
    font-size: 23px;
    letter-spacing: 2px;
}

/* Tombol cetak dan kembali */
.test-print-actions {
    display: grid;
    gap: 9px;
}

.test-print-actions .btn {
    margin: 0;
}

/* Pengaturan ketika benar-benar dicetak */
@media print {
    @page {
        margin: 4mm;
    }

    body {
        padding: 0 !important;
        background: #fff !important;
    }

    body .app {
        width: auto !important;
        max-width: none !important;
        min-height: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        background: #fff !important;
    }

    .noprint {
        display: none !important;
    }

    body.k58 .app .test-receipt-preview {
        width: 58mm !important;
        max-width: 58mm !important;
        margin: 0 auto !important;
        padding: 0 !important;
        border: 0 !important;
        font-size: 10pt !important;
    }

    body.k80 .app .test-receipt-preview {
        width: 80mm !important;
        max-width: 80mm !important;
        margin: 0 auto !important;
        padding: 0 !important;
        border: 0 !important;
        font-size: 11pt !important;
    }
}
</style>

<div class="struk center test-receipt-preview">
    <b class="receipt-brand">ESCOBAR</b><br>
    <strong>TES CETAK</strong>

    <hr>

    <span>
        Printer: <?= e($pr['nama'] ?? 'Belum dipilih') ?>
    </span>
    <br>

    <span>
        Kertas: <?= e($pr['kertas'] ?? '-') ?>
    </span>
    <br>

    <span><?= e(date('d/m/Y H:i')) ?></span>

    <hr>

    <span>Uji cetak dari browser</span>
</div>

<div class="noprint test-print-actions">
    <button class="btn" type="button"
            onclick="window.print()">
        Cetak Tes
    </button>

    <a class="btn outline" href="printer.php">
        Kembali ke Printer
    </a>
</div>

<?php include 'footer.php'; ?>
