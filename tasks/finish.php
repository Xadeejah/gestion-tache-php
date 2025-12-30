<?php
session_start();
require "../config/db.php";

$id = $_GET['id'];
$sql = "UPDATE tasks SET status='terminee' WHERE id=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

header("Location: list.php");
