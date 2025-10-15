<?php
//array_asosiatif.php

// cara 1 membuat array asosiatif
$buah['semangka'] = "isinya merah";
$buah['jeruk'] = "rasanya manis";
$buah['apel'] = "warnanya merah";
$buah['anggur'] = "harganya mahal";

// menampilkan isi array yang bernama jeruk
echo "Isi array jeruk : ".$buah['jeruk'];
echo "<br>";

// cara 2 membuat array asosiatif
$buah = array(
    'semangka' => "isinya merah",
    'jeruk' => "rasanya manis",
    'apel' => "warnanya merah",
    'anggur' => "harganya mahal"
);

// menampilkan isi array yang bernama apel
echo "Isi array apel : ".$buah['apel'];
?>
