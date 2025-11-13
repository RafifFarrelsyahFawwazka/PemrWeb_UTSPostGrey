<?php
session_start();

// Jika user sudah login, arahkan ke halaman admin
if (isset($_SESSION['user_id'])) {
    header('Location: product_list.php'); 
    exit; 
}

require __DIR__ . '/koneksi.php';

$err = '';
$username = '';

// Ambil pesan sukses dari register_process.php jika ada
$ok = isset($_GET['success']) ? $_GET['success'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $err = 'Username dan Password wajib diisi.';
    } else {
        try {
            // Ambil user dari database
            $res = qparams('SELECT id, username, password_hash FROM public.users WHERE username=$1', [$username]);
            $user = pg_fetch_assoc($res);

            // Cek user dan password (menggunakan MD5)
            if ($user && $user['password_hash'] === md5($password)) {
                // Login berhasil
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                
                // Arahkan ke halaman manajemen produk
                header('Location: product_list.php');
                exit;
            } else {
                $err = 'Username atau Password salah.';
            }
        } catch (Throwable $e) {
            $err = 'Error saat otentikasi: ' . $e->getMessage();
        }
    }
}
?>

<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - CRUD Produk</title>
    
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
    <div class="card p-4 shadow" style="max-width: 350px; width: 100%;">
        <h2 class="card-title text-center mb-4">Login Admin Produk</h2>

        <?php if ($err): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($err) ?>
            </div>
        <?php endif; ?>
        
        <?php if ($ok): ?>
            <div class="alert alert-success" role="alert">
                <?= htmlspecialchars($ok) ?>
            </div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input name="username" id="username" type="text" class="form-control" value="<?= htmlspecialchars($username) ?>" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input name="password" id="password" type="password" class="form-control" required>
            </div>

            <button class="btn btn-dark w-100 mb-3" type="submit">Login</button>
            
            <a href="index.php" class="d-block text-center text-secondary" style="font-size: 0.9em;">
                ← Kembali ke Beranda
            </a>
            
            <a href="register.php" class="d-block text-center mt-2" style="font-size: 0.9em;">
                Daftar Admin Baru
            </a>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    
</body>
</html>