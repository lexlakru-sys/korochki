<?php
session_start();
require_once '../db.php';

$login = $_POST['login'];
$pass = $_POST['password'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
$stmt->execute([$login]);
$user = $stmt->fetch();

if ($user && password_verify($pass, $user['password_hash'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['is_admin'] = $user['is_admin'];
    echo json_encode(['success' => true, 'admin' => $user['is_admin']]);
} else {
    echo json_encode(['error' => 'Неверный логин или пароль']);
}
?>