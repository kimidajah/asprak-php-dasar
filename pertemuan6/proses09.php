<!-- proses09.php -->
<?php
if (isset($_POST['proses'])) {
    $saran = $_POST['saran'];
    echo "<h2>Kritik dan Saran Anda:</h2>";
    echo "<font color='red'><b>$saran</b></font>";
}
?>
