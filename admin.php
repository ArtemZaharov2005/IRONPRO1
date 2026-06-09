<?php
require_once 'includes/db.php'; 

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

if (isset($_POST['change_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $order_id);
    $stmt->execute();
    header("Location: admin.php"); exit;
}


if (isset($_POST['delete_product'])) {
    $del_id = (int)$_POST['product_id'];
    $stmt = $conn->prepare("UPDATE products SET is_active = 0 WHERE id = ?");
    $stmt->bind_param("i", $del_id);
    $stmt->execute();
    header("Location: admin.php"); exit;
}

if (isset($_POST['add_promo'])) {
    $code = strtoupper(trim($_POST['promo_code']));
    $discount = (int)$_POST['discount_percent'];
    $stmt = $conn->prepare("INSERT INTO promo_codes (code, discount_percent) VALUES (?, ?)");
    $stmt->bind_param("si", $code, $discount);
    $stmt->execute();
    header("Location: admin.php"); exit;
}
if (isset($_POST['delete_promo'])) {
    $promo_id = (int)$_POST['promo_id'];
    $conn->query("DELETE FROM promo_codes WHERE id = $promo_id");
    header("Location: admin.php"); exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['save_product'])) {
    $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $cat_id = $_POST['category_id'];
    $name = trim($_POST['name']);
    $brand = trim($_POST['brand']);
    $desc = trim($_POST['short_desc']);
    $price = $_POST['price'];
    $stock = (int)$_POST['stock'];
    $is_hit = isset($_POST['is_hit']) ? 1 : 0;

    $img = isset($_POST['old_image']) ? $_POST['old_image'] : ''; 
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $upload_dir = 'img/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $filename = time() . '_' . basename($_FILES['image_file']['name']);
        $target_path = $upload_dir . $filename;
        if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target_path)) {
            $img = $target_path;
        }
    }

    if ($product_id > 0) {
        $stmt = $conn->prepare("UPDATE products SET category_id=?, name=?, brand=?, short_desc=?, price=?, image_url=?, is_hit=?, stock=? WHERE id=?");
        $stmt->bind_param("isssdsiii", $cat_id, $name, $brand, $desc, $price, $img, $is_hit, $stock, $product_id);
        $stmt->execute();
        $success = "Товар успешно обновлен!";
    } else {
        $stmt = $conn->prepare("INSERT INTO products (category_id, name, brand, short_desc, price, image_url, is_hit, stock) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssdsii", $cat_id, $name, $brand, $desc, $price, $img, $is_hit, $stock);
        $stmt->execute();
        $success = "Новый товар добавлен!";
    }
}

$edit_product = null;
if (isset($_GET['edit_id'])) {
    $edit_id = (int)$_GET['edit_id'];
    $res = $conn->query("SELECT * FROM products WHERE id = $edit_id");
    if ($res && $res->num_rows > 0) $edit_product = $res->fetch_assoc();
}

$cats = $conn->query("SELECT * FROM categories");
$orders = $conn->query("SELECT o.id, o.total_amount, o.status, o.created_at, u.name, u.email FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.id DESC");

$all_products = $conn->query("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.is_active = 1 ORDER BY p.id DESC");
$promos = $conn->query("SELECT * FROM promo_codes ORDER BY id DESC");

require_once 'includes/header.php';
?>

