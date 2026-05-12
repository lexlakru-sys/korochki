<?php
session_start();
if (!isset($_SESSION['user_id'])) header('Location: login.php');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новая заявка</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h2>Новая заявка</h2>
    <form id="appForm">
        <input type="text" name="course_name" placeholder="Название курса" required>
        <input type="date" name="start_date" required>
        <select name="payment_method">
            <option value="cash">Наличные</option>
            <option value="phone_transfer">Перевод по номеру телефона</option>
        </select>
        <button type="submit">Отправить</button>
    </form>
    <a href="dashboard.php">← Назад</a>
</div>
<div id="toast" class="toast"></div>
<script src="js/main.js"></script>
<script>
    document.getElementById('appForm').onsubmit = async (e) => {
        e.preventDefault();
        let formData = new FormData(e.target);
        let res = await fetch('api/add_app.php', { method: 'POST', body: formData });
        let data = await res.json();
        if (data.success) {
            showToast('Заявка отправлена', 'green');
            setTimeout(() => location.href='dashboard.php', 1000);
        } else showToast('Ошибка', 'red');
    };
</script>
</body>
</html>