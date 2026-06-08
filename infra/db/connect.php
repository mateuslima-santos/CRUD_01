<?php
// Configurações de acesso ao banco de dados local do projeto.
$host = "localhost";
$user = "root";
$pass = "root";
$db = "sistema_simples_m1";

// Cria a conexão compartilhada entre as páginas do sistema.
$conn = new mysqli($host, $user, $pass, $db);
$conn->set_charset("utf8mb4");

// Interrompe a execução se a conexão não for concluída com sucesso.
if ($conn->connect_error) {
    die("Erro ao conectar ao banco de dados.");
}
