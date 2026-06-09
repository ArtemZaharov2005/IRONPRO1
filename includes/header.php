<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IRONPRO | Premium Nutrition</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&family=Outfit:wght@300;400;500;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --bg-dark: #0a0a0a;
            --bg-card: #141414;
            --accent: #ccff00;
            --text-main: #f5f5f5;
            --text-desc: #999999;
            --border: #222222;
        }
        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            font-family: 'Outfit', sans-serif;
            overflow-x: hidden;
        }
        h1, h2, h3, h4, h5, .navbar-brand {
            font-family: 'Montserrat', sans-serif;
            text-transform: uppercase;
        }
        .navbar {
            background: rgba(10, 10, 10, 0.95);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid var(--border);
        }
        .nav-link { color: var(--text-main) !important; font-weight: 500; transition: 0.3s; }
        .nav-link:hover { color: var(--accent) !important; }
        
        .product-card {
            background: var(--bg-card); border: 1px solid var(--border);
            border-radius: 20px; overflow: hidden; transition: all 0.4s ease; position: relative; text-decoration: none;
        }
        .product-card:hover { transform: translateY(-10px); border-color: var(--accent); box-shadow: 0 15px 30px rgba(204, 255, 0, 0.05); }
        .product-img-wrapper { position: relative; height: 250px; overflow: hidden; background: #050505; padding: 20px; border-bottom: 1px solid var(--border); }
        .product-img { width: 100%; height: 100%; object-fit: contain; transition: 0.5s; }
        .product-card:hover .product-img { transform: scale(1.1); }
        .product-desc { color: var(--text-desc); font-size: 0.95rem; line-height: 1.5; }
        
        .badge-hit {
            position: absolute; top: 15px; left: 15px; background: var(--accent); color: #000;
            font-weight: 800; padding: 5px 15px; border-radius: 30px; font-size: 0.8rem; z-index: 2;
        }
        
        .btn-neon {
            background: transparent; color: var(--accent); border: 2px solid var(--accent);
            border-radius: 30px; font-weight: 700; text-transform: uppercase; padding: 8px 24px;
            transition: 0.3s; text-decoration: none !important; display: inline-block;
            font-family: 'Montserrat', sans-serif; cursor: pointer;
        }
        .btn-neon:hover { background: var(--accent); color: #000; box-shadow: 0 0 20px rgba(204, 255, 0, 0.3); }
        
        .btn-neon-solid {
            background: var(--accent); color: #000; border: 2px solid var(--accent); border-radius: 30px;
            font-weight: 800; padding: 12px 30px; text-transform: uppercase; transition: 0.3s;
            text-decoration: none !important; display: inline-block; font-family: 'Montserrat', sans-serif; cursor: pointer;
        }
        .btn-neon-solid:hover { background: #e6ff66; border-color: #e6ff66; box-shadow: 0 0 20px rgba(204, 255, 0, 0.5); color: #000; }
        
        /* Стили для профиля и форм */
        .custom-input {
            background: var(--bg-dark); border: 1px solid var(--border); color: var(--text-main);
            border-radius: 30px; padding: 12px 20px; transition: 0.3s; width: 100%;
        }
        .custom-input:focus { outline: none; border-color: var(--accent); background: #000; box-shadow: 0 0 10px rgba(204, 255, 0, 0.1); }
        .custom-select {
            background: var(--bg-dark); border: 1px solid var(--border); color: var(--text-main);
            border-radius: 30px; padding: 12px 20px; transition: 0.3s; width: 100%; appearance: none;
        }
        .custom-select:focus { outline: none; border-color: var(--accent); }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-black fs-3 d-flex align-items-center" href="index.php" style="color: #ffffff !important; text-decoration: none;">
            <i class="fa-solid fa-bolt me-2" style="color: var(--accent); font-size: 1.8rem; filter: drop-shadow(0 0 8px rgba(204,255,0,0.6));"></i>
            IRON<span style="color: var(--accent);">PRO</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" style="border-color: var(--accent);">
            <i class="fa-solid fa-bars" style="color: var(--accent);"></i>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item"><a class="nav-link fs-6 px-3 text-uppercase" href="index.php">Каталог</a></li>
                <li class="nav-item me-3">
                    <a class="nav-link fs-6 px-3 position-relative text-uppercase" href="cart.php">
                        <i class="fa-solid fa-bag-shopping me-1"></i> Корзина
                        <span id="cartBadge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill <?= $cart_count == 0 ? 'd-none' : '' ?>" style="background-color: var(--accent); color: #000; font-weight: 800; font-size: 0.7rem;">
                            <?= $cart_count ?>
                        </span>
                    </a>
                </li>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                        <li class="nav-item"><a class="nav-link fs-6 px-3" style="color: var(--accent) !important;" href="admin.php"><i class="fa-solid fa-lock me-1"></i> Админ</a></li>
                    <?php endif; ?>
                    <li class="nav-item d-flex align-items-center ms-lg-3 mt-3 mt-lg-0 border-start border-secondary ps-lg-3">
                        <a href="profile.php" class="me-3 fw-medium text-decoration-none" style="color: var(--text-main); font-size: 0.9rem; transition: 0.3s;" onmouseover="this.style.color='var(--accent)'" onmouseout="this.style.color='var(--text-main)'">
                            <i class="fa-regular fa-circle-user fs-5 me-1" style="color: var(--accent);"></i>
                            <?= htmlspecialchars($_SESSION['name'] ?? 'Профиль') ?>
                        </a>
                        <a class="btn-neon" href="logout.php" style="font-size: 0.8rem; padding: 6px 18px;">Выйти</a>
                    </li>
                <?php else: ?>
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0"><a class="btn-neon-solid" href="login.php" style="padding: 8px 24px; font-size: 0.85rem;">Войти</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1050;">
    <div id="cartToast" class="toast align-items-center text-bg-dark border-0" role="alert" aria-live="assertive" aria-atomic="true" style="background-color: #1a1a1a !important; border: 1px solid var(--accent) !important;">
        <div class="d-flex">
            <div class="toast-body fw-bold" style="color: var(--accent);">
                <i class="fa-solid fa-circle-check me-2"></i> Товар добавлен в корзину!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<div class="container min-vh-100 mt-5">