<?php
session_start();
require_once 'includes/conexao.php';

$erro = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') { // pra verificar se o formulário foi enviado

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $senha = mysqli_real_escape_string($conn, $_POST['senha']);

    $senha_hash = hash('sha256', $senha); // conversão da senha pra sha256

    $sql = "SELECT * FROM admin WHERE email = '$email' AND senha = '$senha_hash'";
    $resultado = mysqli_query($conn, $sql);

    if (mysqli_num_rows($resultado) == 1) {
        $admin = mysqli_fetch_assoc($resultado);

        $_SESSION['admin_logado'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_nome'] = $admin['nome'];

        header('Location: cadastro_jogo.php');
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
    <title>Login Administrador</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>

    <h2>Login Administrador</h2>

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

</body>
</html>