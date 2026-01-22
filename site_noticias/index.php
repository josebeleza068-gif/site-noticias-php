<?php
include 'db.php';

// Buscar os 1 artigos mais recentes
$artigos = $conexao->query("SELECT * FROM artigos ORDER BY data_publicacao DESC LIMIT 1");

// Buscar as 2 notícias mais recentes
$noticias = $conexao->query("SELECT * FROM noticias ORDER BY data_publicacao DESC LIMIT 2");
?>

<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Página Inicial</title>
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

  <h1>Artigos Recentes</h1>
  <div class="artigosrecentes">
  <?php while ($artigo = $artigos->fetch_assoc()): ?>
    <div class="artigos-conteudo">
      <p class="subtitulo"><?= htmlspecialchars($artigo['titulo']) ?></p>
      <p class="texto"><?= nl2br($artigo['conteudo']) ?></p>
    </div>
    <?php if (!empty($artigo['imagem'])): ?>
      <div class="artigos-imagem">
        <img src="img/<?= htmlspecialchars($artigo['imagem']) ?>" alt="Imagem do artigo" class="imagem-artigo" />
      </div>
    <?php endif; ?>
  <?php endwhile; ?>
</div>

  <h1>Última Hora</h1>
  <div class="ultima-hora">
  <?php
$indice = 0;
while ($noticia = $noticias->fetch_assoc()):
  $indice++;
  $imagemDireita = ($indice === 2); // Só a segunda notícia com imagem à direita
?>
  <div class="noticia-recente <?= $imagemDireita ? 'imagem-direita' : '' ?>">
    <?php if (!$imagemDireita && !empty($noticia['imagem'])): ?>
      <div class="noticia-imagem">
        <img src="img/<?= htmlspecialchars($noticia['imagem']) ?>" alt="Imagem da notícia" class="imagem-noticia" />
      </div>
    <?php endif; ?>

    <div class="<?= $imagemDireita ? 'ultima-conteudo-2' : 'ultima-conteudo-1' ?>">
      <p class="<?= $imagemDireita ? 'subtitulo-2' : 'subtitulo-1' ?>"><?= htmlspecialchars($noticia['titulo']) ?></p>
      <p class="<?= $imagemDireita ? 'texto-2' : 'texto-1' ?>"><?= nl2br($noticia['conteudo']) ?></p>
    </div>

    <?php if ($imagemDireita && !empty($noticia['imagem'])): ?>
      <div class="ultima-imagem-2">
        <img src="img/<?= htmlspecialchars($noticia['imagem']) ?>" alt="Imagem da notícia" class="imagem-noticia" />
      </div>
    <?php endif; ?>
  </div>
<?php endwhile; ?>
</div>

</body>
</html>