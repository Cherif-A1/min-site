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
    $lines[] = ['name'=>$p['name'], 'qty'=>(int)$qty, 'unit'=>(int)$p['price_cents'], 'line'=>$line];
    $total += $line;
  }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['clear'])) unset($_SESSION['cart']);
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
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
  <div class="container">
    <div class="nav">
      <div class="brand">
        <span>Mini Shop</span>
        <span class="badge">Panier</span>
      </div>
      <div class="kpis">
        <a class="btn" href="/">Catalogue</a>
        <a class="btn btn-primary" href="/checkout.php">Checkout</a>
      </div>
    </div>

    <div class="hero">
      <h1>Ton panier</h1>
      <p>Résumé des articles + total.</p>
    </div>

    <div class="card">
      <?php if (!$lines): ?>
        <p>Panier vide.</p>
      <?php else: ?>
        <table class="table">
          <thead>
            <tr>
              <th>Produit</th>
              <th>Qté</th>
              <th>Prix</th>
              <th>Sous-total</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($lines as $l): ?>
              <tr>
                <td><?= e($l['name']) ?></td>
                <td><?= (int)$l['qty'] ?></td>
                <td><?= number_format($l['unit']/100, 2) ?> €</td>
                <td><?= number_format($l['line']/100, 2) ?> €</td>
              </tr>
            <?php endforeach; ?>
            <tr>
              <td colspan="3" style="text-align:right"><strong>Total</strong></td>
              <td><strong><?= number_format($total/100, 2) ?> €</strong></td>
            </tr>
          </tbody>
        </table>

        <div style="display:flex; gap:10px; margin-top:12px; flex-wrap:wrap">
          <a class="btn btn-primary" href="/checkout.php">Checkout</a>
          <form method="post">
            <button class="btn btn-danger" name="clear" value="1">Vider le panier</button>
          </form>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>