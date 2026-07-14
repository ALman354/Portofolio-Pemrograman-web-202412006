<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan PHP Arrays</title>
</head>

<body>
    <h1>Daftar Teman Sekelas</h1>

    <?php

    $temanSekelas = [
        "Andi Saputra",
        "Siti Rahma",
        "Rizky Maulana",
        "Dinda Lestari",
        "Muhammad Aldi"
    ];

    echo "<ul>";

    foreach ($temanSekelas as $teman) {
        echo "<li>"
            . $teman
            . "</li>";
    }

    echo "</ul>";

    ?>
</body>
</html>