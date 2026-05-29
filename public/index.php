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
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mini Shop</title>
  <style>
    body{font-family:system-ui;margin:40px;max-width:900px}
    .card{border:1px solid #ddd;border-radius:10px;padding:14px;margin:10px 0;display:flex;justify-content:space-between;align-items:center}
    .muted{color:#666}
    button{padding:8px 12px;border-radius:8px;border:1px solid #111;background:#111;color:#fff;cursor:pointer}
    a{color:#111}
  </style>
</head>
<body>
  <h1>Mini Shop</h1>
  <p class="muted">Catalogue + panier session + checkout simulé.</p>
  <p><a href="/cart.php">Voir panier</a></p>

  <?php foreach ($products as $p): ?>
    <div class="card">
      <div>
        <div><strong><?= e($p['name']) ?></strong></div>
        <div class="muted"><?= number_format(((int)$p['price_cents'])/100, 2) ?> €</div>
      </div>
      <form method="post">
        <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
        <button>Ajouter</button>
      </form>
    </div>
  <?php endforeach; ?>
</body>
</html>