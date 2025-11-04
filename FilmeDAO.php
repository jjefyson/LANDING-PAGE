<?php
// Inclui as classes necessárias
require_once 'Conexao.php';
require_once 'Filme.php';

class FilmeDAO {
    private $conn;

    public function __construct() {
        // Obtém a instância única da conexão PDO
        $this->conn = Conexao::getInstance();
    }

    /**
     * Retorna todos os filmes.
     * @return Filme[]|array Retorna um array de objetos Filme ou um array vazio.
     */
    public function listarTodos() {
        $sql = "SELECT id, titulo, genero, link_filme, link_capa FROM filmes ORDER BY id ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        
        $filmes = [];
        // PDO::FETCH_ASSOC é o padrão, mas vamos criar objetos Filme:
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $filmes[] = new Filme(
                $row['titulo'],
                $row['genero'],
                $row['link_filme'],
                $row['link_capa'],
                $row['id']
            );
        }
        return $filmes;
    }
    
    /**
     * Insere um novo filme no banco de dados.
     * @param Filme $filme O objeto Filme a ser inserido.
     * @return bool
     */
    public function inserir(Filme $filme) {
        $sql = "INSERT INTO filmes (titulo, genero, link_filme, link_capa) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        
        // Bind e execute: evita SQL Injection
        return $stmt->execute([
            $filme->getTitulo(),
            $filme->getGenero(),
            $filme->getLinkFilme(),
            $filme->getLinkCapa()
        ]);
    }

    // ... (Métodos buscarPorId, atualizar, e deletar seriam adicionados aqui) ...
}
?>