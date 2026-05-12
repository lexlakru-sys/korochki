<?php
session_start();
require_once '../db.php';
if (!isset($_SESSION['user_id'])) die(json_encode(['error']));
$app_id = $_POST['app_id'];
$review = $_POST['review'];
$stmt = $pdo->prepare("UPDATE applications SET review = ? WHERE id = ? AND user_id = ?");
$stmt->execute([$review, $app_id, $_SESSION['user_id']]);
echo json_encode(['success' => true]);
?>