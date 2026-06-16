<?php
$active='dash'; $pageTitle='Dashboard · Lucinda';
require __DIR__ . '/_layout.php';
$db = db();
$totVendas   = (float)($db->query("SELECT COALESCE(SUM(total),0) t FROM orders WHERE pagamento='liquidado'")->fetch()['t']);
$totPedidos  = (int)$db->query("SELECT COUNT(*) c FROM orders")->fetch()['c'];
$totProdutos = (int)$db->query("SELECT COUNT(*) c FROM products")->fetch()['c'];
$totClientes = (int)$db->query("SELECT COUNT(*) c FROM users WHERE tipo='cliente'")->fetch()['c'];
$ultimos = $db->query("SELECT o.*, u.nome FROM orders o LEFT JOIN users u ON u.id=o.user_id ORDER BY o.id DESC LIMIT 8")->fetchAll();
?>
<h1>Dashboard</h1>
<div class="kpi-grid">
  <div class="kpi"><div class="label">Vendas liquidadas</div><div class="val"><?= money($totVendas) ?></div></div>
  <div class="kpi"><div class="label">Pedidos</div><div class="val"><?= $totPedidos ?></div></div>
  <div class="kpi"><div class="label">Produtos</div><div class="val"><?= $totProdutos ?></div></div>
  <div class="kpi"><div class="label">Clientes</div><div class="val"><?= $totClientes ?></div></div>
</div>

<h2 style="font-family:'Cormorant Garamond',serif;font-size:24px;margin:12px 0 12px">Últimos pedidos</h2>
<table class="tbl">
  <tr><th>Código</th><th>Cliente</th><th>Total</th><th>Estado</th><th>Pagamento</th><th>Data</th></tr>
  <?php foreach ($ultimos as $o): ?>
    <tr>
      <td><b><?= e($o['codigo']) ?></b></td>
      <td><?= e($o['nome'] ?? '—') ?></td>
      <td><?= money((float)$o['total']) ?></td>
      <td><?= estado_label($o['estado']) ?></td>
      <td><?= e($o['pagamento']) ?></td>
      <td><?= e($o['created_at']) ?></td>
    </tr>
  <?php endforeach; ?>
</table>
</main></div></body></html>
