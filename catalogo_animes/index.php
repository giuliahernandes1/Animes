<?php
require_once 'verifica_login.php';

$nome_usuario = isset($_SESSION['usuario_nome']) && $_SESSION['usuario_nome'] !== ''
    ? $_SESSION['usuario_nome']
    : 'Usuário';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Principal | Catálogo de Animes</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body class="pagina-inicial">
    <header>
        <h1>🎬 Catálogo de Animes</h1>
        <p>Bem-vindo(a), <strong><?php echo htmlspecialchars($nome_usuario); ?></strong>! Sistema de gerenciamento de estúdios e animes.</p>
        <nav>
            <ul>
                <li class="item-menu"><a href="index.php" class="link-ativo">Início</a></li>
                <li class="item-menu"><a href="gerenciar_estudios.php">Gerenciar Estúdios</a></li>
                <li class="item-menu"><a href="gerenciar_animes.php">Gerenciar Animes</a></li>
                <li class="item-menu"><a href="biblioteca.php">Biblioteca de Animes</a></li>
                <li><a href="logout.php" class="link-sair">Sair</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <section>
            <div class="grade-menu">
                <a href="gerenciar_estudios.php" class="cartao-menu">
                    <img src="imagens/filmadora.jpg" alt="Estúdios" class="icone-menu icone-fundo-preto">
                    <h3>Gerenciar Estúdios</h3>
                    <p>Cadastre e consulte os estúdios responsáveis pelas animações.</p>
                </a>

                <a href="gerenciar_animes.php" class="cartao-menu">
                    <img src="imagens/tv.jpg" alt="Animes" class="icone-menu">
                    <h3>Gerenciar Animes</h3>
                    <p>Cadastre e consulte animes relacionados aos seus estúdios.</p>
                </a>

                <a href="biblioteca.php" class="cartao-menu">
                    <img src="imagens/livros.jpg" alt="Biblioteca" class="icone-menu icone-fundo-preto">
                    <h3>Biblioteca de Animes</h3>
                    <p>Consulte os animes cadastrados e pesquise utilizando os filtros.</p>
                </a>
            </div>
        </section>
    </main>
</body>
</html>