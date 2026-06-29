<?php 
require_once 'db.php'; 
include_once 'header.php'; 

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $discipline = isset($_POST['discipline']) ? (int)$_POST['discipline'] : null;
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $role = (isset($_POST['role_type']) && $_POST['role_type'] === 'coach') ? 2 : 1; 
    $terms = isset($_POST['terms']) ? true : false;

    if (empty($username) || empty($email) || empty($discipline) || empty($password) || empty($password_confirm)) {
        $error = 'Пожалуйста, заполните все поля формы.';
    } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Указан некорректный формат электронной почты.';
    } 
    elseif (mb_strlen($password) < 8) {
        $error = 'Пароль должен содержать минимум 8 символов.';
    } 
    elseif ($password !== $password_confirm) {
        $error = 'Введенные пароли не совпадают.';
    } 
    elseif (!$terms) {
        $error = 'Вы должны принять Условия использования платформы.';
    } else {
        $stmt = $pdo->prepare("SELECT id_user FROM Users WHERE email = ? OR username = ?");
        $stmt->execute([$email, $username]);
        if ($stmt->rowCount() > 0) {
            $error = 'Пользователь с таким Email или Никнеймом уже существует.';
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO Users (id_role, id_discipline, username, email, password_hash, balance) VALUES (?, ?, ?, ?, ?, 0)");
            
        if ($stmt->execute([$role, $discipline, $username, $email, $password_hash])) {
            header('Location: login.php');
            exit; 
        } else {
            $error = 'Ошибка при регистрации. Попробуйте позже.';
        }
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
        <h1 class="auth-title">СОЗДАТЬ АККАУНТ</h1>
        <p class="auth-subtitle">Присоединяйся к тысячам игроков платформы</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error" style="width: 100%; margin-bottom: 16px; color: #FF2A2A; text-align: center;"><?= $error ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="alert alert-success" style="width: 100%; margin-bottom: 16px; color: #00e59b; text-align: center;"><?= $success ?></div>
        <?php endif; ?>

        <form class="auth-form" action="register.php" method="POST" id="regForm">
            <input type="hidden" name="role_type" id="role_type" value="student">
            <div class="role-selector">
                <div class="role-btn active" onclick="document.getElementById('role_type').value='student'; this.classList.add('active'); this.nextElementSibling.classList.remove('active');">Я Ученик (Игрок)</div>
                <div class="role-btn" onclick="document.getElementById('role_type').value='coach'; this.classList.add('active'); this.previousElementSibling.classList.remove('active');">Я Наставник (Коуч)</div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Игровой Никнейм</label>
                    <input type="text" name="username" class="form-input" placeholder="Например: Slayer_99" value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" id="emailInput" name="email" class="form-input" placeholder="mail@example.com" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Основная дисциплина</label>
                <select name="discipline" class="form-select" required>
                    <option value="" disabled <?= !isset($_POST['discipline']) ? 'selected' : '' ?>>Выберите игру</option>
                    <option value="1">Dota 2</option>
                    <option value="2">Counter-Strike 2</option>
                    <option value="3">Valorant</option>
                    <option value="4">League of Legends</option>
                </select>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Пароль</label>
                    <input type="password" name="password" class="form-input" placeholder="Минимум 8 символов" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Повторите пароль</label>
                    <input type="password" name="password_confirm" class="form-input" placeholder="••••••••" required>
                </div>
            </div>

            <label class="terms-checkbox">
                <input type="checkbox" name="terms" required <?= isset($_POST['terms']) ? 'checked' : '' ?>>
                <span>Я подтверждаю, что мне исполнилось 16 лет, и принимаю Условия использования.</span>
            </label>

            <button type="submit" class="btn-submit">Зарегистрироваться</button>
        </form>
    </div>
</div>

<script>
document.getElementById('emailInput').addEventListener('input', function (e) {
    this.value = this.value.replace(/[^a-zA-Z0-9@._-]/g, '');
});
</script>

<?php include_once 'footer.php'; ?>