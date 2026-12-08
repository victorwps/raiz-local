<?php
session_start();

require_once __DIR__ . "/conexao.php";

if (isset($_SESSION["usuario_id"])) {
    header("Location: admin.php");
    exit;
}

$email = "";
$erro  = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

    if ($email === "" || $senha === "") {
        $erro = "Preencha e-mail e senha.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, nome, senha FROM usuarios WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);
        $usuario = mysqli_fetch_assoc($resultado);

        if ($usuario && password_verify($senha, $usuario["senha"])) {
            session_regenerate_id(true);

            $_SESSION["usuario_id"]   = $usuario["id"];
            $_SESSION["usuario_nome"] = $usuario["nome"];

            header("Location: admin.php");

            exit;
        } else {
            $erro = "E-mail ou senha inválidos.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Administrativo</title>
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
            <h2>Acesso Administrativo</h2>

            <?php if ($erro !== ""): ?>
                <p style="color: red; font-weight: bold;"><?= htmlspecialchars($erro) ?></p>
            <?php endif; ?>

            <form action="login.php" method="post">
                <label for="email">E-mail</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>

                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" required>

                <button type="submit">Entrar</button>
            </form>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Raiz Local — Catálogo de Produtos Artesanais e Sustentáveis</p>
        <p>Desenvolvido por <a href="https://github.com/victorwps" target="_blank" rel="noopener">Victor Willian</a></p>
    </footer>

</body>
</html>