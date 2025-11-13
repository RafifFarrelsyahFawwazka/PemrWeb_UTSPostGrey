<?php
require __DIR__ . '/auth_guard.php'; 
require __DIR__ . '/koneksi.php';

$err = '';
$id = (int)($_GET['id'] ?? 0);
$valid_types = ['smartphone', 'accessory'];

if ($id <= 0) {
    http_response_code(400);
    exit('ID tidak valid.');
}

// Ambil data lama
try {
    $res = qparams('SELECT id, product_name, product_type, specs, image_path FROM public.products WHERE id=$1', [$id]);
    $row = pg_fetch_assoc($res);
    if (!$row) {
        http_response_code(404);
        exit('Data tidak ditemukan.');
    }
} catch (Throwable $e) {
    exit('Error: ' . htmlspecialchars($e->getMessage()));
}

$product_name = $row['product_name'];
$product_type = $row['product_type'];
$specs = $row['specs'];
$image_path = $row['image_path'];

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
                'UPDATE public.products
                 SET product_name=$1, product_type=$2, specs=$3, image_path=$4
                 WHERE id=$5',
                [$product_name, $product_type, $specs, $image_path, $id]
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
  <title>Ubah Produk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body>
  <div class="container mt-4" style="max-width: 720px;">
    <h1 class="mb-4">Ubah Produk Infinix (ID: <?= $id ?>)</h1>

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
        <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
        <a class="btn btn-secondary" href="product_list.php">Batal</a>
      </div>
    </form>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>