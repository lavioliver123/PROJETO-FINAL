<?php

$senhaDigitada = "123456";

$senhaBanco = '$2y$10$DWeqTg0t6tvRUGOdwbjZHOSVhO4uTHTmN06qguzZyswJtGc.9D.pa';

if (password_verify($senhaDigitada, $senhaBanco)) {
    echo "A senha está correta!";
} else {
    echo "A senha está incorreta!";
}

?>