<?php
session_start();
require_once '../db.php';
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) die(json_encode(['error']));
$app_id = $_POST['app_id'];
$status = $_POST['status'];
$stmt = $pdo->prepare("UPDATE applications SET status = ? WHERE id = ?");
$stmt->execute([$status, $app_id]);
echo json_encode(['success' => true]);
?>