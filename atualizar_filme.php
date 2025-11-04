<?php
require_once 'FilmeDAO.php';
require_once 'Filme.php';

$filmeDAO = new FilmeDAO();

if ($_POST['acao'] === 'inserir') {
   
    $novoFilme = new Filme(
        $_POST['titulo'],
        $_POST['genero'],
        $_POST['link_filme'],
        $_POST['link_capa']
    );

    if ($filmeDAO->inserir($novoFilme)) {
      
    } else {
        
    }
}
