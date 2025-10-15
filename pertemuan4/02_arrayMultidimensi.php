<?php
// ini adalah array dua dimensi
$matrik = [
    [5, 7, 9],
    [11, 13, 15],
    [17, 19, 21],
];

// cara mengakses isinya
echo $matrik[2][0]."<br>"; //--> output: 17

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo "Nilai array indeks ke $i,$j : ".$matrik[$i][$j]."<br>";
    }
}
?>
