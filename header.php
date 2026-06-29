<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CyberCore - Киберспортивная Платформа</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Oswald:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
</head>
<body>

    <?php if ($current_page !== 'login.php' && $current_page !== 'register.php' && $current_page !== 'dashboard.php'): ?>
    <div class="figma-frame">
        <header>
            <a href="index.php" class="logo-block">
                <img src="assets/img/logo.png" alt="Логотип CyberCore" class="logo-image">
            </a>
            
            <nav>
                <a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">Главная</a>
                <a href="coaches.php" class="<?= $current_page == 'coaches.php' ? 'active' : '' ?>">Тренеры</a>
                <a href="reviews.php" class="<?= $current_page == 'reviews.php' ? 'active' : '' ?>">Отзывы</a>
                <a href="methodology.php" class="<?= $current_page == 'methodology.php' ? 'active' : '' ?>">Методики</a>
                <a href="blog.php" class="<?= $current_page == 'blog.php' ? 'active' : '' ?>">Блог</a>
                <a href="tournaments.php" class="<?= $current_page == 'tournaments.php' ? 'active' : '' ?>">Турниры</a>
            </nav>
            
            <div class="auth-block">
                <?php
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }

                if (isset($_SESSION['user'])): ?>
                    <a href="dashboard.php" class="btn btn-outline" style="border-color: var(--primary); color: #fff;">Личный кабинет</a>
                <?php else: ?>
                    <a href="register.php" class="btn-text">Регистрация</a>
                    <a href="login.php" class="btn btn-outline">Авторизация</a>
                <?php endif; ?>
            </div>

            
        </header>
    <?php endif; ?>