CREATE TABLE usuarios (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    senha_hash VARCHAR(255) NOT NULL,
    perfil VARCHAR(20) NOT NULL
        CHECK (perfil IN ('admin', 'gestor', 'almoxarife'))
);

CREATE TABLE produtos (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    categoria VARCHAR(100),
    preco NUMERIC(10, 2),
    estoque INTEGER NOT NULL DEFAULT 0
        CHECK (estoque >= 0)
);

CREATE TABLE movimentacoes_estoque (
    id SERIAL PRIMARY KEY,
    produto_id INTEGER NOT NULL
        REFERENCES produtos(id),
    usuario_id INTEGER NOT NULL
        REFERENCES usuarios(id),
    tipo VARCHAR(10) NOT NULL
        CHECK (tipo IN ('entrada', 'saida')),
    quantidade INTEGER NOT NULL
        CHECK (quantidade > 0),
    motivo TEXT NOT NULL,
    criado_em TIMESTAMP NOT NULL DEFAULT NOW()
);

INSERT INTO usuarios (nome, email, senha_hash, perfil)
VALUES
('Administrador', 'admin@senai.supply', 'temporaria', 'admin'),
('Gestor', 'gestor@senai.supply', 'temporaria', 'gestor'),
('Almoxarife', 'almoxarife@senai.supply', 'temporaria', 'almoxarife');

INSERT INTO produtos (nome, categoria, preco, estoque)
VALUES
('Notebook', 'Informática', 3500.00, 10),
('Mouse', 'Informática', 45.00, 30),
('Teclado', 'Informática', 120.00, 20),
('Monitor', 'Informática', 850.00, 8);