DROP TABLE IF EXISTS ordens;
DROP TABLE IF EXISTS clientes;
DROP TABLE IF EXISTS funcionarios;

CREATE TABLE funcionarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    usuario VARCHAR(50),
    senha VARCHAR(32)
);

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    telefone VARCHAR(20),
    email VARCHAR(100),
    endereco VARCHAR(200)
);

CREATE TABLE ordens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT,
    aparelho VARCHAR(100),
    defeito TEXT,
    observacoes TEXT,
    status VARCHAR(20),
    data_entrada DATE,
    data_entrega DATE
);
