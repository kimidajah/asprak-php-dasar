<?php
//variabel.php
$aku = "global";

function tampilAku(){
    $aku = "lokal";
    echo "Aku adalah variabel : " . $aku;
}

tampilAku();
echo "<br> Aku adalah variabel : " . $aku;
?>
