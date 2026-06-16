<?php
require __DIR__ . '/includes/helpers.php';
requireLogin();

$ok=false; $err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $img = '';
    if (!empty($_FILES['ref']['name'])) {
        $safe = preg_replace('/[^a-z0-9._-]/i','_', $_FILES['ref']['name']);
        $dest = __DIR__ . '/uploads/refs/' . time().'_'.$safe;
        if (@move_uploaded_file($_FILES['ref']['tmp_name'], $dest)) {
            $img = 'uploads/refs/' . basename($dest);
        }
    }
    try {
        db()->prepare("INSERT INTO custom_orders(user_id,modelo,largura,altura,profundidade,cor,tipo_perola,observacoes,imagem_referencia) VALUES(?,?,?,?,?,?,?,?,?)")
            ->execute([
                user()['id'],
                trim($_POST['modelo'] ?? ''),
                (float)($_POST['largura'] ?? 0),
                (float)($_POST['altura'] ?? 0),
                (float)($_POST['prof'] ?? 0),
                trim($_POST['cor'] ?? ''),
                trim($_POST['tipo'] ?? ''),
                trim($_POST['obs'] ?? ''),
                $img,
            ]);
        $ok = true;
    } catch (Throwable $e) { $err = $e->getMessage(); }
}

$current = 'encomenda';
$pageTitle = 'Encomenda Personalizada — Lucinda';
require __DIR__ . '/includes/header.php';
?>
<section class="block">
  <div class="container" style="max-width:800px">
    <h2 class="section-title">Encomenda <em>personalizada</em></h2>
    <p class="section-sub">Crie a sua bolsa de pérolas exclusiva</p>

    <?php if ($ok): ?>
      <div class="alert ok">Pedido de encomenda recebido. Entraremos em contacto.</div>
    <?php elseif($err): ?>
      <div class="alert err"><?= e($err) ?></div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data" class="card">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <div class="form-row">
        <label>Modelo desejado</label>
        <input type="text" name="modelo" required placeholder="Ex.: Bolsa de mão tipo clutch">
      </div>
      <div class="form-grid-2">
        <div class="form-row">
          <label>Largura (cm)</label>
          <input type="number" step="0.1" name="largura" required>
        </div>
        <div class="form-row">
          <label>Altura (cm)</label>
          <input type="number" step="0.1" name="altura" required>
        </div>
        <div class="form-row">
          <label>Profundidade (cm)</label>
          <input type="number" step="0.1" name="prof" required>
        </div>
        <div class="form-row">
          <label>Cor das pérolas</label>
          <input type="text" name="cor" placeholder="Branco, Champanhe, Rosé...">
        </div>
      </div>
      <div class="form-row">
        <label>Tipo de pérola</label>
        <select name="tipo">
          <option>Pérola natural</option>
          <option>Pérola sintética premium</option>
          <option>Pérola + Cristal</option>
          <option>Pérola + Metal dourado</option>
        </select>
      </div>
      <div class="form-row">
        <label>Imagem de referência</label>
        <input type="file" name="ref" accept="image/*">
      </div>
      <div class="form-row">
        <label>Observações</label>
        <textarea name="obs" placeholder="Detalhes adicionais sobre acabamento, alça, fecho..."></textarea>
      </div>
      <button class="btn btn-gold">Enviar pedido</button>
    </form>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
