<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$host = '127.0.0.1';
$db   = 'optical_shop_db'; 
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$opt = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $opt);
    
    // Автоматическое добавление полей для авторизации, если их нет
    $cols = $pdo->query("SHOW COLUMNS FROM clients")->fetchAll(PDO::FETCH_COLUMN);
    $queries = [
        'login'      => "ALTER TABLE clients ADD COLUMN login VARCHAR(50) UNIQUE AFTER id",
        'password'   => "ALTER TABLE clients ADD COLUMN password VARCHAR(255) AFTER login",
        'email'      => "ALTER TABLE clients ADD COLUMN email VARCHAR(100) AFTER phone",
        'reg_date'   => "ALTER TABLE clients ADD COLUMN reg_date DATETIME DEFAULT CURRENT_TIMESTAMP AFTER email",
        'photo'      => "ALTER TABLE clients ADD COLUMN photo VARCHAR(255) AFTER reg_date"
    ];
    foreach ($queries as $col => $sql) {
        if (!in_array($col, $cols)) $pdo->exec($sql);
    }
} catch (\PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}
?>