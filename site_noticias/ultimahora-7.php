<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Última Hora</title>
  <link rel="stylesheet" href="styl.css" />
</head>
<body>

  <div class="navbar">
    <a href="index.php"><img src="img/Group 1.png" alt="imagem_de_logo" class="imagem_de_logo"></a>
    <div class="efeite">
    <a href="ultimahora.php" class="titulo">Última Hora</a>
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

    <div class="dias">
    <a href="ultimahora.php">Hoje</a>
    <a href="ultimahora-7.php" class="filtro">Últimos 7 dias</a>
    <a href="ultimahora-mes.php">Último mês</a>
    </div>
    
    <h1>Ultimos 7 dias</h1>

    <p class="foi">Hoje</p>

    <div class="noticia-1">
     <div class="noticia-recente">
    <div class="noticia-1-imagem">
      <img src="img/Monica.png" alt="Monica" class="monica" />
    </div>
    <div class="noticia-1-conteodo">
      <p class="subtitulo-2">Mónica Silva queria parte da fortuna <br /> de Fernando Valente</p>
      <p class="texto-2">
        Depoimento de sobrinha da grávida de Murtosa é determinante <br />
        para absolvição de empresário. A sobrinha de Mónica <br /> 
        confirmou aos juízes e jurados que a tia sabia que Fernando <br />
        Valente não era o pai da criança que ela esperava. O depoimento <br />
        da adolescente acabou por ser determinante em tribunal para <br />
        lançar a dúvida.
      </p>
    </div>
    </div>
    </div>
     <br>
    <div class="noticia-2">
     <div class="noticia-recente">
    <div class= "noticia-2-imagem">
      <img src="img/local.png" alt="local" class="local"/>
    </div>
    <div class="noticia-2-conteodo">
      <p class="subtitulo-2">Local usa Chatgpt para criar um site</p>
      <p class="texto-2">
        O jovem José Pereira de 24 anos, que preferiu não se identificar, <br />
        lançou um site sobre crimes reais usando inteligência artificial. <br />
        Com ajuda do ChatGPT, ele escreve e organiza casos famosos e <br />
        obscuros, misturando tecnologia com investigação criminal. O <br />
        projeto já atrai centenas de curiosos e fãs do gênero.
      </p>
    </div>
    </div>
    </div>

    <p class="foi">Ontem</p>

    <div class="noticia-3">
     <div class="noticia-recente">
    <div class="noticia-3-imagem">
      <img src="img/So-cabeca.png" alt="So-cabeca" class="so-cabeca"/>
    </div>
    <div class="noticia-3-conteodo">
      <p class="subtitulo-2">Homem decapitado encontrado em Lisboa</p>
      <p class="texto-2">
        Bom dia! Uma cena chocante foi registrada nesta madrugada no<br>
        centro de Lisboa. Um homem foi encontrado decapitado no Pátio <br> 
        Salema, e o alerta foi feito às 6h00 à Polícia de Segurança <br>
        Pública (PSP). As autoridades já estão no local investigando o <br>
        caso, que tem causado grande comoção na região.
      </p>
    </div>
    </div>
    </div>
    
    </body>
</html>