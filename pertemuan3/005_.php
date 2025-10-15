<?php
// Fungsi untuk menampilkan daftar harga barang
function tampilkanDaftarBarang($barang, $judul = "Daftar Harga Barang") {
    echo "<h3>$judul:</h3>";
    echo "<ul>";
    foreach ($barang as $nama => $harga) {
        echo "<li>$nama : Rp " . number_format($harga, 0, ',', '.') . "</li>";
    }
    echo "</ul><hr>";
}

// Membuat array asosiatif harga barang
$barang = array(
    "Beras" => 12000,
    "Gula" => 14000,
    "Minyak Goreng" => 15000,
    "Telur" => 20000
);

// Tampilkan daftar awal
tampilkanDaftarBarang($barang);

// Menambahkan item baru
$barang["Susu"] = 18000;
tampilkanDaftarBarang($barang, "Setelah Menambah Susu");

// Menghapus salah satu item
unset($barang["Gula"]);
tampilkanDaftarBarang($barang, "Setelah Menghapus Gula");
?>
