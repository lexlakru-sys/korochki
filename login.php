<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h2>Вход</h2>
    <form id="loginForm">
        <input type="text" name="login" placeholder="Логин" required>
        <input type="password" name="password" placeholder="Пароль" required>
        <button type="submit">Войти</button>
    </form>
    <p>Нет аккаунта? <a href="register.php">Регистрация</a></p>
</div>
<div id="toast" class="toast"></div>
<script src="js/main.js"></script>
<script>
    document.getElementById('loginForm').onsubmit = async (e) => {
        e.preventDefault();
        let formData = new FormData(e.target);
        let response = await fetch('api/login.php', { method: 'POST', body: formData });
        let result = await response.json();
        if (result.error) showToast(result.error, 'red');
        else {
            if (result.admin) location.href = 'admin.php';
            else location.href = 'dashboard.php';
        }
    };
</script>
</body>
</html>