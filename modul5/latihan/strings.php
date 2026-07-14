<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan PHP Strings</title>
</head>

<body>
    <h1>Manipulasi String PHP</h1>

    <?php

    $kalimat = "STITEK Bontang adalah kampus IT terbaik";

    echo "Kalimat asli: "
        . $kalimat
        . "<br><br>";

    echo "Panjang kalimat: "
        . strlen($kalimat)
        . " karakter<br>";

    echo "Jumlah kata: "
        . str_word_count($kalimat)
        . " kata<br>";

    echo "Mengganti kata: "
        . str_replace(
            "terbaik",
            "favorit",
            $kalimat
        )
        . "<br>";

    echo "Huruf kapital: "
        . strtoupper($kalimat);

    ?>
</body>
</html>