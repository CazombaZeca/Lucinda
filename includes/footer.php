<?php /** includes/footer.php */ ?>
<section class="insta">
  <div class="container">
    <div class="head">
      <span class="eyebrow">Siga-nos</span>
      <h2>@lucinda_carvalho0</h2>
      <div class="handle">Cada peça, cada cliente, cada história — no nosso Instagram.</div>
    </div>
    <div class="row">
      <?php
        $insta = ['p01-marfim-flor.jpg','p12-crescent-pearl.jpg','p10-kelly-noire.jpg','p13-fuchsia-glam.jpg','p16-branca-botanica.jpg','p07-baguette-pearl.jpg'];
        foreach ($insta as $f): ?>
        <a href="https://instagram.com/lucinda_carvalho0" target="_blank" rel="noopener">
          <img src="<?= BASE_URL ?>/uploads/products/<?= $f ?>" alt="">
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<footer class="site-footer">
  <div class="container">
    <div class="grid">
      <div class="brand-block">
        <div class="brand-text">Lucinda<small>FEITOS COM PÉROLAS</small></div>
        <p>Atelier de bolsas artesanais montadas pérola por pérola em Luanda. Edições limitadas, encomendas exclusivas.</p>
        <div class="socials">
          <a href="https://instagram.com/lucinda_carvalho0" target="_blank" aria-label="Instagram"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/></svg></a>
          <a href="#" aria-label="WhatsApp"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 12a9 9 0 0 1-13.4 7.8L3 21l1.3-4.5A9 9 0 1 1 21 12Z"/><path d="M9 9c0 4 2.5 6.5 6.5 6.5L17 14l-2-1-1.2 1c-1.5-.4-2.4-1.3-2.8-2.8L12 10l-1-2-2 1Z"/></svg></a>
          <a href="#" aria-label="TikTok"><svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M16 3v3a4 4 0 0 0 4 4v3a7 7 0 0 1-4-1.3V16a5 5 0 1 1-5-5h1v3h-1a2 2 0 1 0 2 2V3h3Z"/></svg></a>
        </div>
      </div>
      <div>
        <h5>Atelier</h5>
        <a href="<?= BASE_URL ?>/sobre.php">A nossa história</a>
        <a href="<?= BASE_URL ?>/loja.php">Coleção</a>
        <a href="<?= BASE_URL ?>/encomenda.php">Personalizada</a>
        <a href="<?= BASE_URL ?>/rastrear.php">Rastrear pedido</a>
      </div>
      <div>
        <h5>Apoio</h5>
        <a href="<?= BASE_URL ?>/contacto.php">Contacto</a>
        <a href="#">Trocas e devoluções</a>
        <a href="#">Cuidados com a peça</a>
        <a href="#">FAQ</a>
      </div>
      <div>
        <h5>Contactos</h5>
        <a>+244 951 965 096</a>
        <a>contacto@lucinda.ao</a>
        <a>Luanda — Angola</a>
        <a>Seg – Sáb · 09h – 18h</a>
      </div>
    </div>
    <div class="copy">
      <span>© <?= date('Y') ?> Lucinda — Feitos com Pérolas</span>
      <span>Atelier Lucinda Carvalho</span>
    </div>
  </div>
</footer>
<script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body></html>
