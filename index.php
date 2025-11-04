<?php
// Inclui as classes necessárias
require_once 'FilmeDAO.php';

// 1. Instancia o DAO
$filmeDAO = new FilmeDAO();

// 2. Chama o método de leitura
$filmes = $filmeDAO->listarTodos();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>AdoroFilme - Sua Plataforma de Filmes (PDO/POO)</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>
    <section id="filmes-em-destaque" class="filmes-section">
        <h1>Filmes em Destaque</h1>
        <div class="filme-cards-grid">
            
            <?php
            // 3. Itera sobre o array de objetos Filme
            if (!empty($filmes)) {
                /** @var Filme $filme */
                foreach ($filmes as $filme) { 
            ?>
            <div class="filme-card">
                <div class="filme-img">
                    <img src="<?php echo $filme->getCapaUrl(); ?>" alt="<?php echo htmlspecialchars($filme->getTitulo()); ?>">
                </div>
                <p class="filme-titulo-card">
                     <a href="<?php echo htmlspecialchars($filme->getLinkFilme()); ?>" target="_blank" style="color: inherit; text-decoration: none;">
                         <?php echo htmlspecialchars($filme->getTitulo()); ?>
                     </a>
                </p>
                <p class="filme-data-card"><?php echo htmlspecialchars($filme->getGenero()); ?></p>
                <p class="link-admin">
                     <a href="cadastroadd.php?id=<?php echo $filme->getId(); ?>" style="text-decoration: none; color: #fff; font-size: 0.8em;">Editar Filme</a>
                </p>
            </div>
            <?php 
                } // Fim do foreach
            } else {
                echo "<p class='no-filmes-message'>Nenhum filme cadastrado para exibir.</p>";
            }
            ?>
        </div>
    </section>

    </body>
</html>