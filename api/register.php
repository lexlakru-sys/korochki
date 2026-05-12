<?php
require_once '../db.php';

$login = $_POST['login'];
$pass = $_POST['password'];
$fullname = $_POST['fullname'];
$phone = $_POST['phone'];
$email = $_POST['email'];

// Проверки
if (!preg_match('/^[A-Za-z0-9]{6,}$/', $login)) die(json_encode(['error' => 'Логин неверный']));
if (strlen($pass) < 8) die(json_encode(['error' => 'Пароль короткий']));
if (!preg_match('/^[А-Яа-яЁё\s]+$/u', $fullname)) die(json_encode(['error' => 'ФИО только буквы']));
if (!preg_match('/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $phone)) die(json_encode(['error' => 'Телефон 8(XXX)XXX-XX-XX']));
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) die(json_encode(['error' => 'Email неверный']));

// Проверка уникальности логина
$stmt = $pdo->prepare("SELECT id FROM users WHERE login = ?");
$stmt->execute([$login]);
if ($stmt->fetch()) die(json_encode(['error' => 'Логин занят']));

// Хешируем пароль
$hash = password_hash($pass, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO users (login, password_hash, full_name, phone, email) VALUES (?,?,?,?,?)");
$stmt->execute([$login, $hash, $fullname, $phone, $email]);

echo json_encode(['success' => true]);
?>