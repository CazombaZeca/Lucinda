<?php
require __DIR__ . '/includes/helpers.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$p = $stmt->fetch();
if (!$p) { http_response_code(404); echo 'Produto não encontrado'; exit; }

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    cart_add($id, max(1,(int)$_POST['qty']));
    header("Location: carrinho.php"); exit;
}

$current = 'loja';
$pageTitle = $p['nome'] . ' — Lucinda';
require __DIR__ . '/includes/header.php';
?>
<section class="block">
  <div class="container">
    <div class="pdp">
      <div class="gallery">
        <img src="<?= BASE_URL ?>/<?= product_image($p['imagem']) ?>" alt="<?= e($p['nome']) ?>">
      </div>
      <div>
        <span class="eyebrow">Coleção Lucinda · <?= e($p['cor']) ?></span>
        <h1><?= e($p['nome']) ?></h1>
        <div class="pdp-price"><?= money((float)$p['preco']) ?></div>
        <div class="meta"><b>Material:</b> <?= e($p['material']) ?></div>
        <div class="meta"><b>Disponibilidade:</b> <?= $p['quantidade']>0 ? $p['quantidade'].' em stock' : 'Sob encomenda' ?></div>
        <div class="meta"><b>Produção:</b> Montada à mão · 3 a 7 dias</div>
        <p class="desc"><?= nl2br(e($p['descricao'])) ?></p>

        <form method="post" style="display:flex;flex-wrap:wrap;align-items:center">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <div class="qty">
            <button type="button" class="minus">−</button>
            <input type="number" name="qty" value="1" min="1">
            <button type="button" class="plus">+</button>
          </div>
          <button class="btn" style="height:50px;padding:0 36px">Adicionar ao carrinho</button>
        </form>

        <div style="margin-top:32px;padding-top:24px;border-top:1px solid var(--line);font-family:'Jost',sans-serif;font-size:12px;color:var(--ink-soft);letter-spacing:.06em;line-height:1.9">
          <div>✦ Embalagem premium incluída</div>
          <div>✦ Entrega segura</div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
