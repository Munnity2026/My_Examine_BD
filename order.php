<?php
require 'db.php';
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['client_id'])) {
    header('Location: auth.php');
    exit;
}
include 'header.php';

if(empty($_SESSION['cart'])) {
    echo "<h2>Корзина пуста</h2><a href='cart.php'>Вернуться в корзину</a>";
    include 'footer.php'; exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $client_id = $_SESSION['client_id'];
    $stmt = $pdo->prepare("INSERT INTO requests (client_id, apartment_id, status, request_date) VALUES (?, ?, 'new', NOW())");
    foreach($_SESSION['cart'] as $apt_id){
        $stmt->execute([$client_id, $apt_id]);
    }
    $_SESSION['cart'] = [];
    echo "<h2 class='success'>✅ Заявка успешно отправлена!</h2>";
    echo "<p>Менеджеры свяжутся с вами для уточнения деталей.</p>";
    echo '<a href="profile.php" class="btn">Перейти в ЛК</a>';
    include 'footer.php'; exit;
}
?>
<h1>Подтверждение бронирования</h1>
<p>Вы собираетесь отправить заявку на выбранные квартиры. Заявки будут привязаны к вашему аккаунту.</p>
<form method="POST" style="text-align:center;">
    <button type="submit">✅ Подтвердить заявку</button>
</form>
<p style="text-align:center; margin-top:15px;"><a href="cart.php">← Вернуться в корзину</a></p>
<?php include 'footer.php'; ?>