<style>
    .admin-table { width: 100%; border-collapse: collapse; }
    .admin-table th, .admin-table td { background-color: var(--bg-card) !important; color: #ffffff !important; border-bottom: 1px solid var(--border) !important; padding: 15px; vertical-align: middle; }
    .admin-table thead th { background-color: #0a0a0a !important; color: var(--text-desc) !important; font-size: 0.85rem; letter-spacing: 1.5px; }
    .status-select { background: #0a0a0a; color: #fff; border: 1px solid var(--border); padding: 5px; border-radius: 5px; font-size: 0.85rem; }
    .status-select:focus { border-color: var(--accent); outline: none; }
</style>

<div class="row mb-4"><div class="col"><h1 class="fw-black" style="font-size: 2.5rem; color: #ff3366;">АДМИН <span style="color: var(--text-main);">ПАНЕЛЬ</span></h1></div></div>

<div class="row g-4 mb-5">
    <div class="col-lg-5">
        <div class="product-card p-4 border-0 h-100" style="border-top: 4px solid <?= $edit_product ? 'var(--accent)' : '#ff3366' ?> !important; background-color: var(--bg-card);">
            <h4 class="fw-black mb-4 text-white"><?= $edit_product ? 'РЕДАКТИРОВАТЬ ТОВАР' : 'ДОБАВИТЬ ТОВАР' ?></h4>
            <?php if(isset($success)): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>

            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="product_id" value="<?= $edit_product ? $edit_product['id'] : 0 ?>">
                <input type="hidden" name="old_image" value="<?= $edit_product ? htmlspecialchars($edit_product['image_url']) : '' ?>">
                
                <div class="mb-3">
                    <label class="form-label text-white-50">Категория</label>
                    <select name="category_id" class="form-select border-0 bg-dark text-white" required>
                        <?php while($c = $cats->fetch_assoc()): ?>
                            <option value="<?= $c['id'] ?>" <?= ($edit_product && $edit_product['category_id'] == $c['id']) ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label text-white-50">Название товара</label>
                    <input type="text" name="name" class="form-control border-0 bg-dark text-white" required value="<?= $edit_product ? htmlspecialchars($edit_product['name']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label text-white-50">Бренд</label>
                    <input type="text" name="brand" class="form-control border-0 bg-dark text-white" required value="<?= $edit_product ? htmlspecialchars($edit_product['brand']) : '' ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label text-white-50">Описание</label>
                    <textarea name="short_desc" class="form-control border-0 bg-dark text-white" rows="2" required><?= $edit_product ? htmlspecialchars($edit_product['short_desc']) : '' ?></textarea>
                </div>
                <div class="row">
                    <div class="col-4 mb-3">
                        <label class="form-label text-white-50">Цена (₽)</label>
                        <input type="number" step="0.01" name="price" class="form-control border-0 bg-dark text-white" required value="<?= $edit_product ? $edit_product['price'] : '' ?>">
                    </div>
                    <div class="col-4 mb-3">
                        <label class="form-label text-white-50">На складе</label>
                        <input type="number" name="stock" class="form-control border-0 bg-dark text-white" required value="<?= $edit_product ? $edit_product['stock'] : '10' ?>">
                    </div>
                    <div class="col-4 mb-3">
                        <label class="form-label text-white-50">Фотография</label>
                        <input type="file" name="image_file" class="form-control border-0 bg-dark text-white" accept="image/*" <?= $edit_product ? '' : 'required' ?>>
                    </div>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input bg-dark border-secondary" type="checkbox" name="is_hit" id="isHit" <?= ($edit_product && $edit_product['is_hit']) ? 'checked' : '' ?>>
                    <label class="form-check-label text-white" for="isHit">Сделать ХИТОМ продаж</label>
                </div>
                <button type="submit" name="save_product" class="btn w-100 py-3 fw-bold" style="background: <?= $edit_product ? 'var(--accent)' : '#ff3366' ?>; color: #000;">
                    <?= $edit_product ? 'СОХРАНИТЬ' : 'ДОБАВИТЬ' ?>
                </button>
                <?php if($edit_product): ?><a href="admin.php" class="btn btn-outline-secondary w-100 mt-2">ОТМЕНИТЬ</a><?php endif; ?>
            </form>
        </div>
    </div>


    <div class="col-lg-7">
        <div class="product-card p-4 border-0 mb-4" style="background-color: var(--bg-card);">
            <h4 class="fw-black mb-3 text-white">ПРОМОКОДЫ</h4>
            <form method="POST" class="d-flex gap-2 mb-4">
                <input type="text" name="promo_code" class="form-control bg-dark text-white border-0" placeholder="СЛОВО (например: MASS20)" required>
                <input type="number" name="discount_percent" class="form-control bg-dark text-white border-0" placeholder="Скидка %" min="1" max="99" required style="width: 150px;">
                <button type="submit" name="add_promo" class="btn btn-success fw-bold">СОЗДАТЬ</button>
            </form>
            <table class="table table-dark table-hover">
                <thead><tr><th>Код</th><th>Скидка</th><th>Использований</th><th>Действие</th></tr></thead>
                <tbody>
                    <?php while($pr = $promos->fetch_assoc()): ?>
                    <tr>
                        <td class="fw-bold text-warning"><?= htmlspecialchars($pr['code']) ?></td>
                        <td><?= $pr['discount_percent'] ?>%</td>
                        <td><?= $pr['usage_count'] ?> раз</td>
                        <td>
                            <form method="POST"><input type="hidden" name="promo_id" value="<?= $pr['id'] ?>"><button type="submit" name="delete_promo" class="btn btn-sm btn-danger">Удалить</button></form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- БЛОК ЗАКАЗОВ -->
<div class="row mb-5">
    <div class="col-12">
        <div class="product-card p-0 overflow-hidden" style="background-color: var(--bg-card); border: 1px solid var(--border);">
            <div class="p-4 border-bottom" style="border-color: var(--border) !important;"><h4 class="fw-black mb-0 text-white">УПРАВЛЕНИЕ ЗАКАЗАМИ</h4></div>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead><tr><th>№</th><th>ПОКУПАТЕЛЬ</th><th>СУММА</th><th>ДАТА</th><th>СОСТАВ</th><th>СТАТУС</th></tr></thead>
                    <tbody>
                        <?php while($o = $orders->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-bold fs-5 text-white">#<?= $o['id'] ?></td>
                            <td><div class="text-white"><?= htmlspecialchars($o['name']) ?></div><div class="text-white-50 small"><?= htmlspecialchars($o['email']) ?></div></td>
                            <td class="fw-bold text-info"><?= number_format($o['total_amount'], 0, '', ' ') ?> ₽</td>
                            <td class="text-white-50"><?= date('d.m.Y H:i', strtotime($o['created_at'])) ?></td>
                            <td>
                                <button type="button" class="btn btn-sm btn-outline-light" data-bs-toggle="modal" data-bs-target="#orderModal<?= $o['id'] ?>">Посмотреть</button>
                                <div class="modal fade" id="orderModal<?= $o['id'] ?>" tabindex="-1" aria-hidden="true">
                                  <div class="modal-dialog">
                                    <div class="modal-content bg-dark text-white border-secondary">
                                      <div class="modal-header border-secondary">
                                        <h5 class="modal-title">Состав заказа #<?= $o['id'] ?></h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                      </div>
                                      <div class="modal-body">
                                        <?php 
                                        $items = $conn->query("SELECT p.name, oi.quantity, oi.price FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = " . $o['id']);
                                        if($items && $items->num_rows > 0): 
                                            echo "<ul>";
                                            while($item = $items->fetch_assoc()): echo "<li>{$item['name']} — {$item['quantity']} шт. x {$item['price']} ₽</li>"; endwhile;
                                            echo "</ul>";
                                        else: echo "<p>Состав недоступен или пуст.</p>"; endif;
                                        ?>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                            </td>
                            <td>
                                <form method="POST" class="d-flex">
                                    <input type="hidden" name="order_id" value="<?= $o['id'] ?>">
                                    <select name="status" class="status-select me-2">
                                        <option value="pending" <?= $o['status'] == 'pending' ? 'selected' : '' ?>>В обработке</option>
                                        <option value="completed" <?= $o['status'] == 'completed' ? 'selected' : '' ?>>Выполнен</option>
                                    </select>
                                    <button type="submit" name="change_status" class="btn btn-sm btn-outline-secondary">✔</button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>


<div class="row mt-5 mb-5">
    <div class="col-12">
        <div class="product-card p-0 overflow-hidden" style="background-color: var(--bg-card); border: 1px solid var(--border);">
            <div class="p-4 border-bottom" style="border-color: var(--border) !important;"><h4 class="fw-black mb-0 text-white">КАТАЛОГ ТОВАРОВ</h4></div>
            <div class="table-responsive">
                <table class="admin-table">
                    <thead><tr><th>ID</th><th>ФОТО</th><th>НАЗВАНИЕ</th><th>КАТЕГОРИЯ</th><th>ОСТАТОК</th><th>ЦЕНА</th><th>ДЕЙСТВИЯ</th></tr></thead>
                    <tbody>
                        <?php while($p = $all_products->fetch_assoc()): ?>
                        <tr>
                            <td class="fw-bold text-white-50"><?= $p['id'] ?></td>
                            <td><img src="<?= htmlspecialchars($p['image_url']) ?>" alt="img" style="height: 40px; object-fit: contain;"></td>
                            <td class="fw-bold text-white"><?= htmlspecialchars($p['name']) ?></td>
                            <td class="text-white-50"><?= htmlspecialchars($p['cat_name']) ?></td>
                            <td class="fw-bold <?= $p['stock'] > 0 ? 'text-success' : 'text-danger' ?>"><?= $p['stock'] ?> шт.</td>
                            <td class="fw-bold text-info"><?= number_format($p['price'], 0, '', ' ') ?> ₽</td>
                            <td>
                                <a href="admin.php?edit_id=<?= $p['id'] ?>" class="btn btn-sm btn-info text-white"><i class="fa-solid fa-pen"></i></a>
                                <form method="POST" style="display:inline-block;">
                                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                                    <button type="submit" name="delete_product" class="btn btn-sm btn-danger" onclick="return confirm('Скрыть товар?');"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>