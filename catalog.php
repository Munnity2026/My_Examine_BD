<?php include 'header.php'; 
$stmt = $pdo->query("SELECT 'frame' as type, id, model_name as name, price FROM frames UNION ALL SELECT 'lens', id, name, price FROM lenses");
$items = $stmt->fetchAll();
?>
<h2>Каталог продукции</h2>
<div class="grid">
<?php foreach($items as $i): ?>
    <div class="card">
        <img src="<?= $i['type'] === 'frame' ? 'frames.jpg' : 'lenses.jpg' ?>" alt="Продукт">
        <div class="card-body">
            <span class="badge"><?= $i['type'] === 'frame' ? 'Оправа' : 'Линзы' ?></span>
            <h3><?= htmlspecialchars($i['name']) ?></h3>
            <p class="price"><?= number_format($i['price'], 0, '.', ' ') ?> ₽</p>
            <a href="cart.php?action=add&type=<?= $i['type'] ?>&id=<?= $i['id'] ?>" class="btn">В корзину</a>
        </div>
    </div>
<?php endforeach; ?>
</div>
<?php include 'footer.php'; ?>