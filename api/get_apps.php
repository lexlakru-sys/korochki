<?php
session_start();
require_once '../db.php';
if (!isset($_SESSION['user_id'])) die(json_encode([]));
$stmt = $pdo->prepare("SELECT * FROM applications WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>