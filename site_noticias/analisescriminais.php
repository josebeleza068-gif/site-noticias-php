<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Análises Criminais</title>
  <link rel="stylesheet" href="styl.css" />
</head>
<body>

  <div class="navbar">
    <a href="index.php"><img src="img/Group 1.png" alt="imagem_de_logo" class="imagem_de_logo"></a>
    <div class="efeite">
    <a href="ultimahora.php">Última Hora</a>
    <a href="analisescriminais.php" class="titulo">Análises Criminais</a>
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

  <h1>Análises Criminais</h1>

  
  <a href="ted-bundy.php" class="ted-pequeno">Ted Bundy</a>
  <a href="jeffrey-dahmer.php" class="jeffrey-dahmer">Jeffrey Dahmer</a>
  <a href="johnWayne-gacy.php" class="john-wayne-gacy">JohnWayne Gacy</a>
  <br><br>
  <div class="imagem-analizada">
  <a href="ted-bundy.php"><img src="img/ted-pequeno.png" alt="ted-pequeno"></a>
  <a href="jeffrey-dahmer.php"><img src="img/Jeffrey-Dahmer.png" alt="Jeffrey-Dahmer"></a>
  <a href="johnWayne-gacy.php"><img src="img/John-Wayne-Gacy.png" alt="John-Wayne-Gacy"></a>
  </div>
  
</body>
</html>