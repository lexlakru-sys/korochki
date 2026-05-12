<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Мои заявки</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h2>Мои заявки</h2>
    <a href="new_app.php" class="btn">+ Новая заявка</a>
    <a href="logout.php" class="btn logout">Выйти</a>
    <table border="1">
        <thead><tr><th>Курс</th><th>Дата</th><th>Оплата</th><th>Статус</th><th>Дата подачи</th><th>Отзыв</th></tr></thead>
        <tbody id="appsTable"></tbody>
    </table>
</div>
<div id="toast" class="toast"></div>
<script src="js/main.js"></script>
<script>
    async function loadApps() {
        let res = await fetch('api/get_apps.php');
        let apps = await res.json();
        let html = '';
        for (let app of apps) {
            html += `<tr>
                <td>${app.course_name}</td>
                <td>${app.start_date}</td>
                <td>${app.payment_method == 'cash' ? 'Наличные' : 'Перевод по номеру'}</td>
                <td>${app.status}</td>
                <td>${app.created_at}</td>
                <td>
                    <textarea id="review_${app.id}" placeholder="Отзыв">${app.review || ''}</textarea>
                    <button onclick="sendReview(${app.id})">Отправить</button>
                </td>
            </tr>`;
        }
        document.getElementById('appsTable').innerHTML = html;
    }
    async function sendReview(appId) {
        let review = document.getElementById(`review_${appId}`).value;
        let res = await fetch('api/add_review.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `app_id=${appId}&review=${encodeURIComponent(review)}`
        });
        let data = await res.json();
        if (data.success) showToast('Отзыв сохранён', 'green');
        else showToast('Ошибка', 'red');
    }
    loadApps();
</script>
</body>
</html>