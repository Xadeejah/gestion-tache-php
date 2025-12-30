<?php
session_start();
require "../config/db.php";
if($_SESSION['user']['role']!='admin') die("Accès refusé");

$users = $pdo->query("SELECT * FROM users")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Gestion Utilisateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h3>Utilisateurs</h3>
    <a class="btn btn-success mb-2" href="add_user.php">Ajouter un utilisateur</a>
    <table class="table table-striped">
        <thead class="table-dark">
            <tr>
                <th>Nom</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($users as $u): ?>
            <tr>
                <td><?= $u['username'] ?></td>
                <td><?= $u['role'] ?></td>
                <td>
                    <a class="btn btn-sm btn-primary" href="edit_user.php?id=<?= $u['id'] ?>">Modifier</a>
                    <a class="btn btn-sm btn-danger" href="delete_user.php?id=<?= $u['id'] ?>">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <a class="btn btn-secondary" href="../index.php">Retour</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
