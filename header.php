<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once 'db.php';

// Счётчик посещений
$counter_file = 'visit_counter.txt';
$count = file_exists($counter_file) ? (int)file_get_contents($counter_file) : 0;
$count++;
file_put_contents($counter_file, $count);

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оптика Vision</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="top-bar">
        <div class="contact-info">
            <span>🕒 Пн-Вс: 09:00-21:00</span>
            <span>📞 +7 (800) 100-20-30</span>
        </div>
        <div class="site-stats">👁 Посещений: <?= $count ?></div>
    </div>
    <nav class="main-nav">
        <a href="index.php" class="nav-item <?= $current_page == 'index.php' ? 'active' : '' ?>">Главная</a>
        <a href="catalog.php" class="nav-item <?= $current_page == 'catalog.php' ? 'active' : '' ?>">Каталог</a>
        <a href="search.php" class="nav-item <?= $current_page == 'search.php' ? 'active' : '' ?>">Поиск</a>
        <a href="news.php" class="nav-item <?= $current_page == 'news.php' ? 'active' : '' ?>">Новости</a>
        <a href="cart.php" class="nav-item <?= $current_page == 'cart.php' ? 'active' : '' ?>">Корзина</a>
        <a href="contacts.php" class="nav-item <?= $current_page == 'contacts.php' ? 'active' : '' ?>">Контакты</a>
        <?php if(isset($_SESSION['client_id'])): ?>
            <a href="profile.php" class="nav-item <?= $current_page == 'profile.php' ? 'active' : '' ?>">Кабинет</a>
            <a href="auth.php?action=logout" class="nav-item logout">Выход</a>
        <?php else: ?>
            <a href="auth.php" class="nav-item login-btn">Войти</a>
        <?php endif; ?>
    </nav>
</header>
<main class="container">