<?php
session_start();
require_once '../db.php';
if (!isset($_SESSION['user_id'])) die(json_encode(['error']));
$user_id = $_SESSION['user_id'];
$course = $_POST['course_name'];
$date = $_POST['start_date'];
$payment = $_POST['payment_method'];
$stmt = $pdo->prepare("INSERT INTO applications (user_id, course_name, start_date, payment_method) VALUES (?,?,?,?)");
$stmt->execute([$user_id, $course, $date, $payment]);
echo json_encode(['success' => true]);
?>