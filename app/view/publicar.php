
<?php

session_start();

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../controller/doacaoController.php";

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../../index.php");
    exit;
}

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome_objeto = $_POST['nome_objeto'];
    $descricao = $_POST['descricao'];
    $cidade = $_POST['cidade'];
    $telefone = $_POST['telefone'];

    // Recebe a foto enviada
    $imagem = $_FILES['imagem'];

    // Nome do arquivo
    $nomeImagem = uniqid() . "_" . basename($imagem['name']);

    // Caminho onde a foto será salva
    $destino = __DIR__ . "/../../uploads/" . $nomeImagem;

    if (move_uploaded_file($imagem['tmp_name'], $destino)) {

        $doacaoController = new DoacaoController($conexao);

        $resultado = $doacaoController->cadastrar(
            $_SESSION['usuario_id'],
            $nome_objeto,
            $descricao,
            $nomeImagem,
            $cidade,
            $telefone
        );

        if ($resultado) {
            $mensagem = "Doação publicada com sucesso!";
        } else {
            unlink($destino);
            $mensagem = "Erro ao salvar a doação no banco de dados.";
        }

    } else {
        $mensagem = "Erro ao enviar a imagem.";
    }
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Publicar doação - DoeFácil</title>

    <link rel="stylesheet" href="../../css/style.css">
</head>

<body>

    <div class="container">

        <h1>DoeFácil</h1>

        <div class="form-publicacao">

            <h2>Publicar uma doação</h2>

            <p class="mensagem">
                <?php echo htmlspecialchars($mensagem); ?>
            </p>

            <form action="" method="POST" enctype="multipart/form-data">

                <div class="campo">
                    <label>Nome do objeto:</label>
                    <input type="text" name="nome_objeto" required>
                </div>

                <div class="campo">
                    <label>Descrição:</label>
                    <textarea name="descricao" required></textarea>
                </div>

                <div class="campo">
                    <label>Foto do objeto:</label>
                    <input type="file" name="imagem" accept="image/*" required>
                </div>

                <div class="campo">
                    <label>Cidade:</label>
                    <input type="text" name="cidade" required>
                </div>

                <div class="campo">
                    <label>WhatsApp:</label>
                    <input type="tel" name="telefone" placeholder="Ex: 84999999999" required>
                </div>

                <button type="submit">Publicar doação</button>

            </form>

            <a href="painel.php">Voltar ao painel</a>

        </div>

    </div>

</body>

</html>
