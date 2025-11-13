<?php
// auth_guard.php
session_start();

if (!isset($_SESSION['user_id'])) {
    // Jika user belum login, alihkan ke halaman login
    header('Location: login.php');
    exit;
}
