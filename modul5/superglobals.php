<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PHP Superglobals POST</title>
</head>

<body>
    <form
        method="post"
        action="14_superglobals.php"
    >
        <label for="nama">
            Nama:
        </label>

        <input
            type="text"
            id="nama"
            name="nama"
        >

        <input
            type="submit"
            value="Kirim"
        >
    </form>

    <br>

    <?php

    if (isset($_POST["nama"])) {
        $nama = htmlspecialchars(
            $_POST["nama"]
        );

        echo "Halo, "
            . $nama
            . "!";
    }

    ?>
</body>
</html>