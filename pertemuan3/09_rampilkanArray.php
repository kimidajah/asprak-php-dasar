<?php
/*array_numerik.php*/
$arrbuah = array ("Jeruk", "Melon", "Mangga", "Alpukat");

echo "<h2>Menampilkan array dengan mengakses indeksnya <br> </h2>";
echo "array indeks ke-2 : $arrbuah[2]";
echo "<br>";
echo "array indeks ke-3 : $arrbuah[3]";
echo "<br>";

echo "<h2>Menampilkan array indeks dgn looping <br></h2>";
for($i=0; $i<count($arrbuah); $i++){
    echo "Array buah ke $i: $arrbuah[$i]";
    echo "<br>";
}

echo "<h2>Menampilkan array indeks dgn foreach <br></h2>";
foreach ($arrbuah as $buah){
    echo "$buah <br />";
}
?>
