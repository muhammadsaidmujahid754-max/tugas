<?php
    // Deklarasi Variable
    $hargaSatuan = 15000;
    $namaProduk = "Sari Roti";
    $jumlahBeli = 20;
    $diskonPersen = 0.1;
    $tersedia = true;
    $varianRasa = ["coklat", "keju", "vanila"];

    //Hitung:
    $subtotal = $hargaSatuan * $jumlahBeli;
    $potongan  = $subtotal * $diskonPersen;
    $totalBayar = $subtotal - $potongan;

    // Ringkasan transaksi menggunakan echo & number_format()
    echo "</br>";
    echo "=== RINGKASAN TRANSAKSI ===\n";
    echo "</br>";
    echo "Nama Produk   : " . $namaProduk . "\n";
    echo "</br>";
    echo "Status Stok   : " . ($tersedia ? "Tersedia" : "Habis") . "\n";
    echo "</br>";
    echo "Varian Rasa   : " . implode(", ", $varianRasa) . "\n";
    echo "</br>";
    echo "Harga Satuan  : Rp " . number_format($hargaSatuan, 0, ',', '.') . "\n";
    echo "</br>";
    echo "Jumlah Beli   : " . $jumlahBeli . "\n";
    echo "</br>";
    echo "Subtotal      : Rp " . number_format($subtotal, 0, ',', '.') . "\n";
    echo "</br>";
    echo "Diskon (" . ($diskonPersen * 100) . "%) : Rp " . number_format($potongan, 0, ',', '.') . "\n";
    echo "</br>";
    echo "Total Bayar   : Rp " . number_format($totalBayar, 0, ',', '.') . "\n";

    // Bukti Inspeksi Tipe Data menggunakan var_dump()
    echo "</br>";
    echo "\n=== BUKTI INSPEKSI TIPE DATA ===\n";
    echo "</br></br>";
    var_dump(
        $namaProduk,
        $hargaSatuan,
        $jumlahBeli,
        $diskonPersen,
        $tersedia,
        $varianRasa,
        $subtotal,
        $potongan,
        $totalBayar
    );
?>