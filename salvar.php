<?php
require 'db.php';

$titulo = $_POST['titulo'];
$data   = $_POST['data'];
$hora   = $_POST['hora'];

$sql = "INSERT INTO compromissos (titulo, data, hora) 
        VALUES (:titulo, :data, :hora)";

$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':titulo' => $titulo,
    ':data'   => $data,
    ':hora'   => $hora
]);

header("Location: index.php");
