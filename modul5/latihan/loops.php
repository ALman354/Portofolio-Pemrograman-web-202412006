<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan PHP Loops</title>
</head>

<body>
    <h1>Daftar Mata Kuliah</h1>

    <?php

    $mataKuliah = [
        "Pemrograman Web",
        "Basis Data",
        "Struktur Data",
        "Jaringan Komputer",
        "Sistem Operasi"
    ];

    echo "<ol>";

    foreach ($mataKuliah as $matkul) {
        echo "<li>"
            . $matkul
            . "</li>";
    }

    echo "</ol>";

    ?>
</body>
</html>