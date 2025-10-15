<?php
// Contoh penggunaan variabel reference

$a = 10;   // Nilai awal variabel $a
$b = &$a;  // $b menjadi referensi ke $a

echo "Nilai awal \$a: $a\n"; // Menampilkan nilai awal $a
echo "Nilai awal \$b: $b\n"; // Menampilkan nilai awal $b

// Mengubah nilai variabel $a
$a = 20;
echo "Nilai \$a setelah diubah: $a\n"; // Nilai $a berubah
echo "Nilai \$b setelah \$a diubah: $b\n"; // Nilai $b ikut berubah, karena $b adalah referensi ke $a

// Mengubah nilai variabel $b
$b = 30;
echo "Nilai \$b setelah diubah: $b\n"; // Nilai $b berubah
echo "Nilai \$a setelah \$b diubah: $a\n"; // Nilai $a ikut berubah, karena $b adalah referensi ke $a
?>
