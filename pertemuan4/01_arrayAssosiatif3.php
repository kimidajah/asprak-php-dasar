<?php
//array_asosiatif3.php
$fruits = [
    'semangka' => "isinya merah",
    'jeruk' => "rasanya manis",
    'apel' => "warnanya merah",
    'anggur' => "harganya mahal"
];

echo "<b> Menampilkan isi array yang bernama jeruk </b> <br> ";
echo "Isi array jeruk : ".$fruits['jeruk'];
echo "<br>";

echo "<b> Menampilkan semua isi array </b><br>";
foreach($fruits as $fruit){
    echo "Isi array buah $fruit" ;
    echo "<br>";
}

echo "<b> Menampilkan semua indeks dan isi array </b><br>";
foreach($fruits as $fruit => $nilai){
    echo "Isi array buah $fruit = $nilai" ;
    echo "<br>";
}
?>
