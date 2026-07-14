<?php
require_once __DIR__ . '/koneksi.php';
require_once __DIR__ . '/produk.php';

function h($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$data = getAllProduk($conn);
$totalProduk = count($data);
$totalStok = array_sum(array_map(fn($p) => (int) $p['stok'], $data));
$totalNilai = array_sum(array_map(fn($p) => (int) $p['harga'] * (int) $p['stok'], $data));
$stokMenipis = count(array_filter($data, fn($p) => (int) $p['stok'] <= 10));

$produkStokRendah = array_values(array_filter($data, fn($p) => (int) $p['stok'] <= 10));
usort($produkStokRendah, fn($a, $b) => (int) $a['stok'] <=> (int) $b['stok']);

$produkTermahal = $data;
usort($produkTermahal, fn($a, $b) => (int) $b['harga'] <=> (int) $a['harga']);

$aiInsights = [];

if ($totalProduk === 0) {
    $aiInsights[] = [
        'level' => 'info',
        'title' => 'Belum ada data produk',
        'message' => 'Tambahkan beberapa produk agar AI bisa membaca kondisi stok dan nilai barang.'
    ];
} else {
    if ($stokMenipis > 0) {
        $namaProduk = $produkStokRendah[0]['nama_produk'];
        $stokProduk = (int) $produkStokRendah[0]['stok'];
        $aiInsights[] = [
            'level' => 'danger',
            'title' => 'Prioritas restock',
            'message' => "$namaProduk tinggal $stokProduk stok. Produk ini sebaiknya diprioritaskan untuk ditambah stoknya."
        ];
    } else {
        $aiInsights[] = [
            'level' => 'success',
            'title' => 'Stok terlihat aman',
            'message' => 'Semua produk berada di atas batas stok menipis. Pertahankan pemantauan rutin.'
        ];
    }

    if (!empty($produkTermahal)) {
        $namaProduk = $produkTermahal[0]['nama_produk'];
        $hargaProduk = number_format((int) $produkTermahal[0]['harga'], 0, ',', '.');
        $aiInsights[] = [
            'level' => 'info',
            'title' => 'Produk bernilai tinggi',
            'message' => "$namaProduk adalah produk dengan harga tertinggi, yaitu Rp $hargaProduk. Pastikan stok dan kualitas datanya akurat."
        ];
    }

    $persenMenipis = $totalProduk > 0 ? round(($stokMenipis / $totalProduk) * 100) : 0;
    $aiInsights[] = [
        'level' => $persenMenipis >= 40 ? 'danger' : 'info',
        'title' => 'Ringkasan kondisi stok',
        'message' => "$persenMenipis% produk berada pada kategori stok menipis. Gunakan angka ini untuk menentukan prioritas pembelian."
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
    <main class="container app-shell py-4 py-lg-5">
        <section class="page-hero mb-4">
            <div class="hero-content d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <span class="eyebrow">Dashboard Produk</span>
                    <h1 class="hero-title">Manajemen Produk Toko Online</h1>
                    <p class="hero-copy">Pantau stok, nilai barang, dan rekomendasi restock dalam satu tampilan yang rapi.</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="tambah.php" class="btn btn-light text-primary px-4">Tambah Produk</a>
                    <a href="#daftar-produk" class="btn btn-outline-light px-4">Lihat Data</a>
                </div>
            </div>
        </section>

        <section class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="metric-card">
                    <div class="metric-label">Total Produk</div>
                    <p class="metric-value"><?= $totalProduk ?></p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="metric-card">
                    <div class="metric-label">Total Stok</div>
                    <p class="metric-value"><?= $totalStok ?></p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="metric-card">
                    <div class="metric-label">Stok Menipis</div>
                    <p class="metric-value"><?= $stokMenipis ?></p>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="metric-card">
                    <div class="metric-label">Nilai Stok</div>
                    <p class="metric-value">Rp <?= number_format($totalNilai, 0, ',', '.') ?></p>
                </div>
            </div>
        </section>

        <section class="panel ai-panel mb-4">
            <div class="panel-toolbar">
                <div>
                    <h2 class="h5 fw-bold mb-1">AI Insight Stok</h2>
                    <div class="text-secondary small">Analisis otomatis berdasarkan harga dan jumlah stok saat ini.</div>
                </div>
                <span class="ai-chip">AI Lokal</span>
            </div>
            <div class="row g-3 p-3 p-md-4">
                <?php foreach ($aiInsights as $insight): ?>
                    <div class="col-md-4">
                        <div class="insight-card insight-<?= h($insight['level']) ?>">
                            <div class="insight-label"><?= h($insight['title']) ?></div>
                            <p><?= h($insight['message']) ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section id="daftar-produk" class="panel">
            <div class="panel-toolbar">
                <div>
                    <h2 class="h5 fw-bold mb-1">Daftar Produk</h2>
                    <div class="text-secondary small">Data diurutkan dari produk terbaru.</div>
                </div>
                <a href="tambah.php" class="btn btn-primary btn-sm">Tambah Produk</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th style="width: 90px;">ID</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th class="text-end" style="width: 180px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data)): ?>
                            <tr>
                                <td colspan="5" class="empty-state">Belum ada produk. Tambahkan produk pertama untuk mulai mengelola data.</td>
                            </tr>
                        <?php endif; ?>

                        <?php foreach ($data as $p): ?>
                            <?php $stok = (int) $p['stok']; ?>
                            <tr>
                                <td class="text-secondary">#<?= (int) $p['id_produk'] ?></td>
                                <td><span class="product-name"><?= h($p['nama_produk']) ?></span></td>
                                <td><span class="price-text">Rp <?= number_format((int) $p['harga'], 0, ',', '.') ?></span></td>
                                <td>
                                    <?php if ($stok > 10): ?>
                                        <span class="status-pill status-success"><?= $stok ?> tersedia</span>
                                    <?php else: ?>
                                        <span class="status-pill status-danger"><?= $stok ?> menipis</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end">
                                    <a href="edit.php?id=<?= (int) $p['id_produk'] ?>" class="btn btn-soft btn-sm">Edit</a>
                                    <a href="hapus.php?id=<?= (int) $p['id_produk'] ?>" class="btn btn-outline-danger btn-sm">Hapus</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
