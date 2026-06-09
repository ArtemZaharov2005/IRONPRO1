<?php
session_start();
session_destroy();
header("Location: index.php");
exit;
?><?php
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role'];
            header("Location: index.php");
            exit;
        }
    }
    $error = "Неверный email или пароль.";
}

require_once 'includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card p-4 shadow-lg border-0">
            <h2 class="fw-bold text-center mb-4">Вход в систему</h2>
            <?php if(isset($_GET['registered'])): ?><div class="alert alert-success">Регистрация успешна! Войдите.</div><?php endif; ?>
            <?php if(isset($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label text-muted">Email</label>
                    <input type="email" name="email" class="form-control bg-light" required>
                </div>
                <div class="mb-4">
                    <label class="form-label text-muted">Пароль</label>
                    <input type="password" name="password" class="form-control bg-light" required>
                </div>
                <button type="submit" class="btn btn-dark w-100 py-2 mb-3">Войти</button>
                <div class="text-center text-muted">Нет аккаунта? <a href="register.php" class="text-danger fw-bold text-decoration-none">Создать</a></div>
            </form>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>