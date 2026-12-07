
<?php

session_start();

if (isset($_GET['sair'])) {

    session_destroy();

    header("Location: index.php");
    exit;

}

require_once "app/config/database.php";
require_once "app/controller/usuariosController.php";

$usuarioController = new UsuarioController($conexao);

if (isset($_POST['entrar'])) {

    $email = $_POST['email'];
    $senha = $_POST['senha'];

    $usuario = $usuarioController->login($email, $senha);

    if ($usuario) {

        $_SESSION['usuario_id'] = $usuario['id'];
        $_SESSION['usuario_nome'] = $usuario['nome'];
    
        header("Location: app/view/painel.php");
        exit;
    
    } else {

        echo "E-mail ou senha incorretos.";
    
        require_once "app/view/login.php";
    
    }

} else {

    require_once "app/view/login.php";

}
?>