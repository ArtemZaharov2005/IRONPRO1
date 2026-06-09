<?php
require_once 'includes/db.php';

$where_clauses = ["is_active = 1"];
$params = [];
$types = "";

if (isset($_GET['cat']) && (int)$_GET['cat'] > 0) {
    $where_clauses[] = "category_id = ?";
    $params[] = (int)$_GET['cat'];
    $types .= "i";
}
if (!empty($_GET['search'])) {
    $where_clauses[] = "name LIKE ?";
    $params[] = "%" . trim($_GET['search']) . "%";
    $types .= "s";
}

$where_sql = implode(" AND ", $where_clauses);
$order_sql = "ORDER BY is_hit DESC, id DESC";

if (!empty($_GET['sort'])) {
    switch ($_GET['sort']) {
        case 'price_asc': $order_sql = "ORDER BY price ASC"; break;
        case 'price_desc': $order_sql = "ORDER BY price DESC"; break;
        case 'new': $order_sql = "ORDER BY id DESC"; break;
    }
}

$sql = "SELECT * FROM products WHERE $where_sql $order_sql";
$stmt = $conn->prepare($sql);
if ($types) $stmt->bind_param($types, ...$params);
$stmt->execute();
$products = $stmt->get_result();
$cats = $conn->query("SELECT * FROM categories");

require_once 'includes/header.php';
?>

<div class="row mb-5 align-items-center rounded-4 p-5" style="background-color: var(--bg-card); border: 1px solid var(--border); position: relative; overflow: hidden;">
    <div style="position: absolute; top: -50%; left: -10%; width: 50%; height: 200%; background: var(--accent); opacity: 0.03; filter: blur(80px); z-index: 0;"></div>
    <div class="col-lg-7" style="position: relative; z-index: 1;">
        <h1 class="display-4 fw-black mb-3">СПОРТИВНОЕ<br><span style="color: var(--accent);">ПИТАНИЕ</span></h1>
        <p class="fs-5 mb-4" style="color: var(--text-desc);">Оригинальное спортивное питание премиум-класса от мировых брендов.</p>
    </div>
</div>


<div class="row mb-5">
    <div class="col-12">
        <div class="p-4 rounded-4" style="background-color: var(--bg-card); border: 1px solid var(--accent); box-shadow: 0 0 20px rgba(204, 255, 0, 0.05);">
            <form method="GET" action="index.php" class="row g-3 align-items-center">
                <?php if(isset($_GET['cat'])): ?><input type="hidden" name="cat" value="<?= (int)$_GET['cat'] ?>"><?php endif; ?>
                
                <div class="col-md-5 position-relative">
                    <i class="fa-solid fa-magnifying-glass position-absolute" style="left: 20px; top: 50%; transform: translateY(-50%); color: var(--accent);"></i>
                    <input type="text" name="search" class="custom-input" style="padding-left: 45px;" placeholder="Введите название товара..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                </div>
                
                <div class="col-md-4">
                    <select name="sort" class="custom-select">
                        <option value="">🔥 Сортировка: По популярности</option>
                        <option value="new" <?= (isset($_GET['sort']) && $_GET['sort'] == 'new') ? 'selected' : '' ?>>✨ Сначала новинки</option>
                        <option value="price_asc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_asc') ? 'selected' : '' ?>>⬇ Сначала дешевые</option>
                        <option value="price_desc" <?= (isset($_GET['sort']) && $_GET['sort'] == 'price_desc') ? 'selected' : '' ?>>⬆ Сначала дорогие</option>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <button type="submit" class="btn-neon-solid w-100" style="padding: 12px;">НАЙТИ</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="mb-5 text-center">
    <a href="index.php" class="btn-neon <?= (!isset($_GET['cat']) || $_GET['cat'] == 0) ? 'btn-neon-solid' : '' ?> mx-1 my-1">ВСЕ</a>
    <?php while($c = $cats->fetch_assoc()): ?>
        <a href="index.php?cat=<?= $c['id'] ?>" class="btn-neon <?= (isset($_GET['cat']) && $_GET['cat'] == $c['id']) ? 'btn-neon-solid' : '' ?> mx-1 my-1">
            <?= htmlspecialchars($c['name']) ?>
        </a>
    <?php endwhile; ?>
</div>

<!-- ВЫВОД КАРТОЧЕК -->
<div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mb-5">
    <?php if ($products->num_rows > 0): ?>
        <?php while($p = $products->fetch_assoc()): ?>
            <div class="col">
                <div class="product-card h-100 d-flex flex-column">
                    <?php if ($p['stock'] <= 0): ?>
                        <div class="badge-hit" style="background: #ff3366; color: #fff;"><i class="fa-solid fa-ban me-1"></i> РАСПРОДАНО</div>
                    <?php elseif($p['is_hit']): ?>
                        <div class="badge-hit"><i class="fa-solid fa-fire me-1"></i> ХИТ</div>
                    <?php endif; ?>
                    
                    <div class="product-img-wrapper">
                        <a href="product.php?id=<?= $p['id'] ?>">
                            <img src="<?= htmlspecialchars($p['image_url']) ?>" class="product-img" alt="<?= htmlspecialchars($p['name']) ?>">
                        </a>
                    </div>
                    <div class="card-body p-4 d-flex flex-column flex-grow-1">
                        <small class="text-uppercase fw-bold mb-2" style="color: var(--text-desc); font-size: 0.75rem; letter-spacing: 2px;"><?= htmlspecialchars($p['brand']) ?></small>
                        <a href="product.php?id=<?= $p['id'] ?>" class="text-decoration-none">
                            <h5 class="fw-bold mb-3 text-white product-title-hover" style="font-size: 1.1rem; transition: 0.3s;"><?= htmlspecialchars($p['name']) ?></h5>
                        </a>
                        <p class="product-desc mb-4 flex-grow-1"><?= htmlspecialchars($p['short_desc']) ?></p>
                        
                        <div class="d-flex justify-content-between align-items-end mt-auto border-top pt-3" style="border-color: var(--border) !important;">
                            <div class="fs-4 fw-black text-white" style="font-family: 'Montserrat', sans-serif;"><?= number_format($p['price'], 0, '', ' ') ?> ₽</div>
                            <div>
                                <?php if ($p['stock'] > 0): ?>
                                    <button class="btn-neon rounded-circle d-flex align-items-center justify-content-center add-to-cart-btn" data-id="<?= $p['id'] ?>" style="width: 45px; height: 45px; padding: 0;">
                                        <i class="fa-solid fa-plus fs-5"></i>
                                    </button>
                                <?php else: ?>
                                    <button class="btn-neon rounded-circle d-flex align-items-center justify-content-center" disabled style="width: 45px; height: 45px; padding: 0; border-color: #555; color: #555;">
                                        <i class="fa-solid fa-xmark fs-5"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="col-12 text-center py-5">
            <h3 class="fw-bold mb-4" style="color: var(--text-desc);">По вашему запросу товаров не найдено</h3>
            <a href="index.php" class="btn-neon-solid">СБРОСИТЬ ПОИСК</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>