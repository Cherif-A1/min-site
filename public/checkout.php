<?php
require __DIR__ . '/db.php';

$c = cart();
if (!$c) { header("Location: /cart.php"); exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim((string)($_POST['name'] ?? ''));
  $email = trim((string)($_POST['email'] ?? ''));
  if ($name === '' || $email === '') die("Champs invalides");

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
  header("Location: /?paid=1");
  exit;
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Checkout</title>
  <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
  <div class="container">
    <div class="nav">
      <div class="brand">
        <span>Mini Shop</span>
        <span class="badge">Checkout</span>
      </div>
      <div class="kpis">
        <a class="btn" href="/cart.php">Retour panier</a>
      </div>
    </div>

    <div class="hero">
      <h1>Paiement (simulé)</h1>
      <p>Entre tes infos et on enregistre la commande en base.</p>
    </div>

    <div class="card">
      <form method="post">
        <div class="form-row">
          <div>
            <label>Nom</label><br>
            <input class="input" name="name" required>
          </div>
          <div>
            <label>Email</label><br>
            <input class="input" name="email" type="email" required>
          </div>
        </div>
        <div style="margin-top:12px">
          <button class="btn btn-primary" type="submit">Payer</button>
        </div>
      </form>
    </div>
  </div>
</body>
</html>