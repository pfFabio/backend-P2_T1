<?php

$nome = $_POST["nome"];
$email = $_POST["email"];

function saudacao($nome, $email) {
    $pessoa = [
        "nome" => $nome,
        "email" => $email
    ];
    return $pessoa;
}

$pessoaTeste = saudacao($nome, $email);

ECHO "seu nome é {$pessoaTeste["nome"]} seu email é {$pessoaTeste["email"]}";


?>