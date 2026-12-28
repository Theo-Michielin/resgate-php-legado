DROP TABLE IF EXISTS historico_status;
DROP TABLE IF EXISTS ordens;
DROP TABLE IF EXISTS clientes;
DROP TABLE IF EXISTS funcionarios;

CREATE TABLE funcionarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    -- Vazia até o funcionário criar a própria senha no primeiro acesso.
    senha VARCHAR(255),
    codigo_acesso CHAR(64),
    codigo_vence_em DATETIME
);

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    telefone VARCHAR(20),
    email VARCHAR(100),
    endereco VARCHAR(200)
);

CREATE TABLE ordens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    aparelho VARCHAR(100) NOT NULL,
    defeito TEXT NOT NULL,
    observacoes TEXT,
    status VARCHAR(20) NOT NULL,
    data_entrada DATE NOT NULL,
    data_entrega DATE,
    FOREIGN KEY (cliente_id) REFERENCES clientes (id)
);

CREATE TABLE historico_status (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ordem_id INT NOT NULL,
    funcionario_id INT NOT NULL,
    status_anterior VARCHAR(20),
    status_novo VARCHAR(20) NOT NULL,
    mudou_em DATETIME NOT NULL,
    FOREIGN KEY (ordem_id) REFERENCES ordens (id),
    FOREIGN KEY (funcionario_id) REFERENCES funcionarios (id)
);
