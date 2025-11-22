<?php
require_once 'db_config.php';

// Criar conexão
$database = new Database();
$db = $database->getConnection();
$projeto = new Projeto($db);

// Buscar todos os projetos
$projetos = $projeto->listarTodos();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projetos - Meu Portfólio</title>
    <link rel="stylesheet" href="CSS/style.css">
    <style>
        .projetos-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .filtros {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 3rem;
        }

        .filtro-btn {
            padding: 0.7rem 1.5rem;
            border: 2px solid var(--secondary-color);
            background: white;
            color: var(--secondary-color);
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .filtro-btn:hover,
        .filtro-btn.active {
            background: var(--secondary-color);
            color: white;
            transform: translateY(-2px);
        }

        .projetos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .projeto-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
        }

        .projeto-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        .projeto-imagem {
            width: 100%;
            height: 200px;
            object-fit: cover;
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
        }

        .projeto-conteudo {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .projeto-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1rem;
        }

        .projeto-titulo {
            color: var(--primary-color);
            font-size: 1.3rem;
            margin: 0;
            flex-grow: 1;
        }

        .badge-destaque {
            background: var(--accent-color);
            color: white;
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .projeto-area {
            display: inline-block;
            padding: 0.3rem 1rem;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 1rem;
        }

        .area-ti { background: #e3f2fd; color: #1976d2; }
        .area-humanas { background: #fce4ec; color: #c2185b; }
        .area-natureza { background: #e8f5e9; color: #388e3c; }
        .area-matematica { background: #fff3e0; color: #f57c00; }
        .area-linguagens { background: #f3e5f5; color: #7b1fa2; }

        .projeto-descricao {
            color: #666;
            line-height: 1.6;
            margin-bottom: 1rem;
            flex-grow: 1;
        }

        .projeto-tecnologias {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .tecnologia-tag {
            background: #f5f5f5;
            padding: 0.3rem 0.8rem;
            border-radius: 12px;
            font-size: 0.8rem;
            color: #555;
        }

        .projeto-links {
            display: flex;
            gap: 1rem;
            margin-top: auto;
        }

        .projeto-link {
            flex: 1;
            padding: 0.7rem;
            text-align: center;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .link-github {
            background: #24292e;
            color: white;
        }

        .link-github:hover {
            background: #000;
            transform: scale(1.05);
        }

        .link-demo {
            background: var(--secondary-color);
            color: white;
        }

        .link-demo:hover {
            background: #2980b9;
            transform: scale(1.05);
        }

        .sem-projetos {
            text-align: center;
            padding: 3rem;
            color: #999;
            font-size: 1.2rem;
        }

        @media (max-width: 768px) {
            .projetos-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Meus Projetos</h1>
        <nav>
            <a href="index.php">Início</a>
            <a href="projetos.php">Projetos</a>
            <a href="Páginas/ti.html">T.I.</a>
            <a href="Páginas/humanas.html">Humanas</a>
            <a href="Páginas/natureza.html">Natureza</a>
            <a href="Páginas/matematica.html">Matemática</a>
            <a href="Páginas/linguagens.html">Linguagens</a>
            <a href="contato.php">Contato</a>
        </nav>
    </header>

    <main class="projetos-container">
        <section>
            <h2>Projetos Desenvolvidos</h2>
            <p style="text-align: center; color: #666; margin-bottom: 2rem;">
                Explore os projetos que desenvolvi durante minha jornada no ensino médio técnico
            </p>

            <!-- Filtros por área -->
            <div class="filtros">
                <button class="filtro-btn active" data-filter="todos" onclick="filtrarProjetos('todos')">
                    Todos
                </button>
                <button class="filtro-btn" data-filter="T.I." onclick="filtrarProjetos('T.I.')">
                    T.I.
                </button>
                <button class="filtro-btn" data-filter="Humanas" onclick="filtrarProjetos('Humanas')">
                    Humanas
                </button>
                <button class="filtro-btn" data-filter="Natureza" onclick="filtrarProjetos('Natureza')">
                    Natureza
                </button>
                <button class="filtro-btn" data-filter="Matemática" onclick="filtrarProjetos('Matemática')">
                    Matemática
                </button>
                <button class="filtro-btn" data-filter="Linguagens" onclick="filtrarProjetos('Linguagens')">
                    Linguagens
                </button>
            </div>

            <!-- Grid de Projetos -->
            <div class="projetos-grid" id="projetosGrid">
                <?php foreach ($projetos as $p): ?>
                    <div class="projeto-card" data-area="<?php echo htmlspecialchars($p['area_conhecimento']); ?>">
                        <div class="projeto-imagem">
                            <?php if (!empty($p['imagem'])): ?>
                                <img src="<?php echo htmlspecialchars($p['imagem']); ?>" 
                                     alt="<?php echo htmlspecialchars($p['titulo']); ?>"
                                     style="width: 100%; height: 100%; object-fit: cover;">
                            <?php else: ?>
                                📁
                            <?php endif; ?>
                        </div>

                        <div class="projeto-conteudo">
                            <div class="projeto-header">
                                <h3 class="projeto-titulo">
                                    <?php echo htmlspecialchars($p['titulo']); ?>
                                </h3>
                                <?php if ($p['destaque']): ?>
                                    <span class="badge-destaque">⭐ Destaque</span>
                                <?php endif; ?>
                            </div>

                            <span class="projeto-area area-<?php echo strtolower(str_replace(['.', 'á', 'ã'], ['', 'a', 'a'], $p['area_conhecimento'])); ?>">
                                <?php echo htmlspecialchars($p['area_conhecimento']); ?>
                            </span>

                            <p class="projeto-descricao">
                                <?php echo htmlspecialchars($p['descricao']); ?>
                            </p>

                            <?php if (!empty($p['tecnologias'])): ?>
                                <div class="projeto-tecnologias">
                                    <?php 
                                    $techs = explode(',', $p['tecnologias']);
                                    foreach ($techs as $tech): 
                                    ?>
                                        <span class="tecnologia-tag">
                                            <?php echo htmlspecialchars(trim($tech)); ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <div class="projeto-links">
                                <?php if (!empty($p['link_github'])): ?>
                                    <a href="<?php echo htmlspecialchars($p['link_github']); ?>" 
                                       target="_blank" 
                                       class="projeto-link link-github">
                                        🔗 GitHub
                                    </a>
                                <?php endif; ?>
                                
                                <?php if (!empty($p['link_demo'])): ?>
                                    <a href="<?php echo htmlspecialchars($p['link_demo']); ?>" 
                                       target="_blank" 
                                       class="projeto-link link-demo">
                                        🚀 Demo
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; 2025 Meu Portfólio - Desenvolvido por Arthur Molina</p>
        </div>
    </footer>

    <script>
        function filtrarProjetos(area) {
            const cards = document.querySelectorAll('.projeto-card');
            const botoes = document.querySelectorAll('.filtro-btn');

            // Atualizar botões ativos
            botoes.forEach(btn => btn.classList.remove('active'));
            document.querySelector(`[data-filter="${area}"]`).classList.add('active');

            // Filtrar cards
            cards.forEach(card => {
                if (area === 'todos' || card.dataset.area === area) {
                    card.style.display = 'flex';
                    setTimeout(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'scale(1)';
                    }, 10);
                } else {
                    card.style.opacity = '0';
                    card.style.transform = 'scale(0.8)';
                    setTimeout(() => {
                        card.style.display = 'none';
                    }, 300);
                }
            });
        }
    </script>
</body>
</html>