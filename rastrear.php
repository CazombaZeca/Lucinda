<?php
require __DIR__ . '/includes/helpers.php';
$current='rastrear'; $pageTitle='Rastrear pedido — Lucinda';
$cod = trim($_GET['c'] ?? '');
$order = null; $items = []; $hist = [];
if ($cod) {
    $s = db()->prepare("SELECT * FROM orders WHERE codigo=?");
    $s->execute([$cod]);
    $order = $s->fetch();
    if ($order) {
        $s2 = db()->prepare("SELECT oi.*, p.nome FROM order_items oi LEFT JOIN products p ON p.id=oi.product_id WHERE oi.order_id=?");
        $s2->execute([$order['id']]);
        $items = $s2->fetchAll();
        $s3 = db()->prepare("SELECT * FROM production WHERE order_id=? ORDER BY id");
        $s3->execute([$order['id']]);
        $hist = $s3->fetchAll();
    }
}
require __DIR__ . '/includes/header.php';
$etapas = ['recebido','em_analise','producao','montagem','acabamento','pronto','entregue'];
?>
<section class="block">
  <div class="container" style="max-width:840px">
    <h2 class="section-title">Rastrear <em>pedido</em></h2>
    <form method="get" class="card" style="display:flex;gap:12px;align-items:flex-end;margin-bottom:24px">
      <div class="form-row" style="flex:1;margin:0">
        <label>Código do pedido</label>
        <input type="text" name="c" value="<?= e($cod) ?>" placeholder="BP-2026-00001" required>
      </div>
      <button class="btn">Consultar</button>
    </form>

    <?php if ($cod && !$order): ?>
      <div class="alert err">Pedido não encontrado.</div>
    <?php elseif ($order): ?>
      <div class="card">
        <h3 style="font-family:'Cormorant Garamond',serif;font-size:28px"><?= e($order['codigo']) ?></h3>
        <p class="meta" style="margin:4px 0 18px;font-family:'Jost',sans-serif;color:var(--ink-soft);font-size:13px">
          Criado em <?= e($order['created_at']) ?> · Total <?= money((float)$order['total']) ?> · Pagamento: <b><?= e($order['pagamento']) ?></b>
        </p>

        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:6px;margin:18px 0 24px">
          <?php $atual = array_search($order['estado'], $etapas); foreach ($etapas as $idx=>$et): ?>
            <div style="flex:1;text-align:center">
              <div style="width:28px;height:28px;border-radius:50%;margin:0 auto;background:<?= $idx<=$atual?'var(--champagne)':'#e3d9c8' ?>;color:#fff;font-family:'Jost',sans-serif;display:flex;align-items:center;justify-content:center;font-size:13px"><?= $idx+1 ?></div>
              <div style="font-family:'Jost',sans-serif;font-size:10px;letter-spacing:.14em;text-transform:uppercase;color:<?= $idx<=$atual?'var(--ink)':'var(--ink-soft)' ?>;margin-top:6px"><?= estado_label($et) ?></div>
            </div>
          <?php endforeach; ?>
        </div>

        <h4 style="font-family:'Jost',sans-serif;font-size:12px;letter-spacing:.2em;text-transform:uppercase;margin:18px 0 8px">Itens</h4>
        <table class="tbl">
          <tr><th>Produto</th><th>Qtd</th><th>Preço</th></tr>
          <?php foreach ($items as $i): ?>
            <tr><td><?= e($i['nome'] ?? 'Produto') ?></td><td><?= (int)$i['quantidade'] ?></td><td><?= money((float)$i['preco']) ?></td></tr>
          <?php endforeach; ?>
        </table>

        <?php if ($hist): ?>
          <h4 style="font-family:'Jost',sans-serif;font-size:12px;letter-spacing:.2em;text-transform:uppercase;margin:22px 0 8px">Histórico</h4>
          <table class="tbl">
            <tr><th>Data</th><th>Estado</th><th>Observação</th></tr>
            <?php foreach ($hist as $h): ?>
              <tr><td><?= e($h['created_at']) ?></td><td><?= e(estado_label($h['estado'])) ?></td><td><?= e($h['observacao']) ?></td></tr>
            <?php endforeach; ?>
          </table>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
