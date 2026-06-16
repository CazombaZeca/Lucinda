# Lucinda — Feitos com Pérolas

E-commerce para venda e encomenda de bolsas artesanais de pérolas.
Construído em **PHP 8 + MySQL** (com fallback SQLite para demonstração).

## Estrutura

```
Perolas-Lucinda/
├── assets/           # CSS, JS, imagens (logo Lucinda)
├── admin/            # painel administrativo
├── api/              # (reservado p/ endpoints AJAX)
├── config/db.php     # conexão à base de dados
├── data/             # SQLite usado em modo demo
├── includes/         # header, footer, helpers
├── uploads/          # imagens de produtos e encomendas
├── database.sql      # schema MySQL + seed
├── index.php         # homepage
├── loja.php          # catálogo
├── produto.php       # ficha de produto
├── carrinho.php      # carrinho
├── checkout.php      # finalizar compra (login obrigatório)
├── encomenda.php     # pedido personalizado
├── rastrear.php      # rastreio por código BP-AAAA-XXXXX
├── login.php / register.php / logout.php
├── sobre.php / contacto.php
└── README.md
```

## Como rodar (XAMPP / produção)

1. Copie a pasta para `htdocs/Perolas-Lucinda`.
2. Abra phpMyAdmin e importe `database.sql` (cria `perolas_db`).
3. Em `config/db.php` defina:
   ```php
   define('DB_DRIVER', 'mysql');
   define('DB_USER',   'root');
   define('DB_PASS',   '');
   ```
4. Aceda a `http://localhost/Perolas-Lucinda/`.

## Como rodar em modo demo (sem MySQL)

Basta `php -S 0.0.0.0:8000` dentro da pasta — `config/db.php` cria automaticamente `data/perolas.sqlite` com produtos e utilizadores de exemplo.

## Credenciais demo
- **Admin:** `admin@lucinda.ao` / `admin123`
- **Cliente:** `cliente@lucinda.ao` / `cliente123`

## Identidade visual
- **Marca:** Lucinda — Feitos com Pérolas
- **Tipografia:** Cormorant Garamond (títulos) + Jost (corpo/menu)
- **Paleta:**
  - Pérola `#f6f1ea`
  - Creme `#efe7da`
  - Champanhe `#c9a96e` / `#b08e52`
  - Tinta `#1a1a1a`
