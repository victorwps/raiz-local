<?php
require_once __DIR__ . "/conexao.php";

$nome = "";
$email = "";
$assunto = "";
$mensagem = "";
$erros = [];
$sucesso = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $assunto = trim($_POST["assunto"] ?? "");
    $mensagem = trim($_POST["mensagem"] ?? "");

    if ($nome === "") {
        $erros[] = "O campo nome é obrigatório.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = "Informe um e-mail válido.";
    }
    if ($assunto === "") {
        $erros[] = "Selecione um assunto.";
    }
    if (strlen($mensagem) < 10) {
        $erros[] = "A mensagem deve ter pelo menos 10 caracteres.";
    }

    if (empty($erros)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO mensagens (nome, email, assunto, mensagem) VALUES (?, ?, ?, ?)");

        mysqli_stmt_bind_param($stmt, "ssss", $nome, $email, $assunto, $mensagem);

        if (mysqli_stmt_execute($stmt)) {
            $sucesso = "Mensagem enviada com sucesso!";
            $nome = $email = $assunto = $mensagem = "";
        } else {
            $erros[] = "Erro ao salvar no banco de dados.";
        }
    }
}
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
            <h2>Entre em contato</h2>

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

            <form action="contato.php" method="post">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($nome) ?>" required>

                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

                <label for="assunto">Assunto</label>
                <select id="assunto" name="assunto" required>
                    <option value="">Selecione...</option>
                    <option value="sugestao" <?= $assunto === "sugestao" ? "selected" : "" ?>>Sugestão</option>
                    <option value="reclamacao" <?= $assunto === "reclamacao" ? "selected" : "" ?>>Reclamação</option>
                    <option value="outro" <?= $assunto === "outro" ? "selected" : "" ?>>Outro</option>
                </select>

                <label for="mensagem">Mensagem</label>
                <textarea id="mensagem" name="mensagem" rows="5" minlength="10" maxlength="500" required><?= htmlspecialchars($mensagem) ?></textarea>

                <button type="submit">Enviar</button>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Raiz Local — Catálogo de Produtos Artesanais e Sustentáveis</p>
        <p>Desenvolvido por <a href="https://github.com/victorwps" target="_blank" rel="noopener">Victor Willian</a></p>
    </footer>

</body>
</html>