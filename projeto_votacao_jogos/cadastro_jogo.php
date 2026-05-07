<?php
session_start();
require_once 'includes/conexao.php';

if (!isset($_SESSION['admin_logado'])) { //verifica se o adm tá logado
    header('Location: login_admin.php');
    exit;
}

$erro = "";
$sucesso = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nome = mysqli_real_escape_string($conn, $_POST['nome']);
    $descricao = mysqli_real_escape_string($conn, $_POST['descricao']);

    // função de upload de imagem
    function uploadImagem($arquivo, $nome_jogo) {

    $nome_limpo = str_replace(' ', '_', $nome_jogo);
    $data = date('Ymd');
    $aleatorio = rand(1000, 9999);
    $extensao = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
    $nome_arquivo = $nome_limpo . '_' . $data . '_' . $aleatorio . '.' . $extensao;
    
    $destino_fisico = __DIR__ . '/uploads/' . $nome_arquivo;
    $destino_banco = 'uploads/' . $nome_arquivo;
    
    if (move_uploaded_file($arquivo['tmp_name'], $destino_fisico)) {
        return $destino_banco; // Retorna só o caminho relativo
    } else {
        return false;
    }
}

    if (empty($_FILES['imagem1']['name']) || empty($_FILES['imagem2']['name'])) { //verifica se duas imagens foram enviadas
        $erro = "Envie as duas imagens do jogo."; //erro se não foram
    } else {
        $caminho1 = uploadImagem($_FILES['imagem1'], $nome);
        $caminho2 = uploadImagem($_FILES['imagem2'], $nome);

        if (!$caminho1 || !$caminho2) {
            $erro = "Erro ao fazer upload das imagens.";
        } else {
            $sql = "INSERT INTO jogos (nome, descricao, imagem1, imagem2) 
                    VALUES ('$nome', '$descricao', '$caminho1', '$caminho2')";

            if (mysqli_query($conn, $sql)) {
                $sucesso = "Jogo cadastrado com sucesso!";
            } else {
                $erro = "Erro ao cadastrar jogo.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Jogo</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>

    <h2>Cadastro de Jogo</h2>
    <p>Bem-vindo, <?php echo $_SESSION['admin_nome']; ?></p>

    <?php if ($erro): ?>
        <p style="color: red;"><?php echo $erro; ?></p>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <p style="color: green;"><?php echo $sucesso; ?></p>
    <?php endif; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <label>Nome do Jogo:</label>
        <input type="text" name="nome" required><br>

        <label>Descrição:</label>
        <textarea name="descricao" required></textarea><br>

        <label>Imagem 1:</label>
        <input type="file" name="imagem1" accept="image/*" required><br>

        <label>Imagem 2:</label>
        <input type="file" name="imagem2" accept="image/*" required><br>

        <button type="submit">Cadastrar Jogo</button>
    </form>

    <br>
    <a href="cadastro_usuario.php">Cadastrar Usuário</a> |
    <a href="logout.php">Sair</a>

</body>
</html>