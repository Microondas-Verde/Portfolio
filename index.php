<?php
// Incluir a configuração do banco de dados
require_once 'db_config.php';

// Criar conexão e buscar projetos em destaque
try {
    $database = new Database();
    $db = $database->getConnection();
    $projeto = new Projeto($db);
    
    // Buscar apenas 3 projetos em destaque para a home
    $projetos_destaque = $projeto->listarDestaque();
    // Limitar a 3
    $projetos_destaque = array_slice($projetos_destaque, 0, 3);
} catch (Exception $e) {
    $projetos_destaque = [];
    // Silenciosamente falhar se o banco não estiver configurado ainda
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Portfólio</title>
    <link rel="stylesheet" href="CSS/style.css">
    <style>
        .projetos-destaque {
            background: white;
            padding: 3rem;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
            margin: 3rem 0;
        }

        .projetos-destaque h3 {
            color: var(--primary-color);
            font-size: 2rem;
            text-align: center;
            margin-bottom: 1rem;
        }

        .projetos-destaque > p {
            text-align: center;
            color: #666;
            margin-bottom: 2.5rem;
        }

        .projetos-carousel {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .projeto-mini {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid var(--secondary-color);
            transition: all 0.3s ease;
        }

        .projeto-mini:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            border-left-color: var(--accent-color);
        }

        .projeto-mini h4 {
            color: var(--primary-color);
            margin-top: 0;
            margin-bottom: 0.8rem;
            font-size: 1.2rem;
        }

        .projeto-mini p {
            color: #666;
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .projeto-mini .tech-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .tech-tag {
            background: white;
            padding: 0.3rem 0.8rem;
            border-radius: 12px;
            font-size: 0.75rem;
            color: #555;
        }

        .btn-ver-projeto {
            display: inline-block;
            padding: 0.6rem 1.2rem;
            background: var(--secondary-color);
            color: white;
            text-decoration: none;
            border-radius: 20px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-ver-projeto:hover {
            background: #2980b9;
            transform: translateX(5px);
        }

        .btn-ver-todos {
            display: block;
            width: fit-content;
            margin: 2rem auto 0;
            padding: 1rem 2.5rem;
            background: var(--primary-color);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-ver-todos:hover {
            background: #1a252f;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .cta-contato {
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            color: white;
            padding: 3rem;
            border-radius: 15px;
            text-align: center;
            margin: 3rem 0;
            box-shadow: var(--card-shadow);
        }

        .cta-contato h3 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .cta-contato p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        .btn-contato {
            display: inline-block;
            padding: 1rem 2.5rem;
            background: white;
            color: var(--primary-color);
            text-decoration: none;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-contato:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .sem-projetos {
            text-align: center;
            padding: 2rem;
            color: #999;
        }
    </style>
</head>
<body>

    <header>
        <h1>Portfólio</h1>
        <nav>
            <a href="index.php">Início</a>
            <a href="projetos.php">Projetos</a>
            <a href="contato.php">Contato</a>
        </nav>
    </header>

    <main>
        <section>
            <h2>Bem-vindo ao Meu Portfólio</h2>
            
            <!-- Seção de Perfil -->
            <div class="profile-section">
                <img src="img/portfolio.jpeg" alt="Arthur Molina" class="profile-photo">
                <div class="profile-text">
                    <h3>Sobre Mim</h3>
                    <p>Olá! Meu nome é Arthur Molina e sou estudante do 3º ano do Ensino Médio Técnico em Desenvolvimento de Sistemas no SENAC. Apaixonado por tecnologia desde cedo, encontrei na programação e na inovação digital o caminho para transformar ideias em soluções reais. Ao longo desses três anos, desenvolvi não apenas habilidades técnicas, mas também uma visão crítica e criativa sobre os desafios do mundo contemporâneo.</p>
                    
                    <p>Este portfólio representa minha jornada acadêmica, reunindo projetos das mais diversas áreas do conhecimento. Cada trabalho aqui apresentado reflete meu comprometimento com a excelência, curiosidade intelectual e dedicação ao aprendizado contínuo. Acredito que a educação vai além das notas: trata-se de desenvolver competências que nos preparam para os desafios do século XXI.</p>
                </div>
            </div>

            <!-- Seção de Soft Skills -->
            <div class="soft-skills-section">
                <h3>Soft Skills</h3>
                <p>Ao longo da minha formação, desenvolvi competências essenciais que vão além do conhecimento técnico. Estas habilidades interpessoais e comportamentais são fundamentais para meu crescimento pessoal e profissional:</p>
                
                <div class="skills-grid">
                    <div class="skill-item">
                        <h4>🎯 Pensamento Crítico</h4>
                        <p>Capacidade de analisar problemas complexos de diferentes perspectivas, questionar informações e tomar decisões fundamentadas.</p>
                    </div>
                    
                    <div class="skill-item">
                        <h4>🤝 Trabalho em Equipe</h4>
                        <p>Experiência colaborando em projetos multidisciplinares, respeitando diferentes opiniões e contribuindo para objetivos comuns.</p>
                    </div>
                    
                    <div class="skill-item">
                        <h4>💡 Criatividade e Inovação</h4>
                        <p>Habilidade de pensar fora da caixa, propor soluções inovadoras e adaptar-me a novos desafios com flexibilidade.</p>
                    </div>
                    
                    <div class="skill-item">
                        <h4>📚 Aprendizado Contínuo</h4>
                        <p>Mentalidade de crescimento constante, sempre buscando novos conhecimentos e me mantendo atualizado sobre tendências tecnológicas.</p>
                    </div>
                    
                    <div class="skill-item">
                        <h4>⏰ Gestão de Tempo</h4>
                        <p>Organização eficiente de tarefas e prazos, equilibrando múltiplos projetos acadêmicos e atividades extracurriculares.</p>
                    </div>
                    
                    <div class="skill-item">
                        <h4>🗣️ Comunicação Efetiva</h4>
                        <p>Clareza na expressão de ideias tanto verbalmente quanto por escrito, facilitando o entendimento e engajamento em apresentações.</p>
                    </div>
                </div>
            </div>

            <!-- Seção de Projetos em Destaque - DINÂMICA DO BANCO -->
            <div class="projetos-destaque">
                <h3>Projetos em Destaque</h3>
                <p>Confira alguns dos meus projetos mais recentes e relevantes</p>

                <div class="projetos-carousel">
                    <?php if (count($projetos_destaque) > 0): ?>
                        <?php foreach ($projetos_destaque as $p): ?>
                            <div class="projeto-mini">
                                <h4><?= htmlspecialchars($p['titulo']) ?></h4>
                                <p><?= htmlspecialchars(substr($p['descricao'], 0, 150)) ?>...</p>
                                
                                <?php if (!empty($p['tecnologias'])): ?>
                                    <div class="tech-tags">
                                        <?php 
                                        $techs = explode(',', $p['tecnologias']);
                                        foreach (array_slice($techs, 0, 4) as $tech): 
                                        ?>
                                            <span class="tech-tag"><?= htmlspecialchars(trim($tech)) ?></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if (!empty($p['link_github'])): ?>
                                    <a href="<?= htmlspecialchars($p['link_github']) ?>" 
                                       target="_blank" 
                                       class="btn-ver-projeto">Ver no GitHub →</a>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Projetos de exemplo caso o banco não esteja configurado -->
                        <div class="projeto-mini">
                            <h4>🎨 Portfólio Pessoal</h4>
                            <p>Site completo desenvolvido com HTML, CSS e JavaScript apresentando todos os trabalhos desenvolvidos durante o ensino médio técnico.</p>
                            <div class="tech-tags">
                                <span class="tech-tag">HTML5</span>
                                <span class="tech-tag">CSS3</span>
                                <span class="tech-tag">JavaScript</span>
                                <span class="tech-tag">PHP</span>
                            </div>
                            <a href="projetos.php" class="btn-ver-projeto">Ver Detalhes →</a>
                        </div>

                        <div class="projeto-mini">
                            <h4>🏫 Sistema de Gestão Escolar</h4>
                            <p>Aplicação web para gerenciamento completo de alunos, notas, frequência e professores com interface responsiva.</p>
                            <div class="tech-tags">
                                <span class="tech-tag">PHP</span>
                                <span class="tech-tag">MySQL</span>
                                <span class="tech-tag">Bootstrap</span>
                            </div>
                            <a href="projetos.php" class="btn-ver-projeto">Ver Detalhes →</a>
                        </div>

                        <div class="projeto-mini">
                            <h4>🔒 Sistema de Criptografia</h4>
                            <p>Aplicação para criptografar e descriptografar mensagens usando algoritmos de segurança modernos.</p>
                            <div class="tech-tags">
                                <span class="tech-tag">Python</span>
                                <span class="tech-tag">Flask</span>
                                <span class="tech-tag">Cryptography</span>
                            </div>
                            <a href="projetos.php" class="btn-ver-projeto">Ver Detalhes →</a>
                        </div>
                    <?php endif; ?>
                </div>

                <a href="projetos.php" class="btn-ver-todos">Ver Todos os Projetos</a>
            </div>

            <!-- Seção de Cards das Áreas -->
            <h3 class="areas-title">Áreas do Conhecimento</h3>
            <p class="areas-subtitle">Explore meus trabalhos organizados por área:</p>

            <a href="Páginas/humanas.html" class="trabalho-link">
                <div class="trabalho humanas">
                    <h3>Ciências Humanas</h3>
                    <p>História, Geografia, Filosofia e Sociologia.</p>
                </div>
            </a>
            
            <a href="Páginas/natureza.html" class="trabalho-link">
                <div class="trabalho natureza">
                    <h3>Ciências da Natureza</h3>
                    <p>Física, Química e Biologia.</p>
                </div>
            </a>
            
            <a href="Páginas/matematica.html" class="trabalho-link">
                <div class="trabalho matematica">
                    <h3>Matemática</h3>
                    <p>Estudos e projetos matemáticos desenvolvidos durante os anos.</p>
                </div>
            </a>
            
            <a href="Páginas/linguagens.html" class="trabalho-link">
                <div class="trabalho linguagens">
                    <h3>Linguagens</h3>
                    <p>Português, Inglês, Artes e Educação Física.</p>
                </div>
            </a>
            
            <a href="Páginas/ti.html" class="trabalho-link">
                <div class="trabalho ti">
                    <h3>T.I.</h3>
                    <p>Projetos e trabalhos de Tecnologia da Informação.</p>
                </div>
            </a>

            <!-- Call to Action - Contato -->
            <div class="cta-contato">
                <h3>Vamos Trabalhar Juntos?</h3>
                <p>Estou sempre aberto a novas oportunidades, colaborações e conversas interessantes.<br>
                Entre em contato e vamos conversar sobre como posso contribuir!</p>
                <a href="contato.php" class="btn-contato">📧 Entre em Contato</a>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; 2025 Meu Portfólio - Desenvolvido por Arthur Molina</p>
            <div class="contact-info">
                <p>📞 (11) 98765-4321 | 📧 arthur.molina@email.com</p>
            </div>
        </div>
    </footer>

    <script src="Script/script.js"></script>
</body>
</html>