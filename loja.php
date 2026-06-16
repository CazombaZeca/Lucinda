<?php
$current = 'loja';
$pageTitle = 'Loja — Lucinda';
require __DIR__ . '/includes/header.php';

$cat = (int)($_GET['cat'] ?? 0);
$q   = trim($_GET['q'] ?? '');
$where = []; $params = [];
if ($cat) { $where[] = 'categoria_id=?'; $params[] = $cat; }
if ($q)   { $where[] = 'nome LIKE ?';    $params[] = "%$q%"; }
$sql = "SELECT * FROM products" . ($where ? ' WHERE '.implode(' AND ',$where) : '') . ' ORDER BY id DESC';
$stmt = db()->prepare($sql);
$stmt->execute($params);
$produtos = $stmt->fetchAll();

$categorias = db()->query("SELECT * FROM categories ORDER BY id")->fetchAll();
?>

<section class="block">
  <div class="container">
    <h2 class="section-title">A nossa <em>loja</em></h2>
    <p class="section-sub">Bolsas prontas para envio</p>

    <form class="card" method="get" style="display:flex;gap:14px;flex-wrap:wrap;align-items:flex-end;margin-bottom:28px">
      <div class="form-row" style="flex:2;margin:0">
        <label>Pesquisar</label>
        <input type="text" name="q" value="<?= e($q) ?>" placeholder="Nome do modelo...">
      </div>
      <div class="form-row" style="flex:1;margin:0">
        <label>Categoria</label>
        <select name="cat">
          <option value="0">Todas</option>
          <?php foreach ($categorias as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $cat===(int)$c['id']?'selected':'' ?>><?= e($c['nome']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button class="btn">Filtrar</button>
    </form>

    <?php if (!$produtos): ?>
      <p style="text-align:center;color:var(--ink-soft)">Nenhum produto encontrado.</p>
    <?php else: ?>
    <div class="products">
      <?php foreach ($produtos as $p): ?>
      <a href="<?= BASE_URL ?>/produto.php?id=<?= $p['id'] ?>" class="product-card">
        <div class="thumb">
          <img src="<?= BASE_URL ?>/<?= product_image($p['imagem']) ?>" alt="<?= e($p['nome']) ?>">
          <?php if ($p['quantidade']<5 && $p['quantidade']>0): ?><span class="badge">Últimas</span><?php endif; ?>
        </div>
        <div class="info">
          <div class="cat"><?= e($p['cor']) ?></div>
          <h3><?= e($p['nome']) ?></h3>
          <div class="stars">★★★★★</div>
          <div class="price"><?= money((float)$p['preco']) ?></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
