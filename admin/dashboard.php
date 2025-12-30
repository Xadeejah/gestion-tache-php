<?php
session_start();
require "../config/db.php";
if($_SESSION['user']['role']!='admin') die("Accès refusé");

$nb_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$nb_tasks = $pdo->query("SELECT COUNT(*) FROM tasks")->fetchColumn();
$nb_done  = $pdo->query("SELECT COUNT(*) FROM tasks WHERE status='terminee'")->fetchColumn();
$nb_todo  = $nb_tasks - $nb_done;
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<h3>Dashboard Admin</h3>
<div class="row">
<div class="col-md-3 mb-3"><div class="card text-white bg-primary"><div class="card-body"><h5 class="card-title">Utilisateurs</h5><p class="card-text fs-4"><?= $nb_users ?></p></div></div></div>
<div class="col-md-3 mb-3"><div class="card text-white bg-success"><div class="card-body"><h5 class="card-title">Tâches terminées</h5><p class="card-text fs-4"><?= $nb_done ?></p></div></div></div>
<div class="col-md-3 mb-3"><div class="card text-white bg-warning"><div class="card-body"><h5 class="card-title">Tâches en cours</h5><p class="card-text fs-4"><?= $nb_todo ?></p></div></div></div>
<div class="col-md-3 mb-3"><div class="card text-white bg-info"><div class="card-body"><h5 class="card-title">Tâches totales</h5><p class="card-text fs-4"><?= $nb_tasks ?></p></div></div></div>
</div>
<a class="btn btn-secondary mt-3" href="../index.php">Retour</a>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
