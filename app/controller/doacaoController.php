
<?php

require_once __DIR__ . "/../model/doacao.php";

class DoacaoController {

    private $doacaoModel;

    public function __construct($conexao) {
        $this->doacaoModel = new Doacao($conexao);
    }

    public function cadastrar($usuario_id, $nome_objeto, $descricao, $imagem, $cidade, $telefone) {

        return $this->doacaoModel->cadastrar(
            $usuario_id,
            $nome_objeto,
            $descricao,
            $imagem,
            $cidade,
            $telefone
        );
    }
    public function listarTodas() {

        return $this->doacaoModel->listarTodas();
    
    }
    public function excluir($id, $usuario_id) {

        return $this->doacaoModel->excluir($id, $usuario_id);
    
    }

}
