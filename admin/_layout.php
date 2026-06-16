<?php
/** admin/_layout.php — header+sidebar do painel admin */
require_once __DIR__ . '/../includes/helpers.php';
requireAdmin();
$active = $active ?? '';
$pageTitle = $pageTitle ?? 'Admin · Lucinda';
?>
<!doctype html>
<html lang="pt"><head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($pageTitle) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head><body>
<div class="admin-wrap">
  <aside class="admin-side">
    <div class="brand-mini">Lucinda<small>ADMIN</small></div>
    <a href="index.php"    class="<?= $active==='dash'?'active':'' ?>">Dashboard</a>
    <a href="produtos.php" class="<?= $active==='prod'?'active':'' ?>">Produtos</a>
    <a href="pedidos.php"  class="<?= $active==='ped'?'active':'' ?>">Pedidos</a>
    <a href="clientes.php" class="<?= $active==='cli'?'active':'' ?>">Clientes</a>
    <a href="producao.php" class="<?= $active==='prc'?'active':'' ?>">Produção</a>
    <a href="pagamentos.php" class="<?= $active==='pag'?'active':'' ?>">Pagamentos</a>
    <a href="../index.php">Ver site →</a>
    <a href="../logout.php">Sair</a>
  </aside>
  <main class="admin-main">
