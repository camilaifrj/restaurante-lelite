CREATE DATABASE IF NOT EXISTS lelite CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE lelite;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    tipo ENUM('cliente','admin') NOT NULL DEFAULT 'cliente',
    foto VARCHAR(255) DEFAULT NULL,
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    descricao TEXT NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    categoria VARCHAR(80) NOT NULL,
    foto VARCHAR(255) DEFAULT NULL,
    ativo TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    data_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10,2) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'Recebido',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

CREATE TABLE IF NOT EXISTS pedido_itens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    produto_id INT NOT NULL,
    nome_produto VARCHAR(150) NOT NULL,
    quantidade INT NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
    FOREIGN KEY (produto_id) REFERENCES produtos(id)
);

INSERT INTO produtos (nome, descricao, preco, categoria) VALUES
('Burrata com Tomates Confitados', 'Burrata cremosa, tomates confitados, manjericão fresco e pão tostado.', 30.00, 'Entradas'),
('Focaccia da Casa', 'Focaccia artesanal com alecrim, azeite e flor de sal.', 24.00, 'Entradas'),
('Bruschetta Tradicional', 'Pão tostado, tomates frescos, manjericão e parmesão.', 28.00, 'Entradas'),

('Fettuccine Lelité', 'Massa artesanal ao molho cremoso de parmesão e cogumelos salteados.', 42.00, 'Pratos principais'),
('Filé ao Molho da Casa', 'Filé grelhado, purê de batatas cremoso e molho especial e ervas.', 48.00, 'Pratos principais'),
('Lasanha da Casa', 'Camadas de massa fresca, molho bolonhesa, molho branco e queijo gratinado.', 32.00, 'Pratos principais'),
('Rigatoni ao Molho Rosé', 'Rigatoni com molho rosé cremoso, parmesão, frango grelhado e manjericão fresco.', 46.00, 'Pratos principais'),

('Pizza Lelité', 'Mozzarella, burrata, tomates confitados, manjericão e azeite.', 58.00, 'Pizzas artesanais'),
('Margherita', 'Mozzarella, molho de tomate artesanal, manjericão e azeite.', 52.00, 'Pizzas artesanais'),
('Quatro Queijos', 'Mozzarella, gorgonzola, parmesão e provolone.', 58.00, 'Pizzas artesanais'),
('Funghi', 'Mozzarella, cogumelos salteados, alho e ervas frescas.', 60.00, 'Pizzas artesanais'),
('Frango com Catupiry', 'Mozzarella, frango desfiado, azeitona preta e catupiry.', 56.00, 'Pizzas artesanais'),
('Pizza de Calabresa', 'Mozzarella, calabresa de qualidade, azeitona preta e cebola roxa.', 54.00, 'Pizzas artesanais'),

('Tiramisù Lelité', 'Camadas de creme de mascarpone, café, biscoito e cacau.', 28.00, 'Sobremesas'),
('Petit Gâteau', 'Bolo de chocolate com recheio cremoso, servido com morangos.', 25.00, 'Sobremesas'),
('Cheesecake de Morango', 'Cheesecake cremoso com calda artesanal de morangos.', 27.00, 'Sobremesas'),
('Brownie da Casa', 'Brownie de chocolate intenso, calda de caramelo e sorvete de baunilha.', 26.00, 'Sobremesas');
