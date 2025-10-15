<?php
// tambah_array.php
$hobi = [
    "Travelling",
    "Menulis",
    "Photography"
];

echo "Menambahkan isi pada indeks ke-3 <br>";
$hobi[3] = "Desain Web";
print_r($hobi);
echo "<br><br>";

echo "Overwrite isi array indeks ke-2 <br>";
$hobi[2] = "Makan";
print_r($hobi);
echo "<br><br>";

echo "Menambahkan isi pada indeks terakhir <br>";
$hobi[] = "Membaca";
var_dump($hobi);
?>
