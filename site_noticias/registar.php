<?php
include 'db.php';
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registar'])) {
    $nomeCompleto = $_POST['nome_completo'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $confirmarSenha = $_POST['confirmar_senha'];
    $message = registarUtilizador($conexao, $nomeCompleto, $username, $email, $senha, $confirmarSenha);
}
?>


<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Login</title>
  <link rel="stylesheet" href="styl.css" />
</head>
<body>

  <div class="navbar">
    <a href="index.php"><img src="img/Group 1.png" alt="imagem_de_logo" class="imagem_de_logo"></a>
    <div class="efeite">
    <a href="ultimahora.php">Última Hora</a>
    <a href="analisescriminais.php">Análises Criminais</a>
    <a href="sugestoesdecasos.php">Sugestões de Casos</a>
    <a href="sobre.php">Sobre</a>
    <a href="crimes.php">Artigos</a>
    </div>
    <a href="login.php"><button class="glow-on-hover">Login</button></a>

    <div class="barra-de-pesquisa">
      <form action="pesquisa.php" method="GET" class="barra-de-pesquisa">
      <img src="img/lupa.png" alt="lupa" class="lupa"> <input type="text" name="q" placeholder="" class="input-barra">
      </form>
    </div>
  </div>

  <div class="container-registar">
        <h1 class="sobre">Registar</h1>
        <p class="message"><?= $message ?></p>
        <div>
<form method="post"> 
                <input class="login" type="email" name="email" placeholder="E-mail" required>
                <input class="login" type="password" name="senha" placeholder="Palavra-passe" required>
                <input class="login" type="password" name="confirmar_senha" placeholder="Confirmar palavra-passe" required>
                <input class="login" type="text" name="nome_completo" placeholder="Nome completo" required>
                <input class="login" type="username" name="username" placeholder="Nome de Utilizador" required>
                <br>
                <button type="submit" name="registar" class="conta">Criar Conta</button>
            </form>
            <br>
            <p class="texto">------------------------------- OU -------------------------------</p>
            <br>
            <img src="img/Google.png" alt="google">
            <br><br>
            <p class="registar">Já tens conta? <a href="login.php">Login.</a></p>
             </div>
    </div>