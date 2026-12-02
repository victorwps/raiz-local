<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/conexao.php";

$erros = [];
$sucesso = "";

$id_edit = "";
$nome = "";
$descricao = "";
$preco = "";
$imagem = "imagens/produto.svg";
$categoria = "";
$desconto = "0";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $acao = $_POST["acao"] ?? "";

    if ($acao === "excluir") {
        $id_del = (int) ($_POST["id"] ?? 0);
        if ($id_del > 0) {
            $stmt = mysqli_prepare($conn, "DELETE FROM produtos WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $id_del);
            mysqli_stmt_execute($stmt);
            $sucesso = "Item excluído com sucesso!";
        }
    }

    if ($acao === "salvar") {
        $id_edit = trim($_POST["id"] ?? "");
        $nome = trim($_POST["nome"] ?? "");
        $descricao = trim($_POST["descricao"] ?? "");
        $preco = $_POST["preco"] ?? "";
        $imagem  = trim($_POST["imagem"] ?? "");
        $categoria = trim($_POST["categoria"] ?? "");
        $desconto  = (int) ($_POST["desconto"] ?? 0);

        if ($nome === "" || $descricao === "" || $imagem === "" || $categoria === "") {
            $erros[] = "Preencha todos os campos obrigatórios.";
        }
        if (!is_numeric($preco) || (float) $preco < 0) {
            $erros[] = "Informe um preço válido.";
        }

        if (empty($erros)) {
            $precoFloat = (float) $preco;

            if ($id_edit === "") {
                $stmt = mysqli_prepare($conn, "INSERT INTO produtos (nome, descricao, preco, imagem, categoria, desconto) VALUES (?, ?, ?, ?, ?, ?)");
                mysqli_stmt_bind_param($stmt, "ssdssi", $nome, $descricao, $precoFloat, $imagem, $categoria, $desconto);
                mysqli_stmt_execute($stmt);
                $sucesso = "Item cadastrado com sucesso!";
            } else {
                $idInt = (int) $id_edit;
                $stmt = mysqli_prepare($conn, "UPDATE produtos SET nome = ?, descricao = ?, preco = ?, imagem = ?, categoria = ?, desconto = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt, "ssdssii", $nome, $descricao, $precoFloat, $imagem, $categoria, $desconto, $idInt);
                mysqli_stmt_execute($stmt);
                $sucesso = "Item atualizado com sucesso!";
            }

            $id_edit = $nome = $descricao = $preco = $categoria = "";
            $imagem = "imagens/produto.svg";
            $desconto = "0";
        }
    }
}

if (isset($_GET["editar"]) && is_numeric($_GET["editar"])) {
    $idBusca = (int) $_GET["editar"];
    $stmt = mysqli_prepare($conn, "SELECT * FROM produtos WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $idBusca);
    mysqli_stmt_execute($stmt);
    $resEdit = mysqli_stmt_get_result($stmt);
    $itemEdit = mysqli_fetch_assoc($resEdit);

    if ($itemEdit) {
        $id_edit = $itemEdit["id"];
        $nome = $itemEdit["nome"];
        $descricao = $itemEdit["descricao"];
        $preco = $itemEdit["preco"];
        $imagem = $itemEdit["imagem"];
        $categoria = $itemEdit["categoria"];
        $desconto = $itemEdit["desconto"];
    }
}

$resultado = mysqli_query($conn, "SELECT * FROM produtos ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Painel Administrativo</title>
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
            <h2>Painel Administrativo</h2>
            <p>Olá, <strong><?= htmlspecialchars($_SESSION["usuario_nome"]) ?></strong> | <a href="logout.php">Sair</a></p>

            <?php if ($sucesso !== ""): ?>
                <p style="color: green; font-weight: bold;"><?= htmlspecialchars($sucesso) ?></p>
            <?php endif; ?>

            <?php if (!empty($erros)): ?>
                <ul style="color: red;">
                    <?php foreach ($erros as $erro): ?>
                        <li><?= htmlspecialchars($erro) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <h3><?= $id_edit !== "" ? "Editar Item #" . htmlspecialchars($id_edit) : "Cadastrar Novo Item" ?></h3>

            <form action="admin.php" method="post">
                <input type="hidden" name="acao" value="salvar">
                <input type="hidden" name="id" value="<?= htmlspecialchars($id_edit) ?>">

                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($nome) ?>" required>

                <label for="categoria">Categoria</label>
                <input type="text" id="categoria" name="categoria" value="<?= htmlspecialchars($categoria) ?>" required>

                <label for="preco">Preço (R$)</label>
                <input type="number" id="preco" name="preco" step="0.01" min="0" value="<?= htmlspecialchars($preco) ?>" required>

                <label for="desconto">Desconto (%)</label>
                <input type="number" id="desconto" name="desconto" min="0" max="100" value="<?= htmlspecialchars($desconto) ?>">

                <label for="imagem">Caminho da Imagem</label>
                <input type="text" id="imagem" name="imagem" value="<?= htmlspecialchars($imagem) ?>" required>

                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" rows="3" required><?= htmlspecialchars($descricao) ?></textarea>

                <button type="submit"><?= $id_edit !== "" ? "Salvar Alterações" : "Cadastrar" ?></button>
                <?php if ($id_edit !== ""): ?>
                    <a href="admin.php">Cancelar edição</a>
                <?php endif; ?>
            </form>
        </section>

        <section>
            <h3>Itens Cadastrados</h3>
            <table border="1" cellpadding="8" style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th>Preço</th>
                        <th>Desconto</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($item = mysqli_fetch_assoc($resultado)): ?>
                        <tr>
                            <td><?= $item["id"] ?></td>
                            <td><?= htmlspecialchars($item["nome"]) ?></td>
                            <td><?= htmlspecialchars($item["categoria"]) ?></td>
                            <td>R$ <?= number_format($item["preco"], 2, ",", ".") ?></td>
                            <td><?= $item["desconto"] ?>%</td>
                            <td>
                                <a href="admin.php?editar=<?= $item["id"] ?>">Editar</a>

                                <form action="admin.php" method="post" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir?');">
                                    <input type="hidden" name="acao" value="excluir">
                                    <input type="hidden" name="id" value="<?= $item["id"] ?>">
                                    <button type="submit">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
    </main>

    <footer>
        <p>Raiz Local</p>
        <p>Desenvolvido por Victor Willian Prado e Santos GRR20263282</p>
        <p>TADS - UFPR</p>
        <p>DS122 - Desenvolvimento Web 1 - Prof. Alex Kutzke</p>
    </footer>

</body>
</html>