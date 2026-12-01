
<?php
// ============================================
// FUNGSI FORMAT DAN PERHITUNGAN
// ============================================

// Mengamankan output HTML
function e($teks): string
{
    return htmlspecialchars(
        (string) $teks,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Mengubah angka menjadi format Rupiah
function formatRupiah($angka): string
{
    return "Rp " . number_format(
        $angka,
        0,
        ',',
        '.'
    );
}

// Menghitung harga setelah diskon produk
function hargaSetelahDiskon(
    float|int $harga,
    float|int $diskon
): float {
    return $harga - ($harga * $diskon / 100);
}

// Diskon tambahan berdasarkan total belanja
function diskonBelanja($total): float
{
    if ($total >= 500000) {
        return $total * 0.10;
    }

    if ($total >= 300000) {
        return $total * 0.05;
    }

    return 0;
}


// ============================================
// FUNGSI SESSION
// ============================================

// Mengalihkan halaman
function pindahKe(string $alamat): void
{
    header("Location: $alamat");
    exit;
}

// Menyimpan flash message
function aturFlash(
    string $pesan,
    string $jenis = "sukses"
): void {
    $_SESSION["flash"] = [
        "pesan" => $pesan,
        "jenis" => $jenis
    ];
}

// Mengambil flash message
function ambilFlash(): ?array
{
    $flash = $_SESSION["flash"] ?? null;

    unset($_SESSION["flash"]);

    return $flash;
}

// Memastikan pengguna sudah login
function wajibLogin(): void
{
    if (!isset($_SESSION["pengguna"])) {
        aturFlash(
            "Silakan login terlebih dahulu.",
            "gagal"
        );

        pindahKe("login.php");
    }
}

// Menghitung seluruh barang
function jumlahDiKeranjang(): int
{
    return array_sum(
        $_SESSION["keranjang"] ?? []
    );
}

// Menghitung jenis produk berbeda
function jumlahJenisProduk(): int
{
    return count(
        $_SESSION["keranjang"] ?? []
    );
}
