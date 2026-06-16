<?php
/** includes/header.php */
require_once __DIR__ . '/helpers.php';
$current = $current ?? '';
$pageTitle = $pageTitle ?? 'Lucinda — Feitos com Pérolas';
?>
<!doctype html>
<html lang="pt">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle) ?> Lucinda - Bolsas</title>
<meta name="description" content="Lucinda — Bolsas artesanais feitas com pérolas. Edições limitadas, encomendas personalizadas. Luanda, Angola.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Inter:wght@300;400;500&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="icon" type="image/png" href="<?= BASE_URL ?>/assets/images/logo-lucinda.png">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/style.css">
</head>
<body>

<div class="topbar">
  <div class="container">
    <span>Encomendas personalizadas</span>
    <span>
<?php if (user() && isset(user()['nome'])): ?>
    Olá, <?= e(user()['nome']) ?> ·
    <a href="<?= BASE_URL ?>/logout.php">Sair</a>
<?php else: ?>
    <a href="<?= BASE_URL ?>/login.php">Entrar</a> ·
    <a href="<?= BASE_URL ?>/register.php">Criar conta</a>
<?php endif; ?>
</span>
</div>
</div>

<header class="site-header">
  <div class="container">
    <nav class="main-nav left">
      <a href="<?= BASE_URL ?>/index.php"    class="<?= $current==='home'?'active':'' ?>">Início</a>
      <a href="<?= BASE_URL ?>/loja.php"     class="<?= $current==='loja'?'active':'' ?>">Loja</a>
      <a href="<?= BASE_URL ?>/encomenda.php"class="<?= $current==='encomenda'?'active':'' ?>">Encomendar</a>
    </nav>
    <a href="<?= BASE_URL ?>/index.php" aria-label="Lucinda" style="display:block">
      <img src="<?= BASE_URL ?>/assets/images/logo-lucinda.png" alt="Lucinda — Feitos com Pérolas" class="brand-logo">
    </a>
    <nav class="main-nav right">
      <a href="<?= BASE_URL ?>/rastrear.php" class="<?= $current==='rastrear'?'active':'' ?>">Rastrear</a>
      <a href="<?= BASE_URL ?>/carrinho.php" class="icon-btn" aria-label="Carrinho">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M6 7h13l-1.4 10.5a2 2 0 0 1-2 1.7H9.4a2 2 0 0 1-2-1.7L6 7Z"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/></svg>
        <span class="count"><?= cart_count() ?></span>
      </a>
    </nav>
  </div>
</header>
