-- ====================================
-- BANCO DE DADOS DO PORTFÓLIO - VERSÃO CORRIGIDA
-- ====================================

-- Deletar banco se existir (para começar do zero)
DROP DATABASE IF EXISTS portfolio_db;

-- Criar o banco de dados
CREATE DATABASE portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;

-- ====================================
-- TABELA DE PROJETOS
-- ====================================
CREATE TABLE projetos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descricao TEXT NOT NULL,
    area_conhecimento VARCHAR(50) NOT NULL,
    tecnologias VARCHAR(300),
    link_github VARCHAR(500),
    link_demo VARCHAR(500),
    imagem VARCHAR(500),
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    destaque BOOLEAN DEFAULT FALSE
);

-- ====================================
-- TABELA DE CONTATOS/MENSAGENS
-- ====================================
CREATE TABLE contatos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    email VARCHAR(200) NOT NULL,
    assunto VARCHAR(200),
    mensagem TEXT NOT NULL,
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    lida BOOLEAN DEFAULT FALSE
);

-- ====================================
-- INSERIR PROJETOS DE EXEMPLO (20 PROJETOS)
-- ====================================
INSERT INTO projetos (titulo, descricao, area_conhecimento, tecnologias, link_github, destaque) VALUES
('Portfólio Pessoal', 'Site portfólio completo com todas as áreas do conhecimento desenvolvidas durante o ensino médio técnico.', 'T.I.', 'HTML, CSS, JavaScript, PHP, MySQL', 'https://github.com/seu-usuario/portfolio', TRUE),

('Sistema de Gestão Escolar', 'Aplicação web para gerenciamento de alunos, notas e frequência escolar com interface intuitiva.', 'T.I.', 'PHP, MySQL, Bootstrap, JavaScript', 'https://github.com/seu-usuario/sistema-escolar', TRUE),

('Calculadora Científica', 'Calculadora com funções avançadas incluindo trigonometria, logaritmos e operações com matrizes.', 'Matemática', 'JavaScript, HTML, CSS', 'https://github.com/seu-usuario/calculadora', FALSE),

('Quiz de História', 'Jogo educativo sobre História do Brasil com perguntas de múltipla escolha e sistema de pontuação.', 'Humanas', 'JavaScript, HTML, CSS', 'https://github.com/seu-usuario/quiz-historia', FALSE),

('Simulador de Física', 'Simulações interativas de conceitos de cinemática e dinâmica com visualizações em tempo real.', 'Natureza', 'JavaScript, Canvas, HTML, CSS', 'https://github.com/seu-usuario/simulador-fisica', TRUE),

('Tabela Periódica Interativa', 'Interface interativa para explorar elementos químicos com informações detalhadas e propriedades.', 'Natureza', 'React, CSS', 'https://github.com/seu-usuario/tabela-periodica', FALSE),

('Tradutor Automático', 'Aplicação que traduz textos entre português e inglês usando API de tradução.', 'Linguagens', 'JavaScript, HTML, CSS', 'https://github.com/seu-usuario/tradutor', FALSE),

('Biblioteca Virtual', 'Sistema de catálogo de livros com busca, favoritos e recomendações personalizadas.', 'Linguagens', 'Node.js, Express, MongoDB', 'https://github.com/seu-usuario/biblioteca', TRUE),

('Dashboard COVID-19', 'Painel com estatísticas em tempo real sobre casos de COVID-19 no Brasil com gráficos interativos.', 'Matemática', 'JavaScript, Chart.js', 'https://github.com/seu-usuario/covid-dashboard', FALSE),

('Sistema de Criptografia', 'Aplicação para criptografar e descriptografar mensagens usando algoritmos de segurança.', 'T.I.', 'Python, Flask', 'https://github.com/seu-usuario/criptografia', TRUE),

('App de Meditação', 'Aplicativo com exercícios guiados de respiração e meditação para bem-estar mental.', 'Linguagens', 'JavaScript, HTML, CSS', 'https://github.com/seu-usuario/meditacao', FALSE),

('Gerador de Gráficos', 'Ferramenta para criar gráficos estatísticos a partir de dados inseridos pelo usuário.', 'Matemática', 'JavaScript, D3.js, HTML, CSS', 'https://github.com/seu-usuario/graficos', FALSE),

('Mapa de Biomas', 'Visualização interativa dos biomas brasileiros com informações sobre fauna e flora.', 'Natureza', 'Leaflet.js, JavaScript, HTML, CSS', 'https://github.com/seu-usuario/biomas', FALSE),

('Quiz de Filosofia', 'Jogo educativo sobre pensadores e correntes filosóficas com explicações detalhadas.', 'Humanas', 'JavaScript, HTML, CSS', 'https://github.com/seu-usuario/quiz-filosofia', FALSE),

('Conversor de Unidades', 'Aplicação para converter entre diferentes unidades de medida.', 'Matemática', 'JavaScript, HTML, CSS', 'https://github.com/seu-usuario/conversor', FALSE),

('Sistema de Blog', 'Plataforma de blog com sistema de posts, comentários e categorias.', 'T.I.', 'PHP, MySQL, Bootstrap', 'https://github.com/seu-usuario/blog', FALSE),

('Jogo da Velha com IA', 'Jogo da velha onde você joga contra uma inteligência artificial.', 'T.I.', 'JavaScript, HTML, CSS', 'https://github.com/seu-usuario/jogo-velha', FALSE),

('Calculadora de IMC', 'Aplicação para calcular Índice de Massa Corporal com recomendações de saúde.', 'Natureza', 'JavaScript, HTML, CSS', 'https://github.com/seu-usuario/imc', FALSE),

('Cronômetro Pomodoro', 'Timer Pomodoro para organizar sessões de estudo com estatísticas de produtividade.', 'T.I.', 'JavaScript, HTML, CSS', 'https://github.com/seu-usuario/pomodoro', FALSE),

('Dicionário Etimológico', 'Aplicação que mostra a origem e evolução de palavras da língua portuguesa.', 'Linguagens', 'JavaScript, HTML, CSS', 'https://github.com/seu-usuario/etimologia', FALSE);

-- ====================================
-- INSERIR CONTATOS DE EXEMPLO
-- ====================================
INSERT INTO contatos (nome, email, assunto, mensagem) VALUES
('João Silva', 'joao@email.com', 'Interesse em colaboração', 'Olá Arthur! Gostaria de conversar sobre possíveis projetos em conjunto.'),
('Maria Santos', 'maria@empresa.com', 'Oportunidade de Estágio', 'Vi seu portfólio e gostaria de te conhecer melhor para uma vaga de estágio.'),
('Pedro Costa', 'pedro@email.com', 'Dúvida sobre projeto', 'Como você implementou o sistema de criptografia? Poderia me dar algumas dicas?');

-- ====================================
-- VERIFICAR SE TUDO FOI CRIADO
-- ====================================
SELECT 'Banco criado com sucesso!' as mensagem;
SELECT COUNT(*) as total_projetos FROM projetos;
SELECT COUNT(*) as total_contatos FROM contatos;