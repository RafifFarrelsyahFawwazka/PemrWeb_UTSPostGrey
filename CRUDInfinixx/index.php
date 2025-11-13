<?php
require __DIR__ . '/koneksi.php';

// Ambil data Smartphone
$res_smartphone = q("SELECT id, product_name, specs, image_path 
FROM public.products 
WHERE product_type = 'smartphone' 
ORDER BY id DESC");
$smartphones = pg_fetch_all($res_smartphone) ?: [];

// Ambil data Accessories
$res_accessories = q("SELECT id, product_name, specs, image_path 
FROM public.products 
WHERE product_type = 'accessory' 
ORDER BY id DESC");
$accessories = pg_fetch_all($res_accessories) ?: [];

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Infinix</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    
    <style>
        body {
            font-family: sans-serif;
            line-height: 1.6;
            background-color: #f0f0f0;
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            height: 60vh;
            background-image: url('img/gambar10.png');
            background-size: cover; 
            background-position: center;
        }
        .hero-overlay {
            background: rgba(255, 255, 255, 0.5);
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }
        .logo-hero img {
            height: 70px;
        }

        /* Styling gambar produk */
        .product-card .product-thumbnail {
            width: 100%; 
            height: 200px; 
            object-fit: cover; 
            transition: transform 0.2s;
        }
        
        /* Efek Hover produk */
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15) !important;
        }

        /* Styling tombol store di footer */
        .footer-link-button {
            color: #333; 
            text-decoration: none; 
            padding-bottom: 5px; 
            border-bottom: 2px solid purple;
            transition: all 0.2s;
        }
        .footer-link-button:hover {
            color: rgb(255, 0, 0);
            border-bottom: 2px solid #333;
        }
    </style>
</head>
<body>

    <header class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm py-3" id="main-navbar">
        <div class="container-fluid mx-4">
            <a class="navbar-brand" href="#">
                <img src="img/infinix.png" alt="Logo Infinix" style="height: 30px;">
            </a>
            
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link fw-bold mx-2" href="#">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold mx-2" href="#smartphone-section">SmartPhone</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold mx-2" href="#accessories-section">Accessories</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold mx-2" href="store.html">Store</a></li>
                    <li class="nav-item"><a class="nav-link fw-bold mx-2" href="#main-footer">Tentang Kami</a></li>
                    <li class="nav-item ms-lg-3">
                        <a href="login.php" class="btn btn-dark btn-sm px-3 rounded-pill">Kelola Produk (Login)</a>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <div class="hero-section">
        <div class="hero-overlay d-flex align-items-center justify-content-start ps-5 ps-lg-5">
            <div class="hero-content">
                <div class="logo-hero">
                    <img src="img/infinix.png" alt="Logo Infinix Putih">
                </div>
                <h1 class="text-dark fs-2 fw-normal mt-2">The Future is Now</h1>
            </div>
        </div>
    </div>
    
    <section class="container my-5" id="smartphone-section">
        <h2 class="section-title text-center fw-bolder mb-2" style="font-size: 2.5em; letter-spacing: 2px;">SMARTPHONE</h2>
        <hr class="border border-dark border-2 opacity-100 mx-auto mb-5" style="width: 60%; max-width: 500px;">
        
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 px-3">
            <?php if (!empty($smartphones)): ?>
                <?php foreach ($smartphones as $product): ?>
                <div class="col"> 
                    <div class="card product-card border-0 shadow-sm h-100 text-center"> 
                        <img src="<?= htmlspecialchars($product['image_path']) ?>" alt="<?= htmlspecialchars($product['product_name']) ?>" class="card-img-top product-thumbnail">
                        <div class="card-body p-3">
                            <p class="card-text mb-0 fw-bold">
                                <?= htmlspecialchars($product['product_name']) ?>
                            </p>
                             <span class="d-block text-muted" style="font-size: 0.9em; white-space: pre-wrap;"><?= htmlspecialchars($product['specs']) ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center w-100">Belum ada produk Smartphone yang ditambahkan.</p>
            <?php endif; ?>
        </div>
    </section>

    <section class="container my-5 bg-white py-5" id="accessories-section">
        <h2 class="section-title text-center fw-bolder mb-2" style="font-size: 2.5em; letter-spacing: 2px;">ACCESSORIES</h2>
        <hr class="border border-dark border-2 opacity-100 mx-auto mb-5" style="width: 60%; max-width: 500px;">

        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4 px-3">
            <?php if (!empty($accessories)): ?>
                <?php foreach ($accessories as $product): ?>
                <div class="col">
                    <div class="card product-card border-0 shadow-sm h-100 text-center">
                         <img src="<?= htmlspecialchars($product['image_path']) ?>" alt="<?= htmlspecialchars($product['product_name']) ?>" class="card-img-top product-thumbnail">
                        <div class="card-body p-3">
                            <p class="card-text mb-0 fw-bold">
                                <?= htmlspecialchars($product['product_name']) ?>
                            </p>
                            <span class="d-block text-muted" style="font-size: 0.9em; white-space: pre-wrap;"><?= htmlspecialchars($product['specs']) ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-center w-100">Belum ada produk Accessories yang ditambahkan.</p>
            <?php endif; ?>
        </div>
    </section>

    <footer class="main-footer bg-light py-4" id="main-footer">
        <div class="container">
            <div class="logo-footer text-center mb-3">
                <img src="img/infinix.png" alt="Logo Infinix" style="height: 25px;">
            </div>
            <hr class="footer-separator border-dark">
            
            <div class="row text-start pb-3">
                <div class="col-md-4 mb-3">
                    <h3 class="fs-5 fw-bold mb-3">SOCIAL MEDIA</h3>
                    <h4 class="mt-2 mb-1 fw-normal">Instagram</h4>
                    <p class="mb-1 text-muted">@InfinixID</p>
                    <h4 class="mt-2 mb-1 fw-normal">Youtube</h4>
                    <p class="mb-0 text-muted">InfinixIndonesia</p>
                </div>
                
                <div class="col-md-4 mb-3">
                    <h3 class="fs-5 fw-bold mb-3">
                        <a href="store.html" class="footer-link-button">STORE</a>
                    </h3>
                    <p class="text-muted">Klik untuk melihat daftar lengkap <br> lokasi toko dan jam operasional kami.</p>
                </div>
                
                <div class="col-md-4 mb-3">
                    <h3 class="fs-5 fw-bold mb-3">CONTACT US</h3>
                    <p class="mb-1 text-muted">infinix@gmail.com</p>
                    <p class="mb-0 text-muted">0341-134134</p>
                </div>
            </div>

            <hr class="footer-separator border-dark">
            <p class="copyright text-center text-muted m-0" style="font-size: 0.8em;">Infinix &copy; 2025</p>
        </div>
    </footer>
    
    </body>
</html>