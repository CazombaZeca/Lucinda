<?php
require __DIR__ . '/includes/helpers.php';
$ok=false;
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $ok = true; // demo
}
$current='contacto'; $pageTitle='Contacto — Lucinda';
require __DIR__ . '/includes/header.php';
?>
<section class="block">
  <div class="container" style="max-width:640px">
    <h2 class="section-title">Fale <em>connosco</em></h2>
    <p class="section-sub">Respondemos em até 24 horas</p>
    <?php if($ok): ?><div class="alert ok">Mensagem enviada. Obrigada!</div><?php endif; ?>
    <form method="post" class="card">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <div class="form-row"><label>Nome</label><input name="nome" required></div>
      <div class="form-row"><label>Email</label><input type="email" name="email" required></div>
      <div class="form-row"><label>Mensagem</label><textarea name="msg" required></textarea></div>
      <button class="btn btn-gold">Enviar</button>
    </form>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
