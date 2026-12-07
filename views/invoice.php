<header class="top noprint">
  <div><h1><?= e($inv['number']) ?></h1></div>
  <button class="btn" onclick="window.print()">Print</button>
</header>
<div class="card receipt">
  <div class="brand"><span class="logo">S</span> ShopDesk Demo Store</div>
  <p class="muted small">Kolkata · GSTIN: DEMO000000</p>
  <div class="meta">
    <div><b>Bill:</b> <?= e($inv['number']) ?></div>
    <div><b>Date:</b> <?= date('d M Y, h:i A', strtotime($inv['created_at'])) ?></div>
    <div><b>Customer:</b> <?= e($inv['customer']) ?></div>
    <div><b>Paid by:</b> <?= e(strtoupper($inv['payment_method'])) ?></div>
  </div>
  <table>
    <thead><tr><th>Item</th><th class="r">Qty</th><th class="r">Rate</th><th class="r">Amount</th></tr></thead>
    <tbody>
    <?php foreach ($inv['items'] as $i): ?>
      <tr><td><?= e($i['name']) ?></td><td class="r"><?= (float) $i['qty'] ?> <?= e($i['unit']) ?></td><td class="r"><?= money((float) $i['price']) ?></td><td class="r"><?= money((float) $i['line_total']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <div class="totals">
    <div><span>Subtotal</span><span><?= money((float) $inv['subtotal']) ?></span></div>
    <div><span>GST 5%</span><span><?= money((float) $inv['tax']) ?></span></div>
    <div class="grand"><span>Total</span><span><?= money((float) $inv['total']) ?></span></div>
  </div>
  <p class="muted small center">Thank you for shopping!</p>
</div>
