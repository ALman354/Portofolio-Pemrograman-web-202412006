<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan PHP Functions</title>
</head>

<body>
    <h1>Fungsi Sapaan</h1>

    <?php

    function sapa(
        $nama,
        $waktu
    ) {
        return "Selamat "
            . $waktu
            . ", "
            . $nama
            . "!";
    }

    echo sapa(
        "Fadhlulloh",
        "Pagi"
    );

    echo "<br>";

    echo sapa(
        "Yusron",
        "Siang"
    );

    ?>
</body>
</html>