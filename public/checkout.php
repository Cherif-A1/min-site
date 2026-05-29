<?php
require __DIR__ . '/db.php';

$c = cart();
if (!$c) { header("Location: /cart.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim((string)($_POST['name'] ?? ''));
  $email = trim((string)($_POST['email'] ?? ''));
  if ($name === '' || $email === '') die("Champs invalides");

  // Total simple
  $ids = array_map('intval', array_keys($c));
  $in = implode(',', array_fill(0, count($ids), '?'));
  $stmt = db()->prepare("SELECT id, price_cents FROM products WHERE id IN ($in)");
  $stmt->execute($ids);
  $ps = $stmt->fetchAll();

  $byId = [];
  foreach ($ps as $p) $byId[(int)$p['id']] = (int)$p['price_cents'];

  $total = 0;
  foreach ($c as $id => $qty) $total += ($byId[(int)$id] ?? 0) * (int)$qty;

  $stmt = db()->prepare("INSERT INTO orders (customer_name, customer_email, total_cents) VALUES (?,?,?)");
  $stmt->execute([$name, $email, $total]);

  unset($_SESSION['cart']);
  echo "Commande OK (paiement simulé). <a href='/'>Retour</a>";
  exit;
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Checkout</title>
</head>
<body style="font-family:system-ui;margin:40px;max-width:900px">
  <h1>Checkout (simulé)</h1>
  <form method="post">
    <div>
      <label>Nom</label><br>
      <input name="name" required>
    </div>
    <div style="margin-top:10px">
      <label>Email</label><br>
      <input name="email" type="email" required>
    </div>
    <div style="margin-top:10px">
      <button>Payer (simulé)</button>
    </div>
  </form>
</body>
</html>