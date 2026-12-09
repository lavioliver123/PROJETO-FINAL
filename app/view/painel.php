
<?php

session_start();

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../controller/doacaoController.php";

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../../index.php");
    exit;
}

// Cria o Controller
$doacaoController = new DoacaoController($conexao);

// Verifica se alguém pediu para excluir uma doação
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['excluir_doacao'])) {

    $id = (int) $_POST['doacao_id'];

    $doacaoController->excluir($id, $_SESSION['usuario_id']);

    header("Location: painel.php");
    exit;
}

// Busca todas as doações
$doacoes = $doacaoController->listarTodas();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>DoeFácil</title>

    <link rel="stylesheet" href="../../css/style.css">
</head>

<body>

    <div class="container">

        <h1>DoeFácil</h1>

        <h2>Bem-vindo(a), <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>!</h2>

        <p>Encontre objetos para doação ou anuncie algo que deseja doar.</p>

        <a href="publicar.php">Publicar doação</a>

        <h2>Doações disponíveis</h2>

        <?php if ($doacoes && $doacoes->num_rows > 0) { ?>

            <?php while ($doacao = $doacoes->fetch_assoc()) { ?>

                <div class="card-doacao">

                    <h3>
                        <?php echo htmlspecialchars($doacao['nome_objeto']); ?>
                    </h3>

                    <img
                        src="../../uploads/<?php echo rawurlencode(basename($doacao['imagem'])); ?>"
                        alt="Foto do objeto"
                    >

                    <p>
                        <?php echo htmlspecialchars($doacao['descricao']); ?>
                    </p>

                    <p>
                        Cidade: <?php echo htmlspecialchars($doacao['cidade']); ?>
                    </p>

                    <p>
                        WhatsApp: <?php echo htmlspecialchars($doacao['telefone']); ?>
                    </p>

                    <a
                        href="https://wa.me/55<?php echo preg_replace('/\D/', '', $doacao['telefone']); ?>?text=<?php echo urlencode('Olá! Tenho interesse no objeto ' . $doacao['nome_objeto'] . ' que você anunciou no DoeFácil.'); ?>"
                        target="_blank"
                    >
                        Tenho interesse
                    </a>

                    <?php if ($doacao['usuario_id'] == $_SESSION['usuario_id']) { ?>

                        <form method="POST" onsubmit="return confirm('Tem certeza que deseja excluir esta doação?');">

                            <input
                                type="hidden"
                                name="doacao_id"
                                value="<?php echo $doacao['id']; ?>"
                            >

                            <button type="submit" name="excluir_doacao">
                                Excluir doação
                            </button>

                        </form>

                    <?php } ?>

                </div>

            <?php } ?>

        <?php } else { ?>

            <p>Ainda não existem doações cadastradas.</p>

        <?php } ?>

        <a href="../../index.php?sair=1">Sair da conta</a>

    </div>

</body>

</html>
