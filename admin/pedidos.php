<?php
require_once __DIR__ . '/../includes/helpers.php';
requireAdmin();
$db = db();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $id = (int)$_POST['id'];
    $estado = $_POST['estado'];
    $pag = $_POST['pagamento'];
    $db->prepare("UPDATE orders SET estado=?, pagamento=? WHERE id=?")->execute([$estado,$pag,$id]);
    $db->prepare("INSERT INTO production(order_id,estado,observacao) VALUES(?,?,?)")
       ->execute([$id, $estado, 'Atualizado pelo administrador']);
    header('Location: pedidos.php'); exit;
}
$rows = $db->query("SELECT o.*, u.nome FROM orders o LEFT JOIN users u ON u.id=o.user_id ORDER BY o.id DESC")->fetchAll();
$active='ped'; $pageTitle='Pedidos · Admin';
require __DIR__ . '/_layout.php';
$estados = ['recebido','em_analise','producao','montagem','acabamento','pronto','entregue'];
$pgs = ['pendente','liquidado','cancelado'];
?>
<h1>Pedidos</h1>
<table class="tbl">
  <tr><th>Código</th><th>Cliente</th><th>Total</th><th>Estado</th><th>Pagamento</th><th>Data</th><th>Ações</th></tr>
  <?php foreach ($rows as $o): ?>
    <tr>
      <td><b><?= e($o['codigo']) ?></b></td>
      <td><?= e($o['nome'] ?? '—') ?></td>
      <td><?= money((float)$o['total']) ?></td>
      <td><?= estado_label($o['estado']) ?></td>
      <td><?= e($o['pagamento']) ?></td>
      <td><?= e($o['created_at']) ?></td>
      <td>
        <form method="post" style="display:flex;gap:6px;align-items:center">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="id" value="<?= $o['id'] ?>">
          <select name="estado" style="padding:6px;font-family:'Jost',sans-serif;font-size:12px">
            <?php foreach ($estados as $e): ?><option value="<?= $e ?>" <?= $o['estado']===$e?'selected':'' ?>><?= estado_label($e) ?></option><?php endforeach; ?>
          </select>
          <select name="pagamento" style="padding:6px;font-family:'Jost',sans-serif;font-size:12px">
            <?php foreach ($pgs as $p): ?><option value="<?= $p ?>" <?= $o['pagamento']===$p?'selected':'' ?>><?= $p ?></option><?php endforeach; ?>
          </select>
          <button class="btn" style="padding:6px 12px;font-size:10px">OK</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</main></div></body></html>
