<?php
// Inicia a sessão para preservar a proteção das rotas internas.
session_start();

// Impede a exclusão caso o usuário não esteja autenticado.
if(!isset($_SESSION["usuario"])){
    header("Location: ../index.php");
    exit();
}

// Reaproveita a conexão com o banco de dados.
include("../infra/db/connect.php");

// Aceita apenas requisições do tipo POST para reduzir exclusões acidentais.
if($_SERVER["REQUEST_METHOD"] === "POST"){
    // Converte o identificador recebido para inteiro antes de montar a consulta.
    $idUsuario = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if($idUsuario){
        // Remove o usuário selecionado da tabela.
        $sql = "DELETE FROM usuarios WHERE id = $idUsuario";

        if($conn->query($sql) === TRUE){
            $_SESSION["mensagem_exclusao"] = "Usuário excluído com sucesso.";
        }else{
            $_SESSION["mensagem_exclusao"] = "Não foi possível excluir o usuário.";
        }
    }else{
        $_SESSION["mensagem_exclusao"] = "Identificador inválido para exclusão.";
    }
}

// Retorna para a área interna após a tentativa de exclusão.
header("Location: home.php");
exit();
