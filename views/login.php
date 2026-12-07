<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>ShopDesk · Login</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body class="login-page">
<form method="post" class="card login">
  <div class="brand"><span class="logo">S</span> ShopDesk</div>
  <p class="muted">Inventory, billing and sales dashboard for small shops</p>
  <?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
  <?= csrf_field() ?>
  <label>Email <input name="email" type="email" value="admin@shopdesk.test" required></label>
  <label>Password <input name="password" type="password" value="demo1234" required></label>
  <button class="btn">Sign in</button>
  <p class="muted small">Demo login is pre-filled.</p>
</form>
</body>
</html>
