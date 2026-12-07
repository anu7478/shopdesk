<header class="top"><div><h1>New Bill</h1><p class="muted">Tap + to add items. Stock updates automatically.</p></div></header>
<?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>

<form method="post" class="grid2 wide-left" id="pos">
  <?= csrf_field() ?>
  <div class="card">
    <div class="tiles">
      <?php foreach ($products as $p): ?>
        <div class="tile" data-id="<?= $p['id'] ?>" data-price="<?= $p['price'] ?>" data-name="<?= e($p['name']) ?>" data-unit="<?= e($p['unit']) ?>">
          <div class="t-name"><?= e($p['name']) ?></div>
          <div class="muted small"><?= money((float) $p['price']) ?>/<?= e($p['unit']) ?> · <?= (float) $p['stock'] ?> left</div>
          <div class="qty">
            <button type="button" class="minus">−</button>
            <input name="qty[<?= $p['id'] ?>]" value="0" inputmode="decimal">
            <button type="button" class="plus">+</button>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="card summary">
    <h2>Bill summary</h2>
    <label>Customer <input name="customer" placeholder="Walk-in"></label>
    <label>Phone <input name="phone" placeholder="Optional"></label>
    <label>Payment
      <select name="method"><option value="cash">Cash</option><option value="upi">UPI</option><option value="card">Card</option></select>
    </label>
    <ul id="lines" class="lines"></ul>
    <div class="totals">
      <div><span>Subtotal</span><span id="sub">₹0.00</span></div>
      <div><span>GST 5%</span><span id="tax">₹0.00</span></div>
      <div class="grand"><span>Total</span><span id="tot">₹0.00</span></div>
    </div>
    <button class="btn block">Create bill</button>
  </div>
</form>

<script>
const fmt = n => '₹' + n.toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
function recalc() {
  let sub = 0, html = '';
  document.querySelectorAll('.tile').forEach(t => {
    const q = parseFloat(t.querySelector('input').value) || 0;
    t.classList.toggle('picked', q > 0);
    if (q > 0) {
      const line = q * +t.dataset.price; sub += line;
      html += `<li><span>${t.dataset.name} × ${q}</span><span>${fmt(line)}</span></li>`;
    }
  });
  const tax = Math.round(sub * 5) / 100;
  document.getElementById('lines').innerHTML = html || '<li class="muted">No items yet</li>';
  document.getElementById('sub').textContent = fmt(sub);
  document.getElementById('tax').textContent = fmt(tax);
  document.getElementById('tot').textContent = fmt(sub + tax);
}
document.querySelectorAll('.tile').forEach(t => {
  const inp = t.querySelector('input');
  t.querySelector('.plus').onclick = () => { inp.value = (+inp.value || 0) + 1; recalc(); };
  t.querySelector('.minus').onclick = () => { inp.value = Math.max(0, (+inp.value || 0) - 1); recalc(); };
  inp.oninput = recalc;
});
recalc();
</script>
