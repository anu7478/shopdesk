<header class="top">
  <div><h1>Inventory</h1><p class="muted"><?= count($products) ?> products</p></div>
  <form class="search"><input type="hidden" name="page" value="products"><input name="q" placeholder="Search name or SKU" value="<?= e($_GET['q'] ?? '') ?>"></form>
</header>

<section class="grid2 wide-left">
  <div class="card">
    <table>
      <thead><tr><th>Product</th><th>SKU</th><th>Category</th><th class="r">Price</th><th class="r">Stock</th><th></th></tr></thead>
      <tbody>
      <?php foreach ($products as $p): $low = $p['stock'] <= $p['reorder_level']; ?>
        <tr>
          <td><?= e($p['name']) ?></td>
          <td class="muted"><?= e($p['sku']) ?></td>
          <td><?= e($p['category']) ?></td>
          <td class="r"><?= money((float) $p['price']) ?>/<?= e($p['unit']) ?></td>
          <td class="r"><span class="pill <?= $low ? 'warn' : 'ok' ?>"><?= (float) $p['stock'] ?> <?= e($p['unit']) ?></span></td>
          <td class="r"><a href="?page=products&edit=<?= $p['id'] ?>">Edit</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <form method="post" class="card form">
    <h2><?= $edit ? 'Edit product' : 'Add product' ?></h2>
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= e((string) ($edit['id'] ?? '')) ?>">
    <label>Name <input name="name" required value="<?= e($edit['name'] ?? '') ?>"></label>
    <div class="row">
      <label>SKU <input name="sku" required value="<?= e($edit['sku'] ?? '') ?>"></label>
      <label>Unit <input name="unit" required value="<?= e($edit['unit'] ?? 'kg') ?>"></label>
    </div>
    <label>Category
      <select name="category_id">
        <?php foreach ($categories as $c): ?>
          <option value="<?= $c['id'] ?>" <?= ($edit['category_id'] ?? 0) == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <div class="row">
      <label>Sell price <input name="price" type="number" step="0.01" min="0" required value="<?= e((string) ($edit['price'] ?? '')) ?>"></label>
      <label>Cost price <input name="cost" type="number" step="0.01" min="0" required value="<?= e((string) ($edit['cost'] ?? '')) ?>"></label>
    </div>
    <div class="row">
      <label>Stock <input name="stock" type="number" step="0.01" min="0" required value="<?= e((string) ($edit['stock'] ?? '0')) ?>"></label>
      <label>Reorder at <input name="reorder_level" type="number" step="0.01" min="0" required value="<?= e((string) ($edit['reorder_level'] ?? '5')) ?>"></label>
    </div>
    <button class="btn">Save</button>
  </form>
</section>
