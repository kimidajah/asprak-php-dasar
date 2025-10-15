<?php
//arraymultidimensi.php
$arr1d = [68, 56, 23, 12, 30, 40, 52, 11, 19];
$arr2d = [
    [68, 56, 23],
    [12, 30, 40],
    [52, 11, 19],
];

echo "<b> Array 1 dimensi </b><br>";
echo "Array indeks ke-3 : $arr1d[3] <br> ";
for($i = 0; $i < count($arr1d); $i++){
    echo "Array indeks ke $i : $arr1d[$i]";
    echo "<br>";
}

echo "<b> Array 2 dimensi </b><br>";
echo "Array baris ke-2 kolom ke-0 : ".$arr2d[2][0]."<br>";
foreach($arr2d as $array){
    foreach($array as $d){
        echo "$d";
        echo " ";
    }
    echo "<br>";
}
?>
