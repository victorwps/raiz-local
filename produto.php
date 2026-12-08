<?php
require_once __DIR__ . "/conexao.php";

$id = $_GET["id"] ?? 0;

$stmt = mysqli_prepare($conn, "SELECT * FROM produtos WHERE id = ?");

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

$produto = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detalhes</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <h1>Raiz Local</h1>

        <nav>
            <ul>
                <li>
                    <a href="index.html">Início</a>
                </li>
                <li>
                    <a href="catalogo.php">Catálogo</a>
                </li>
                <li>
                    <a href="contato.php">Contato</a>
                </li>
                <li>
                    <a href="login.php">Admin</a>
                </li>
                <li>
                    <a href="sobre.html">Sobre</a>
                </li>
            </ul>
        </nav>
    </header>

    <main>
        <?php if ($produto): ?>
            <article>
                <h2><?= htmlspecialchars($produto["nome"]) ?></h2>
                <p><strong>Categoria:</strong> <?= htmlspecialchars($produto["categoria"]) ?></p>
                <img src="<?= htmlspecialchars($produto["imagem"]) ?>" alt="<?= htmlspecialchars($produto["nome"]) ?>">
                <p><?= htmlspecialchars($produto["descricao"]) ?></p>
                <p><strong>Preço:</strong> R$ <?= number_format($produto["preco"], 2, ",", ".") ?></p>
                <a href="catalogo.php">Voltar ao catálogo</a>
            </article>
        <?php else: ?>
            <p>Item não encontrado.</p>
            <a href="catalogo.php">Voltar ao catálogo</a>
        <?php endif; ?>
    </main>

    <footer>
        <p>&copy; 2026 Raiz Local — Catálogo de Produtos Artesanais e Sustentáveis</p>
        <p>Desenvolvido por <a href="https://github.com/victorwps" target="_blank" rel="noopener">Victor Willian</a></p>
    </footer>
    
</body>
</html>