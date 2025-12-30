<?php
session_start();
require "../config/db.php";
$user = $_SESSION['user'];

if($user['role']=='admin'){
    $stmt = $pdo->query("SELECT tasks.*, users.username FROM tasks JOIN users ON users.id = tasks.user_id");
} else {
    $stmt = $pdo->prepare("SELECT * FROM tasks WHERE user_id=?");
    $stmt->execute([$user['id']]);
}
$tasks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>Mes Tâches</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<h3>Liste des tâches</h3>
<a class="btn btn-success mb-2" href="add.php">Ajouter une tâche</a>
<table class="table table-striped">
<thead class="table-dark">
<tr>
<th>Titre</th>
<th>Statut</th>
<th>Utilisateur</th>
<th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach($tasks as $t): ?>
<tr>
<td><?= $t['title'] ?></td>
<td><span class="badge <?= $t['status']=='terminee'?'bg-success':'bg-warning' ?>"><?= $t['status'] ?></span></td>
<td><?= $user['role']=='admin'? $t['username']:$user['username'] ?></td>
<td>
<a class="btn btn-sm btn-primary" href="edit.php?id=<?= $t['id'] ?>">Modifier</a>
<a class="btn btn-sm btn-danger" href="delete.php?id=<?= $t['id'] ?>">Supprimer</a>
<?php if($t['status'] != 'terminee'): ?>
<a class="btn btn-sm btn-success" href="finish.php?id=<?= $t['id'] ?>">Terminer</a>
<?php endif; ?>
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
