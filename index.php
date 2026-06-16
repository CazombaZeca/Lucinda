<?php
$current = 'home';
$pageTitle = 'Lucinda — Bolsas artesanais feitas com pérolas';
require __DIR__ . '/includes/header.php';

$destaques = db()->query("SELECT * FROM products WHERE destaque=1 ORDER BY id LIMIT 8")->fetchAll();
?>
<!-- HERO -->
<section class="hero">
  <div class="container hero-inner" style="max-width:100%;padding:0">
    <div class="hero-text">
      <span class="eyebrow">Atelier · Luanda</span>
      <h1>Bolsas que se<br>vestem de <em>pérolas</em>.</h1>
      <p class="lead">Cada peça nasce do tear das mãos da Lucinda Carvalho: pérola a pérola, fio a fio. Edições limitadas, encomendas exclusivas, beleza que dura.</p>
      <div class="hero-ctas">
        <a href="<?= BASE_URL ?>/loja.php" class="btn">Explorar a coleção</a>
        <a href="<?= BASE_URL ?>/encomenda.php" class="btn btn-outline">Encomendar à medida</a>
      </div>
      <div class="hero-meta">
        <div><b>16+</b>modelos exclusivos</div>
        <div><b>100%</b>feitas à mão</div>
        <div><b>6m</b>garantia</div>
      </div>
    </div>
    <div class="hero-img">
      <img src="<?= BASE_URL ?>/assets/images/hero.jpg" alt="Bolsa Pearl Clutch — coleção Lucinda">
      <div class="hero-badge"><b>Pearl Clutch</b>Edição noivado</div>
    </div>
  </div>
</section>

<!-- MARQUEE -->
<div class="marquee" aria-hidden="true">
  <div class="track">
    <span>Feito à mão em Luanda</span><span>Pérolas selecionadas</span><span>Edições limitadas</span><span>Encomendas personalizadas</span><span>Entrega em todo o país</span>
    <span>Feito à mão em Luanda</span><span>Pérolas selecionadas</span><span>Edições limitadas</span><span>Encomendas personalizadas</span><span>Entrega em todo o país</span>
  </div>
</div>

<!-- BENEFITS -->
<section class="benefits">
  <div class="container" style="max-width:1240px;padding:0">
    <div class="grid">
      <div class="benefit">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M3 7h13v9H3z"/><path d="M16 10h4l1 3v3h-5"/><circle cx="6.5" cy="18" r="1.5"/><circle cx="17.5" cy="18" r="1.5"/></svg>
        <h4>Entrega Cuidada</h4>
        <p>Embalagem premium e envio em todo o território.</p>
      </div>
      <div class="benefit">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 3l8 4v5c0 5-3.5 8-8 9-4.5-1-8-4-8-9V7z"/><path d="M9 12l2 2 4-4"/></svg>
        <h4>Compra Segura</h4>
        <p>Site protegido com SSL e dados criptografados.</p>
      </div>
      <div class="benefit">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><rect x="3" y="6" width="18" height="13" rx="2"/><path d="M3 10h18M7 15h3"/></svg>
        <h4>Parcele em 6x</h4>
        <p>Sem juros nos principais cartões e Express.</p>
      </div>
      <div class="benefit">
        <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 3l3 3 4 1-1 4 3 3-3 3 1 4-4 1-3 3-3-3-4-1 1-4-3-3 3-3-1-4 4-1z"/><path d="M9 12l2 2 4-4"/></svg>
        <h4>Garantia 6 meses</h4>
        <p>Sobre acabamentos, fios e fechos da peça.</p>
      </div>
    </div>
  </div>
</section>

<!-- ATELIER -->
<section class="block atelier">
  <div class="container">
    <div class="row">
      <div class="img-wrap">
        <img src="<?= BASE_URL ?>/uploads/products/p06-aurora-marfim.jpg" alt="Atelier Lucinda — bolsa Aurora Marfim">
      </div>
      <div class="text">
        <span class="eyebrow">A nossa história</span>
        <h2>Pérola a pérola,<br>uma <em>história</em> a cada bolsa.</h2>
        <p>O atelier nasceu em Luanda da paixão por trabalhos manuais e pelo brilho discreto das pérolas. Cada modelo é uma pequena obra que pode levar de dois a sete dias para ser concluída.</p>
        <p>Selecionamos pérolas calibradas, fios encerados resistentes e forros em cetim — para que a bolsa seja leve, durável e bonita por dentro como por fora.</p>
        <a href="<?= BASE_URL ?>/sobre.php" class="btn btn-outline" style="margin-top:14px">Conhecer o atelier</a>
        <div class="signature">— Lucinda Carvalho</div>
      </div>
    </div>
  </div>
