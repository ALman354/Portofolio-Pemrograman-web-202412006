<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan PHP Variables</title>
</head>

<body>
    <h1>Menghitung Luas Persegi Panjang</h1>

    <?php

    $panjang = 12;
    $lebar = 8;

    $luas = $panjang * $lebar;

    echo "Panjang: " . $panjang . " cm";
    echo "<br>";

    echo "Lebar: " . $lebar . " cm";
    echo "<br>";

    echo "Luas persegi panjang: "
        . $luas
        . " cm²";

    ?>
</body>
</html>