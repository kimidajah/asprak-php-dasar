<?php
// Contoh penggunaan struktur Switch

$hari = "Senin";

switch ($hari) {
    case "Senin":
        echo "Hari ini adalah Senin. Semangat memulai minggu baru!";
        break;
    case "Selasa":
        echo "Hari ini adalah Selasa. Lanjutkan pekerjaanmu!";
        break;
    case "Rabu":
        echo "Hari ini adalah Rabu. Pertengahan minggu!";
        break;
    case "Kamis":
        echo "Hari ini adalah Kamis. Tetap produktif!";
        break;
    case "Jumat":
        echo "Hari ini adalah Jumat. Akhir minggu hampir tiba!";
        break;
    case "Sabtu":
        echo "Hari ini adalah Sabtu. Waktunya bersantai!";
        break;
    case "Minggu":
        echo "Hari ini adalah Minggu. Nikmati hari liburmu!";
        break;
    default:
        echo "Hari tidak valid. Pastikan nama hari sudah benar.";
}
?>
