-- ============================================================
--  Lucinda - Feitos com Pérolas
--  Base de Dados: perolas_db
--  Compatível com MySQL 5.7+ / MariaDB 10+
-- ============================================================

CREATE DATABASE IF NOT EXISTS perolas_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE perolas_db;

-- ------------------------------------------------------------
--  USERS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  nome      VARCHAR(120) NOT NULL,
  email     VARCHAR(120) UNIQUE NOT NULL,
  telefone  VARCHAR(50),
  password  VARCHAR(255) NOT NULL,
  tipo      ENUM('cliente','admin','producao') DEFAULT 'cliente',
  estado    BOOLEAN DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
--  CATEGORIES
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS categories (
  id   INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
--  PRODUCTS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  nome         VARCHAR(255) NOT NULL,
  descricao    TEXT,
  preco        DECIMAL(10,2) NOT NULL DEFAULT 0,
  quantidade   INT NOT NULL DEFAULT 0,
  cor          VARCHAR(100),
  material     VARCHAR(150),
  imagem       TEXT,
  tipo         ENUM('pronta','personalizada') DEFAULT 'pronta',
  categoria_id INT,
  destaque     BOOLEAN DEFAULT 0,
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (categoria_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
--  CUSTOM_ORDERS  (encomendas personalizadas)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS custom_orders (
  id                INT AUTO_INCREMENT PRIMARY KEY,
  user_id           INT,
  modelo            VARCHAR(150),
  largura           FLOAT,
  altura            FLOAT,
  profundidade      FLOAT,
  cor               VARCHAR(100),
  tipo_perola       VARCHAR(100),
  observacoes       TEXT,
  imagem_referencia TEXT,
  created_at        TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
--  ORDERS  (pedidos)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  codigo    VARCHAR(50) UNIQUE NOT NULL,
  user_id   INT,
  total     DECIMAL(10,2) NOT NULL DEFAULT 0,
  morada    VARCHAR(255),
  estado    ENUM('recebido','em_analise','producao','montagem','acabamento','pronto','entregue') DEFAULT 'recebido',
  pagamento ENUM('pendente','liquidado','cancelado') DEFAULT 'pendente',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
--  ORDER_ITEMS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS order_items (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  order_id   INT,
  product_id INT,
  quantidade INT,
  preco      DECIMAL(10,2),
  FOREIGN KEY (order_id)   REFERENCES orders(id)   ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ------------------------------------------------------------
--  PAYMENTS
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS payments (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  order_id     INT,
  valor        DECIMAL(10,2),
  metodo       ENUM('transferencia','multicaixa','express','dinheiro'),
  estado       ENUM('pendente','liquidado','cancelado') DEFAULT 'pendente',
  comprovativo TEXT,
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
--  PRODUCTION (histórico de estados)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS production (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  order_id   INT,
  estado     VARCHAR(50),
  observacao TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
--  SEED INICIAL
-- ============================================================
INSERT INTO categories (nome) VALUES
  ('Bolsa Pequena'),
  ('Bolsa Média'),
  ('Bolsa Grande'),
  ('Pasta de Pérolas'),
  ('Bolsa Luxo');

-- Admin padrão: admin@lucinda.ao / admin123
INSERT INTO users (nome, email, telefone, password, tipo) VALUES
  ('Administradora Lucinda', 'admin@lucinda.ao', '+244 900 000 000',
   '$2y$12$edeplr7MiXxtmbwm4/FYL.Swd8eEzSvjfdbFTQPl/4vuldSCasj5a', 'admin');

INSERT INTO products (nome, descricao, preco, quantidade, cor, material, imagem, tipo, categoria_id, destaque) VALUES
  ('Bolsa Aurora',     'Bolsa de mão em pérolas naturais brancas, fecho dourado.',         85000.00, 12, 'Branco',     'Pérola natural + Metal dourado', 'p1.jpg', 'pronta', 1, 1),
  ('Bolsa Champagne',  'Modelo médio em tons champanhe, ideal para festas.',               110000.00, 8, 'Champagne',  'Pérola + Cristal',               'p2.jpg', 'pronta', 2, 1),
  ('Clutch Marfim',    'Clutch elegante em marfim com detalhes prateados.',                 75000.00,15, 'Marfim',     'Pérola sintética premium',       'p3.jpg', 'pronta', 1, 1),
  ('Bolsa Pérola Real','Edição limitada com pérolas selecionadas à mão.',                  185000.00, 4, 'Branco/Ouro','Pérola natural + Ouro 18k',      'p4.jpg', 'pronta', 5, 1),
  ('Pasta Executiva',  'Pasta de pérolas para reuniões e eventos corporativos.',           135000.00, 6, 'Preto',      'Pérola + Couro genuíno',         'p5.jpg', 'pronta', 4, 1),
  ('Bolsa Lua',        'Formato meia-lua, tendência da estação.',                            95000.00,10, 'Rosé',       'Pérola + Resina',                'p6.jpg', 'pronta', 2, 1),
  ('Bolsa Noivado',    'Modelo nupcial em pérolas brancas com brilho discreto.',           165000.00, 3, 'Branco',     'Pérola natural + Cristais',      'p7.jpg', 'pronta', 5, 1),
  ('Mini Bolsa Stella','Mini bolsa para ocasiões especiais, alça removível.',               68000.00,20, 'Dourado',    'Pérola + Liga metálica',         'p8.jpg', 'pronta', 1, 1);
