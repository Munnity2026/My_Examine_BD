<?php
function userErrorHandler($errno, $errstr, $errfile, $errline) {
    $type = '';
    switch ($errno) {
        case E_USER_WARNING: $type = 'ПРЕДУПРЕЖДЕНИЕ'; break;
        case E_USER_ERROR: $type = 'ФATAL ОШИБКА'; break;
        default: $type = 'НЕИЗВЕСТНО';
    }
    
    echo "<div style='background: #fff3cd; border: 2px solid #ffc107; padding: 15px; margin: 10px 0; border-radius: 5px;'>";
    echo "<strong>⚠️ $type:</strong> $errstr<br>";
    echo "<small>Файл: $errfile, Строка: $errline</small>";
    echo "</div>";
}

set_error_handler("userErrorHandler", E_USER_WARNING | E_USER_ERROR);

echo "<h1>Пример обработки ошибок</h1>";
echo "<hr>";

// 1. Нефатальная ошибка
echo "<h2>1. Нефатальная ошибка (E_USER_WARNING)</h2>";
function checkVision($diopters) {
    if (!is_numeric($diopters)) {
        trigger_error("Диоптрии должны быть числом!", E_USER_WARNING);
        return null;
    }
    return abs($diopters) > 5 ? "Сильное нарушение" : "Норма";
}

echo "Проверка зрения: 5.5 и 'abc'<br>";
$result = checkVision("abc");
echo "Результат: " . ($result ?? "ошибка") . "<br>";

echo "<hr><h2>2. Фатальная ошибка (E_USER_ERROR)</h2>";
function calculateLensPower($radius, $index) {
    if ($radius == 0) {
        trigger_error("Радиус кривизны не может быть равен нулю!", E_USER_ERROR);
        return null;
    }
    return ($index - 1) / $radius;
}

echo "Расчёт оптической силы: радиус=0.01, индекс=1.5<br>";
$result = calculateLensPower(0.01, 1.5);
echo "Результат: $result диоптрий<br>";

echo "<hr><h2>3. Деление на ноль (встроенная ошибка PHP)</h2>";
echo "10 / 0 = ";
// В PHP 8+ это Warning, но покажем обработку
$result = @($val = 10/0); // Подавляем стандартный вывод
if ($val === false || is_infinite($val)) {
    echo "<span style='color:red;'>Ошибка: Деление на ноль невозможно</span>";
}
?>
<style>
    body { font-family: sans-serif; padding: 20px; }
    h2 { color: #0284c7; }
</style>