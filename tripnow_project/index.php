<?php
// TripNow - index.php
require_once 'destinations.php';
$destinations = get_destinations();
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>TripNow — Descubra seu próximo destino</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="site-header">
    <div class="container">
      <h1>TripNow</h1>
      <p class="tagline">Descubra destinos, planeje roteiros e inspire sua próxima viagem.</p>
      <nav>
        <a href="index.php" class="nav-link">Início</a>
        <a href="admin.php" class="nav-link">Criar destino</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <section class="controls">
      <input id="search" placeholder="Buscar destino, país ou atividade..." />
      <select id="region">
        <option value="">Todas as regiões</option>
      </select>
      <button id="random">Destino aleatório</button>
    </section>

    <section id="grid" class="grid">
      <?php foreach($destinations as $d): ?>
        <article class="card" data-region="<?=htmlspecialchars($d['region'])?>" data-name="<?=htmlspecialchars($d['title'])?>">
          <img src="<?=htmlspecialchars($d['image'])?>" alt="<?=htmlspecialchars($d['title'])?>" class="thumb" />
          <h3><?=htmlspecialchars($d['title'])?></h3>
          <p class="meta"><?=$d['country']?> • <?=$d['region']?></p>
          <p class="price"><?=$d['duration']?> dias • <?=$d['price']?></p>
          <a class="btn" href="destination.php?id=<?=$d['id']?>">Ver roteiro</a>
        </article>
      <?php endforeach; ?>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <p>TripNow © <?=date("Y")?> — Projeto acadêmico</p>
    </div>
  </footer>

  <script>
    const DESTINATIONS = <?php echo json_encode($destinations, JSON_HEX_TAG); ?>;
  </script>
  <script src="script.js"></script>
</body>
</html>
