<?php require 'db.php';
if(!isset($_SESSION['client_id'])) { header('Location: auth.php'); exit; }
if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

if(isset($_GET['action'], $_GET['type'], $_GET['id'])){
    $key = $_GET['type'].'-'.$_GET['id'];
    if($_GET['action']==='add' && !isset($_SESSION['cart'][$key])) {
        $_SESSION['cart'][$key] = ['type'=>$_GET['type'], 'id'=>$_GET['id']];
    }
    if($_GET['action']==='remove') unset($_SESSION['cart'][$key]);
    header('Location: cart.php'); exit;
}
include 'header.php';
?>
<h2>Корзина</h2>
<?php if(empty($_SESSION['cart'])): ?><p>Корзина пуста</p>
<?php else: 
    $total = 0;
    foreach($_SESSION['cart'] as $k=>$v){
        $tbl = $v['type'] === 'frame' ? 'frames' : 'lenses';
        $col = $v['type'] === 'frame' ? 'model_name' : 'name';
        $stmt = $pdo->prepare("SELECT $col as name, price FROM $tbl WHERE id=?");
        $stmt->execute([$v['id']]);
        $item = $stmt->fetch();
        $total += $item['price'];
        $items[] = array_merge($v, $item);
    }
?>
<table>
    <tr><th>Тип</th><th>Название</th><th>Цена</th><th></th></tr>
    <?php foreach($items as $i): ?>
    <tr>
        <td><?= $i['type'] === 'frame' ? 'Оправа' : 'Линзы' ?></td>
        <td><?= htmlspecialchars($i['name']) ?></td>
        <td><?= number_format($i['price'], 0, '.', ' ') ?> ₽</td>
        <td><a href="cart.php?action=remove&type=<?= $i['type'] ?>&id=<?= $i['id'] ?>">✕</a></td>
    </tr>
    <?php endforeach; ?>
</table>
<p class="total">Итого: <b><?= number_format($total, 0, '.', ' ') ?> ₽</b></p>
<a href="checkout.php" class="btn large">Оформить заказ</a>
<?php endif; ?>
<?php include 'footer.php'; ?>