<?php
require_once 'includes/db.php';

if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }

$user_id = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $old_pass = $_POST['old_password']; $new_pass = $_POST['new_password']; $confirm_pass = $_POST['confirm_password'];
    $stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id); $stmt->execute(); $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($old_pass, $user['password'])) {
        if ($new_pass === $confirm_pass && strlen($new_pass) >= 6) {
            $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
            $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $update_stmt->bind_param("si", $new_hash, $user_id);
            if ($update_stmt->execute()) {
                $message = "<div class='p-3 mb-4 rounded-3' style='background: rgba(204,255,0,0.1); border: 1px solid var(--accent); color: var(--accent);'><i class='fa-solid fa-check me-2'></i> Пароль успешно изменен!</div>";
            }
        } else {
            $message = "<div class='p-3 mb-4 rounded-3' style='background: rgba(255,51,102,0.1); border: 1px solid #ff3366; color: #ff3366;'>Проверьте совпадение паролей (мин. 6 символов).</div>";
        }
    } else {
        $message = "<div class='p-3 mb-4 rounded-3' style='background: rgba(255,51,102,0.1); border: 1px solid #ff3366; color: #ff3366;'>Старый пароль введен неверно.</div>";
    }
}

$orders_query = $conn->prepare("SELECT id, total_amount, status, created_at FROM orders WHERE user_id = ? ORDER BY id DESC");
$orders_query->bind_param("i", $user_id);
$orders_query->execute();
$orders_res = $orders_query->get_result();
$user_orders = [];
while ($row = $orders_res->fetch_assoc()) $user_orders[] = $row;

require_once 'includes/header.php';
?>

<div class="row mb-5">
    <div class="col">
        <h1 class="display-4 fw-black">ЛИЧНЫЙ <span style="color: var(--accent);">КАБИНЕТ</span></h1>
        <p class="fs-5" style="color: var(--text-desc);">Добро пожаловать, <strong style="color: var(--text-main);"><?= htmlspecialchars($_SESSION['name'] ?? 'Покупатель') ?></strong>!</p>
    </div>
</div>

<?php if(isset($_GET['order_success'])): ?>
    <div class="p-3 mb-4 rounded-3 fw-bold" style="background: rgba(204, 255, 0, 0.1); border: 1px solid var(--accent); color: var(--accent); font-size: 1.1rem;">
        <i class="fa-solid fa-circle-check me-2"></i> Заказ успешно оформлен! Статус можно отслеживать ниже.
    </div>
<?php endif; ?>
<?= $message ?>

