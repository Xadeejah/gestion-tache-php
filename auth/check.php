<?php
session_start();
require "../config/db.php";

$username = $_POST['username'];
$password = sha1($_POST['password']);

$sql = "SELECT * FROM users WHERE username=? AND password=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$username,$password]);
$user = $stmt->fetch();

if($user){
    $_SESSION['user'] = $user;
    header("Location: ../index.php");
} else {
    echo "Login ou mot de passe incorrect";
}
