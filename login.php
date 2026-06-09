<?php
require_once 'includes/db.php'; 

if (isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();


    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];
        header("Location: profile.php");
        exit;
    } else {
        $error = "Неверный email или пароль.";
    }
}
require_once 'includes/header.php';
?>

?>
<div class="row justify-content-center align-items-center" style="min-height: 60vh;">
    <div class="col-md-5">
        <div class="product-card p-5 border-0" style="border-top: 4px solid var(--accent) !important; background-color: var(--bg-card);">
            <h2 class="fw-black text-center mb-4" style="color: var(--text-main); font-size: 2rem;">ВХОД В СИСТЕМУ</h2>
            
            <?php if(isset($_GET['registered'])): ?>
                <div class="alert alert-success border-0" style="background: rgba(204, 255, 0, 0.1); color: var(--accent);">Регистрация успешна! Войдите.</div>
            <?php endif; ?>
            <?php if(isset($error)): ?>
                <div class="alert alert-danger border-0 bg-dark text-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-4">
                    <label class="form-label" style="color: var(--text-desc);">Email</label>
                    <input type="email" name="email" class="form-control border-0" style="background: #1a1a1a; color: var(--text-main); padding: 12px 15px;" required>
                </div>
                <div class="mb-5">
                    <label class="form-label" style="color: var(--text-desc);">Пароль</label>
                    <input type="password" name="password" class="form-control border-0" style="background: #1a1a1a; color: var(--text-main); padding: 12px 15px;" required>
                </div>
                <button type="submit" class="btn-neon-solid w-100 py-3 mb-4">ВОЙТИ</button>
                <div class="text-center" style="color: var(--text-desc);">
                    Нет аккаунта? <a href="register.php" style="color: var(--accent); font-weight: 700; text-decoration: none;">Создать</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>