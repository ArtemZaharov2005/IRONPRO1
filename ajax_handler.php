<?php

require_once 'includes/db.php';
header('Content-Type: application/json');


if (isset($_GET['action']) && $_GET['action'] == 'search') {
    if (isset($_GET['query'])) {
        $q = "%" . trim($_GET['query']) . "%";

        $stmt = $conn->prepare("SELECT id, name, image_url, price FROM products WHERE (name LIKE ? OR brand LIKE ?) AND is_active = 1 LIMIT 5");
        $stmt->bind_param("ss", $q, $q);
        $stmt->execute();
        $res = $stmt->get_result();

        $html = '';
        if($res->num_rows > 0) {
            while($row = $res->fetch_assoc()) {
                $html .= '<a href="product.php?id='.$row['id'].'" class="search-item">';
                $html .= '<img src="'.htmlspecialchars($row['image_url']).'" alt="">';
                $html .= '<div>'.htmlspecialchars($row['name']).'</div>';
                $html .= '<span>'.number_format($row['price'], 0, '', ' ').' ₽</span>';
                $html .= '</a>';
            }
        } else {
            $html = '<div class="p-3 text-center text-muted small">Ничего не найдено</div>';
        }
        echo json_encode(['html' => $html]);
        exit;
    }
}


if (isset($_POST['action']) && $_POST['action'] == 'add_to_cart') {
    if (isset($_POST['product_id'])) {
        $pid = (int)$_POST['product_id'];

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }


        $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->bind_param("i", $pid);
        $stmt->execute();
        $res = $stmt->get_result();
        
        if ($res->num_rows > 0) {
            $product = $res->fetch_assoc();
            $current_qty = isset($_SESSION['cart'][$pid]) ? $_SESSION['cart'][$pid] : 0;


            if ($product['stock'] > $current_qty) {
                if (isset($_SESSION['cart'][$pid])) {
                    $_SESSION['cart'][$pid] += 1;
                } else {
                    $_SESSION['cart'][$pid] = 1;
                }
                echo json_encode([
                    'status' => 'success', 
                    'cart_count' => array_sum($_SESSION['cart'])
                ]);
            } else {
                echo json_encode([
                    'status' => 'error', 
                    'message' => 'Недостаточно товара на складе'
                ]);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Товар не найден']);
        }
        exit;
    }
}

echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
?>