
<?php
include 'koneksi.php';
cek_login();

$id = (int)($_GET['id'] ?? 0);
$idKasir = (int)$_SESSION['id_kasir'];

$stmt = $koneksi->prepare("
    SELECT *
    FROM shift
    WHERE id_shift=?
      AND id_kasir=?
      AND status='selesai'
");

$stmt->bind_param('ii', $id, $idKasir);
$stmt->execute();

$shift = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$shift) {
    header('Location: dasbor.php');
    exit;
}

$r = ringkasan_shift($koneksi, $id);

$stmt = $koneksi->prepare("
    SELECT *
    FROM pengeluaran
    WHERE id_shift=?
    ORDER BY id_pengeluaran
");

$stmt->bind_param('i', $id);
$stmt->execute();
$pengeluaran = $stmt->get_result();

$stmtTransaksi = $koneksi->prepare("
    SELECT no_antrian, waktu_bayar, total, metode
    FROM pesanan
    WHERE id_shift=?
      AND status='dibayar'
    ORDER BY waktu_bayar, id_pesanan
");

$stmtTransaksi->bind_param('i', $id);
$stmtTransaksi->execute();
$transaksi = $stmtTransaksi->get_result();

$judul = 'Laporan Shift';
include 'header.php';
?>

<div class="report-heading">
    <h3>Laporan Shift</h3>
    <p class="small muted">Escobar Coffee</p>
</div>

<div class="box report-card">

    <div class="center">
        <b class="report-brand">ESCOBAR COFFEE</b>
        <p class="small muted">LAPORAN PENUTUPAN SHIFT</p>
    </div>

    <hr>

    <div class="row small">
        <span class="muted">Kasir</span>
        <b><?= e($_SESSION['nama'] ?? '') ?></b>
    </div>

    <div class="row small">
        <span class="muted">Tanggal</span>
        <span><?= e(tanggal_indo($shift['waktu_mulai'])) ?></span>
    </div>

    <div class="row small">
        <span class="muted">Waktu shift</span>
        <span>
            <?= e(jam($shift['waktu_mulai'])) ?>
            –
            <?= e(jam($shift['waktu_selesai'])) ?>
        </span>
    </div>

    <div class="row small">
        <span class="muted">Jumlah transaksi</span>
        <b><?= (int)$r['transaksi'] ?></b>
    </div>

    <hr>

    <h4>Ringkasan Penjualan</h4>

    <div class="row small">
        <span class="muted">Penjualan tunai</span>
        <span><?= rp($r['tunai']) ?></span>
    </div>

    <div class="row small">
        <span class="muted">Penjualan QRIS</span>
        <span><?= rp($r['qris']) ?></span>
    </div>

    <div class="row report-total">
        <b>OMSET</b>
        <b><?= rp($r['omset']) ?></b>
    </div>

    <hr>

    <h4>Daftar Transaksi</h4>

    <?php if ($transaksi->num_rows): ?>

        <?php while ($trx = $transaksi->fetch_assoc()): ?>

            <div class="report-transaction">
                <div>
                    <b><?= e(antrian($trx['no_antrian'])) ?></b>

                    <span class="small muted">
                        <?= e(jam($trx['waktu_bayar'])) ?>
                        ·
                        <?= strtoupper(e($trx['metode'])) ?>
                    </span>
                </div>

                <b><?= rp($trx['total']) ?></b>
            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p class="small muted">
            Belum ada transaksi yang dibayar.
        </p>

    <?php endif; ?>

    <hr>

    <h4>Rincian Pengeluaran</h4>

    <?php if ($pengeluaran->num_rows): ?>

        <?php while ($item = $pengeluaran->fetch_assoc()): ?>

            <div class="row small">
                <span class="muted">
                    <?= e($item['keterangan']) ?>
                </span>

                <span><?= rp($item['jumlah']) ?></span>
            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <p class="small muted">
            Tidak ada pengeluaran.
        </p>

    <?php endif; ?>

    <div class="row small">
        <span class="muted">Total pengeluaran</span>
        <b><?= rp($r['pengeluaran']) ?></b>
    </div>

    <hr>

   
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

<div class="setoran row">
    <b>UANG TUNAI YANG DISETOR</b>
    <b><?= rp($r['uang_tunai_disetor']) ?></b>
</div>

<p class="small muted report-footnote">
    Modal kas awal Rp100.000 merupakan uang tetap
    dan tidak termasuk dalam uang tunai yang disetor.
    Setoran dihitung dari penjualan tunai dikurangi
    pengeluaran. Penjualan QRIS tidak termasuk.
    <br><br>
    Dicetak <?= e(date('d/m/Y H:i')) ?>.
</p>


</div>

<div class="noprint report-actions">

    <button class="btn" onclick="window.print()">
        Cetak / Simpan PDF
    </button>

    <a class="btn outline" href="logout.php">
        Selesai dan Logout
    </a>

</div>

<?php
$stmtTransaksi->close();
include 'footer.php';
?>
