<?php include 'header.php'; 

// Получаем список поставщиков для выпадающего списка
$suppliers = $pdo->query("SELECT id, company_name FROM suppliers ORDER BY company_name ASC")->fetchAll();

$where = [];
$params = [];

// Определяем категорию поиска (по умолчанию Оправы)
$type = $_POST['type'] ?? 'frames'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Фильтр цены
    if (!empty($_POST['min_price'])) {
        $where[] = "price >= ?";
        $params[] = $_POST['min_price'];
    }
    if (!empty($_POST['max_price'])) {
        $where[] = "price <= ?";
        $params[] = $_POST['max_price'];
    }
    
    // Фильтр поставщика
    if (!empty($_POST['supplier_id'])) {
        $where[] = "supplier_id = ?";
        $params[] = $_POST['supplier_id'];
    }
}

// Формируем таблицу и колонку названия в зависимости от типа
$table = ($type === 'frames') ? 'frames' : 'lenses';
$name_col = ($type === 'frames') ? 'model_name' : 'name';

// Базовый SQL
$sql = "SELECT id, $name_col as name, price, supplier_id FROM $table";
if ($where) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll();

?>

<h2>🔍 Поиск товаров</h2>

<div class="search-panel">
    <form method="POST" class="filter-form-modern">
        <!-- Переключатель Оправы/Линзы -->
        <div class="form-group">
            <label>Категория</label>
            <div class="radio-group">
                <label class="radio-btn">
                    <input type="radio" name="type" value="frames" <?= $type === 'frames' ? 'checked' : '' ?> onchange="this.form.submit()">
                    <span>👓 Оправы</span>
                </label>
                <label class="radio-btn">
                    <input type="radio" name="type" value="lenses" <?= $type === 'lenses' ? 'checked' : '' ?> onchange="this.form.submit()">
                    <span>👁️ Линзы</span>
                </label>
            </div>
        </div>

        <!-- Выпадающий список поставщиков -->
        <div class="form-group">
            <label for="supplier_id">Поставщик</label>
            <select name="supplier_id" id="supplier_id">
                <option value="">Все поставщики</option>
                <?php foreach ($suppliers as $sup): ?>
                    <option value="<?= $sup['id'] ?>" <?= ($_POST['supplier_id'] ?? '') == $sup['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($sup['company_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Цена -->
        <div class="form-row">
            <div class="form-group">
                <label for="min_price">Цена от</label>
                <input type="number" name="min_price" id="min_price" placeholder="0" value="<?= $_POST['min_price'] ?? '' ?>">
            </div>
            <div class="form-group">
                <label for="max_price">Цена до</label>
                <input type="number" name="max_price" id="max_price" placeholder="99999" value="<?= $_POST['max_price'] ?? '' ?>">
            </div>
        </div>

        <button type="submit" class="btn large" style="width: 100%;">Найти</button>
        <a href="search.php" class="reset-link">Сбросить фильтры</a>
    </form>
</div>

<h3>Результаты поиска: <?= $type === 'frames' ? 'Оправы' : 'Линзы' ?> (Найдено: <?= count($results) ?>)</h3>

<?php if (empty($results)): ?>
    <p class="no-results">Товары не найдены. Попробуйте изменить параметры поиска.</p>
<?php else: ?>
    <div class="grid">
        <?php foreach ($results as $item): ?>
            <!-- Находим имя поставщика для отображения -->
            <?php 
                $supName = "Неизвестно";
                foreach($suppliers as $s) { if($s['id'] == $item['supplier_id']) $supName = $s['company_name']; }
            ?>
			<div class="card">
				<img src="<?= $type === 'frames' ? 'frames.jpg' : 'lenses.jpg' ?>" alt="Товар">
				<div class="card-body">
					<span class="badge"><?= $supName ?></span>
					<h3><?= htmlspecialchars($item['name']) ?></h3>
					<p class="price"><?= number_format($item['price'], 0, '.', ' ') ?> ₽</p>
					<a href="cart.php?action=add&type=<?= $type ?>&id=<?= $item['id'] ?>" class="btn">В корзину</a>
				</div>
			</div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php include 'footer.php'; ?>