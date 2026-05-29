<?php
require __DIR__ . '/db.php';

$c = cart();
$lines = [];
$total = 0;

if ($c) {
  $ids = array_map('intval', array_keys($c));
  $in = implode(',', array_fill(0, count($ids), '?'));
  $stmt = db()->prepare("SELECT id, name, price_cents FROM products WHERE id IN ($in)");
  $stmt->execute($ids);
  $products = $stmt->fetchAll();

  $byId = [];
  foreach ($products as $p) $byId[(int)$p['id']] = $p;

  foreach ($c as $id => $qty) {
    $p = $byId[(int)$id] ?? null;
    if (!$p) continue;
    $line = ((int)$p['price_cents']) * (int)$qty;
    $lines[] = ['name'=>$p['name'], 'qty'=>(int)$qty, 'line'=>$line];
    $total += $line;
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['clear'])) {
    unset($_SESSION['cart']);
  }
  header("Location: /cart.php");
  exit;
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Panier</title>
</head>
<body style="font-family:system-ui;margin:40px;max-width:900px">
  <h1>Panier</h1>
  <p><a href="/">Retour</a></p>

  <?php if (!$lines): ?>
    <p>Panier vide.</p>
  <?php else: ?>
    <ul>
      <?php foreach ($lines as $l): ?>
        <li><?= e($l['name']) ?> × <?= (int)$l['qty'] ?> — <?= number_format($l['line']/100, 2) ?> €</li>
      <?php endforeach; ?>
    </ul>
    <p><strong>Total:</strong> <?= number_format($total/100, 2) ?> €</p>
    <p><a href="/checkout.php">Checkout</a></p>
    <form method="post">
      <button name="clear" value="1">Vider</button>
    </form>
  <?php endif; ?>
</body>
</html>