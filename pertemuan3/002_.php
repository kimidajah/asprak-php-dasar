<?php
// latihan_array_numerik.php

$cars = array("Volvo", "BMW", "Toyota", "Honda");

// tampilkan array dengan nilai BMW
echo $cars[1];
echo "<br>";

echo "<h3> Tampilkan semua nilai array dg for </h3>";
for ($i = 0; $i < count($cars); $i++) {
    echo $cars[$i] . "<br>";
}

echo "<h3> Tampilkan semua nilai array dg foreach </h3>";
foreach ($cars as $car) {
    echo $car . "<br>";
}
?>
