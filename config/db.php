<?php
/**
 * config/db.php
 * Conexão à base de dados.
 *
 * Em produção (XAMPP/servidor), define DB_DRIVER=mysql e usa as credenciais reais.
 * Em ambiente de demonstração, cai para SQLite (data/perolas.sqlite) automaticamente
 * caso a conexão MySQL falhe, para que o site continue navegável.
 */

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ------------------------------------------------------------
// Configurações (ajuste em produção)
// ------------------------------------------------------------
define('DB_DRIVER',   getenv('DB_DRIVER')   ?: 'mysql');   // 'mysql' ou 'sqlite'
define('DB_HOST',     getenv('DB_HOST')     ?: 'localhost');
define('DB_NAME',     getenv('DB_NAME')     ?: 'perolas_db');
define('DB_USER',     getenv('DB_USER')     ?: 'root');
define('DB_PASS',     getenv('DB_PASS')     ?: '');
define('SITE_NAME',   'Lucinda');
define('SITE_SLOGAN', 'Feitos com Pérolas');
define('BASE_URL',    'http://localhost/lucinda');   // ex.: 'http://localhost/Perolas-Lucinda' em XAMPP

// ------------------------------------------------------------
// Conexão PDO
// ------------------------------------------------------------
function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;

    try {
        if (DB_DRIVER === 'mysql') {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } else {
            $sqliteFile = __DIR__ . '/../data/perolas.sqlite';
            $needsSeed  = !file_exists($sqliteFile);
            if (!is_dir(dirname($sqliteFile))) {
                mkdir(dirname($sqliteFile), 0775, true);
            }
            $pdo = new PDO('sqlite:' . $sqliteFile, null, null, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            $pdo->exec('PRAGMA foreign_keys = ON');
            if ($needsSeed) seedSqlite($pdo);
        }
    } catch (Throwable $e) {
        die('Erro de ligação à base de dados: ' . htmlspecialchars($e->getMessage()));
    }
    return $pdo;
}

