<?php

$senha = "123456";

$senhaProtegida = password_hash($senha, PASSWORD_DEFAULT);

echo $senhaProtegida;

?>