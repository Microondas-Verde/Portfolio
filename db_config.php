<?php
/**
 * Configuração do Banco de Dados
 * Arquivo: db_config.php
 */

// Configurações de conexão
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'Tuco@1234'); // Senha do MySQL (vazio por padrão no XAMPP)
define('DB_NAME', 'portfolio_db');
define('DB_CHARSET', 'utf8mb4');

// Classe para gerenciar a conexão com o banco de dados
class Database {
    private $conn;
    
    public function __construct() {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ];
            
            $this->conn = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch(PDOException $e) {
            die("Erro na conexão: " . $e->getMessage());
        }
    }
    
    public function getConnection() {
        return $this->conn;
    }
}

/**
 * Classe para operações CRUD de Projetos
 */
class Projeto {
    private $conn;
    private $table = 'projetos';
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // CREATE - Inserir novo projeto
    public function criar($dados) {
        $query = "INSERT INTO " . $this->table . " 
                  (titulo, descricao, area_conhecimento, tecnologias, link_github, link_demo, imagem, destaque) 
                  VALUES (:titulo, :descricao, :area, :tecnologias, :github, :demo, :imagem, :destaque)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':titulo', $dados['titulo']);
        $stmt->bindParam(':descricao', $dados['descricao']);
        $stmt->bindParam(':area', $dados['area_conhecimento']);
        $stmt->bindParam(':tecnologias', $dados['tecnologias']);
        $stmt->bindParam(':github', $dados['link_github']);
        $stmt->bindParam(':demo', $dados['link_demo']);
        $stmt->bindParam(':imagem', $dados['imagem']);
        $stmt->bindParam(':destaque', $dados['destaque'], PDO::PARAM_BOOL);
        
        return $stmt->execute();
    }
    
    // READ - Listar todos os projetos
    public function listarTodos() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY destaque DESC, data_criacao DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // READ - Buscar projeto por ID
    public function buscarPorId($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }
    
    // READ - Listar projetos por área
    public function listarPorArea($area) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE area_conhecimento = :area 
                  ORDER BY destaque DESC, data_criacao DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':area', $area);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // READ - Listar projetos em destaque
    public function listarDestaque() {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE destaque = 1 
                  ORDER BY data_criacao DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // UPDATE - Atualizar projeto
    public function atualizar($id, $dados) {
        $query = "UPDATE " . $this->table . " 
                  SET titulo = :titulo,
                      descricao = :descricao,
                      area_conhecimento = :area,
                      tecnologias = :tecnologias,
                      link_github = :github,
                      link_demo = :demo,
                      imagem = :imagem,
                      destaque = :destaque
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':titulo', $dados['titulo']);
        $stmt->bindParam(':descricao', $dados['descricao']);
        $stmt->bindParam(':area', $dados['area_conhecimento']);
        $stmt->bindParam(':tecnologias', $dados['tecnologias']);
        $stmt->bindParam(':github', $dados['link_github']);
        $stmt->bindParam(':demo', $dados['link_demo']);
        $stmt->bindParam(':imagem', $dados['imagem']);
        $stmt->bindParam(':destaque', $dados['destaque'], PDO::PARAM_BOOL);
        
        return $stmt->execute();
    }
    
    // DELETE - Excluir projeto
    public function excluir($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}

/**
 * Classe para operações CRUD de Contatos
 */
class Contato {
    private $conn;
    private $table = 'contatos';
    
    public function __construct($db) {
        $this->conn = $db;
    }
    
    // CREATE - Inserir novo contato
    public function criar($dados) {
        $query = "INSERT INTO " . $this->table . " 
                  (nome, email, assunto, mensagem) 
                  VALUES (:nome, :email, :assunto, :mensagem)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':nome', $dados['nome']);
        $stmt->bindParam(':email', $dados['email']);
        $stmt->bindParam(':assunto', $dados['assunto']);
        $stmt->bindParam(':mensagem', $dados['mensagem']);
        
        return $stmt->execute();
    }
    
    // READ - Listar todos os contatos
    public function listarTodos() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY data_envio DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // READ - Listar contatos não lidos
    public function listarNaoLidos() {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE lida = 0 
                  ORDER BY data_envio DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    // UPDATE - Marcar como lido
    public function marcarLido($id) {
        $query = "UPDATE " . $this->table . " SET lida = 1 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    // DELETE - Excluir contato
    public function excluir($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}

/**
 * Exemplo de uso:
 * 
 * // Criar conexão
 * $database = new Database();
 * $db = $database->getConnection();
 * 
 * // Operações com projetos
 * $projeto = new Projeto($db);
 * 
 * // Listar todos os projetos
 * $projetos = $projeto->listarTodos();
 * 
 * // Buscar projeto específico
 * $projeto_info = $projeto->buscarPorId(1);
 * 
 * // Criar novo projeto
 * $dados = [
 *     'titulo' => 'Novo Projeto',
 *     'descricao' => 'Descrição do projeto',
 *     'area_conhecimento' => 'T.I.',
 *     'tecnologias' => 'HTML, CSS, JS',
 *     'link_github' => 'https://github.com/user/repo',
 *     'link_demo' => '',
 *     'imagem' => 'projeto.jpg',
 *     'destaque' => false
 * ];
 * $projeto->criar($dados);
 * 
 * // Atualizar projeto
 * $projeto->atualizar(1, $dados);
 * 
 * // Excluir projeto
 * $projeto->excluir(1);
 */
?>