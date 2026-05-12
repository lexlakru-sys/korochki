<?php
session_start();
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ панель</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h2>Все заявки</h2>
    <a href="logout.php">Выйти</a>
    <table border="1">
        <thead><tr><th>ID</th><th>Пользователь</th><th>Курс</th><th>Дата</th><th>Оплата</th><th>Статус</th><th>Действие</th></tr></thead>
        <tbody id="adminTable"></tbody>
    </table>
</div>
<script src="js/main.js"></script>
<script>
    async function loadAll() {
        let res = await fetch('api/get_apps.php?all=1');
        let apps = await res.json();
        let html = '';
        for (let app of apps) {
            html += `<tr>
                <td>${app.id}</td>
                <td>${app.full_name} (${app.login})</td>
                <td>${app.course_name}</td>
                <td>${app.start_date}</td>
                <td>${app.payment_method}</td>
                <td>${app.status}</td>
                <td>
                    <select id="status_${app.id}">
                        <option value="new" ${app.status=='new'?'selected':''}>Новая</option>
                        <option value="in_progress" ${app.status=='in_progress'?'selected':''}>Идёт обучение</option>
                        <option value="completed" ${app.status=='completed'?'selected':''}>Обучение завершено</option>
                    </select>
                    <button onclick="updateStatus(${app.id})">Изменить</button>
                </td>
            </tr>`;
        }
        document.getElementById('adminTable').innerHTML = html;
    }
    async function updateStatus(appId) {
        let status = document.getElementById(`status_${appId}`).value;
        let res = await fetch('api/admin_update.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `app_id=${appId}&status=${status}`
        });
        let data = await res.json();
        if (data.success) loadAll();
    }
    loadAll();
</script>
</body>
</html>