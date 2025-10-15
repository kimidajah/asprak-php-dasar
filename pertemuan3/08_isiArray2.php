<?php
// membuat array
$hobi = [
    "Travelling",
    "Menulis",
    "Photography"
];

// menambahkan isi pada indeks ke-3
$hobi[3] = "Coding";

// menambahkan isi pada indeks terakhir
$hobi[] = "Olahraga";

// cetak array dengan perulangan
foreach($hobi as $hobiku){
    echo $hobiku."<br>";
}
?>
