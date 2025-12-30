<?php
session_start();
require "../config/db.php";
if($_SESSION['user']['role']!='admin') die("Accès refusé");

if($_POST){
    $sql = "INSERT INTO users (username,password,role) VALUES (?,?,?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['username'], sha1($_POST['password']), $_POST['role']]);
    header("Location: users.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ajouter Utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-body">
            <h4>Ajouter un utilisateur</h4>
            <form method="post">
                <div class="mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Nom utilisateur" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Mot de passe" required>
                </div>
                <div class="mb-3">
                    <select name="role" class="form-select">
                        <option value="user">Utilisateur</option>
                        <option value="admin">Administrateur</option>
                    </select>
                </div>
                <button class="btn btn-success">Ajouter</button>
                <a class="btn btn-secondary" href="users.php">Annuler</a>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
