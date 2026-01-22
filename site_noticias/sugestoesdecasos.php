<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Sugestões de Casos</title>
  <link rel="stylesheet" href="styl.css" />
</head>
<body>

  <div class="navbar">
    <a href="index.php"><img src="img/Group 1.png" alt="imagem_de_logo" class="imagem_de_logo"></a>
    <div class="efeite">
    <a href="ultimahora.php">Última Hora</a>
    <a href="analisescriminais.php">Análises Criminais</a>
    <a href="sugestoesdecasos.php" class="titulo">Sugestões de Casos</a>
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

<p class="sugestao-titulo">Sugestões de Casos</p>
<p class="sugestao-subtitulo">Tens um caso de true crime que gostavas de ver no nosso site?</p>
<p class="sugestao-texto">Envia-nos a tua sugestão! Pode ser um crime famoso, pouco conhecido ou ainda por resolver.</p>

<div class="sugestao-de-caso">
  <form action="guardarsugestao.php" method="POST">
    <input class="sugestao" type="text" name="nome_caso" placeholder="Nome do Caso (Opcional)">
    <input class="sugestao" type="date" name="data_caso" placeholder="Data (DD/MM/AAAA)" required>
    <input class="sugestao" type="text" name="local_caso" placeholder="Local aproximado" required>
    <textarea class="descricao" name="descricao" placeholder="Breve descrição do caso" required></textarea>
    <input type="submit" value="Enviar Sugestão">
  </form>
</div>

  </body>
</html>