<?php
/**
 * PAINEL ADMINISTRATIVO SIMPLES
 * Este arquivo é OPCIONAL - permite gerenciar projetos via interface web
 * 
 * ATENÇÃO: Em produção, adicione autenticação adequada!
 */

require_once 'db_config.php';

$database = new Database();
$db = $database->getConnection();
$projeto = new Projeto($db);
$contato = new Contato($db);

$mensagem = '';
$tipo_msg = '';

// Processar ações
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';
    
    switch($acao) {
        case 'criar_projeto':
            $dados = [
                'titulo' => $_POST['titulo'],
                'descricao' => $_POST['descricao'],
                'area_conhecimento' => $_POST['area'],
                'tecnologias' => $_POST['tecnologias'],
                'link_github' => $_POST['github'],
                'link_demo' => $_POST['demo'] ?? '',
                'imagem' => $_POST['imagem'] ?? '',
                'destaque' => isset($_POST['destaque']) ? 1 : 0
            ];
            
            if ($projeto->criar($dados)) {
                $mensagem = 'Projeto criado com sucesso!';
                $tipo_msg = 'sucesso';
            } else {
                $mensagem = 'Erro ao criar projeto.';
                $tipo_msg = 'erro';
            }
            break;
            
        case 'excluir_projeto':
            $id = $_POST['id'];
            if ($projeto->excluir($id)) {
                $mensagem = 'Projeto excluído com sucesso!';
                $tipo_msg = 'sucesso';
            } else {
                $mensagem = 'Erro ao excluir projeto.';
                $tipo_msg = 'erro';
            }
            break;
            
        case 'marcar_lido':
            $id = $_POST['id'];
            if ($contato->marcarLido($id)) {
                $mensagem = 'Contato marcado como lido!';
                $tipo_msg = 'sucesso';
            }
            break;
            
        case 'excluir_contato':
            $id = $_POST['id'];
            if ($contato->excluir($id)) {
                $mensagem = 'Contato excluído!';
                $tipo_msg = 'sucesso';
            }
            break;
    }
}

