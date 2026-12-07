<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ShopDesk · <?= e(ucfirst($page)) ?></title>
<link rel="stylesheet" href="assets/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>
<body>
<aside class="side">
  <div class="brand"><span class="logo">S</span> ShopDesk</div>
  <nav>
    <?php foreach (['dashboard' => 'Dashboard', 'pos' => 'New Bill', 'products' => 'Inventory', 'invoices' => 'Invoices'] as $k => $label): ?>
      <a href="?page=<?= $k ?>" class="<?= $page === $k ? 'active' : '' ?>"><?= $label ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="me">
    <div><?= e(current_user()['name'] ?? '') ?></div>
    <a href="?page=logout">Log out</a>
  </div>
</aside>
<main>
  <?php if ($m = flash()): ?><div class="flash"><?= e($m) ?></div><?php endif; ?>
  <?= $content ?>
</main>
</body>
</html>
