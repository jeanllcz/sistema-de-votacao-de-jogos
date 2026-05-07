<?php
session_start();

// Se o usuário estiver logado redireciona direto para votação
if (isset($_SESSION['usuario_logado'])) {
    header('Location: votar.php');
    exit;
}

// Se o admin estiver logado redireciona para o cadastro de jogo
if (isset($_SESSION['admin_logado'])) {
    header('Location: cadastro_jogo.php');
    exit;
}

require_once 'includes/conexao.php';

$erro = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $senha = mysqli_real_escape_string($conn, $_POST['senha']);

    $senha_hash = hash('sha256', $senha);

    $sql = "SELECT * FROM usuarios WHERE email = '$email' AND senha = '$senha_hash'";
    $resultado = mysqli_query($conn, $sql);

    if (mysqli_num_rows($resultado) == 1) {
        $usuario = mysqli_fetch_assoc($resultado);

        $_SESSION['usuario_logado'] = true;
        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];

        header('Location: votar.php');
        exit;
    } else {
        $erro = "Email ou senha incorretos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Votação de Jogos</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>

    <h2>Sistema de Votação de Jogos</h2>

    <?php if ($erro): ?>
        <p style="color: red;"><?php echo $erro; ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <label>Email:</label>
        <input type="email" name="email" required><br>

        <label>Senha:</label>
        <input type="password" name="senha" required><br>

        <button type="submit">Entrar</button>
    </form>

    <br>
    <small><a href="login_admin.php">Acesso administrativo</a></small>

</body>
</html>