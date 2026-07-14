<?php
require_once __DIR__ . "/koneksi.php";
require_once __DIR__ . "/produk.php";

$error = "";
$nama = "";
$harga = "";
$stok = "";

if (isset($_POST["simpan"])) {
    $nama = trim($_POST["nama"] ?? "");
    $harga = (int) ($_POST["harga"] ?? 0);
    $stok = (int) ($_POST["stok"] ?? 0);

    if ($nama !== "" && $harga > 0 && $stok >= 0) {
        tambahProduk($conn, $nama, $harga, $stok);
        header("Location: index.php?status=sukses");
        exit;
    }

    $error = "Nama wajib diisi, harga harus lebih dari 0, dan stok tidak boleh minus.";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <main class="container form-shell py-4 py-lg-5">
        <section class="page-hero mb-4">
            <div class="hero-content">
                <span class="eyebrow">Tambah Data</span>
                <h1 class="hero-title">Tambah Produk Baru</h1>
                <p class="hero-copy">Masukkan nama, harga, dan stok awal produk yang akan ditampilkan di dashboard.</p>
            </div>
        </section>

        <section class="form-panel">
            <?php if ($error): ?>
                <div class="alert-modern mb-3"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post" class="row g-3">
                <div class="col-12">
                    <label class="form-label" for="nama">Nama Produk</label>
                    <input class="form-control" type="text" id="nama" name="nama" value="<?= htmlspecialchars((string) $nama) ?>" placeholder="Contoh: Keyboard Wireless" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="harga">Harga</label>
                    <input class="form-control" type="number" id="harga" name="harga" min="1" value="<?= htmlspecialchars((string) $harga) ?>" placeholder="150000" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="stok">Stok</label>
                    <input class="form-control" type="number" id="stok" name="stok" min="0" value="<?= htmlspecialchars((string) $stok) ?>" placeholder="25" required>
                </div>
                <div class="col-12">
                    <div class="helper-box">Produk dengan stok 10 atau kurang akan ditandai sebagai stok menipis di dashboard.</div>
                </div>
                <div class="col-12 d-flex gap-2 flex-wrap justify-content-end">
                    <a href="index.php" class="btn btn-soft">Kembali</a>
                    <button type="submit" name="simpan" class="btn btn-primary px-4">Simpan Produk</button>
                </div>
            </form>
        </section>
    </main>
</body>
</html>
