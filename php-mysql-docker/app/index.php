<?php include 'config.php'; ?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Usuários</title>
</head>
<body>
  <h1>Cadastro de Usuários</h1>

  <form method="POST" action="">
    <label>Nome:</label><br>
    <input type="text" name="name" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <input type="submit" value="Enviar">
  </form>

  <hr>

  <?php
  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      $name = $_POST['name'];
      $email = $_POST['email'];

      $stmt = $conn->prepare("INSERT INTO users (name, email) VALUES (?, ?)");
      $stmt->bind_param("ss", $name, $email);
      if ($stmt->execute()) {
          echo "<p>Usuário cadastrado com sucesso!</p>";
      } else {
          echo "<p>Erro ao cadastrar: " . $conn->error . "</p>";
      }
  }

  echo "<h2>Usuários cadastrados:</h2>";

  $result = $conn->query("SELECT * FROM users ORDER BY id DESC");
  if ($result->num_rows > 0) {
      echo "<ul>";
      while ($row = $result->fetch_assoc()) {
          echo "<li><b>{$row['name']}</b> ({$row['email']})</li>";
      }
      echo "</ul>";
  } else {
      echo "<p>Nenhum usuário cadastrado.</p>";
  }

  $conn->close();
  ?>
</body>
</html>
