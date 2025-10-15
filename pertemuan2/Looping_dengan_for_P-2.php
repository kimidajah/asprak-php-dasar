<?php
// Menghitung total harga barang
$daftarHarga = array(1000, 2000, 3000, 4000, 5000);
$totalHarga = 0;

for ($i = 0; $i < count($daftarHarga); $i++) {
    $totalHarga += $daftarHarga[$i];
}

echo "<b> Total harga barang adalah </b>: " . $totalHarga;
?>
