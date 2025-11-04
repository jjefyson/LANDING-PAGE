<?php
class Filme {
    private $id;
    private $titulo;
    private $genero;
    private $linkFilme;
    private $linkCapa;

    // Construtor
    public function __construct($titulo, $genero, $linkFilme, $linkCapa, $id = null) {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->genero = $genero;
        $this->linkFilme = $linkFilme;
        $this->linkCapa = $linkCapa;
    }

    // Getters
    public function getId() { return $this->id; }
    public function getTitulo() { return $this->titulo; }
    public function getGenero() { return $this->genero; }
    public function getLinkFilme() { return $this->linkFilme; }
    public function getLinkCapa() { return $this->linkCapa; }

    // Setters
    public function setId($id) { $this->id = $id; }
    // ... outros setters conforme necessário ...
    
    // Método utilitário para o caminho da capa (com a lógica de fallback)
    public function getCapaUrl() {
        $capa = $this->linkCapa;
        if (empty($capa) || strpos($capa, 'C:\\') !== false) {
            return "imagem/default.jpg"; // Fallback
        }
        return htmlspecialchars($capa);
    }
}
?>