<?php
require __DIR__ . '/auth_guard.php'; 
require __DIR__ . '/koneksi.php';

$err = $ok = '';

$product_name = $product_type = $specs = $image_path = '';
$valid_types = ['smartphone', 'accessory']; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = trim($_POST['product_name'] ?? '');
    $product_type = trim($_POST['product_type'] ?? '');
    $specs        = trim($_POST['specs'] ?? '');
    $image_path   = trim($_POST['image_path'] ?? '');

    if ($product_name === '' || $product_type === '' || $specs === '' || $image_path === '') {
        $err = 'Nama Produk, Tipe, Spesifikasi, dan Path Gambar wajib diisi.';
    } elseif (!in_array($product_type, $valid_types)) {
        $err = 'Tipe produk tidak valid. Pilih "smartphone" atau "accessory".';
    } else {
        try {
            qparams(
                'INSERT INTO public.products (product_name, product_type, specs, image_path) VALUES ($1, $2, $3, $4)',
                [$product_name, $product_type, $specs, $image_path]
            );
            // Kembali ke halaman daftar produk setelah berhasil
            header('Location: product_list.php');
            exit;
        } catch (Throwable $e) {
            $err = $e->getMessage();
        }
    }
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Tambah Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body>
  <div class="container mt-4" style="max-width: 720px;">
    <h1 class="mb-4">Tambah Produk Infinix</h1>

    <?php if ($err): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($err) ?></div>
    <?php endif; ?>

    <form method="post">
      <div class="mb-3">
        <label for="product_name" class="form-label">Nama Produk (Contoh: Infinix Note 50)</label>
        <input name="product_name" id="product_name" class="form-control" value="<?= htmlspecialchars($product_name) ?>" required>
      </div>

      <div class="mb-3">
        <label for="product_type" class="form-label">Tipe Produk</label>
        <select name="product_type" id="product_type" class="form-select" required>
            <option value="">-- Pilih Tipe --</option>
            <option value="smartphone" <?= $product_type == 'smartphone' ? 'selected' : '' ?>>Smartphone</option>
            <option value="accessory" <?= $product_type == 'accessory' ? 'selected' : '' ?>>Accessory</option>
        </select>
      </div>

      <div class="mb-3">
        <label for="specs" class="form-label">Spesifikasi / Deskripsi Detail</label>
        <textarea name="specs" id="specs" class="form-control" rows="5" required><?= htmlspecialchars($specs) ?></textarea>
      </div>
      
      <div class="mb-3">
        <label for="image_path" class="form-label">Path Gambar (Contoh: img/gambar1.jpg)</label>
        <input name="image_path" id="image_path" class="form-control" value="<?= htmlspecialchars($image_path) ?>" required>
      </div>

      <div class="d-flex gap-2">
        <button class="btn btn-primary" type="submit">Simpan Produk</button>
        <a class="btn btn-secondary" href="product_list.php">Batal</a>
      </div>
    </form>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>