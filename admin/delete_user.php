<?php
session_start();
require "../config/db.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
    die("Accès refusé");
}

$id = $_GET['id'];

// Supprimer d'abord les tâches de l'utilisateur
$stmt = $pdo->prepare("DELETE FROM tasks WHERE user_id = ?");
$stmt->execute([$id]);

// Supprimer l'utilisateur
$stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
$stmt->execute([$id]);

header("Location: users.php");
exit;
