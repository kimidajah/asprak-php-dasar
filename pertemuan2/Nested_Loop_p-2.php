<?php
//maxmin_arr.php
$data = array(100, 5, 28, 12, 2);

$max = $data[0];
$min = $data[0];

for ($i = 0; $i < count($data); $i++) {
    if ($data[$i] > $max) {
        $max = $data[$i];
    }
    if ($data[$i] < $min) {
        $min = $data[$i];
    }
}

echo "Nilai maksimum: ", $max, "<br>";
echo "Nilai minimum: ", $min, "<br>";
?>
