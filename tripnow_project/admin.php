<?php
// admin.php - demo form to add a destination (no persistence)
$message = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = trim($_POST['title'] ?? '');
    $country = trim($_POST['country'] ?? '');
    if($title === '' || $country === ''){
        $message = 'Título e país são obrigatórios.';
    } else {
        $message = 'Destino recebido (demo). Em um projeto real, inseriríamos no banco de dados.';
    }
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Criar destino — TripNow</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="site-header">
    <div class="container"><h1><a href="index.php">TripNow</a></h1></div>
  </header>

  <main class="container">
    <h2>Criar novo destino (demo)</h2>
    <?php if($message): ?><p class="note"><?=$message?></p><?php endif; ?>
    <form method="post" enctype="multipart/form-data" class="admin-form">
      <label>Título<input name="title" required /></label>
      <label>País<input name="country" required /></label>
      <label>Região<input name="region" /></label>
      <label>Duração (dias)<input name="duration" type="number" /></label>
      <label>Preço estimado<input name="price" /></label>
      <label>Descrição<textarea name="description"></textarea></label>
      <label>Imagem<input type="file" name="image" accept="image/*" /></label>
      <button class="btn" type="submit">Enviar</button>
    </form>
    <p class="hint">Demo sem persistência. Para salvar, conecte a um DB.</p>
  </main>

  <footer class="site-footer"><div class="container"><p>TripNow © <?=date("Y")?></p></div></footer>
</body>
</html>
