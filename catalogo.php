<?php
require_once __DIR__ . "/conexao.php";

$busca = trim($_GET["busca"] ?? "");
$preco_min = $_GET["preco_min"] ?? "";
$preco_max = $_GET["preco_max"] ?? "";

$sql = "SELECT * FROM produtos WHERE 1=1";
$tipos = "";
$params = [];

if ($busca !== "") {
    $sql .= " AND nome LIKE ?";
    $tipos .= "s";
    $params[] = "%" . $busca . "%";
}

if ($preco_min !== "" && is_numeric($preco_min)) {
    $sql .= " AND preco >= ?";
    $tipos .= "d";
    $params[] = (float) $preco_min;
}

if ($preco_max !== "" && is_numeric($preco_max)) {
    $sql .= " AND preco <= ?";
    $tipos .= "d";
    $params[] = (float) $preco_max;
}

$stmt = mysqli_prepare($conn, $sql);
if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $tipos, ...$params);
}
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Raiz Local</title>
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
        <section>
            <h2>Catálogo</h2>

            <form class="filtros" method="get" action="catalogo.php">
                <input type="text" id="busca-nome" name="busca" placeholder="Buscar por nome..." value="<?= htmlspecialchars($busca) ?>">
                <input type="number" id="preco-min" name="preco_min" placeholder="Preço Mín (R$)" value="<?= htmlspecialchars($preco_min) ?>" step="0.01" min="0">
                <input type="number" id="preco-max" name="preco_max" placeholder="Preço Máx (R$)" value="<?= htmlspecialchars($preco_max) ?>" step="0.01" min="0">
                <button type="submit">Filtrar</button>
                <a href="catalogo.php">Limpar</a>
            </form>

            <div class="produtos-grid">
                <?php if (mysqli_num_rows($resultado) > 0): ?>
                    <?php while ($produto = mysqli_fetch_assoc($resultado)): ?>
                        <?php
                            $precoFormatado = number_format($produto["preco"], 2, ',', '.');
                        ?>

                        <article class="<?= $produto["desconto"] > 10 ? "produto-destaque" : "" ?>">
                            <h3><?= htmlspecialchars($produto["nome"]) ?></h3>

                            <?php if ($produto["desconto"] > 10): ?>
                                <span class="tag-desconto"><?= $produto["desconto"] ?>% OFF</span>
                            <?php endif; ?>

                            <figure>
                                <img src="<?= htmlspecialchars($produto["imagem"]) ?>" alt="<?= htmlspecialchars($produto["nome"]) ?>">
                                <figcaption><?= htmlspecialchars($produto["descricao"]) ?></figcaption>
                            </figure>

                            <p>R$ <?= $precoFormatado ?></p>

                            <a href="produto.php?id=<?= $produto["id"] ?>">Ver detalhes</a>
                        </article>
                    <?php endwhile; ?>
                <?php else: ?>
                    <p>Nenhum produto encontrado com os filtros aplicados.</p>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Raiz Local — Catálogo de Produtos Artesanais e Sustentáveis</p>
        <p>Desenvolvido por <a href="https://github.com/victorwps" target="_blank" rel="noopener">Victor Willian</a></p>
    </footer>

</body>
</html>