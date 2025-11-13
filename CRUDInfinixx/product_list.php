<?php
require __DIR__ . '/auth_guard.php'; 
require __DIR__ . '/koneksi.php';

$err = '';

// Ambil semua produk dari database
try {
    $res = q('SELECT id, product_name, product_type, specs, image_path FROM public.products ORDER BY id DESC');
    $products = pg_fetch_all($res) ?: [];
} catch (Throwable $e) {
    $products = [];
    $err = 'Gagal mengambil data produk: ' . $e->getMessage();
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Produk - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <style>
        .product-img { 
            max-width: 80px; 
            height: auto; 
            object-fit: contain; 
            border: 1px solid #eee;
            padding: 2px;
        }
    </style>
</head>
<body>
    <div class="container mt-4 mb-5">
        <h1 class="mb-4">Kelola Produk Infinix</h1>
        <p>Anda login sebagai: <b><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></b></p>
        
        <div class="d-flex justify-content-between mb-4">
            <div>
                <a href="create.php" class="btn btn-primary me-2">➕ Tambah Produk Baru</a>
                <a href="register.php" class="btn btn-secondary">Tambah Admin</a>
            </div>
            <a href="logout.php" class="btn btn-danger">Keluar (Logout)</a>
        </div>
        
        <?php if ($err): ?>
            <div class="alert alert-danger" role="alert"><?= htmlspecialchars($err) ?></div>
        <?php endif; ?>
        
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 5%">ID</th>
                        <th style="width: 15%">Gambar</th>
                        <th style="width: 20%">Nama Produk</th>
                        <th style="width: 10%">Tipe</th>
                        <th style="width: 40%">Spesifikasi</th>
                        <th style="width: 10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada produk yang ditambahkan.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?= htmlspecialchars($product['id']) ?></td>
                                <td class="text-center">
                                    <img src="<?= htmlspecialchars($product['image_path']) ?>" alt="<?= htmlspecialchars($product['product_name']) ?>" class="product-img">
                                </td>
                                <td><?= htmlspecialchars($product['product_name']) ?></td>
                                <td><?= htmlspecialchars($product['product_type']) ?></td>
                                <td><pre class="m-0" style="white-space: pre-wrap; font-size: 0.9em;"><?= htmlspecialchars($product['specs']) ?></pre></td>
                                <td>
                                    <a href="edit.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-warning mb-1 w-100">Edit</a>
                                    <form method="POST" action="delete.php" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk <?= htmlspecialchars($product['product_name']) ?>?');">
                                        <input type="hidden" name="id" value="<?= $product['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-danger w-100">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-4 text-center">
            <a href="index.php" class="btn btn-secondary">← Kembali ke Halaman Utama</a>
        </div>
        
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>