// Buscar dados
$projetos = $projeto->listarTodos();
$contatos = $contato->listarTodos();
$contatos_nao_lidos = $contato->listarNaoLidos();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }

        .admin-header {
            background: #2c3e50;
            color: white;
            padding: 1.5rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .admin-header h1 {
            margin: 0;
        }

        .admin-nav {
            background: #34495e;
            padding: 1rem;
            display: flex;
            gap: 1rem;
        }

        .admin-nav button {
            background: none;
            border: none;
            color: white;
            padding: 0.5rem 1rem;
            cursor: pointer;
            border-radius: 5px;
            transition: background 0.3s;
        }

        .admin-nav button:hover,
        .admin-nav button.active {
            background: #3498db;
        }

        .container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .secao {
            display: none;
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .secao.active {
            display: block;
        }

        .mensagem {
            padding: 1rem;
            border-radius: 5px;
            margin-bottom: 1rem;
        }

        .mensagem.sucesso {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .mensagem.erro {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
        }

        .stat-card h3 {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .stat-card p {
            opacity: 0.9;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2c3e50;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-family: inherit;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .checkbox-group input {
            width: auto;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background: #2980b9;
        }

        .btn-danger {
            background: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .btn-success {
            background: #27ae60;
            color: white;
        }

        .btn-success:hover {
            background: #229954;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        th, td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .badge {
            padding: 0.3rem 0.8rem;
            border-radius: 15px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .badge-destaque {
            background: #ffeaa7;
            color: #d63031;
        }

        .badge-area {
            background: #74b9ff;
            color: #0984e3;
        }

        .badge-nao-lido {
            background: #ff7675;
            color: white;
        }

        .badge-lido {
            background: #00b894;
            color: white;
        }

        .acoes {
            display: flex;
            gap: 0.5rem;
        }

        .acoes button {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
        }

        @media (max-width: 768px) {
            .stats {
                grid-template-columns: 1fr;
            }

            table {
                font-size: 0.9rem;
            }

            th, td {
                padding: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1>🎛️ Painel Administrativo</h1>
        <p>Gerencie seus projetos e mensagens de contato</p>
    </div>

    <nav class="admin-nav">
        <button class="active" onclick="mostrarSecao('dashboard')">📊 Dashboard</button>
        <button onclick="mostrarSecao('criar-projeto')">➕ Novo Projeto</button>
        <button onclick="mostrarSecao('projetos')">📁 Projetos</button>
        <button onclick="mostrarSecao('contatos')">📧 Contatos (<?= count($contatos_nao_lidos) ?>)</button>
        <button onclick="window.location.href='index.php'" style="margin-left: auto;">🏠 Ver Site</button>
    </nav>

    <div class="container">
        <?php if ($mensagem): ?>
            <div class="mensagem <?= $tipo_msg ?>">
                <?= htmlspecialchars($mensagem) ?>
            </div>
        <?php endif; ?>

        <!-- DASHBOARD -->
        <section id="dashboard" class="secao active">
            <h2>Dashboard</h2>
            <div class="stats">
                <div class="stat-card">
                    <h3><?= count($projetos) ?></h3>
                    <p>Total de Projetos</p>
                </div>
                <div class="stat-card">
                    <h3><?= count(array_filter($projetos, fn($p) => $p['destaque'])) ?></h3>
                    <p>Projetos em Destaque</p>
                </div>
                <div class="stat-card">
                    <h3><?= count($contatos) ?></h3>
                    <p>Total de Contatos</p>
                </div>
                <div class="stat-card">
                    <h3><?= count($contatos_nao_lidos) ?></h3>
                    <p>Contatos Não Lidos</p>
                </div>
            </div>

            <h3>Projetos por Área</h3>
            <table>
                <tr>
                    <th>Área</th>
                    <th>Quantidade</th>
                </tr>
                <?php
                $areas = [];
                foreach ($projetos as $p) {
                    $area = $p['area_conhecimento'];
                    $areas[$area] = ($areas[$area] ?? 0) + 1;
                }
                foreach ($areas as $area => $qtd):
                ?>
                    <tr>
                        <td><?= htmlspecialchars($area) ?></td>
                        <td><?= $qtd ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </section>

        <!-- CRIAR PROJETO -->
        <section id="criar-projeto" class="secao">
            <h2>Criar Novo Projeto</h2>
            <form method="POST">
                <input type="hidden" name="acao" value="criar_projeto">
                
                <div class="form-group">
                    <label for="titulo">Título do Projeto *</label>
                    <input type="text" id="titulo" name="titulo" required>
                </div>

                <div class="form-group">
                    <label for="descricao">Descrição *</label>
                    <textarea id="descricao" name="descricao" required></textarea>
                </div>

                <div class="form-group">
                    <label for="area">Área do Conhecimento *</label>
                    <select id="area" name="area" required>
                        <option value="T.I.">T.I.</option>
                        <option value="Humanas">Humanas</option>
                        <option value="Natureza">Natureza</option>
                        <option value="Matemática">Matemática</option>
                        <option value="Linguagens">Linguagens</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tecnologias">Tecnologias (separadas por vírgula)</label>
                    <input type="text" id="tecnologias" name="tecnologias" 
                           placeholder="HTML, CSS, JavaScript">
                </div>

                <div class="form-group">
                    <label for="github">Link do GitHub *</label>
                    <input type="url" id="github" name="github" required
                           placeholder="https://github.com/usuario/repo">
                </div>

                <div class="form-group">
                    <label for="demo">Link da Demo (opcional)</label>
                    <input type="url" id="demo" name="demo"
                           placeholder="https://demo.com">
                </div>

                <div class="form-group">
                    <label for="imagem">URL da Imagem (opcional)</label>
                    <input type="text" id="imagem" name="imagem"
                           placeholder="img/projeto.jpg">
                </div>

                <div class="form-group checkbox-group">
                    <input type="checkbox" id="destaque" name="destaque">
                    <label for="destaque">Projeto em Destaque</label>
                </div>

                <button type="submit" class="btn btn-primary">Criar Projeto</button>
            </form>
        </section>

        <!-- PROJETOS -->
        <section id="projetos" class="secao">
            <h2>Gerenciar Projetos</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Área</th>
                        <th>Status</th>
                        <th>Data</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($projetos as $p): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><?= htmlspecialchars($p['titulo']) ?></td>
                            <td><span class="badge badge-area"><?= htmlspecialchars($p['area_conhecimento']) ?></span></td>
                            <td>
                                <?php if ($p['destaque']): ?>
                                    <span class="badge badge-destaque">⭐ Destaque</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d/m/Y', strtotime($p['data_criacao'])) ?></td>
                            <td class="acoes">
                                <form method="POST" style="display: inline;" 
                                      onsubmit="return confirm('Deseja excluir este projeto?');">
                                    <input type="hidden" name="acao" value="excluir_projeto">
                                    <input type="hidden" name="id" value="<?= $p['id'] ?>">
                                    <button type="submit" class="btn btn-danger">🗑️ Excluir</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <!-- CONTATOS -->
        <section id="contatos" class="secao">
            <h2>Mensagens de Contato</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Assunto</th>
                        <th>Data</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($contatos as $c): ?>
                        <tr>
                            <td><?= $c['id'] ?></td>
                            <td><?= htmlspecialchars($c['nome']) ?></td>
                            <td><?= htmlspecialchars($c['email']) ?></td>
                            <td><?= htmlspecialchars($c['assunto']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($c['data_envio'])) ?></td>
                            <td>
                                <?php if ($c['lida']): ?>
                                    <span class="badge badge-lido">✓ Lida</span>
                                <?php else: ?>
                                    <span class="badge badge-nao-lido">● Não lida</span>
                                <?php endif; ?>
                            </td>
                            <td class="acoes">
                                <?php if (!$c['lida']): ?>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="acao" value="marcar_lido">
                                        <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                        <button type="submit" class="btn btn-success">✓ Marcar Lida</button>
                                    </form>
                                <?php endif; ?>
                                <form method="POST" style="display: inline;"
                                      onsubmit="return confirm('Deseja excluir esta mensagem?');">
                                    <input type="hidden" name="acao" value="excluir_contato">
                                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                                    <button type="submit" class="btn btn-danger">🗑️ Excluir</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if (count($contatos) === 0): ?>
                <p style="text-align: center; color: #999; padding: 2rem;">
                    Nenhuma mensagem recebida ainda.
                </p>
            <?php endif; ?>
        </section>
    </div>

    <script>
        function mostrarSecao(secaoId) {
            // Ocultar todas as seções
            document.querySelectorAll('.secao').forEach(s => s.classList.remove('active'));
            document.querySelectorAll('.admin-nav button').forEach(b => b.classList.remove('active'));
            
            // Mostrar seção selecionada
            document.getElementById(secaoId).classList.add('active');
            event.target.classList.add('active');
        }

        // Auto-ocultar mensagens após 5 segundos
        const mensagem = document.querySelector('.mensagem');
        if (mensagem && mensagem.classList.contains('sucesso')) {
            setTimeout(() => {
                mensagem.style.transition = 'opacity 0.5s';
                mensagem.style.opacity = '0';
                setTimeout(() => mensagem.remove(), 500);
            }, 5000);
        }
    </script>
</body>
</html>