<?php
session_start();
require __DIR__ . '/koneksi.php';

// memastikan koneksi berhasil dibuat
try {
    // qparams akan memanggil get_pg_connection() secara internal
} catch (Throwable $e) {
    error_log('DB connection error in register_process: ' . $e->getMessage());
    header('Location: register.php?error=' . urlencode('Gagal koneksi ke database.'));
    exit;
}

// cek method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php?error=' . urlencode('Akses tidak valid.'));
    exit;
}

// ambil dan sanitasi input
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$password_confirm = $_POST['password_confirm'] ?? '';

// VALIDASI
if ($username === '' || $password === '' || $password_confirm === '') {
    header('Location: register.php?error=' . urlencode('Username dan password harus diisi.'));
    exit;
}

if (strlen($username) < 3 || strlen($username) > 100) {
    header('Location: register.php?error=' . urlencode('Panjang username 3-100 karakter.'));
    exit;
}

if (strlen($password) < 6) {
    header('Location: register.php?error=' . urlencode('Password minimal 6 karakter.'));
    exit;
}

if ($password !== $password_confirm) {
    header('Location: register.php?error=' . urlencode('Password dan konfirmasi tidak sama.'));
    exit;
}

// Cek apakah username sudah ada
try {
    $check_res = qparams('SELECT id FROM public.users WHERE username = $1 LIMIT 1', [$username]);
    if (pg_num_rows($check_res) > 0) {
        header('Location: register.php?error=' . urlencode('Username sudah digunakan.'));
        exit;
    }
} catch (Throwable $e) {
    error_log('DB check user error: ' . $e->getMessage());
    header('Location: register.php?error=' . urlencode('Terjadi kesalahan server saat cek username.'));
    exit;
}

// Hash password
$password_hash = md5($password);

// Simpan user baru
try {
    $insert_sql = 'INSERT INTO public.users (username, password_hash) VALUES ($1, $2)';
    $insert_res = qparams($insert_sql, [$username, $password_hash]);

    // Jika berhasil, alihkan ke login
    if ($insert_res) {
        header('Location: login.php?success=' . urlencode('Pendaftaran berhasil. Silakan login.'));
        exit;
    }
} catch (Throwable $e) {
    error_log('DB insert user error: ' . $e->getMessage());
    header('Location: register.php?error=' . urlencode('Gagal menyimpan data. Coba lagi.'));
    exit;
}

// Fallback error
header('Location: register.php?error=' . urlencode('Terjadi kesalahan tak terduga.'));
exit;