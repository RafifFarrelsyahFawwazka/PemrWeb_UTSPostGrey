<?php
require __DIR__ . '/auth_guard.php'; 
require __DIR__ . '/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}

$id = (int)($_POST['id'] ?? 0);
if ($id <= 0) {
    http_response_code(400);
    exit('ID tidak valid.');
}

try {
    qparams('DELETE FROM public.products WHERE id=$1', [$id]);
    // Kembali ke halaman daftar produk setelah berhasil
    header('Location: product_list.php'); 
    exit;
} catch (Throwable $e) {
    http_response_code(500);
    echo 'Gagal menghapus: ' . htmlspecialchars($e->getMessage());
}