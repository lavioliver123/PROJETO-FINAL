
<?php

require_once __DIR__ . "/../model/usuarios.php";

class UsuarioController {

    private $usuarioModel;

    public function __construct($conexao) {
        $this->usuarioModel = new Usuario($conexao);
    }

    public function login($email, $senha) {

        //Procura no banco de dados se existe algum usuário com aquele e-mail.
        $usuario = $this->usuarioModel->buscarPorEmail($email);

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            return $usuario;
        }
        //Se o usuário não existir ou a senha estiver incorreta, retorna false, indicando que o login falhou.
        return false;
    }

}
?>