<?php
//array_intable.php
$nilai = [68,79,80,85,89,90,100];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Latihan Array dalam Tabel </title>
    <style>
        .tbl {
            width: 50px;
            height: 50px;
            background-color: salmon;
            text-align: center;
            line-height: 50px;
            margin: 3px;
            float: left;
        }
        .clear {
            clear: both;
        }
    </style>
</head>

<body>
    <?php for($i = 0; $i < count($nilai); $i++){ ?>
        <div class="tbl"> <?php echo $nilai[$i]; ?> </div>
    <?php } ?>

    <div class="clear"></div>

    <?php foreach ($nilai as $n) { ?>
        <div class="tbl"> <?php echo $n; ?> </div>
    <?php } ?>
</body>

</html>
