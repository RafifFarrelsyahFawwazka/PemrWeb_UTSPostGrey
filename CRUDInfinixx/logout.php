<?php
session_start();

$_SESSION = array();

session_destroy();

// Arahkan kembali ke halaman login atau beranda
header('Location: login.php');
exit;