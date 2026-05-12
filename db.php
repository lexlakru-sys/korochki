<?php
// db.php - подключение к базе данных
$host = 'localhost';     // обычно localhost
$dbname = 'korochki';    // имя твоей базы
$user = 'root';          // твой логин от БД (на хостинге другой)
$pass = '';              // твой пароль от БД

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Ошибка БД: " . $e->getMessage());
}
?>