<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan PHP Switch</title>
</head>

<body>
    <h1>Informasi Ukuran Baju</h1>

    <?php

    $ukuran_baju = "L";

    switch ($ukuran_baju) {
        case "S":
            echo "Ukuran S: Small atau kecil.";
            break;

        case "M":
            echo "Ukuran M: Medium atau sedang.";
            break;

        case "L":
            echo "Ukuran L: Large atau besar.";
            break;

        case "XL":
            echo "Ukuran XL: Extra Large atau sangat besar.";
            break;

        default:
            echo "Ukuran baju tidak tersedia.";
    }

    ?>
</body>
</html>