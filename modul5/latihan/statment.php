<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan PHP If Statements</title>
</head>

<body>
    <h1>Pemeriksaan Nilai Angka</h1>

    <?php

    $angka = -8;

    echo "Angka yang diperiksa: "
        . $angka
        . "<br>";

    if ($angka > 0) {
        echo "Angka tersebut adalah bilangan positif.";
    } elseif ($angka < 0) {
        echo "Angka tersebut adalah bilangan negatif.";
    } else {
        echo "Angka tersebut adalah nol.";
    }

    ?>
</body>
</html>