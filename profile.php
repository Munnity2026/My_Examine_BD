<?php require 'db.php';
if(!isset($_SESSION['client_id'])) { header('Location: auth.php'); exit; }
include 'header.php';
$cid = $_SESSION['client_id'];

if($_SERVER['REQUEST_METHOD']==='POST'){
    $email = $_POST['email'];
    $pass = empty($_POST['password']) ? $pdo->query("SELECT password FROM clients WHERE id=$cid")->fetchColumn() : password_hash($_POST['password'], PASSWORD_DEFAULT);
    $phone = $_POST['phone'];
    $pdo->prepare("UPDATE clients SET email=?, password=?, phone=? WHERE id=?")->execute([$email, $pass, $phone, $cid]);
    $msg = "Данные обновлены";
}

$c = $pdo->query("SELECT * FROM clients WHERE id=$cid")->fetch();
$orders = $pdo->query("SELECT o.id, o.order_date, o.total_cost, f.model_name as frame, l.name as lens FROM orders o LEFT JOIN frames f ON o.frame_id=f.id LEFT JOIN lenses l ON o.lens_id=l.id WHERE o.client_id=$cid ORDER BY o.order_date DESC")->fetchAll();
?>
<h2>Личный кабинет</h2>
<?php if(!empty($msg)): ?><div class="success"><?= $msg ?></div><?php endif; ?>
<div class="profile-grid">
    <div class="card">
        <h3>Мои данные</h3>
        <form method="POST">
            <label>Имя <input type="text" value="<?= htmlspecialchars($c['first_name']) ?>" disabled></label>
            <label>Email <input type="email" name="email" value="<?= htmlspecialchars($c['email']) ?>"></label>
            <label>Телефон <input type="text" name="phone" value="<?= htmlspecialchars($c['phone']) ?>"></label>
            <label>Новый пароль <input type="password" name="password"></label>
            <button>Сохранить</button>
        </form>
        <p class="meta">Регистрация: <?= $c['reg_date'] ?></p>
    </div>
    <div class="card">
        <h3>История заказов</h3>
        <?php if(empty($orders)): ?><p>Заказов нет</p>
        <?php else: ?>
        <table>
            <tr><th>№</th><th>Дата</th><th>Товары</th><th>Сумма</th></tr>
            <?php foreach($orders as $o): ?>
            <tr>
                <td><?= $o['id'] ?></td>
                <td><?= date('d.m.Y', strtotime($o['order_date'])) ?></td>
                <td><?= $o['frame'] ?? '-' ?> / <?= $o['lens'] ?? '-' ?></td>
                <td><?= number_format($o['total_cost'], 0, '.', ' ') ?> ₽</td>
            </tr>
            <?php endforeach; ?>
        </table>
        <?php endif; ?>
    </div>
</div>
<?php include 'footer.php'; ?>