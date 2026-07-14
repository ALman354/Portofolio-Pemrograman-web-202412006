<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Latihan PHP Superglobals GET</title>
</head>

<body>
    <h1>Form Sapaan dengan Metode GET</h1>

    <form method="get">

        <label for="nama">
            Nama:
        </label>

        <input
            type="text"
            id="nama"
            name="nama"
            placeholder="Masukkan nama"
        >

        <input
            type="submit"
            value="Kirim"
        >

    </form>

    <br>

    <?php

    if (isset($_GET["nama"])) {
        $nama = htmlspecialchars(
            $_GET["nama"],
            ENT_QUOTES,
            "UTF-8"
        );

        if ($nama !== "") {
            echo "Halo, "
                . $nama
                . "!";
        } else {
            echo "Nama belum diisi.";
        }
    }

    ?>
</body>
</html>