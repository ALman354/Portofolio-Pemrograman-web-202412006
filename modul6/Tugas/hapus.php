<?php
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/produk.php";

$id = (int) ($_GET["id"] ?? $_POST["id"] ?? 0);
$data = $id > 0 ? getProdukById($conn, $id) : null;

if (!$data) {
    die("Produk tidak ditemukan");
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    hapusProduk($conn, $id);
    header("Location: index.php?hapus=sukses");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hapus Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <main class="container py-4 py-lg-5">
        <section class="delete-panel mx-auto">
            <div class="d-flex gap-3 align-items-start mb-3">
                <div class="delete-mark">!</div>
                <div>
                    <span class="eyebrow bg-danger-subtle text-danger mb-2">Konfirmasi Hapus</span>
                    <h1 class="h3 fw-bold mb-2">Hapus produk ini?</h1>
                    <p class="text-secondary mb-0">Data yang sudah dihapus tidak bisa dikembalikan dari halaman ini.</p>
                </div>
            </div>

            <div class="helper-box mb-4">
                <div class="fw-bold text-dark mb-1"><?= htmlspecialchars($data['nama_produk']) ?></div>
                <div>Harga: Rp <?= number_format((int) $data['harga'], 0, ',', '.') ?> · Stok: <?= (int) $data['stok'] ?></div>
            </div>

            <form method="post" class="d-flex gap-2 flex-wrap justify-content-end">
                <input type="hidden" name="id" value="<?= (int) $id ?>">
                <a href="index.php" class="btn btn-soft">Batal</a>
                <button type="submit" class="btn btn-danger px-4">Hapus Produk</button>
            </form>
        </section>
    </main>
</body>
</html>
