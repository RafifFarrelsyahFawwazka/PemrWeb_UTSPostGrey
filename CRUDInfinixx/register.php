<?php
session_start();

// Jika user sudah login, alihkan langsung ke halaman CRUD
if (isset($_SESSION['user_id'])) {
    header('Location: product_list.php'); 
    exit;
}

// ambil pesan error/sukses dari query string
$err = isset($_GET['error']) ? $_GET['error'] : '';
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Admin Baru</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">

    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f8f9fa;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="card p-4 shadow" style="max-width: 400px; width: 100%;">
        <h2 class="card-title text-center mb-4">Registrasi Admin Produk</h2>

        <?php if ($err): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($err) ?>
            </div>
        <?php endif; ?>

        <form action="register_process.php" method="post" autocomplete="off" novalidate>
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input name="username" id="username" type="text" class="form-control" required minlength="3" maxlength="100">
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input name="password" id="password" type="password" class="form-control" required minlength="6">
            </div>

            <div class="mb-3">
                <label for="password_confirm" class="form-label">Konfirmasi Password</label>
                <input name="password_confirm" id="password_confirm" type="password" class="form-control" required minlength="6">
            </div>

            <small class="d-block text-muted mb-3">Minimal 6 karakter untuk password.</small>

            <button class="btn btn-dark w-100 mb-3" type="submit">Daftar Admin</button>
            
            <a href="login.php" class="d-block text-center text-secondary" style="font-size: 0.9em;">
                ← Sudah punya akun? Login
            </a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>