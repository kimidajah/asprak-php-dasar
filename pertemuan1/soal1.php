<?php
// Contoh Increment Pre dan Post

// Variabel awal
$angka = 5;

echo "Nilai awal \$angka: $angka\n";

// Increment Pre
echo "Menggunakan Pre-Increment (++\$angka): " . ++$angka . "\n"; 
// Nilai akan bertambah 1 sebelum variabel digunakan

// Increment Post
echo "Menggunakan Post-Increment (\$angka++): " . $angka++ . "\n"; 
// Nilai akan bertambah 1 setelah variabel digunakan

// Menampilkan nilai \$angka setelah Post-Increment
echo "Nilai \$angka setelah Post-Increment: $angka\n";
?>
