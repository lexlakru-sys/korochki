<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<div class="container">
    <h2>Регистрация</h2>
    <form id="registerForm">
        <input type="text" name="login" placeholder="Логин (латиница+цифры, мин 6)" pattern="[A-Za-z0-9]{6,}" required>
        <input type="password" name="password" placeholder="Пароль (мин 8)" minlength="8" required>
        <input type="text" name="fullname" placeholder="ФИО (только буквы и пробелы)" pattern="[А-Яа-яЁё\s]+" required>
        <input type="tel" name="phone" placeholder="Телефон 8(912)345-67-89" pattern="8\(\d{3}\)\d{3}-\d{2}-\d{2}" required>
        <input type="email" name="email" placeholder="Email" required>
        <button type="submit">Создать пользователя</button>
    </form>
    <p>Уже зарегистрированы? <a href="login.php">Войти</a></p>
</div>
<div id="toast" class="toast"></div>
<script src="js/main.js"></script>
<script>
    // отправка формы без перезагрузки
    document.getElementById('registerForm').onsubmit = async (e) => {
        e.preventDefault();
        let formData = new FormData(e.target);
        let response = await fetch('api/register.php', { method: 'POST', body: formData });
        let result = await response.json();
        if (result.error) showToast(result.error, 'red');
        else { showToast('Успешно! Войдите', 'green'); setTimeout(() => location.href='login.php', 1500); }
    };
</script>
</body>
</html>