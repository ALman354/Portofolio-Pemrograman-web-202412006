<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan PHP Data Types</title>
</head>

<body>
    <h1>Tipe Data PHP</h1>

    <?php

    $nama = "Fadhlulloh Yusron Almanshurin";
    $umur = 20;
    $ipk = 3.85;
    $mahasiswaAktif = true;

    $mataKuliah = [
        "Pemrograman Web",
        "Basis Data",
        "Jaringan Komputer"
    ];

    echo "<strong>String:</strong><br>";
    var_dump($nama);

    echo "<br><br><strong>Integer:</strong><br>";
    var_dump($umur);

    echo "<br><br><strong>Float:</strong><br>";
    var_dump($ipk);

    echo "<br><br><strong>Boolean:</strong><br>";
    var_dump($mahasiswaAktif);

    echo "<br><br><strong>Array:</strong><br>";
    var_dump($mataKuliah);

    ?>
</body>
</html>