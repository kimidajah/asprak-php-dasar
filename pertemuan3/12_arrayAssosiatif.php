<?php
//array_asosiatif2.php
$buah = array(
    'semangka' => "isinya merah",
    'jeruk' => "rasanya manis",
    'apel' => "warnanya merah",
    'anggur' => "harganya mahal"
);

echo "<b>Menampilkan isi array dg foreach </b> <br>";
foreach ($buah as $arraybuah){
    echo "Isi array buah : ".$arraybuah;
    echo "<br>";
}

echo "<br>";
echo "<b>Menampilkan indeks (key) dan isi array dg foreach</b> <br>";
foreach ($buah as $arraybuah => $rasa){
    echo "Rasa buah $arraybuah = $rasa";
    echo "<br>";
}
?>
