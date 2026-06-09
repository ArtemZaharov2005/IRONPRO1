<?php
require_once 'includes/db.php'; 

if (isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);

    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $password);

    if ($stmt->execute()) {
        header("Location: login.php?registered=1");
        exit;
    } else {
        $error = "Пользователь с таким email уже существует.";
    }
}
require_once 'includes/header.php';
?>

?>
<div class="row justify-content-center align-items-center" style="min-height: 60vh;">
    <div class="col-md-5">
        <div class="product-card p-5 border-0" style="border-top: 4px solid var(--accent) !important; background-color: var(--bg-card);">
            <h2 class="fw-black text-center mb-4" style="color: var(--text-main); font-size: 2rem;">РЕГИСТРАЦИЯ</h2>
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger border-0 bg-dark text-danger"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label" style="color: var(--text-desc);">Имя</label>
                    <input type="text" name="name" class="form-control border-0" style="background: #1a1a1a; color: var(--text-main); padding: 12px 15px;" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" style="color: var(--text-desc);">Email</label>
                    <input type="email" name="email" class="form-control border-0" style="background: #1a1a1a; color: var(--text-main); padding: 12px 15px;" required>
                </div>
                <div class="mb-5">
                    <label class="form-label" style="color: var(--text-desc);">Пароль</label>
                    <input type="password" name="password" class="form-control border-0" style="background: #1a1a1a; color: var(--text-main); padding: 12px 15px;" required>
                </div>
                <button type="submit" class="btn-neon-solid w-100 py-3 mb-4">СОЗДАТЬ АККАУНТ</button>
                <div class="text-center" style="color: var(--text-desc);">
                    Уже есть аккаунт? <a href="login.php" style="color: var(--accent); font-weight: 700; text-decoration: none;">Войти</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once 'includes/footer.php'; ?>