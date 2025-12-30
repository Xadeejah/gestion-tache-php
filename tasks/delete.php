<?php
session_start();
require "../config/db.php";

if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

$user = $_SESSION['user'];
$id = $_GET['id'];

if ($user['role'] == 'admin') {
    // Admin : suppression libre
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
    $stmt->execute([$id]);
} else {
    // Utilisateur : seulement ses tâches
    $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user['id']]);
}

header("Location: list.php");
exit;
