<?php require 'db.php';
if(!isset($_SESSION['client_id']) || empty($_SESSION['cart'])) { header('Location: cart.php'); exit; }
include 'header.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $cid = $_SESSION['client_id'];
    $stmt = $pdo->prepare("INSERT INTO orders (client_id, frame_id, lens_id, product_type_id, total_cost, order_date) VALUES (?, ?, ?, 1, ?, NOW())");
    foreach($_SESSION['cart'] as $k=>$v){
        $f = $v['type']==='frame' ? $v['id'] : null;
        $l = $v['type']==='lens'  ? $v['id'] : null;
        // Получаем цену
        $tbl = $v['type']==='frame' ? 'frames' : 'lenses';
        $col = $v['type']==='frame' ? 'price' : 'price';
        $p = $pdo->prepare("SELECT $col FROM $tbl WHERE id=?");
        $p->execute([$v['id']]);
        $price = $p->fetchColumn();
        $stmt->execute([$cid, $f, $l, $price]);
    }
    $_SESSION['cart'] = [];
    echo "<div class='success'>✅ Заказ успешно оформлен!</div>";
    echo '<a href="profile.php" class="btn">Перейти в кабинет</a>';
    include 'footer.php'; exit;
}
?>
<h2>Подтверждение</h2>
<p>Вы собираетесь оформить заказ на выбранные товары.</p>
<form method="POST"><button type="submit">Подтвердить</button></form>
<a href="cart.php">Назад</a>
<?php include 'footer.php'; ?>