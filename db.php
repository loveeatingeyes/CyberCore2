<?php
// Настройки подключения к твоей локальной БД
$host = 'localhost';
$db   = 'cybercore_db';
$user = 'root'; // Стандартный логин локалки
$pass = '';     // Стандартный пустой пароль
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Выдавать ошибки, если что-то пойдет не так
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Данные отдаются в виде ассоциативного массива
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // Подключаемся
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // Если база не создана или сервер выключен - выводим ошибку
    die("Ошибка подключения к БД: " . $e->getMessage());
}
?>