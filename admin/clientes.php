<?php
require_once __DIR__ . '/../includes/helpers.php';
requireAdmin();
$db = db();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $id=(int)$_POST['id'];
    if (($_POST['act'] ?? '')==='toggle') {
        $db->prepare("UPDATE users SET estado = 1 - estado WHERE id=?")->execute([$id]);
    } elseif (($_POST['act'] ?? '')==='del') {
        $db->prepare("DELETE FROM users WHERE id=? AND tipo<>'admin'")->execute([$id]);
    }
    header('Location: clientes.php'); exit;
}
$rows = $db->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
$active='cli'; $pageTitle='Clientes · Admin';
require __DIR__ . '/_layout.php';
?>
<h1>Clientes</h1>
<table class="tbl">
  <tr><th>#</th><th>Nome</th><th>Email</th><th>Telefone</th><th>Tipo</th><th>Estado</th><th>Ações</th></tr>
  <?php foreach ($rows as $u): ?>
    <tr>
      <td><?= $u['id'] ?></td>
      <td><?= e($u['nome']) ?></td>
      <td><?= e($u['email']) ?></td>
      <td><?= e($u['telefone']) ?></td>
      <td><?= e($u['tipo']) ?></td>
      <td><?= $u['estado']?'<span style="color:#2d6a3d">activo</span>':'<span style="color:#a33">bloqueado</span>' ?></td>
      <td>
        <form method="post" style="display:inline">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="id" value="<?= $u['id'] ?>">
          <button name="act" value="toggle" class="btn" style="padding:6px 10px;font-size:10px">Bloquear/Ativar</button>
          <?php if ($u['tipo']!=='admin'): ?>
            <button name="act" value="del" class="btn btn-outline" style="padding:6px 10px;font-size:10px" onclick="return confirm('Apagar?')">Apagar</button>
          <?php endif; ?>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</main></div></body></html>
