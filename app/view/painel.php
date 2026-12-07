
<?php

session_start();

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../../index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Painel - DoeFácil</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body>

    <div class="container">

        <h1>DoeFácil</h1>

        <h2>Bem-vindo(a), <?php echo $_SESSION['usuario_nome']; ?>!</h2>

        <p>Encontre objetos para doação ou anuncie algo que deseja doar.</p>

        <button type="button">Ver doações</button>

        <button type="button">Publicar doação</button>

        <p>
            <a href="../../index.php?sair=1">Sair da conta</a>
        </p>

    </div>

</body>
</html>
