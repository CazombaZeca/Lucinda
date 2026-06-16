<?php
require_once __DIR__ . '/../includes/helpers.php';
requireAdmin();
$db = db();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $id = (int)$_POST['id'];
    $est = $_POST['estado'];
    $db->prepare("UPDATE payments SET estado=? WHERE id=?")->execute([$est,$id]);
    if ($est==='liquidado') {
        // Atualizar pedido como liquidado
        $row = $db->prepare("SELECT order_id FROM payments WHERE id=?");
        $row->execute([$id]);
        $oid = (int)($row->fetch()['order_id'] ?? 0);
        if ($oid) $db->prepare("UPDATE orders SET pagamento='liquidado' WHERE id=?")->execute([$oid]);
    }
    header('Location: pagamentos.php'); exit;
}
$rows = $db->query("SELECT pg.*, o.codigo FROM payments pg JOIN orders o ON o.id=pg.order_id ORDER BY pg.id DESC")->fetchAll();
$active='pag'; $pageTitle='Pagamentos · Admin';
require __DIR__ . '/_layout.php';
?>
<h1>Pagamentos</h1>
<table class="tbl">
  <tr><th>Pedido</th><th>Valor</th><th>Método</th><th>Estado</th><th>Data</th><th>Ações</th></tr>
  <?php foreach ($rows as $p): ?>
    <tr>
      <td><b><?= e($p['codigo']) ?></b></td>
      <td><?= money((float)$p['valor']) ?></td>
      <td><?= e($p['metodo']) ?></td>
      <td><?= e($p['estado']) ?></td>
      <td><?= e($p['created_at']) ?></td>
      <td>
        <form method="post" style="display:inline">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <select name="estado" style="padding:6px;font-family:'Jost',sans-serif;font-size:12px">
            <option value="pendente" <?= $p['estado']==='pendente'?'selected':'' ?>>pendente</option>
            <option value="liquidado" <?= $p['estado']==='liquidado'?'selected':'' ?>>liquidado</option>
            <option value="cancelado" <?= $p['estado']==='cancelado'?'selected':'' ?>>cancelado</option>
          </select>
          <button class="btn" style="padding:6px 12px;font-size:10px">Atualizar</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</main></div></body></html>
