<?php
require __DIR__ . '/includes/helpers.php';
$err = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $s = db()->prepare("SELECT * FROM users WHERE email=? AND estado=1");
    $s->execute([$email]);
    $u = $s->fetch();
    if ($u && password_verify($pass, $u['password'])) {
        unset($u['password']);
        $_SESSION['user'] = $u;
        header('Location: ' . ($u['tipo']==='admin' ? 'admin/index.php' : 'index.php'));
        exit;
    } else $err = 'Credenciais inválidas.';
}
$current=''; $pageTitle='Iniciar sessão — Lucinda';
require __DIR__ . '/includes/header.php';
?>
<section class="block">
  <div class="container" style="max-width:440px">
    <h2 class="section-title">Iniciar <em>sessão</em></h2>
    <?php if($err): ?><div class="alert err"><?= e($err) ?></div><?php endif; ?>
    <form method="post" class="card">
      <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
      <div class="form-row"><label>Email</label><input type="email" name="email" required></div>
      <div class="form-row"><label>Palavra-passe</label><input type="password" name="password" required></div>
      <button class="btn btn-gold" style="width:100%">Entrar</button>
      <p style="font-family:'Jost',sans-serif;font-size:13px;text-align:center;margin-top:14px;color:var(--ink-soft)">
        Ainda não tem conta? <a href="register.php" style="color:var(--champagne-2)">Crie aqui</a>
      </p>
      <p style="font-family:'Jost',sans-serif;font-size:11px;text-align:center;margin-top:8px;color:var(--ink-soft)">
        Demo: admin@lucinda.ao / admin123 · cliente@lucinda.ao / cliente123
      </p>
    </form>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
