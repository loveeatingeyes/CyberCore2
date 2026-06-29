<?php 
require_once 'db.php'; 
include_once 'header.php'; 

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login']);
    $password = $_POST['password'];

    if (empty($login) || empty($password)) {
        $error = 'Пожалуйста, заполните все поля.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM Users WHERE email = ? OR username = ?");
        $stmt->execute([$login, $login]);
        $user = $stmt->fetch();

        if ($user && (password_verify($password, $user['password_hash']) || $password === $user['password_hash'])) {
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['user'] = $user['username'];
            $_SESSION['role'] = $user['id_role']; // 3 = Админ
            
            if ($user['id_role'] == 3) {
                header('Location: admin.php');
            } else {
                header('Location: dashboard.php');
            }
            exit;
        } else {
            $error = 'Неверный email/никнейм или пароль.';
        }
    }
}
?>

<div class="login-fullscreen-container">
    <a href="index.php" class="back-link">На главную</a>
    <div class="auth-card">
        <div class="logo-block">
            <img src="assets/img/logo.png" alt="Логотип" class="logo-image">
        </div>
        <h1 class="auth-title">ВХОД В СИСТЕМУ</h1>
        <p class="auth-subtitle">С возвращением! Готов поднять MMR?</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error" style="width: 100%; margin-bottom: 20px; color: #FF2A2A; text-align: center; font-size: 14px;"><?= $error ?></div>
        <?php endif; ?>

        <form class="auth-form" action="login.php" method="POST" style="width: 100%;">
            <div class="form-group">
                <label class="form-label">Email или Никнейм</label>
                <input type="text" name="login" class="form-input" placeholder="Введите ваш email" required>
            </div>
            <div class="form-group">
                <label class="form-label">Пароль</label>
                <input type="password" name="password" class="form-input" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn-submit" style="margin-top: 20px;">Войти</button>
        </form>
    </div>
</div>

<?php include_once 'footer.php'; ?>