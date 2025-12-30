
<?php
session_start();
require "../config/db.php";

if ($_POST) {
    $sql = "INSERT INTO tasks (title, description, user_id)
            VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $_POST['title'],
        $_POST['description'],
        $_SESSION['user']['id']
    ]);
    header("Location: list.php");
}
?>
<form method="post">
  <div class="champ">
    <label for="titre">Titre</label>
    <input type="text" id="titre" name="title" placeholder="Entrez le titre" required>
  </div>

  <div class="champ">
    <label for="description">Description</label>
    <textarea id="description" name="description" placeholder="Entrez la description" required></textarea>
  </div>

  <?php if (!empty($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin'): ?>
    <div class="champ">
      <label for="status">Statut</label>
      <select id="status" name="status" required>
        <option value="pending">En attente</option>
        <option value="in_progress">En cours</option>
        <option value="done">Terminée</option>
      </select>
    </div>
  <?php endif; ?>

  <button type="submit">Ajouter</button>
</form>

<style>
    body {
  background-color: #f4f6f8;
  font-family: Arial, sans-serif;
}

.task-form {
  width: 400px;
  margin: 50px auto;
  background: #ffffff;
  padding: 25px;
  border-radius: 10px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
}

.champ {
  display: flex;
  flex-direction: column;
  margin-bottom: 15px;
}

label {
  font-weight: 600;
  margin-bottom: 6px;
  color: #333;
}

input,
textarea,
select {
  padding: 10px;
  border-radius: 6px;
  border: 1px solid #ccc;
  font-size: 14px;
}

input:focus,
textarea:focus,
select:focus {
  outline: none;
  border-color: #4f46e5;
}

textarea {
  min-height: 90px;
  resize: vertical;
}

.btn {
  margin-top: 10px;
  padding: 12px;
  background-color: #4f46e5;
  color: #fff;
  border: none;
  border-radius: 6px;
  font-size: 15px;
  cursor: pointer;
}

.btn:hover {
  background-color: #4338ca;
}

</style>