</section>

<!-- COLEÇÕES -->
<section class="block tight">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Coleções</span>
      <h2 class="section-title">Escolha pela <em>ocasião</em></h2>
    </div>
    <div class="cats-strip">
      <a href="<?= BASE_URL ?>/loja.php?cat=5" class="cat-card">
        <img src="<?= BASE_URL ?>/uploads/products/p05-pearl-clutch.jpg" alt="">
        <div class="label"><span class="eyebrow">Luxo & Noivado</span><h3>Edições especiais</h3></div>
      </a>
      <a href="<?= BASE_URL ?>/loja.php?cat=2" class="cat-card">
        <img src="<?= BASE_URL ?>/uploads/products/p12-crescent-pearl.jpg" alt="">
        <div class="label"><span class="eyebrow">Bolsa Média</span><h3>Para o dia-a-dia</h3></div>
      </a>
      <a href="<?= BASE_URL ?>/loja.php?cat=1" class="cat-card">
        <img src="<?= BASE_URL ?>/uploads/products/p04-mini-rubi.jpg" alt="">
        <div class="label"><span class="eyebrow">Mini Bolsa</span><h3>Festas & Eventos</h3></div>
      </a>
    </div>
  </div>
</section>

<!-- PRODUTOS EM DESTAQUE -->
<section class="block" style="background:#fff">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Coleção 2026</span>
      <h2 class="section-title">Mais <em>desejadas</em></h2>
      <p class="section-sub">Edições limitadas — algumas peças únicas</p>
    </div>
    <div class="products">
      <?php foreach ($destaques as $i=>$p): ?>
      <a href="<?= BASE_URL ?>/produto.php?id=<?= $p['id'] ?>" class="product-card">
        <div class="thumb">
          <img src="<?= BASE_URL ?>/<?= product_image($p['imagem']) ?>" alt="<?= e($p['nome']) ?>">
          <?php if ($p['quantidade']<=3): ?><span class="badge gold">Últimas <?= (int)$p['quantidade'] ?></span>
          <?php elseif ($i<2): ?><span class="badge">Novo</span><?php endif; ?>
          <span class="quick">Ver detalhe</span>
        </div>
        <div class="info">
          <div class="cat"><?= e($p['cor']) ?></div>
          <h3><?= e($p['nome']) ?></h3>
          <div class="price"><?= money((float)$p['preco']) ?></div>
        </div>
      </a>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center;margin-top:48px">
      <a href="<?= BASE_URL ?>/loja.php" class="btn btn-outline">Ver toda a coleção</a>
    </div>
  </div>
</section>

<!-- FRETE BAND -->
<section class="frete-band">
  <div class="bg"><img src="<?= BASE_URL ?>/assets/images/band.jpg" alt=""></div>
  <div class="container">
    <span class="eyebrow" style="color:var(--champagne)">Vantagem Lucinda</span>
    <h2>Frete <em>grátis</em><br>acima de 150.000 Kz</h2>
    <p>Em compras para Luanda e província</p>
    <a class="btn" href="<?= BASE_URL ?>/loja.php">Comprar agora</a>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="tests">
  <div class="container">
    <div class="section-head">
      <span class="eyebrow">Clientes Lucinda</span>
      <h2 class="section-title">O que <em>dizem</em></h2>
    </div>
    <div class="grid">
      <div class="test-card">
        <div class="quote-mark">"</div>
        <div class="stars">★★★★★</div>
        <p>Recebi a minha bolsa para o casamento e fui o centro das atenções. Acabamento impecável, pérola por pérola.</p>
        <div class="who"><b>Maria L.</b>Luanda</div>
      </div>
      <div class="test-card">
        <div class="quote-mark">"</div>
        <div class="stars">★★★★★</div>
        <p>Pedi uma bolsa personalizada com as medidas que queria. Atendimento atencioso e entrega rápida.</p>
        <div class="who"><b>Sandra M.</b>Benguela</div>
      </div>
      <div class="test-card">
        <div class="quote-mark">"</div>
        <div class="stars">★★★★★</div>
        <p>Já é a segunda. Qualidade, embalagem e brilho que não se vê em outro lado.</p>
        <div class="who"><b>Isabel C.</b>Huambo</div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
