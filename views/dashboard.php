<header class="top">
  <div>
    <h1>Dashboard</h1>
    <p class="muted"><?= date('l, d M Y') ?></p>
  </div>
  <a class="btn" href="?page=pos">+ New Bill</a>
</header>

<section class="kpis">
  <div class="card kpi"><span>Today's sales</span><strong><?= money($s['todaySales']) ?></strong></div>
  <div class="card kpi"><span>Last 30 days</span><strong><?= money($s['monthSales']) ?></strong></div>
  <div class="card kpi"><span>Gross profit (30d)</span><strong><?= money($s['profit']) ?></strong></div>
  <div class="card kpi"><span>Bills (30d)</span><strong><?= number_format($s['bills']) ?></strong></div>
</section>

<section class="grid2">
  <div class="card">
    <h2>Sales, last 14 days</h2>
    <canvas id="daily" height="120"></canvas>
  </div>
  <div class="card">
    <h2>Payment methods</h2>
    <canvas id="methods" height="180"></canvas>
  </div>
</section>

<section class="grid2">
  <div class="card">
    <h2>Top products</h2>
    <table>
      <thead><tr><th>Product</th><th class="r">Qty</th><th class="r">Revenue</th></tr></thead>
      <tbody>
      <?php foreach ($s['top'] as $t): ?>
        <tr><td><?= e($t['name']) ?></td><td class="r"><?= (float) $t['qty'] ?></td><td class="r"><?= money((float) $t['revenue']) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="card">
    <h2>Low stock <span class="pill warn"><?= count($s['low']) ?></span></h2>
    <?php if (!$s['low']): ?><p class="muted">All items are above reorder level.</p><?php endif; ?>
    <ul class="low">
      <?php foreach ($s['low'] as $l): ?>
        <li><span><?= e($l['name']) ?></span><span class="pill warn"><?= (float) $l['stock'] ?> <?= e($l['unit']) ?> left</span></li>
      <?php endforeach; ?>
    </ul>
  </div>
</section>

<div class="card">
  <h2>Recent bills</h2>
  <table>
    <thead><tr><th>Invoice</th><th>Customer</th><th>Method</th><th>Date</th><th class="r">Total</th></tr></thead>
    <tbody>
    <?php foreach ($s['recent'] as $r): ?>
      <tr>
        <td><a href="?page=invoice&id=<?= $r['id'] ?>"><?= e($r['number']) ?></a></td>
        <td><?= e($r['customer']) ?></td>
        <td><span class="pill"><?= e(strtoupper($r['payment_method'])) ?></span></td>
        <td><?= date('d M, h:i A', strtotime($r['created_at'])) ?></td>
        <td class="r"><?= money((float) $r['total']) ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>

<script>
const daily = <?= json_encode($s['daily']) ?>;
const methods = <?= json_encode($s['byMethod']) ?>;
Chart.defaults.font.family = 'Inter, system-ui, sans-serif';
Chart.defaults.color = '#64748b';
new Chart(document.getElementById('daily'), {
  type: 'bar',
  data: {
    labels: daily.map(r => new Date(r.d).toLocaleDateString('en-IN', {day: 'numeric', month: 'short'})),
    datasets: [{ data: daily.map(r => +r.t), backgroundColor: '#16a34a', borderRadius: 6 }]
  },
  options: { plugins: { legend: { display: false } }, scales: { y: { grid: { color: '#eef2f7' }, ticks: { callback: v => '₹' + v } }, x: { grid: { display: false } } } }
});
new Chart(document.getElementById('methods'), {
  type: 'doughnut',
  data: {
    labels: methods.map(r => r.m.toUpperCase()),
    datasets: [{ data: methods.map(r => +r.t), backgroundColor: ['#16a34a', '#0ea5e9', '#f59e0b'] }]
  },
  options: { cutout: '65%', plugins: { legend: { position: 'bottom' } } }
});
</script>
