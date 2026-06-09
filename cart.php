<?php
require_once 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$message = '';
$discount = 0;
$promo_code_applied = '';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_POST['apply_promo'])) {
    $promo_input = strtoupper(trim($_POST['promo_code']));
    $stmt = $conn->prepare("SELECT id, discount_percent FROM promo_codes WHERE code = ?");
    $stmt->bind_param("s", $promo_input);
    $stmt->execute();
    $res = $stmt->get_result();
    
    if ($res->num_rows > 0) {
        $promo = $res->fetch_assoc();
        $_SESSION['promo_id'] = $promo['id'];
        $_SESSION['promo_discount'] = $promo['discount_percent'];
        $_SESSION['promo_code'] = $promo_input;
        $message = "<div class='p-3 mb-4 rounded-3 fw-bold' style='background: rgba(204,255,0,0.1); border: 1px solid var(--accent); color: var(--accent);'><i class='fa-solid fa-tag me-2'></i> Промокод применен! Скидка " . $promo['discount_percent'] . "%</div>";
    } else {
        $message = "<div class='p-3 mb-4 rounded-3 fw-bold' style='background: rgba(255,51,102,0.1); border: 1px solid #ff3366; color: #ff3366;'><i class='fa-solid fa-circle-exclamation me-2'></i> Неверный или недействительный промокод.</div>";
        unset($_SESSION['promo_id'], $_SESSION['promo_discount'], $_SESSION['promo_code']);
    }
}

if (isset($_SESSION['promo_discount'])) {
    $discount = $_SESSION['promo_discount'];
    $promo_code_applied = $_SESSION['promo_code'];
}

if (isset($_POST['update_cart'])) {
    $pid = (int)$_POST['product_id'];
    $action = $_POST['action'];

    if ($action === 'remove') {
        unset($_SESSION['cart'][$pid]);
    } else {
        $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->bind_param("i", $pid);
        $stmt->execute();
        $res = $stmt->get_result();
        
        if ($res->num_rows > 0) {
            $row = $res->fetch_assoc();
            $stock = $row['stock'];
            $current_qty = $_SESSION['cart'][$pid];
            
            if ($action === 'increase' && $current_qty < $stock) {
                $_SESSION['cart'][$pid]++;
            } elseif ($action === 'decrease') {
                $_SESSION['cart'][$pid]--;
            }

            if ($_SESSION['cart'][$pid] <= 0) {
                unset($_SESSION['cart'][$pid]);
            }
        }
    }
    header("Location: cart.php"); 
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['checkout']) && !empty($_SESSION['cart'])) {
    $total_amount = 0;
    $items_to_insert = [];
    $stock_error = false;

    $ids = implode(',', array_keys($_SESSION['cart']));
    $cart_items = $conn->query("SELECT id, price, stock FROM products WHERE id IN ($ids)");

    while ($item = $cart_items->fetch_assoc()) {
        $qty = $_SESSION['cart'][$item['id']];
        if ($qty > $item['stock']) {
            $stock_error = true;
            $message = "<div class='p-3 mb-4 rounded-3 fw-bold' style='background: rgba(255,51,102,0.1); border: 1px solid #ff3366; color: #ff3366;'><i class='fa-solid fa-circle-exclamation me-2'></i> Ошибка: одного из товаров нет в нужном количестве на складе. Уменьшите количество.</div>";
            break;
        }
        $total_amount += $item['price'] * $qty;
        $items_to_insert[] = ['product_id' => $item['id'], 'quantity' => $qty, 'price' => $item['price']];
    }

    if (!$stock_error) {
        if ($discount > 0) {
            $total_amount = $total_amount - ($total_amount * ($discount / 100));
        }

        $stmt_order = $conn->prepare("INSERT INTO orders (user_id, total_amount, status) VALUES (?, ?, 'pending')");
        $stmt_order->bind_param("id", $user_id, $total_amount);
        
        if ($stmt_order->execute()) {
            $order_id = $conn->insert_id;
            $stmt_items = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
            $stmt_stock = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");

            foreach ($items_to_insert as $item) {
                $stmt_items->bind_param("iiid", $order_id, $item['product_id'], $item['quantity'], $item['price']);
                $stmt_items->execute();
                $stmt_stock->bind_param("ii", $item['quantity'], $item['product_id']);
                $stmt_stock->execute();
            }

            $_SESSION['cart'] = [];

            if (isset($_SESSION['promo_id'])) {
                $promo_id = $_SESSION['promo_id'];
                $conn->query("UPDATE promo_codes SET usage_count = usage_count + 1 WHERE id = $promo_id");
                unset($_SESSION['promo_id'], $_SESSION['promo_discount'], $_SESSION['promo_code']);
            }

            header("Location: profile.php?order_success=1");
            exit;
        }
    }
}

$cart_products = [];
if (!empty($_SESSION['cart'])) {
    $ids = implode(',', array_keys($_SESSION['cart']));
    $res = $conn->query("SELECT id, name, price, image_url, stock FROM products WHERE id IN ($ids)");
    while ($row = $res->fetch_assoc()) $cart_products[] = $row;
}

$subtotal = 0;
require_once 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col">
        <h1 class="display-4 fw-black">ВАША <span style="color: var(--accent);">КОРЗИНА</span></h1>
    </div>
</div>

<?= $message ?>

