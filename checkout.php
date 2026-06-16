<?php
require __DIR__ . '/includes/helpers.php';
requireLogin();

if (!cart()) { header('Location: carrinho.php'); exit; }

$ok = false; $codigo = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $morada  = trim($_POST['morada'] ?? '');
    $metodo  = $_POST['metodo'] ?? 'transferencia';
    $codigo  = gen_order_code();
    $total   = cart_total();
    $db = db();
    $db->beginTransaction();
    try {
        $stmt = $db->prepare("INSERT INTO orders(codigo,user_id,total,morada,estado,pagamento) VALUES(?,?,?,?,?,?)");
        $stmt->execute([$codigo, user()['id'], $total, $morada, 'recebido', 'pendente']);
        $oid = (int)$db->lastInsertId();
        $is = $db->prepare("INSERT INTO order_items(order_id,product_id,quantidade,preco) VALUES(?,?,?,?)");
        foreach (cart() as $i) $is->execute([$oid,$i['id'],$i['qty'],$i['preco']]);
        $db->prepare("INSERT INTO payments(order_id,valor,metodo,estado) VALUES(?,?,?,?)")
           ->execute([$oid, $total, $metodo, 'pendente']);
        $db->prepare("INSERT INTO production(order_id,estado,observacao) VALUES(?,?,?)")
           ->execute([$oid, 'recebido', 'Pedido criado pelo cliente']);
        $db->commit();
        cart_clear();
        $ok = true;
    } catch (Throwable $e) {
        $db->rollBack();
        $err = $e->getMessage();
    }
}

$current = 'loja';
$pageTitle = 'Checkout — Lucinda';
require __DIR__ . '/includes/header.php';
?>
<section class="block">
  <div class="container" style="max-width:760px">
    <h2 class="section-title">Finalizar <em>compra</em></h2>

    <?php if ($ok): ?>
      <div class="card" style="text-align:center">
        <div class="alert ok">Pedido criado com sucesso!</div>
        <p style="margin:10px 0">O seu código de pedido é:</p>
        <div class="brand" style="font-size:42px;color:var(--champagne-2);margin:8px 0"><?= e($codigo) ?></div>
        <p>Guarde este código para acompanhar o estado do pedido.</p>
        <a class="btn btn-gold" href="<?= BASE_URL ?>/rastrear.php?c=<?= urlencode($codigo) ?>">Rastrear pedido</a>
      </div>
    <?php else: ?>
      <?php if (!empty($err)): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
      <form method="post" class="card">
        <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
        <div class="form-row">
          <label>Morada de entrega</label>
          <textarea name="morada" required placeholder="Rua, número, bairro, cidade"></textarea>
        </div>
        <div class="form-row">
          <label>Método de pagamento</label>
          <select name="metodo">
            <option value="transferencia">Transferência bancária</option>
            <option value="multicaixa">Multicaixa Express</option>
            <option value="dinheiro">Pagamento na entrega</option>
          </select>
        </div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:10px">
          <span style="font-family:'Jost',sans-serif;text-transform:uppercase;letter-spacing:.2em;font-size:12px;color:var(--ink-soft)">Total a pagar</span>
          <span class="price" style="font-family:'Cormorant Garamond',serif;font-size:30px;color:var(--champagne-2)"><?= money(cart_total()) ?></span>
        </div>
        <button class="btn btn-gold" style="width:100%;margin-top:18px">Confirmar pedido</button>
      </form>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
