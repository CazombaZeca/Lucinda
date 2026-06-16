<?php
require_once __DIR__ . '/../includes/helpers.php';
requireAdmin();
$db = db();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $oid=(int)$_POST['order_id'];
    $est=$_POST['estado'];
    $obs=trim($_POST['obs'] ?? '');
    $db->prepare("INSERT INTO production(order_id,estado,observacao) VALUES(?,?,?)")->execute([$oid,$est,$obs]);
    $db->prepare("UPDATE orders SET estado=? WHERE id=?")->execute([$est,$oid]);
    header('Location: producao.php'); exit;
}
$ords = $db->query("SELECT o.*, u.nome FROM orders o LEFT JOIN users u ON u.id=o.user_id WHERE o.estado<>'entregue' ORDER BY o.id DESC")->fetchAll();
$hist = $db->query("SELECT pr.*, o.codigo FROM production pr JOIN orders o ON o.id=pr.order_id ORDER BY pr.id DESC LIMIT 30")->fetchAll();
$active='prc'; $pageTitle='Produção · Admin';
require __DIR__ . '/_layout.php';
$ests = ['em_analise','producao','montagem','acabamento','pronto','entregue'];
?>
<h1>Produção</h1>
<div class="card" style="margin-bottom:20px">
  <h3 style="font-family:'Cormorant Garamond',serif;font-size:22px;margin-bottom:12px">Atualizar estado</h3>
  <form method="post" style="display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <div class="form-row" style="margin:0;flex:1;min-width:200px">
      <label>Pedido</label>
      <select name="order_id" required>
        <?php foreach ($ords as $o): ?><option value="<?= $o['id'] ?>"><?= e($o['codigo']) ?> · <?= e($o['nome'] ?? '—') ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="form-row" style="margin:0;min-width:160px"><label>Novo estado</label>
      <select name="estado"><?php foreach ($ests as $e): ?><option value="<?= $e ?>"><?= estado_label($e) ?></option><?php endforeach; ?></select>
    </div>
    <div class="form-row" style="margin:0;flex:2;min-width:220px"><label>Observação</label><input name="obs" placeholder="ex.: separação concluída"></div>
    <button class="btn btn-gold">Registar</button>
  </form>
</div>

<h3 style="font-family:'Cormorant Garamond',serif;font-size:22px;margin-bottom:8px">Histórico recente</h3>
<table class="tbl">
  <tr><th>Data</th><th>Pedido</th><th>Estado</th><th>Observação</th></tr>
  <?php foreach ($hist as $h): ?>
    <tr><td><?= e($h['created_at']) ?></td><td><b><?= e($h['codigo']) ?></b></td><td><?= estado_label($h['estado']) ?></td><td><?= e($h['observacao']) ?></td></tr>
  <?php endforeach; ?>
</table>
</main></div></body></html>