// ------------------------------------------------------------
// Seed mínimo para demonstração em SQLite
// ------------------------------------------------------------
function seedSqlite(PDO $pdo): void {
    $pdo->exec("CREATE TABLE users(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nome TEXT, email TEXT UNIQUE, telefone TEXT,
        password TEXT, tipo TEXT DEFAULT 'cliente',
        estado INTEGER DEFAULT 1,
        created_at TEXT DEFAULT CURRENT_TIMESTAMP)");
    $pdo->exec("CREATE TABLE categories(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nome TEXT)");
    $pdo->exec("CREATE TABLE products(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        nome TEXT, descricao TEXT, preco REAL DEFAULT 0,
        quantidade INTEGER DEFAULT 0, cor TEXT, material TEXT,
        imagem TEXT, tipo TEXT DEFAULT 'pronta',
        categoria_id INTEGER, destaque INTEGER DEFAULT 0,
        created_at TEXT DEFAULT CURRENT_TIMESTAMP)");
    $pdo->exec("CREATE TABLE custom_orders(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER, modelo TEXT,
        largura REAL, altura REAL, profundidade REAL,
        cor TEXT, tipo_perola TEXT,
        observacoes TEXT, imagem_referencia TEXT,
        created_at TEXT DEFAULT CURRENT_TIMESTAMP)");
    $pdo->exec("CREATE TABLE orders(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        codigo TEXT UNIQUE, user_id INTEGER,
        total REAL DEFAULT 0, morada TEXT,
        estado TEXT DEFAULT 'recebido',
        pagamento TEXT DEFAULT 'pendente',
        created_at TEXT DEFAULT CURRENT_TIMESTAMP)");
    $pdo->exec("CREATE TABLE order_items(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        order_id INTEGER, product_id INTEGER,
        quantidade INTEGER, preco REAL)");
    $pdo->exec("CREATE TABLE payments(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        order_id INTEGER, valor REAL,
        metodo TEXT, estado TEXT DEFAULT 'pendente',
        comprovativo TEXT,
        created_at TEXT DEFAULT CURRENT_TIMESTAMP)");
    $pdo->exec("CREATE TABLE production(
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        order_id INTEGER, estado TEXT, observacao TEXT,
        created_at TEXT DEFAULT CURRENT_TIMESTAMP)");

    // Seed
    $cats = ['Bolsa Pequena','Bolsa Média','Bolsa Grande','Pasta de Pérolas','Bolsa Luxo'];
    $stmt = $pdo->prepare("INSERT INTO categories(nome) VALUES(?)");
    foreach ($cats as $c) $stmt->execute([$c]);

    $admin = password_hash('admin123', PASSWORD_DEFAULT);
    $cli   = password_hash('cliente123', PASSWORD_DEFAULT);
    $pdo->prepare("INSERT INTO users(nome,email,telefone,password,tipo) VALUES(?,?,?,?,?)")
        ->execute(['Administradora Lucinda','admin@lucinda.ao','+244 900 000 000',$admin,'admin']);
    $pdo->prepare("INSERT INTO users(nome,email,telefone,password,tipo) VALUES(?,?,?,?,?)")
        ->execute(['Cliente Demo','cliente@lucinda.ao','+244 911 111 111',$cli,'cliente']);

    // 16 modelos reais do atelier Lucinda Carvalho
    // [nome, descricao, preco, qty, cor, material, imagem, categoria_id, destaque]
    $products = [
        ['Marfim Flor',         'Mini bolsa estruturada montada à mão com pérolas em forma de flor, forro em cetim amarelo. Modelo icónico do atelier.',           89000, 6,'Marfim',     'Pérola ABS premium + Cetim',           'p01-marfim-flor.jpg',     1, 1],
        ['Pop Carmim',          'Edição exclusiva crossbody em pérolas vermelhas e pretas com motivo gráfico. Alça longa em pérolas.',                          112000, 4,'Vermelho/Preto','Pérola acrílica + Fio encerado',     'p02-pop-carmim.jpg',      2, 1],
        ['Prata Luxo',          'Bolsa de mão em pérolas prateadas com franjas. Acabamento metalizado intenso e brilho discreto.',                              145000, 5,'Prata',      'Pérola metalizada + Metal',            'p03-prata-luxo.jpg',      5, 1],
        ['Mini Rubi',           'Mini bolsa em pérolas vermelhas facetadas com alça crossbody longa. Caixa fechada com fecho lateral.',                          78000,10,'Vermelho',   'Cristal acrílico + Pérola',            'p04-mini-rubi.jpg',       1, 1],
        ['Pearl Clutch',        'Clutch trapezoidal em pérolas brancas grandes, asa estruturada de pérolas. Para noivado e ocasiões especiais.',                155000, 3,'Branco',     'Pérola natural sintética',             'p05-pearl-clutch.jpg',    5, 1],
        ['Aurora Marfim',       'Modelo médio em pérolas marfim com flores tridimensionais, forro em cetim. Alça de mão estruturada.',                          125000, 5,'Marfim',     'Pérola ABS + Cetim de seda',           'p06-aurora-marfim.jpg',   2, 1],
        ['Baguette Pearl',      'Bolsa baguette em pérolas grandes tom champanhe. Modelo aconchegante de pegar na mão.',                                        135000, 4,'Champagne',  'Pérola premium + Metal',               'p07-baguette-pearl.jpg',  2, 1],
        ['Tote Onyx',           'Tote midi totalmente em pérolas pretas. Versão dia-a-dia elegante. Tamanho confortável para essenciais.',                      168000, 4,'Preto',      'Pérola acrílica negra',                'p08-tote-onyx.jpg',       3, 1],
        ['Carmim Clutch',       'Clutch retangular em pérolas vermelhas com tampa e fecho discreto. Pega curta no topo.',                                       115000, 6,'Vermelho',   'Pérola acrílica',                      'p09-carmim-clutch.jpg',   1, 0],
        ['Kelly Noire',         'Inspiração Kelly em pérolas pretas com fechos dourados duplos. A bolsa mais desejada do atelier.',                             198000, 2,'Preto/Ouro', 'Pérola + Liga dourada',                'p10-kelly-noire.jpg',     5, 1],
        ['Champagne Mini',      'Mini bolsa em pérolas champanhe metalizadas, alça superior. Estilo retrô refinado.',                                            88000, 8,'Champagne',  'Pérola metalizada',                    'p11-champagne-mini.jpg',  1, 0],
        ['Crescent Pearl',      'Baguette crescente em pérolas brancas grandes, asa superior arredondada com pérolas XL.',                                     142000, 5,'Branco',     'Pérola sintética premium',             'p12-crescent-pearl.jpg',  2, 1],
        ['Fuchsia Glam',        'Bolsa rosa fúcsia em pérolas facetadas + mini chaveiro a condizer. Edição vibrante e divertida.',                              132000, 4,'Fúcsia',     'Cristal acrílico',                     'p13-fuchsia-glam.jpg',    2, 0],
        ['Square Silver',       'Modelo quadrado em pérolas prateadas com asa também quadrada. Linhas geométricas modernas.',                                  152000, 3,'Prata',      'Pérola metalizada',                    'p14-square-silver.jpg',   2, 0],
        ['Transparente Noir',   'Bolsa transparente com moldura em pérolas pretas + lenço de seda incluído. Linha vanguarda.',                                  138000, 3,'Preto/Cristal','Acrílico + Pérola + Seda',           'p15-transparente-noir.jpg',3,0],
        ['Branca Botânica',     'Bolsa estruturada em pérolas brancas com flores tridimensionais + alça crossbody em pérolas. Edição botânica.',                175000, 2,'Branco',     'Pérola + Cetim',                       'p16-branca-botanica.jpg', 5, 1],
    ];
    $stmt = $pdo->prepare("INSERT INTO products(nome,descricao,preco,quantidade,cor,material,imagem,categoria_id,destaque) VALUES(?,?,?,?,?,?,?,?,?)");
    foreach ($products as $p) $stmt->execute($p);
}
