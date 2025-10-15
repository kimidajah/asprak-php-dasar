<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Decrement</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="bg-white p-6 shadow-md rounded-md w-96">
        <h1 class="text-2xl font-bold mb-4 text-center text-blue-600">Latihan Decrement</h1>
        <div class="text-gray-800">
            <?php
            // Contoh penggunaan decrement Pre dan Post

            // Variabel awal
            $angka = 10;

            echo "<p class='mb-2'>Nilai awal <span class='font-bold'>\$angka</span>: $angka</p>";

            // Decrement Pre
            echo "<p class='mb-2'>Menggunakan Pre-Decrement (<span class='font-bold'>--\$angka</span>): " . --$angka . "</p>";
            // Nilai akan dikurangi 1 sebelum variabel digunakan

            // Decrement Post
            echo "<p class='mb-2'>Menggunakan Post-Decrement (<span class='font-bold'>\$angka--</span>): " . $angka-- . "</p>";
            // Nilai akan dikurangi 1 setelah variabel digunakan

            // Menampilkan nilai \$angka setelah Post-Decrement
            echo "<p class='mb-2'>Nilai <span class='font-bold'>\$angka</span> setelah Post-Decrement: $angka</p>";
            ?>
        </div>
    </div>
</body>
</html>
