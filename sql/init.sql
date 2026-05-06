-- ============================================
-- SISTEMA DE CONTROLE DE ORÇAMENTO PÚBLICO
-- Banco de Dados: PostgreSQL
-- ============================================
-- Como executar:
--   1. Crie o banco pelo pgAdmin ou terminal:
--      createdb orcamento_publico
--   2. Execute este script:
--      psql -d orcamento_publico -f banco.sql
-- ============================================

-- Tipo ENUM para categoria de despesa
-- No PostgreSQL ENUM é criado separado, antes da tabela
DO $$ BEGIN
    CREATE TYPE categoria_despesa AS ENUM (
        'Pessoal', 'Material', 'Serviços', 'Investimento', 'Outros'
    );
EXCEPTION
    WHEN duplicate_object THEN NULL;
END $$;

-- Tabela de Setores
-- SERIAL = equivalente ao AUTO_INCREMENT do MySQL
CREATE TABLE IF NOT EXISTS setores (
    id               SERIAL PRIMARY KEY,
    nome             VARCHAR(100)   NOT NULL,
    sigla            VARCHAR(10)    NOT NULL,
    orcamento_total  NUMERIC(15,2)  NOT NULL DEFAULT 0.00,
    criado_em        TIMESTAMP      DEFAULT NOW()
);

-- Tabela de Despesas
CREATE TABLE IF NOT EXISTS despesas (
    id            SERIAL PRIMARY KEY,
    setor_id      INTEGER           NOT NULL REFERENCES setores(id),
    descricao     VARCHAR(255)      NOT NULL,
    categoria     categoria_despesa NOT NULL,
    valor         NUMERIC(15,2)     NOT NULL,
    data_despesa  DATE              NOT NULL,
    criado_em     TIMESTAMP         DEFAULT NOW()
);

-- ============================================
-- DADOS DE EXEMPLO (seeds)
-- ============================================

INSERT INTO setores (nome, sigla, orcamento_total) VALUES
('Secretaria de Educação',       'SEDU',  850000.00),
('Secretaria de Saúde',          'SESA', 1200000.00),
('Secretaria de Obras',          'SEOB',  600000.00),
('Secretaria de Administração',  'SEAD',  300000.00),
('Secretaria de Finanças',       'SEFI',  200000.00);

INSERT INTO despesas (setor_id, descricao, categoria, valor, data_despesa) VALUES
(1, 'Pagamento de professores - Abril',    'Pessoal',      320000.00, '2024-04-05'),
(1, 'Compra de material escolar',          'Material',      45000.00, '2024-04-10'),
(1, 'Manutenção de escolas municipais',    'Serviços',      78000.00, '2024-04-18'),
(2, 'Folha de pagamento equipe de saúde',  'Pessoal',      500000.00, '2024-04-05'),
(2, 'Compra de medicamentos',              'Material',     210000.00, '2024-04-12'),
(2, 'Serviços de laboratório',             'Serviços',      95000.00, '2024-04-20'),
(2, 'Reforma UBS Central',                'Investimento',  180000.00, '2024-04-25'),
(3, 'Pavimentação Rua das Flores',         'Investimento',  230000.00, '2024-04-08'),
(3, 'Compra de materiais de construção',   'Material',      85000.00, '2024-04-15'),
(3, 'Aluguel de maquinário',              'Serviços',       42000.00, '2024-04-22'),
(4, 'Folha de pagamento administrativo',   'Pessoal',      120000.00, '2024-04-05'),
(4, 'Compra de material de escritório',    'Material',       8500.00, '2024-04-11'),
(4, 'Serviços de TI e suporte',           'Serviços',       18000.00, '2024-04-19'),
(5, 'Salários da equipe de finanças',      'Pessoal',       90000.00, '2024-04-05'),
(5, 'Sistema de gestão financeira',        'Serviços',       35000.00, '2024-04-14');

-- ============================================
-- TABELA DE USUÁRIOS (para sistema de login)
-- ============================================
CREATE TABLE IF NOT EXISTS usuarios (
    id         SERIAL PRIMARY KEY,
    nome       VARCHAR(100)  NOT NULL,
    email      VARCHAR(150)  NOT NULL UNIQUE,
    senha_hash VARCHAR(255)  NOT NULL,
    ativo      BOOLEAN       DEFAULT TRUE,
    criado_em  TIMESTAMP     DEFAULT NOW()
);

-- Usuário padrão: admin@admin.com / admin123
-- A senha é gerada com password_hash() do PHP (bcrypt)
INSERT INTO usuarios (nome, email, senha_hash) VALUES
(
    'Administrador',
    'admin@admin.com',
    'adm123'
);