<?php
require __DIR__ . '/includes/helpers.php';
$err='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $nome = trim($_POST['nome']);
    $email= trim($_POST['email']);
    $tel  = trim($_POST['telefone']);
    $pass = $_POST['password'];
    if (strlen($pass)<6) $err='A palavra-passe deve ter pelo menos 6 caracteres.';
    else try {
        db()->prepare("INSERT INTO users(nome,email,telefone,password,tipo) VALUES(?,?,?,?, 'cliente')")
            ->execute([$nome,$email,$tel,password_hash($pass,PASSWORD_DEFAULT)]);
        header('Location: login.php'); exit;
    } catch(Throwable $e) { $err = 'Email já registado.'; }
}
$pageTitle='Criar conta — Lucinda';
require __DIR__ . '/includes/header.php';
?>
<section class="block">
  <div class="container" style="max-width:480px">
    <h2 class="section-title">Criar <em>conta</em></h2>
    <?php if($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
    <form method="post" class="card">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <div class="form-row"><label>Nome</label><input name="nome" required></div>
      <div class="form-row"><label>Email</label><input type="email" name="email" required></div>
      <div class="form-row"><label>Telefone</label><input name="telefone"></div>
      <div class="form-row"><label>Palavra-passe</label><input type="password" name="password" required></div>
      <button class="btn btn-gold" style="width:100%">Registar</button>
    </form>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
