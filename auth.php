<?php
require_once 'includes/error_handler.php';
require_once 'db.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: index.php'); exit;
}

$errorHandler = new ErrorHandler();
$dbHandler = new DatabaseExceptionHandler($errorHandler);

$is_reg = ($_GET['action'] === 'register');

// Генерация капчи СРАЗУ при загрузке страницы
if (!isset($_SESSION['captcha_ans']) || !isset($_SESSION['captcha_text'])) {
    $a = rand(1, 9); 
    $b = rand(1, 9);
    $_SESSION['captcha_ans'] = $a + $b;
    $_SESSION['captcha_text'] = "$a + $b";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'];
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';

    if (preg_match('/[\'";\\\\]/', $login)) {
        $errorHandler->addError('security', 'Обнаружены подозрительные символы');
    }

    if ($action === 'register') {
        $email = $_POST['email'] ?? '';
        $captcha_input = $_POST['captcha'] ?? '';

        $errorHandler->validateString($login, 'Логин', 3);
        $errorHandler->validatePassword($password);
        $errorHandler->validateEmail($email);
        $errorHandler->validateCaptcha($captcha_input, $_SESSION['captcha_ans']);

        if (!$errorHandler->hasErrors()) {
            $check = $dbHandler->safeQuery($pdo, "SELECT id FROM clients WHERE login = ?", [$login]);
            
            if ($check['success'] && $check['stmt']->fetch()) {
                $errorHandler->addError('login', 'Этот логин уже занят');
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $result = $dbHandler->safeInsert($pdo, 'clients', [
                    'login' => $login,
                    'password' => $hash,
                    'email' => $email,
                    'first_name' => $login,
                    'reg_date' => date('Y-m-d H:i:s')
                ]);

                if ($result['success']) {
                    $errorHandler->addSuccess('Регистрация успешна! <a href="auth.php">Войти</a>');
                    $_POST = [];
                } else {
                    $errorHandler->addError('db', $result['error']);
                }
            }
        }
        
        // ГЕНЕРАЦИЯ НОВОЙ КАПЧИ после попытки (успешной или нет)
        $a = rand(1, 9); 
        $b = rand(1, 9);
        $_SESSION['captcha_ans'] = $a + $b;
        $_SESSION['captcha_text'] = "$a + $b";
        
    } elseif ($action === 'login') {
        $stmt = $pdo->prepare("SELECT id, password, first_name FROM clients WHERE login = ?");
        $stmt->execute([$login]);
        $c = $stmt->fetch();
        if ($c && password_verify($password, $c['password'])) {
            $_SESSION['client_id'] = $c['id'];
            $_SESSION['client_name'] = $c['first_name'];
            header('Location: profile.php'); exit;
        } else {
            $errorHandler->addError('auth', 'Неверный логин или пароль');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $is_reg ? 'Регистрация' : 'Вход' ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        input.error { border: 2px solid #d9534f !important; background-color: #fff5f5; }
        .message-error ul { color: #d9534f; background: #fee2e2; padding: 10px; border-radius: 8px; margin: 10px 0; list-style: inside; }
    </style>
</head>
<body>
<div class="container auth-wrap">
    <h2><?= $is_reg ? 'Создать аккаунт' : 'Вход в кабинет' ?></h2>
    
    <?php $errorHandler->displayErrors(); $errorHandler->displaySuccess(); ?>

    <form method="POST" class="auth-form">
        <input type="hidden" name="action" value="<?= $is_reg ? 'register' : 'login' ?>">
        
        <label>Логин: <input type="text" name="login" value="<?= htmlspecialchars($_POST['login'] ?? '') ?>" class="<?= $errorHandler->getError('login') ? 'error' : '' ?>" required></label>
        
        <label>Пароль: <input type="password" name="password" class="<?= $errorHandler->getError('password') ? 'error' : '' ?>" required></label>
        
        <?php if($is_reg): ?>
        <label>Email: <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" class="<?= $errorHandler->getError('email') ? 'error' : '' ?>" required></label>
        <label>Капча: <strong><?= $_SESSION['captcha_text'] ?></strong> = ? <input type="number" name="captcha" class="<?= $errorHandler->getError('captcha') ? 'error' : '' ?>" required></label>
        <?php endif; ?>
        
        <button type="submit"><?= $is_reg ? 'Зарегистрироваться' : 'Войти' ?></button>
    </form>
    <a href="?action=<?= $is_reg ? 'login' : 'register' ?>" style="display:block; margin-top:15px; text-align:center; color:var(--primary); text-decoration:none;">
        <?= $is_reg ? 'Уже есть аккаунт? Войти' : 'Нет аккаунта? Регистрация' ?>
    </a>
</div>
</body>
</html>