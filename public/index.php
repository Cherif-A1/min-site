<?php
require __DIR__ . '/db.php';

$products = db()->query("SELECT id, name, price_cents FROM products ORDER BY id DESC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = (int)($_POST['product_id'] ?? 0);
  if ($id > 0) {
    $c = cart();
    $c[$id] = ($c[$id] ?? 0) + 1;
    $_SESSION['cart'] = $c;
  }
  header("Location: /");
  exit;
}

$cartCount = array_sum(cart());
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mini Shop</title>
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
  <div class="container">
    <div class="nav">
      <div class="brand">
        <span>Mini Shop</span>
        <span class="badge">PHP + MySQL</span>
      </div>
      <div class="kpis">
        <div class="kpi">Articles panier: <strong><?= (int)$cartCount ?></strong></div>
        <a class="btn" href="/cart.php">Panier</a>
      </div>
    </div>

    <div class="hero">
      <h1>Catalogue</h1>
      <p>Design simple, moderne, rapide — sans framework.</p>
    </div>

    <div class="grid">
      <?php foreach ($products as $p): ?>
        <div class="card">
          <div class="row">
            <div>
              <h3><?= e($p['name']) ?></h3>
              <div class="price"><?= number_format(((int)$p['price_cents'])/100, 2) ?> €</div>
            </div>
            <form method="post">
              <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
              <button class="btn btn-primary" type="submit">Ajouter</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="footer">
      Astuce: tu peux modifier les couleurs dans <code>public/assets/style.css</code>.
    </div>
  </div>
</body>
</html>