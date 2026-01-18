<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Novo Compromisso</title>
</head>


<body>
  <h1>Novo Compromisso</h1>
  <form action="salvar.php" method="post">
    <input type="text" name="titulo" placeholder="Título" required>
    <input type="date" name="data" required>
    <input type="time" name="hora" required>
    <button>Salvar</button>
  </form>
  <a href="index.php">Voltar</a>
</body>

</html>