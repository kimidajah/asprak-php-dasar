<?php
// beasiswa.php
$ipk = 3.8;
$penghasilanOrangTua = 5000000; // Per bulan

if ($ipk >= 3.5) {
    if ($penghasilanOrangTua <= 3000000) {
        echo "Anda berhak mendapatkan Beasiswa Penuh!";
    } else {
        echo "Anda berhak mendapatkan Beasiswa Sebagian!";
    }
} else {
    echo "Anda tidak berhak mendapatkan beasiswa.";
}
?>
