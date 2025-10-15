<?php
// Contoh Nested If (If Bersarang)

// Variabel nilai
$nilai = 85;

// Kondisi pertama
if ($nilai >= 80) {
    echo "Nilai Anda sangat baik!";

    // Kondisi kedua (bersarang)
    if ($nilai == 100) {
        echo " Anda mendapatkan nilai sempurna!";
    }
} else {
    // Jika kondisi pertama tidak terpenuhi
    echo "Nilai Anda belum memuaskan. Terus belajar!";
}
?>
