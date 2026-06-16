<?php
require_once __DIR__ . '/../includes/helpers.php';
requireAdmin();

$db = db();
$cats = $db->query("SELECT * FROM categories")->fetchAll();

// Ações
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $act = $_POST['act'] ?? '';
    if ($act==='save') {
        $id = (int)$_POST['id'];
        $img = $_POST['imagem_atual'] ?? '';
        if (!empty($_FILES['imagem']['name'])) {
            $safe = preg_replace('/[^a-z0-9._-]/i','_', $_FILES['imagem']['name']);
            $dest = __DIR__ . '/../uploads/products/' . time().'_'.$safe;
            if (@move_uploaded_file($_FILES['imagem']['tmp_name'], $dest))
                $img = basename($dest);
        }
        $data = [
            $_POST['nome'], $_POST['descricao'], (float)$_POST['preco'],
            (int)$_POST['quantidade'], $_POST['cor'], $_POST['material'],
            $img, $_POST['tipo'], (int)$_POST['categoria_id'],
            isset($_POST['destaque'])?1:0
        ];
        if ($id) {
            $data[] = $id;
            $db->prepare("UPDATE products SET nome=?,descricao=?,preco=?,quantidade=?,cor=?,material=?,imagem=?,tipo=?,categoria_id=?,destaque=? WHERE id=?")->execute($data);
        } else {
            $db->prepare("INSERT INTO products(nome,descricao,preco,quantidade,cor,material,imagem,tipo,categoria_id,destaque) VALUES(?,?,?,?,?,?,?,?,?,?)")->execute($data);
        }
    } elseif ($act==='del') {
        $db->prepare("DELETE FROM products WHERE id=?")->execute([(int)$_POST['id']]);
    }
    header('Location: produtos.php'); exit;
}

$edit = null;
if (isset($_GET['edit'])) {
    $s = $db->prepare("SELECT * FROM products WHERE id=?");
    $s->execute([(int)$_GET['edit']]);
    $edit = $s->fetch();
}
$produtos = $db->query("SELECT p.*, c.nome cat FROM products p LEFT JOIN categories c ON c.id=p.categoria_id ORDER BY p.id DESC")->fetchAll();
$active='prod'; $pageTitle='Produtos · Admin';
require __DIR__ . '/_layout.php';
?>
<h1>Produtos</h1>

<details <?= $edit?'open':'' ?> style="margin-bottom:20px">
  <summary style="cursor:pointer;font-family:'Jost',sans-serif;letter-spacing:.18em;text-transform:uppercase;font-size:13px;color:var(--champagne-2);margin-bottom:10px"><?= $edit?'Editar produto':'+ Novo produto' ?></summary>
  <form method="post" enctype="multipart/form-data" class="card" style="margin-top:10px">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <input type="hidden" name="act" value="save">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? 0 ?>">
    <input type="hidden" name="imagem_atual" value="<?= e($edit['imagem'] ?? '') ?>">
    <div class="form-grid-2">
      <div class="form-row"><label>Nome</label><input name="nome" required value="<?= e($edit['nome'] ?? '') ?>"></div>
      <div class="form-row"><label>Preço</label><input type="number" step="0.01" name="preco" required value="<?= e($edit['preco'] ?? '') ?>"></div>
      <div class="form-row"><label>Quantidade</label><input type="number" name="quantidade" required value="<?= e($edit['quantidade'] ?? '0') ?>"></div>
      <div class="form-row"><label>Cor</label><input name="cor" value="<?= e($edit['cor'] ?? '') ?>"></div>
      <div class="form-row"><label>Material</label><input name="material" value="<?= e($edit['material'] ?? '') ?>"></div>
      <div class="form-row">
        <label>Categoria</label>
        <select name="categoria_id">
          <?php foreach ($cats as $c): ?>
            <option value="<?= $c['id'] ?>" <?= isset($edit) && (int)$edit['categoria_id']===(int)$c['id']?'selected':'' ?>><?= e($c['nome']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-row">
        <label>Tipo</label>
        <select name="tipo">
          <option value="pronta"<?= ($edit['tipo'] ?? '')==='pronta'?' selected':'' ?>>Pronta</option>
          <option value="personalizada"<?= ($edit['tipo'] ?? '')==='personalizada'?' selected':'' ?>>Personalizada</option>
        </select>
      </div>
      <div class="form-row"><label>Imagem</label><input type="file" name="imagem" accept="image/*"><?php if(!empty($edit['imagem'])): ?><small style="font-family:'Jost',sans-serif;color:var(--ink-soft)">Atual: <?= e($edit['imagem']) ?></small><?php endif; ?></div>
    </div>
    <div class="form-row"><label>Descrição</label><textarea name="descricao"><?= e($edit['descricao'] ?? '') ?></textarea></div>
    <label style="display:inline-flex;gap:8px;align-items:center;font-family:'Jost',sans-serif;font-size:13px"><input type="checkbox" name="destaque" <?= !empty($edit['destaque'])?'checked':'' ?>> Destacar na página inicial</label>
    <div style="margin-top:14px">
      <button class="btn btn-gold">Guardar</button>
      <?php if($edit): ?><a class="btn btn-outline" href="produtos.php">Cancelar</a><?php endif; ?>
    </div>
  </form>
</details>

<table class="tbl">
  <tr><th>#</th><th>Nome</th><th>Categoria</th><th>Preço</th><th>Stock</th><th>Tipo</th><th></th></tr>
  <?php foreach ($produtos as $p): ?>
    <tr>
      <td><?= $p['id'] ?></td>
      <td><?= e($p['nome']) ?></td>
      <td><?= e($p['cat'] ?? '—') ?></td>
      <td><?= money((float)$p['preco']) ?></td>
      <td><?= (int)$p['quantidade'] ?></td>
      <td><?= e($p['tipo']) ?></td>
      <td>
        <a href="?edit=<?= $p['id'] ?>" style="color:var(--champagne-2)">Editar</a> ·
        <form method="post" style="display:inline" onsubmit="return confirm('Apagar?')">
          <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
          <input type="hidden" name="act" value="del">
          <input type="hidden" name="id" value="<?= $p['id'] ?>">
          <button style="color:#a33;background:none;border:0;cursor:pointer;font-family:'Jost',sans-serif">Apagar</button>
        </form>
      </td>
    </tr>
  <?php endforeach; ?>
</table>
</main></div></body></html>
