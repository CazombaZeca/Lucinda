<?php
require __DIR__ . '/includes/helpers.php';

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $action = $_POST['action'] ?? '';
    if ($action==='update') {
        foreach ($_POST['qty'] ?? [] as $pid=>$q) cart_set((int)$pid,(int)$q);
    } elseif ($action==='remove') {
        cart_remove((int)$_POST['id']);
    } elseif ($action==='clear') {
        cart_clear();
    }
    header('Location: carrinho.php'); exit;
}

$current = 'loja';
$pageTitle = 'Carrinho — Lucinda';
require __DIR__ . '/includes/header.php';
?>
<section class="block">
  <div class="container">
    <h2 class="section-title">O seu <em>carrinho</em></h2>
    <p class="section-sub"><?= cart_count() ?> item(ns)</p>

    <?php if (!cart()): ?>
      <div class="card" style="text-align:center">
        <p>O carrinho está vazio.</p>
        <a class="btn" style="margin-top:14px" href="<?= BASE_URL ?>/loja.php">Ver a loja</a>
      </div>
    <?php else: ?>
    <form method="post">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <input type="hidden" name="action" value="update">
      <table class="tbl">
        <tr><th>Produto</th><th>Preço</th><th>Quantidade</th><th>Subtotal</th><th></th></tr>
        <?php foreach (cart() as $i): ?>
        <tr>
          <td style="display:flex;align-items:center;gap:14px">
            <img src="<?= BASE_URL ?>/<?= product_image($i['imagem']) ?>" alt="" style="width:64px;height:64px;object-fit:cover">
            <?= e($i['nome']) ?>
          </td>
          <td><?= money((float)$i['preco']) ?></td>
          <td><input type="number" name="qty[<?= $i['id'] ?>]" value="<?= $i['qty'] ?>" min="0" style="width:64px;padding:6px"></td>
          <td><?= money((float)$i['preco']*$i['qty']) ?></td>
          <td>
            <button formaction="carrinho.php" name="action" value="remove" type="submit" title="Remover">✕</button>
            <input type="hidden" name="id" value="<?= $i['id'] ?>">
          </td>
        </tr>
        <?php endforeach; ?>
      </table>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-top:22px;flex-wrap:wrap;gap:12px">
        <div>
          <button class="btn btn-outline">Atualizar</button>
          <button class="btn btn-outline" formaction="carrinho.php" name="action" value="clear">Esvaziar</button>
        </div>
        <div style="text-align:right">
          <div style="font-family:'Jost',sans-serif;font-size:12px;letter-spacing:.2em;color:var(--ink-soft);text-transform:uppercase">Total</div>
          <div class="price" style="font-size:30px;color:var(--champagne-2);font-family:'Cormorant Garamond',serif"><?= money(cart_total()) ?></div>
          <a class="btn btn-gold" href="<?= BASE_URL ?>/checkout.php" style="margin-top:10px">Finalizar compra</a>
        </div>
      </div>
    </form>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