<div class="row">
    <!-- Боковое меню -->
    <div class="col-lg-3 mb-4">
        <div class="nav flex-column product-card p-3" id="v-pills-tab" role="tablist">
            <button class="btn-neon w-100 text-start mb-3 active" id="v-pills-orders-tab" data-bs-toggle="pill" data-bs-target="#v-pills-orders" type="button" style="border: none;">
                <i class="fa-solid fa-box me-2"></i> Мои заказы
            </button>
            <button class="btn-neon w-100 text-start mb-3" id="v-pills-settings-tab" data-bs-toggle="pill" data-bs-target="#v-pills-settings" type="button" style="border: none;">
                <i class="fa-solid fa-gear me-2"></i> Настройки
            </button>
            <a href="logout.php" class="btn-neon w-100 text-start" style="border: none; color: #ff3366;">
                <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Выйти
            </a>
        </div>
    </div>

    <div class="col-lg-9">
        <div class="tab-content" id="v-pills-tabContent">
            
  
            <div class="tab-pane fade show active" id="v-pills-orders">
                <div class="product-card p-4 h-100" style="border-top: 4px solid var(--accent); overflow: visible;">
                    <h4 class="fw-bold mb-4" style="color: var(--text-main); font-family: 'Montserrat', sans-serif;">ИСТОРИЯ ПОКУПОК</h4>
                    
                    <?php if (count($user_orders) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-borderless align-middle" style="--bs-table-bg: transparent; color: var(--text-main);">
                                <thead style="border-bottom: 1px solid var(--border);">
                                    <tr style="color: var(--text-desc);">
                                        <th>Заказ №</th>
                                        <th>Дата</th>
                                        <th>Сумма</th>
                                        <th>Состав</th>
                                        <th>Статус</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($user_orders as $order): ?>
                                    <tr style="border-bottom: 1px solid var(--border);">
                                        <td class="fw-bold">#<?= $order['id'] ?></td>
                                        <td style="color: var(--text-desc);"><?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></td>
                                        <td class="fw-black" style="color: var(--accent); font-size: 1.1rem;"><?= number_format($order['total_amount'], 0, '', ' ') ?> ₽</td>
                                        <td>
                                            <button type="button" class="btn-neon" style="padding: 5px 15px; font-size: 0.8rem;" data-bs-toggle="modal" data-bs-target="#orderModal<?= $order['id'] ?>">Показать</button>
                                        </td>
                                        <td>
                                            <?php if($order['status'] == 'completed'): ?>
                                                <span style="background: var(--accent); color: #000; padding: 5px 12px; border-radius: 20px; font-weight: bold; font-size: 0.8rem;">ВЫПОЛНЕН</span>
                                            <?php else: ?>
                                                <span style="border: 1px solid var(--accent); color: var(--accent); padding: 5px 12px; border-radius: 20px; font-weight: bold; font-size: 0.8rem;">В ОБРАБОТКЕ</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-5">
                            <i class="fa-solid fa-box-open fs-1 mb-3" style="color: var(--border);"></i>
                            <h5 style="color: var(--text-desc);">Вы еще ничего не заказывали</h5>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="tab-pane fade" id="v-pills-settings">
                <div class="product-card p-4" style="border-top: 4px solid var(--accent);">
                    <h4 class="fw-bold mb-4" style="color: var(--text-main); font-family: 'Montserrat', sans-serif;">СМЕНА ПАРОЛЯ</h4>
                    <form method="POST" action="profile.php">
                        <div class="mb-4">
                            <label class="form-label" style="color: var(--text-desc);">Текущий пароль</label>
                            <input type="password" name="old_password" class="custom-input" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label" style="color: var(--text-desc);">Новый пароль (мин. 6 символов)</label>
                            <input type="password" name="new_password" class="custom-input" required minlength="6">
                        </div>
                        <div class="mb-5">
                            <label class="form-label" style="color: var(--text-desc);">Повторите новый пароль</label>
                            <input type="password" name="confirm_password" class="custom-input" required minlength="6">
                        </div>
                        <button type="submit" name="change_password" class="btn-neon-solid w-100">ОБНОВИТЬ ПАРОЛЬ</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>


<?php foreach($user_orders as $order): ?>
<div class="modal fade" id="orderModal<?= $order['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background: var(--bg-card); border: 1px solid var(--accent); border-radius: 20px;">
            <div class="modal-header" style="border-bottom: 1px solid var(--border);">
                <h5 class="modal-title fw-bold" style="font-family: 'Montserrat', sans-serif;">ЗАКАЗ #<?= $order['id'] ?></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <?php 
                $items = $conn->query("SELECT p.name, oi.quantity, oi.price FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = " . $order['id']);
                if($items && $items->num_rows > 0): 
                    echo "<ul class='list-unstyled mb-0'>";
                    while($item = $items->fetch_assoc()): 
                        echo "<li class='d-flex justify-content-between align-items-center mb-3 pb-2' style='border-bottom: 1px solid var(--border);'>";
                        echo "<span style='color: var(--text-main);'>{$item['name']} <span style='color: var(--text-desc);'>x{$item['quantity']}</span></span>";
                        echo "<span class='fw-bold' style='color: var(--accent);'>" . number_format($item['price'], 0, '', ' ') . " ₽</span>";
                        echo "</li>"; 
                    endwhile;
                    echo "</ul>";
                endif;
                ?>
            </div>
            <div class="modal-footer" style="border-top: none;">
                <button type="button" class="btn-neon w-100" data-bs-dismiss="modal">ЗАКРЫТЬ</button>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php require_once 'includes/footer.php'; ?>