<?php if (count($cart_products) > 0): ?>
    <div class="row g-4">

        <div class="col-lg-8">
            <div class="product-card p-4 h-100" style="background-color: var(--bg-card);">
                <div class="table-responsive">
                    <table class="table table-dark table-borderless align-middle" style="--bs-table-bg: transparent; color: var(--text-main);">
                        <thead style="border-bottom: 1px solid var(--border);">
                            <tr style="color: var(--text-desc);">
                                <th>Товар</th>
                                <th>Цена</th>
                                <th class="text-center">Количество</th>
                                <th class="text-end">Сумма</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_products as $item): 
                                $qty = $_SESSION['cart'][$item['id']];
                                $item_total = $item['price'] * $qty;
                                $subtotal += $item_total;
                            ?>
                            <tr style="border-bottom: 1px solid var(--border);">
                                <td class="py-3">
                                    <div class="d-flex align-items-center">
                                        <div style="width: 60px; height: 60px; background: #050505; border: 1px solid var(--border); border-radius: 10px; padding: 5px; margin-right: 15px; display: flex; align-items: center; justify-content: center;">
                                            <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="img" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                        </div>
                                        <div>
                                            <div class="fw-bold" style="color: var(--text-main); font-size: 1.1rem;"><?= htmlspecialchars($item['name']) ?></div>
                                            <?php if($item['stock'] < 5): ?>
                                                <small style="color: #ff3366;"><i class="fa-solid fa-fire text-danger"></i> Осталось: <?= $item['stock'] ?> шт.</small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td style="color: var(--text-desc);"><?= number_format($item['price'], 0, '', ' ') ?> ₽</td>
                                <td>
                                    <form method="POST" class="d-flex align-items-center justify-content-center">
                                        <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                        <button type="submit" name="action" value="decrease" style="background: var(--bg-dark); border: 1px solid var(--border); color: var(--text-main); width: 35px; height: 35px; border-radius: 8px; font-weight: bold; transition: 0.3s;" onmouseover="this.style.borderColor='var(--accent)'" onmouseout="this.style.borderColor='var(--border)'">-</button>
                                        <span class="mx-3 fw-bold fs-5"><?= $qty ?></span>
                                        <button type="submit" name="action" value="increase" <?= ($qty >= $item['stock']) ? 'disabled' : '' ?> style="background: var(--bg-dark); border: 1px solid var(--border); color: var(--text-main); width: 35px; height: 35px; border-radius: 8px; font-weight: bold; transition: 0.3s; <?= ($qty >= $item['stock']) ? 'opacity: 0.5; cursor: not-allowed;' : '' ?>" onmouseover="if(!this.disabled) this.style.borderColor='var(--accent)'" onmouseout="if(!this.disabled) this.style.borderColor='var(--border)'">+</button>
                                        <button type="submit" name="action" value="remove" class="ms-3" title="Удалить" style="background: transparent; border: none; color: #ff3366; font-size: 1.2rem; transition: 0.3s;" onmouseover="this.style.transform='scale(1.2)'" onmouseout="this.style.transform='scale(1)'"><i class="fa-solid fa-trash-can"></i></button>
                                        <input type="hidden" name="update_cart" value="1">
                                    </form>
                                </td>
                                <td class="fw-black text-end" style="color: var(--accent); font-size: 1.1rem;"><?= number_format($item_total, 0, '', ' ') ?> ₽</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


        <div class="col-lg-4">
            <div class="product-card p-4" style="background-color: var(--bg-card); border-top: 4px solid var(--accent);">
                <h4 class="fw-bold mb-4" style="color: var(--text-main); font-family: 'Montserrat', sans-serif;">ИТОГО</h4>
                
                <div class="d-flex justify-content-between mb-3" style="color: var(--text-desc);">
                    <span>Стоимость товаров:</span>
                    <span style="color: var(--text-main);"><?= number_format($subtotal, 0, '', ' ') ?> ₽</span>
                </div>


                <form method="POST" class="d-flex gap-2 mb-4">
                    <input type="text" name="promo_code" class="custom-input" placeholder="Введите промокод..." value="<?= htmlspecialchars($promo_code_applied) ?>">
                    <button type="submit" name="apply_promo" class="btn-neon" style="padding: 12px; border-radius: 30px;"><i class="fa-solid fa-check"></i></button>
                </form>

                <?php if ($discount > 0): ?>
                    <div class="d-flex justify-content-between mb-3 fw-bold" style="color: var(--accent);">
                        <span>Скидка по промокоду (<?= $discount ?>%):</span>
                        <span>- <?= number_format($subtotal * ($discount / 100), 0, '', ' ') ?> ₽</span>
                    </div>
                <?php endif; ?>

                <hr style="border-color: var(--border);">
                
                <?php $final_total = $subtotal - ($subtotal * ($discount / 100)); ?>
                <div class="d-flex justify-content-between mb-5 align-items-center">
                    <span class="fw-bold fs-5" style="color: var(--text-desc);">К оплате:</span>
                    <span class="fw-black" style="color: var(--accent); font-size: 2rem; font-family: 'Montserrat', sans-serif;"><?= number_format($final_total, 0, '', ' ') ?> ₽</span>
                </div>

                <form method="POST">
                    <button type="submit" name="checkout" class="btn-neon-solid w-100 py-3 fs-5">ОФОРМИТЬ ЗАКАЗ</button>
                </form>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="text-center py-5">
        <i class="fa-solid fa-cart-arrow-down mb-4" style="font-size: 4rem; color: var(--border);"></i>
        <h3 class="mb-4" style="color: var(--text-desc);">Ваша корзина пока пуста</h3>
        <a href="index.php" class="btn-neon-solid px-5">ПЕРЕЙТИ В КАТАЛОГ</a>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>