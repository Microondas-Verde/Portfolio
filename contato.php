<?php
require_once 'db_config.php';

$mensagem = '';
$tipo_mensagem = '';

// Processar formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $database = new Database();
    $db = $database->getConnection();
    $contato = new Contato($db);
    
    $dados = [
        'nome' => trim($_POST['nome']),
        'email' => trim($_POST['email']),
        'assunto' => trim($_POST['assunto']),
        'mensagem' => trim($_POST['mensagem'])
    ];
    
    // Validação básica
    if (empty($dados['nome']) || empty($dados['email']) || empty($dados['mensagem'])) {
        $mensagem = 'Por favor, preencha todos os campos obrigatórios.';
        $tipo_mensagem = 'erro';
    } elseif (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
        $mensagem = 'Por favor, insira um e-mail válido.';
        $tipo_mensagem = 'erro';
    } else {
        if ($contato->criar($dados)) {
            $mensagem = 'Mensagem enviada com sucesso! Entrarei em contato em breve.';
            $tipo_mensagem = 'sucesso';
            
            // Limpar campos após envio bem-sucedido
            $_POST = array();
        } else {
            $mensagem = 'Erro ao enviar mensagem. Tente novamente.';
            $tipo_mensagem = 'erro';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato - Meu Portfólio</title>
    <link rel="stylesheet" href="CSS/style.css">
    <style>
        .contato-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        .contato-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            margin-top: 2rem;
        }

        .contato-info {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
        }

        .contato-info h3 {
            color: var(--primary-color);
            margin-bottom: 1.5rem;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .info-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }

        .info-icon {
            font-size: 2rem;
            min-width: 40px;
        }

        .info-content h4 {
            margin: 0 0 0.5rem 0;
            color: var(--primary-color);
        }

        .info-content p {
            margin: 0;
            color: #666;
        }

        .formulario-contato {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: var(--card-shadow);
        }

        .formulario-contato h3 {
            color: var(--primary-color);
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--primary-color);
            font-weight: 500;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 150px;
        }

        .btn-enviar {
            width: 100%;
            padding: 1rem;
            background: var(--secondary-color);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-enviar:hover {
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }

        .mensagem-feedback {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            text-align: center;
            font-weight: 500;
        }

        .mensagem-sucesso {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .mensagem-erro {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .redes-sociais {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .rede-social {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--secondary-color);
            color: white;
            text-decoration: none;
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }

        .rede-social:hover {
            transform: translateY(-5px) scale(1.1);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.4);
        }

        @media (max-width: 768px) {
            .contato-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Entre em Contato</h1>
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

    <main class="contato-container">
        <section>
            <h2>Vamos Conversar?</h2>
            <p style="text-align: center; color: #666; margin-bottom: 2rem;">
                Estou sempre aberto a novas oportunidades, colaborações e conversas interessantes. 
                Sinta-se à vontade para entrar em contato!
            </p>

            <div class="contato-grid">
                <!-- Informações de Contato -->
                <div class="contato-info">
                    <h3>Informações de Contato</h3>

                    <div class="info-item">
                        <div class="info-icon">📧</div>
                        <div class="info-content">
                            <h4>E-mail</h4>
                            <p>tucomolinas@email.com</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">📱</div>
                        <div class="info-content">
                            <h4>Telefone</h4>
                            <p>(11) 94626-4078</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">📍</div>
                        <div class="info-content">
                            <h4>Localização</h4>
                            <p>São Paulo, SP - Brasil</p>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-icon">🎓</div>
                        <div class="info-content">
                            <h4>Formação</h4>
                            <p>Técnico em Desenvolvimento de Sistemas - SENAC</p>
                        </div>
                    </div>

                    <h4 style="margin-top: 2rem; margin-bottom: 1rem;">Redes Sociais</h4>
                    <div class="redes-sociais">
                        <a href="https://github.com/Microondas-Verde" target="_blank" class="rede-social" title="GitHub">
                            🔗
                        </a>
                        <a href="https://www.linkedin.com/public-profile/settings?trk=d_flagship3_profile_self_view_public_profile" target="_blank" class="rede-social" title="LinkedIn">
                            💼
                        </a>
                        <a href="https://www.instagram.com/tucomolinas/" target="_blank" class="rede-social" title="Instagram">
                            📸
                        </a>
                        <a href="mailto:tucomolinas@email.com" class="rede-social" title="E-mail">
                            ✉️
                        </a>
                    </div>
                </div>

                <!-- Formulário de Contato -->
                <div class="formulario-contato">
                    <h3>Envie uma Mensagem</h3>

                    <?php if (!empty($mensagem)): ?>
                        <div class="mensagem-feedback mensagem-<?php echo $tipo_mensagem; ?>">
                            <?php echo htmlspecialchars($mensagem); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="nome">Nome Completo *</label>
                            <input type="text" 
                                   id="nome" 
                                   name="nome" 
                                   required 
                                   placeholder="Digite seu nome"
                                   value="<?php echo isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="email">E-mail *</label>
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   required 
                                   placeholder="seu@email.com"
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="assunto">Assunto</label>
                            <input type="text" 
                                   id="assunto" 
                                   name="assunto" 
                                   placeholder="Sobre o que você quer falar?"
                                   value="<?php echo isset($_POST['assunto']) ? htmlspecialchars($_POST['assunto']) : ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="mensagem">Mensagem *</label>
                            <textarea id="mensagem" 
                                      name="mensagem" 
                                      required 
                                      placeholder="Escreva sua mensagem aqui..."><?php echo isset($_POST['mensagem']) ? htmlspecialchars($_POST['mensagem']) : ''; ?></textarea>
                        </div>

                        <button type="submit" class="btn-enviar">
                            📨 Enviar Mensagem
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <p>&copy; 2025 Meu Portfólio - Desenvolvido por Arthur Molina</p>
        </div>
    </footer>

    <script>
        // Adicionar animação de sucesso
        document.addEventListener('DOMContentLoaded', function() {
            const mensagemFeedback = document.querySelector('.mensagem-feedback');
            if (mensagemFeedback) {
                mensagemFeedback.style.opacity = '0';
                mensagemFeedback.style.transform = 'translateY(-20px)';
                
                setTimeout(() => {
                    mensagemFeedback.style.transition = 'all 0.5s ease';
                    mensagemFeedback.style.opacity = '1';
                    mensagemFeedback.style.transform = 'translateY(0)';
                }, 100);

                // Auto-ocultar após 5 segundos
                if (mensagemFeedback.classList.contains('mensagem-sucesso')) {
                    setTimeout(() => {
                        mensagemFeedback.style.opacity = '0';
                        setTimeout(() => {
                            mensagemFeedback.remove();
                        }, 500);
                    }, 5000);
                }
            }
        });
    </script>
</body>
</html>