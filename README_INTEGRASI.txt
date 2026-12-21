ESCOBAR POS - PAKET INTEGRASI
Basis proyek: Escobar POS v4 teman (database db_escobar_pos)

ISI INTEGRASI HALAMAN
1. Buka Shift       : alur versi web lama (pengingat modal kas awal Rp100.000, tanpa input nominal).
2. Dashboard        : mengikuti prototype Figma.
3. Menu Produk      : mengikuti prototype Figma.
4. Detail Menu      : logika multi-ukuran dan catatan per gelas dari versi web lama.
5. Keranjang        : versi web lama, tanpa nama pelanggan; setiap gelas menjadi satu baris detail.
6. Pembayaran       : tampilan pilihan Tunai/QRIS mengikuti prototype; validasi pembayaran dilakukan server.
7. Struk            : versi web lama, tanpa nama pelanggan.
8. Printer          : tampilan mengikuti prototype. Pemilihan printer masih berupa status aplikasi, bukan koneksi Bluetooth fisik.
9. Akhiri Shift     : mengikuti prototype, termasuk pencatatan pengeluaran.
10. Laporan         : format laporan web lama, dengan perhitungan kas awal + penjualan tunai - pengeluaran.

PENTING SEBELUM DIPAKAI
1. Simpan salinan folder proyek v4 dan export database db_escobar_pos terlebih dahulu.
2. Letakkan folder escobar_pos_integrasi di C:\xampp\htdocs\
3. Database yang dipakai adalah db_escobar_pos. Jangan impor ulang file SQL instalasi jika database sudah ada.
4. Jalankan migrasi_integrasi.sql SATU KALI pada database db_escobar_pos. Migrasi menambahkan kolom stok (nilai awal 50 per produk).
5. Pastikan nama database di koneksi.php adalah db_escobar_pos.
6. Jalankan Apache dan MySQL di XAMPP.
7. Buka http://localhost/escobar_pos_integrasi/

LOGIN DEMO DARI SQL V4
ID Kasir: KSR001
Password: kasir123

CATATAN
- File db_escobar_pos_instalasi_baru.sql hanya untuk pemasangan database baru. File ini berisi DROP DATABASE dan akan menghapus db_escobar_pos jika dijalankan ulang.
- Untuk database yang sekarang sudah ada, gunakan migrasi_integrasi.sql saja.
- Pembayaran QRIS pada sistem ini adalah konfirmasi manual kasir, bukan integrasi payment gateway.
- Cetak tes memakai dialog print browser. Pemilihan printer dalam tabel belum membuktikan koneksi perangkat Bluetooth.
- Setelah dipasang, uji login, buka shift, transaksi multi-ukuran, catatan per gelas, pembayaran tunai, QRIS, struk, stok, pengeluaran, tutup shift, dan laporan.
