<?php
require 'db.php';

$stmt = $pdo->query("SELECT * FROM compromissos ORDER BY data, hora");
$compromissos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<?php
session_start();
if (!isset($_SESSION['agenda'])) {
  $_SESSION['agenda'] = [];
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Agenda</title>
</head>

<body>
  <h1>Minha Agenda</h1>
  <a href="adicionar.php">+ Novo Compromisso</a>

  <ul>
    <?php foreach($_SESSION['agenda'] as $index => $item): ?>
    <li>
      <strong><?= $item['titulo'] ?></strong><br>
      <span><?= $item['data'] ?> • <?= $item['hora'] ?></span>

      <a href="excluir.php?id=<?= $index ?>" class="excluir">🗑</a>
    </li>
    <?php endforeach; ?>
  </ul>

</body>

</html>