<?php

require_once __DIR__ . "/../config/database.php";

//conexao do banco 
class Usuario {

    private $conexao;

    public function __construct($conexao) {
        $this->conexao = $conexao;
    }
    //procura o usuário
    public function buscarPorEmail($email) {

        $sql = "SELECT * FROM usuarios WHERE email = ?";
    
        $stmt = $this->conexao->prepare($sql);
    
        $stmt->bind_param("s", $email);
    
        $stmt->execute();
    
        $resultado = $stmt->get_result();
    
        return $resultado->fetch_assoc();
    }

}
?>