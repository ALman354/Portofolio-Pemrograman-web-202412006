<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan PHP Operators</title>
</head>

<body>
    <h1>Pemeriksaan Izin Mengemudi</h1>

    <?php

    $umur = 18;
    $sudah_punya_sim = true;

    if (
        $umur >= 17
        && $sudah_punya_sim == true
    ) {
        echo "Anda boleh mengemudi.";
    } else {
        echo "Anda tidak boleh mengemudi.";
    }

    ?>
</body>
</html>