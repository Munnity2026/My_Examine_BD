<?php include 'header.php'; 
$stmt = $pdo->query("SELECT * FROM apartments LIMIT 12");
$aparts = $stmt->fetchAll();
?>
<h2>🏠 Галерея квартир</h2>
<div class="gallery">
<?php foreach($aparts as $a): ?>
    <div class="card">
        <!-- Простое изображение для всех карточек -->
        <img src="default.jpg" alt="Фото квартиры" class="card-img">
        
        <div class="card-body">
            <h3><?= htmlspecialchars($a['address']) ?></h3>
            <p>🚪 Комнат: <b><?= $a['rooms'] ?></b> | 📐 Площадь: <b><?= $a['area'] ?> м²</b></p>
            <p class="price"><?= number_format($a['price'], 0, '.', ' ') ?> ₽</p>
            <a href="cart.php?action=add&id=<?= $a['id'] ?>" class="btn-cart">🛒 В корзину</a>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?php include 'footer.php'; ?>