<?php
//array_aso_multi.php
$siswa = [
    "Budi" => [
        "Fisika" => 70,
        "Biologi" => 87,
        "Kimia" => 78
    ],
    "Ani" => [
        "Fisika" => 60,
        "Biologi" => 76,
        "Kimia" => 80
    ],
    "Cali" => [
        "Fisika" => 90,
        "Biologi" => 67,
        "Kimia" => 88
    ]
];

$nama = array_keys($siswa)[0];
echo "Nama : $nama";

foreach($siswa as $nama => $value){
    foreach($value as $mapel => $nilai){
        echo "Nama $nama Mata pelajaran $mapel nilainya $nilai <br>";
    }
}
?>
