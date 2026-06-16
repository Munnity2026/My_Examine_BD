<?php
// Подключение к БД через MySQLi
$mysqli = new mysqli('127.0.0.1', 'root', '', 'optical_shop_db');
if ($mysqli->connect_error) {
    die("Ошибка подключения: " . $mysqli->connect_error);
}

echo "<h1>Тест MySQLi Prepared Statements</h1>";
echo "<hr>";

// 1. Правильный SELECT запрос
echo "<h2>1. SELECT запрос (правильный)</h2>";
$sql = "SELECT company_name, city FROM suppliers WHERE city = ?";
$stmt = $mysqli->prepare($sql);

if (!$stmt) {
    echo "Ошибка подготовки: " . $mysqli->error;
    exit;
}
echo "Запрос подготовлен<br>";

$city = 'Milan';
$stmt->bind_param('s', $city);

if (!$stmt->execute()) {
    echo "Ошибка выполнения: " . $stmt->error;
    exit;
}
echo "Запрос выполнен<br>";

$result = $stmt->get_result();
echo "Найдено записей: " . $result->num_rows . "<br>";

while ($row = $result->fetch_assoc()) {
    echo "" . htmlspecialchars($row['company_name']) . " — г. " . htmlspecialchars($row['city']) . "<br>";
}
$stmt->close();

echo "<hr><h2>2. ОШИБКА: Несуществующая таблица</h2>";
$sql = "SELECT * FROM несуществующая_таблица WHERE id = ?";
$stmt = $mysqli->prepare($sql);

if (!$stmt) {
    echo "Ошибка подготовки запроса: " . $mysqli->error;
} else {
    echo "Запрос подготовлен (не ожидалось)";
}
$mysqli->close();
?>
<style>
    body { font-family: sans-serif; padding: 20px; }
    h2 { color: #0284c7; }
    .error { color: #d9534f; }
    .success { color: #16a34a; }
</style>