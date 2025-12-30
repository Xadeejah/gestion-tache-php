<?php
session_start();
require "../config/db.php";
if($_POST){
    $sql = "INSERT INTO tasks (title, description, user_id) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$_POST['title'], $_POST['description'], $_SESSION['user']['id']]);
    header("Location: list.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Ajouter Tâche</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-body">
            <h4>Ajouter une tâche</h4>
            <form method="post">
                <div class="mb-3">
                    <input type="text" name="title" class="form-control" placeholder="Titre" required>
                </div>
                <div class="mb-3">
                    <textarea name="description" class="form-control" placeholder="Description"></textarea>
                </div>
                <button class="btn btn-success">Ajouter</button>
                <a class="btn btn-secondary" href="list.php">Annuler</a>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
