<?php include 'header.php';
$msg_sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['email'])) {
    $to = 'info@vision-optic.ru';
    $subject = 'Заявка с сайта Оптика Vision';
    $body = "Имя: {$_POST['name']}\nТелефон: {$_POST['phone']}\nEmail: {$_POST['email']}\n\nСообщение:\n{$_POST['message']}";
    $headers = "From: {$_POST['email']}\r\nReply-To: {$_POST['email']}";
    if (@mail($to, $subject, $body, $headers)) $msg_sent = true;
}
?>
<div class="contacts-wrapper">
    <div class="contact-form-section">
        <h2>📩 Напишите нам</h2>
        <?php if ($msg_sent): ?>
            <div class="alert success">✅ Сообщение отправлено! Мы свяжемся с вами в ближайшее время.</div>
        <?php else: ?>
            <form method="POST" class="contact-form">
                <div class="form-group">
                    <label for="name">Ваше имя</label>
                    <input type="text" id="name" name="name" required placeholder="Иван Иванов">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required placeholder="ivan@example.com">
                </div>
                <div class="form-group">
                    <label for="phone">Телефон</label>
                    <input type="tel" id="phone" name="phone" placeholder="+7 (999) 000-00-00">
                </div>
                <div class="form-group">
                    <label for="message">Сообщение</label>
                    <textarea id="message" name="message" rows="5" required placeholder="Опишите ваш вопрос или пожелания..."></textarea>
                </div>
                <button type="submit" class="btn-submit">Отправить сообщение</button>
            </form>
        <?php endif; ?>
    </div>

    <div class="contact-info-section">
        <h2>📍 Наши контакты</h2>
        <div class="info-card">
            <h3>🏢 Центральный салон</h3>
            <p><strong>Адрес:</strong> г. Москва, ул. Оптическая, д. 15</p>
            <p><strong>Телефон:</strong> +7 (800) 100-20-30</p>
            <p><strong>Email:</strong> info@vision-optic.ru</p>
            <p><strong>Часы работы:</strong> Пн-Вс: 09:00 - 21:00</p>
        </div>
        <div class="info-card">
            <h3>🚇 Как добраться</h3>
            <p>м. Парк Культуры, 5 минут пешком</p>
            <p>Ориентир: здание с синей вывеской "Оптика Vision"</p>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>