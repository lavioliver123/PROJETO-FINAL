
<?php

class Doacao {

    private $conexao;

    public function __construct($conexao) {
        $this->conexao = $conexao;
    }

    public function cadastrar($usuario_id, $nome_objeto, $descricao, $imagem, $cidade, $telefone) {

        $sql = "INSERT INTO doacoes
        (usuario_id, nome_objeto, descricao, imagem, cidade, telefone)
        VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conexao->prepare($sql);

        $stmt->bind_param(
            "isssss",
            $usuario_id,
            $nome_objeto,
            $descricao,
            $imagem,
            $cidade,
            $telefone
        );

        return $stmt->execute();
    }
    public function listarTodas() {

        $sql = "SELECT * FROM doacoes ORDER BY id DESC";
    
        $resultado = $this->conexao->query($sql);
    
        return $resultado;
    }
    public function excluir($id, $usuario_id) {

        $sql = "DELETE FROM doacoes WHERE id = ? AND usuario_id = ?";
    
        $stmt = $this->conexao->prepare($sql);
    
        $stmt->bind_param("ii", $id, $usuario_id);
    
        return $stmt->execute();
    }

}
