<?php
require_once 'includes/db.php';


$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = null;

if ($id > 0) {
   
    $stmt = $conn->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $product = $result->fetch_assoc();
}

require_once 'includes/header.php';
?>

<div class="container mb-5">
    <?php if ($product): ?>
        
      
        <nav aria-label="breadcrumb" class="mb-4 mt-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php" style="color: var(--text-desc); text-decoration: none;">Главная</a></li>
                <?php if (!empty($product['category_name'])): ?>
                    <li class="breadcrumb-item"><a href="index.php?cat=<?= $product['category_id'] ?>" style="color: var(--text-desc); text-decoration: none;"><?= htmlspecialchars($product['category_name']) ?></a></li>
                <?php endif; ?>
                <li class="breadcrumb-item active" aria-current="page" style="color: var(--accent);"><?= htmlspecialchars($product['name']) ?></li>
            </ol>
        </nav>

        <div class="row g-5">
           
            <div class="col-lg-5">
                <div class="product-card p-4 text-center" style="position: relative; border-radius: 20px;">
                    <?php if($product['is_hit']): ?>
                        <div class="badge-hit" style="font-size: 1rem; padding: 8px 20px;"><i class="fa-solid fa-fire me-1"></i> ХИТ ПРОДАЖ</div>
                    <?php endif; ?>
                    <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid" style="max-height: 400px; object-fit: contain; filter: drop-shadow(0 10px 20px rgba(0,0,0,0.5));">
                </div>
            </div>


            <div class="col-lg-7 d-flex flex-column">
                <small class="text-uppercase fw-bold mb-2" style="color: #666; font-size: 0.9rem; letter-spacing: 3px;"><?= htmlspecialchars($product['brand']) ?></small>
                
                <h1 class="display-5 fw-black text-white mb-3" style="font-family: 'Montserrat', sans-serif;"><?= htmlspecialchars($product['name']) ?></h1>
                
                <div class="mb-4">
                    <span class="fs-1 fw-black" style="color: var(--accent); font-family: 'Montserrat', sans-serif;"><?= number_format($product['price'], 0, '', ' ') ?> ₽</span>
                </div>

                <div class="p-4 mb-4" style="background-color: var(--bg-card); border: 1px solid var(--border); border-radius: 15px;">
                    <h5 class="fw-bold text-white mb-3"><i class="fa-solid fa-circle-info me-2" style="color: var(--accent);"></i> Краткое описание</h5>
                    <p style="color: var(--text-desc); line-height: 1.6; margin-bottom: 0;">
                        <?= htmlspecialchars($product['short_desc']) ?>
                    </p>
                </div>


                <div class="mt-auto d-flex gap-3">
                    <button class="btn-neon-solid flex-grow-1 py-3 fs-5 d-flex align-items-center justify-content-center add-to-cart-btn" data-id="<?= $product['id'] ?>">
                        <i class="fa-solid fa-cart-plus me-2"></i> ДОБАВИТЬ В КОРЗИНУ
                    </button>
                </div>
            </div>
        </div>


        <?php if (!empty($product['full_desc'])): ?>
        <div class="row mt-5">
            <div class="col-12">
                <div class="product-card p-5" style="border-radius: 20px;">
                    <h3 class="fw-black text-white mb-4 border-bottom pb-3" style="border-color: var(--border) !important;">ПОДРОБНОЕ ОПИСАНИЕ</h3>
                    <div style="color: var(--text-desc); line-height: 1.8; font-size: 1.1rem; white-space: pre-wrap;">
                        <?= htmlspecialchars($product['full_desc']) ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

    <?php else: ?>

        <div class="text-center py-5" style="min-height: 50vh; display: flex; flex-direction: column; justify-content: center; align-items: center;">
            <i class="fa-solid fa-ghost mb-4" style="font-size: 6rem; color: var(--border);"></i>
            <h2 class="fw-black text-white mb-3">ТОВАР НЕ НАЙДЕН</h2>
            <p style="color: var(--text-desc); font-size: 1.2rem;">Возможно, он был удален или ссылка устарела.</p>
            <a href="index.php" class="btn-neon mt-4">В КАТАЛОГ</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>