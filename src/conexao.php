<?php


$nome = $_POST["nome"];
$email = $_POST["email"];


error_reporting(E_ALL);
ini_set("display_errors","on");

$host = 'db';
$dbname = 'aula_php';
$user = 'user';
$password = '1234';

ECHO "seu nome é {$nome} seu email é {$email}              ";

try {
    echo "Tentando conectar com: mysql:host=$host;dbname=$dbname, user: $user, password: $password <br>";
    # Estamos definindo uma variável que é utilizada para controlar a db.
    # Nela, usamos uma espécie de driver chamado PDO (PHP Data Objects), que é utilizado para manipular a database.
    # Aqui, entregamos uma string de conexão, formada por variáveis do PHP (note o cifrão).
    # E também entregamos, como argumentos adicionais
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    ECHO "criado o PDO";
    # Chamar método setAttribute ("->" é usado para acessar métodos ou atributos)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Conexão com o banco de dados realizada!";


    $sql = "INSERT INTO usuarios (nome, email) VALUES (:nome, :email)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':nome' => $nome,
        ':email' => $email
    ]);


    if ($stmt->rowCount() > 0) {
        echo "<p> Novo usuário inserido com sucesso! ID: " . $pdo->lastInsertId() . "</p>";
    } else {
        echo "<p> Falha ao inserir o usuário. </p>";
    }
    
} catch (PDOException $e) { # PDOException é atribuído a variável $e (se usa $ para criar uma variável)
    echo "<Erro: " . $e->getMessage();
}


?>