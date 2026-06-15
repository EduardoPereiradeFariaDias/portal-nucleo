-- Banco de dados do Portal B2B Núcleo
-- Execute este arquivo no MySQL para criar o banco e as tabelas

CREATE DATABASE IF NOT EXISTS portal_nucleo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portal_nucleo;

-- =========================================
-- Empresas parceiras (clientes do portal)
-- =========================================
CREATE TABLE IF NOT EXISTS empresas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_fantasia VARCHAR(120) NOT NULL,
    cnpj VARCHAR(20) NOT NULL UNIQUE,
    email VARCHAR(120) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    segmento VARCHAR(60) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =========================================
-- Pedidos feitos pelas empresas parceiras
-- =========================================
CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa_id INT NOT NULL,
    descricao VARCHAR(160) NOT NULL,
    valor DECIMAL(10,2) NOT NULL DEFAULT 0,
    status ENUM('pendente', 'em_andamento', 'concluido', 'cancelado') NOT NULL DEFAULT 'pendente',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (empresa_id) REFERENCES empresas(id) ON DELETE CASCADE
);

-- =========================================
-- Dados de exemplo
-- =========================================

-- Senha de todas as empresas abaixo: "parceiro123"
-- Hash gerado com password_hash('parceiro123', PASSWORD_DEFAULT)
INSERT INTO empresas (nome_fantasia, cnpj, email, senha_hash, segmento) VALUES
('Comercial Andrade Ltda', '12.345.678/0001-90', 'contato@andrade.com', '$2y$10$opmDfgtzHAFJyccXIT5nPOdX9KwB6ubQVhDLOHz2SSs/WeDnuPhMW', 'Varejo'),
('Distribuidora Silva & Filhos', '23.456.789/0001-11', 'contato@silvafilhos.com', '$2y$10$opmDfgtzHAFJyccXIT5nPOdX9KwB6ubQVhDLOHz2SSs/WeDnuPhMW', 'Distribuição'),
('Tech Office Suprimentos', '34.567.890/0001-22', 'contato@techoffice.com', '$2y$10$opmDfgtzHAFJyccXIT5nPOdX9KwB6ubQVhDLOHz2SSs/WeDnuPhMW', 'Tecnologia');

INSERT INTO pedidos (empresa_id, descricao, valor, status, criado_em) VALUES
(1, 'Renovação de licença ERP', 2400.00, 'concluido', NOW() - INTERVAL 25 DAY),
(1, 'Integração com marketplace', 5800.00, 'em_andamento', NOW() - INTERVAL 12 DAY),
(1, 'Suporte mensal - infraestrutura', 890.00, 'concluido', NOW() - INTERVAL 5 DAY),
(2, 'Implantação de dashboard BI', 7200.00, 'em_andamento', NOW() - INTERVAL 20 DAY),
(2, 'Consultoria de segurança', 3100.00, 'pendente', NOW() - INTERVAL 3 DAY),
(3, 'Desenvolvimento de portal web', 9800.00, 'concluido', NOW() - INTERVAL 40 DAY),
(3, 'Manutenção mensal', 650.00, 'concluido', NOW() - INTERVAL 8 DAY),
(3, 'Nova integração de API', 4200.00, 'pendente', NOW() - INTERVAL 1 DAY);
