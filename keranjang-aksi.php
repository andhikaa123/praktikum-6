<?php
// ============================================
// PROSES KERANJANG DAN CHECKOUT
// ============================================

require_once __DIR__ . '/includes/awal.php';

wajibLogin();

// Hanya menerima permintaan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    pindahKe("keranjang.php");
}

$aksi = $_POST["aksi"] ?? "";
$kode = $_POST["kode"] ?? "";

// Mengambil data keranjang
$keranjang = $_SESSION["keranjang"] ?? [];

// Memastikan produk tersedia untuk aksi produk
if (
    in_array($aksi, ["tambah", "kurangi", "hapus"], true) &&
    !isset($produk[$kode])
) {
    aturFlash("Produk tidak ditemukan.", "gagal");
    pindahKe("keranjang.php");
}

switch ($aksi) {

    // ========================================
    // TAMBAH PRODUK
    // ========================================
    case "tambah":
        $jumlahBaru = ($keranjang[$kode] ?? 0) + 1;

        if ($jumlahBaru > $produk[$kode]["stok"]) {
            aturFlash(
                "Stok " . $produk[$kode]["nama"] . " tidak mencukupi.",
                "gagal"
            );
        } else {
            $keranjang[$kode] = $jumlahBaru;
            aturFlash($produk[$kode]["nama"] . " ditambahkan ke keranjang.");
        }
        break;

    // ========================================
    // KURANGI PRODUK
    // ========================================
    case "kurangi":
        if (isset($keranjang[$kode])) {
            $keranjang[$kode]--;

            if ($keranjang[$kode] <= 0) {
                unset($keranjang[$kode]);
            }
        }
        break;

    // ========================================
    // HAPUS PRODUK
    // ========================================
    case "hapus":
        unset($keranjang[$kode]);
        aturFlash($produk[$kode]["nama"] . " dihapus dari keranjang.");
        break;

    // ========================================
    // KOSONGKAN KERANJANG
    // ========================================
    case "kosongkan":
        $keranjang = [];
        aturFlash("Keranjang dikosongkan.");
        break;

    // ========================================
    // CHECKOUT
    // ========================================
    case "checkout":

        if (empty($keranjang)) {
            aturFlash("Keranjang masih kosong.", "gagal");
            pindahKe("keranjang.php");
        }

        $daftarNota = [];
        $totalBelanja = 0;

        // Menghitung setiap produk yang dibeli
        foreach ($keranjang as $kodeProduk => $jumlah) {

            if (!isset($produk[$kodeProduk])) {
                continue;
            }

            $item = $produk[$kodeProduk];

            $hargaAkhir = hargaSetelahDiskon(
                $item["harga"],
                $item["diskon"]
            );

            $subtotal = $hargaAkhir * $jumlah;

            $daftarNota[] = [
                "nama" => $item["nama"],
                "ikon" => $item["ikon"],
                "jumlah" => $jumlah,
                "harga" => $hargaAkhir,
                "subtotal" => $subtotal
            ];

            $totalBelanja += $subtotal;
        }

        if (empty($daftarNota)) {
            aturFlash("Tidak ada produk yang dapat diproses.", "gagal");
            pindahKe("keranjang.php");
        }

        // Menghitung diskon belanja
        $potongan = diskonBelanja($totalBelanja);

        // Menghitung total pembayaran
        $totalBayar = $totalBelanja - $potongan;

        // Menyimpan nota ke session agar bisa ditampilkan
        $_SESSION["nota_terakhir"] = [
            "produk" => $daftarNota,
            "total_belanja" => $totalBelanja,
            "diskon" => $potongan,
            "total_bayar" => $totalBayar,
            "tanggal" => date("d-m-Y H:i:s")
        ];

        // Mengosongkan keranjang setelah checkout
        $keranjang = [];

        aturFlash("Checkout berhasil! Terima kasih sudah berbelanja.");
        break;

    default:
        aturFlash("Aksi tidak dikenali.", "gagal");
        break;
}

// Menyimpan perubahan keranjang
$_SESSION["keranjang"] = $keranjang;

// Post/Redirect/Get (PRG)
pindahKe("keranjang.php");