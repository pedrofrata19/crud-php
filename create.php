<?php
require 'conexao.php';

if($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = $_POST['nome'];
    $email = $_POST['email'];

    $sql = "INSERT INTO usuarios(nome, email) VALUES (:nome, :email)";
    $stmt = $pdo->prepare($sql);
    $stmt ->bindParam(':nome', $nome);
    $stmt ->bindParam(':email', $email);

    if($stmt->execute()) {
        echo "Usuário cadastrado com sucesso!";
    } else {
        echo "Erro ao cadastrar";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD - Usuarios</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
    <form method="POST" action="create.php">
        <div class="banner">
            <img src="img/spotify.png" alt="Logo do Spotify">
            <h2>Spotify</h2>
        </div>
        
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" placeholder="Seu nome" required>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" placeholder="email@gmail.com" required>
        
        <button type="submit">Cadastrar</button>
    </form>
</div>
</body>
</html>