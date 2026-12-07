<header class="top"><div><h1>Invoices</h1><p class="muted">Latest 50 bills</p></div></header>
<div class="card">
  <table>
    <thead><tr><th>Invoice</th><th>Customer</th><th>Method</th><th>Date</th><th class="r">Total</th></tr></thead>
    <tbody>
    <?php foreach ($invoices as $r): ?>
      <tr>
        <td><a href="?page=invoice&id=<?= $r['id'] ?>"><?= e($r['number']) ?></a></td>
        <td><?= e($r['customer']) ?></td>
        <td><span class="pill"><?= e(strtoupper($r['payment_method'])) ?></span></td>
        <td><?= date('d M Y, h:i A', strtotime($r['created_at'])) ?></td>
        <td class="r"><?= money((float) $r['total']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
