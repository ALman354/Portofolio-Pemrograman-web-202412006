<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan PHP Constants</title>
</head>

<body>
    <h1>Konstanta PHP</h1>

    <?php

    define(
        "NAMA_MATA_KULIAH",
        "Pemrograman Web"
    );

    echo "Mata kuliah yang sedang dipelajari adalah "
        . NAMA_MATA_KULIAH
        . ".";

    ?>
</body>
</html>