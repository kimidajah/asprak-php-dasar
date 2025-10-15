<!-- proses07.php -->
<?php
if (isset($_POST['pilih'])) {
    echo "<hr>";
    if (isset($_POST['menu1'])) {
        echo "Menu Makan 1 Anda: " . $_POST['menu1'] . "<br>";
    }
    if (isset($_POST['menu2'])) {
        echo "Menu Makan 2 Anda: " . $_POST['menu2'] . "<br>";
    }
    if (isset($_POST['menu3'])) {
        echo "Menu Makan 3 Anda: " . $_POST['menu3'] . "<br>";
    }
    if (isset($_POST['menu4'])) {
        echo "Menu Makan 4 Anda: " . $_POST['menu4'] . "<br>";
    }
}
?>
