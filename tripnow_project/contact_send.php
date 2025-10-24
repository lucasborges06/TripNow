<?php
// contact_send.php - demo of receiving contact/plan request
if($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: index.php"); exit; }
$dest_id = intval($_POST['dest_id'] ?? 0);
$name = strip_tags(trim($_POST['name'] ?? ''));
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$message = trim($_POST['message'] ?? '');
if(!$email || !$name || !$message){
    echo "Dados inválidos. <a href='javascript:history.back()'>Voltar</a>";
    exit;
}
echo "<h2>Solicitação enviada (demo)</h2>";
echo "<p>Obrigado, ".htmlspecialchars($name).". Recebemos sua solicitação para o destino #".intval($dest_id).".</p>";
echo "<p><a href='index.php'>Voltar ao TripNow</a></p>";
?>
