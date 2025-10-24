<?php
require_once 'destinations.php';
$destinations = get_destinations();
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$dest = null;
foreach($destinations as $d){
    if($d['id'] === $id){ $dest = $d; break;}
}
if(!$dest){
    header("HTTP/1.0 404 Not Found");
    echo "Destino não encontrado.";
    exit;
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title><?=htmlspecialchars($dest['title'])?> — TripNow</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="site-header">
    <div class="container">
      <h1><a href="index.php">TripNow</a></h1>
    </div>
  </header>

  <main class="container detail">
    <img src="<?=htmlspecialchars($dest['image'])?>" alt="<?=htmlspecialchars($dest['title'])?>" class="detail-img" />
    <div class="detail-info">
      <h2><?=htmlspecialchars($dest['title'])?></h2>
      <p class="meta"><?=$dest['country']?> • <?=$dest['region']?></p>
      <p class="price"><?=$dest['duration']?> dias • <?=$dest['price']?></p>
      <p class="desc"><?=nl2br(htmlspecialchars($dest['description']))?></p>

      <h3>Destaques</h3>
      <ul>
        <?php foreach($dest['highlights'] as $h): ?>
          <li><?=htmlspecialchars($h)?></li>
        <?php endforeach; ?>
      </ul>

      <h3>Planeje sua viagem</h3>
      <form method="post" action="contact_send.php" class="contact-form">
        <input type="hidden" name="dest_id" value="<?=$dest['id']?>" />
        <label>Seu nome<input name="name" required /></label>
        <label>Email<input name="email" type="email" required /></label>
        <label>Mensagem<textarea name="message" required>Tenho interesse em viajar para "<?=htmlspecialchars($dest['title'])?>"</textarea></label>
        <button class="btn" type="submit">Enviar solicitação</button>
      </form>
    </div>
  </main>

  <footer class="site-footer">
    <div class="container"><p>TripNow © <?=date("Y")?></p></div>
  </footer>
</body>
</html>
