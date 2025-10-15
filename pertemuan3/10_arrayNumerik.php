<?php
//array_numerik2.php
$arrwarna = array("Blue", "red", "green", "black"); //standar warna CSS

echo "Menampilkan isi array dengan for : <br>";
for($i=0; $i<count($arrwarna); $i++){
    echo "Do you like <font color = $arrwarna[$i]>".$arrwarna[$i]."</font>? <br>";
    //warna font ambil dari label css yg ada di array
}

echo "<br>Menampilkan isi array dengan foreach: <br>";
foreach($arrwarna as $warna){
    echo "Do you like <font color = $warna>".$warna."</font>? <br>";
}
?>
