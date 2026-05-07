<?php
session_start();
require_once 'includes/conexao.php';

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_logado'])) {
    header('Location: login_usuario.php');
    exit;
}

$erro = "";
$sucesso = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id_jogo = mysqli_real_escape_string($conn, $_POST['id_jogo']);
    $voto = mysqli_real_escape_string($conn, $_POST['voto']);
    $descricao = mysqli_real_escape_string($conn, $_POST['descricao']);
    $id_usuario = $_SESSION['usuario_id'];

    // Verifica se o usuário já votou nesse jogo
    $verifica = mysqli_query($conn, "SELECT id FROM avaliacoes WHERE id_usuario = '$id_usuario' AND id_jogo = '$id_jogo'");
    
    if (mysqli_num_rows($verifica) > 0) {
        $erro = "Você já votou neste jogo!";
    } else {
        $sql = "INSERT INTO avaliacoes (id_usuario, id_jogo, voto, descricao) 
                VALUES ('$id_usuario', '$id_jogo', '$voto', '$descricao')";

        if (mysqli_query($conn, $sql)) {
            $sucesso = "Voto registrado com sucesso!";
        } else {
            $erro = "Erro ao registrar voto.";
        }
    }
}

// Busca todos os jogos cadastrados
$jogos = mysqli_query($conn, "SELECT * FROM jogos");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Votação</title>
    <link rel="stylesheet" href="css.css">
</head>
<body>

    <h2>Votação de Jogos</h2>
    <p>Bem-vindo, <?php echo $_SESSION['usuario_nome']; ?></p>

    <?php if ($erro): ?>
        <p style="color: red;"><?php echo $erro; ?></p>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <p style="color: green;"><?php echo $sucesso; ?></p>
    <?php endif; ?>

    <?php while ($jogo = mysqli_fetch_assoc($jogos)): ?>

        <div style="border: 1px solid #ccc; padding: 10px; margin: 10px 0;">
            <h3><?php echo $jogo['nome']; ?></h3>
            <p><?php echo $jogo['descricao']; ?></p>

            <!-- Exibe as duas imagens do jogo -->
            <img src="<?php echo $jogo['imagem1']; ?>" width="200"><br>
            <img src="<?php echo $jogo['imagem2']; ?>" width="200"><br>

            <?php
            // Verifica se o usuário já votou nesse jogo para mostrar ou esconder o formulário
            $id_usuario = $_SESSION['usuario_id'];
            $verifica = mysqli_query($conn, "SELECT voto FROM avaliacoes WHERE id_usuario = '$id_usuario' AND id_jogo = '{$jogo['id']}'");
            $ja_votou = mysqli_fetch_assoc($verifica);
            ?>

            <?php if ($ja_votou): ?>
                <!-- Se já votou, mostra o voto dele -->
                <p><strong>Seu voto:</strong> 
                    <?php echo $ja_votou['voto'] == 'like' ? '👍 Like' : '👎 Dislike'; ?>
                </p>
            <?php else: ?>
                <!-- Se não votou, mostra o formulário -->
                <form action="" method="POST">
                    <!-- Campo oculto para enviar o id do jogo junto com o formulário -->
                    <input type="hidden" name="id_jogo" value="<?php echo $jogo['id']; ?>">

                    <label>Seu voto:</label>
                    <select name="voto" required>
                        <option value="">Selecione</option>
                        <option value="like">👍 Like</option>
                        <option value="dislike">👎 Dislike</option>
                    </select><br>

                    <label>Por que essa avaliação?</label><br>
                    <textarea name="descricao" required></textarea><br>

                    <button type="submit">Votar</button>
                </form>
            <?php endif; ?>
        </div>

    <?php endwhile; ?>

    <br>
    <a href="logout.php">Sair</a>

</body>
</html>