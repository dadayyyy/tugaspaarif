<?php
$nama_pengguna = "Dadayy";
$alamat_pengantaran = "Jl. Raya Cijati No.14";
$jenis_layanan = "Go-Food";
$nama_toko = "Ayam Goreng Mantap";
$item_dipesan = "Ayam Goreng Level 4 + Es Teh";
$total_harga = 20.000;
$metode_pembayaran = "GoPay";
$status_pengiriman = "Sedang diantar";

function tampilkanPesanan() {
    global $nama_pengguna, $alamat_pengantaran, $jenis_layanan, $nama_toko, $item_dipesan, $total_harga, $metode_pembayaran, $status_pengiriman;

    echo "Nama Pengguna: $nama_pengguna<br>";
    echo "Alamat Pengantaran: $alamat_pengantaran<br>";
    echo "Jenis Layanan: $jenis_layanan<br>";
    echo "Toko: $nama_toko<br>";
    echo "Item Dipesan: $item_dipesan<br>";
    echo "Total Harga: Rp$total_harga<br>";
    echo "Metode Pembayaran: $metode_pembayaran<br>";
    echo "Status Pengiriman: $status_pengiriman<br>";
}

tampilkanPesanan();
?>
