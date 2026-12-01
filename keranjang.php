
<?php
require_once __DIR__ . '/includes/awal.php';
wajibLogin();
$judulHalaman = "Keranjang";
$halamanAktif = "keranjang.php";
$keranjang = $_SESSION["keranjang"] ?? [];
$nota = $_SESSION["nota_terakhir"] ?? null;
unset($_SESSION["nota_terakhir"]);
$totalBelanja = 0;
foreach ($keranjang as $kode => $jumlah) {
    $totalBelanja += hargaSetelahDiskon($produk[$kode]["harga"], $produk[$kode]["diskon"]) * $jumlah;
}
$potongan = diskonBelanja($totalBelanja);
$totalBayar = $totalBelanja - $potongan;
$jumlahJenis = count($keranjang);
require __DIR__ . '/includes/header.php';
?>
<h1 class="text-3xl font-bold mb-6">Keranjang Belanja</h1>
<!-- NOTA CHECKOUT -->
<?php if ($nota !== null): ?>
<div class="bg-white rounded-xl shadow p-6 max-w-2xl mb-6">
    <h2 class="text-2xl font-bold text-green-700 mb-2">Checkout Berhasil!</h2>
    <p class="text-sm text-slate-500 mb-4">Tanggal: <?= e($nota["tanggal"]) ?></p>
    <h3 class="font-bold mb-3">Nota Pembelian</h3>
    <table class="w-full text-left">
        <tr class="border-b text-sm text-slate-500">
            <th class="py-2">Produk</th>
            <th class="text-center">Jumlah</th>
            <th class="text-right">Subtotal</th>
        </tr>
        <?php foreach ($nota["produk"] as $item): ?>
        <tr class="border-b">
            <td class="py-2"><?= $item["ikon"] ?> <?= e($item["nama"]) ?></td>
            <td class="text-center"><?= $item["jumlah"] ?></td>
            <td class="text-right"><?= formatRupiah($item["subtotal"]) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <div class="mt-4 space-y-2">
        <p class="flex justify-between"><span>Total belanja</span><span><?= formatRupiah($nota["total_belanja"]) ?></span></p>
        <p class="flex justify-between text-red-600"><span>Diskon belanja</span><span>- <?= formatRupiah($nota["diskon"]) ?></span></p>
        <p class="flex justify-between text-xl font-bold border-t pt-2"><span>Total bayar</span><span><?= formatRupiah($nota["total_bayar"]) ?></span></p>
    </div>
    <p class="mt-4 text-green-700 font-semibold">Terima kasih sudah berbelanja!</p>
</div>
<?php endif; ?>
<!-- JUMLAH ITEM BERBEDA -->
<div class="bg-blue-50 text-blue-700 rounded-lg p-4 mb-6">
    <p class="font-semibold">Jumlah jenis produk: <?= $jumlahJenis ?> jenis</p>
    <p class="text-sm">Total seluruh barang: <?= jumlahDiKeranjang() ?> barang</p>
</div>
<?php if (count($keranjang) === 0): ?>
<div class="bg-white rounded-xl shadow p-6 max-w-2xl">
    <p class="mb-3">Keranjang masih kosong.</p>
    <a href="index.php" class="text-blue-600 underline">Lihat katalog</a>
</div>
<?php else: ?>
<div class="bg-white rounded-xl shadow p-6 max-w-2xl">
    <table class="w-full text-left">
        <tr class="border-b text-sm text-slate-500">
            <th class="py-2">Produk</th>
            <th class="text-center">Jumlah</th>
            <th class="text-right">Subtotal</th>
            <th></th>
        </tr>
        <?php foreach ($keranjang as $kode => $jumlah): ?>
        <?php $hargaAkhir = hargaSetelahDiskon($produk[$kode]["harga"], $produk[$kode]["diskon"]); ?>
        <tr class="border-b">
            <td class="py-2"><?= $produk[$kode]["ikon"] ?> <?= e($produk[$kode]["nama"]) ?></td>
            <td class="text-center">
                <form action="keranjang-aksi.php" method="post" class="inline-flex items-center gap-2">
                    <input type="hidden" name="kode" value="<?= e($kode) ?>">
                    <button name="aksi" value="kurangi" class="px-2 bg-slate-200 rounded">-</button>
                    <?= $jumlah ?>
                    <button name="aksi" value="tambah" class="px-2 bg-slate-200 rounded">+</button>
                </form>
            </td>
            <td class="text-right"><?= formatRupiah($hargaAkhir * $jumlah) ?></td>
            <td class="text-right">
                <form action="keranjang-aksi.php" method="post">
                    <input type="hidden" name="kode" value="<?= e($kode) ?>">
                    <button name="aksi" value="hapus" class="text-red-600 text-sm pl-3">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <!-- RINGKASAN PEMBAYARAN -->
    <div class="mt-4 space-y-1">
        <p class="flex justify-between"><span>Total belanja</span><span><?= formatRupiah($totalBelanja) ?></span></p>
        <p class="flex justify-between text-red-600"><span>Diskon belanja</span><span>- <?= formatRupiah($potongan) ?></span></p>
        <p class="flex justify-between text-xl font-bold border-t pt-2"><span>Total bayar</span><span><?= formatRupiah($totalBayar) ?></span></p>
    </div>
    <!-- TOMBOL CHECKOUT -->
    <form action="keranjang-aksi.php" method="post" class="mt-5">
        <button name="aksi" value="checkout" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-3 rounded-lg">Checkout</button>
    </form>
    <!-- TOMBOL KOSONGKAN KERANJANG -->
    <form action="keranjang-aksi.php" method="post" class="mt-4">
        <button name="aksi" value="kosongkan" class="text-sm text-slate-500 underline">Kosongkan keranjang</button>
    </form>
</div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
