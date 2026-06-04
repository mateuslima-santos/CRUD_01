<?php
// Inicia a sessão para verificar se o usuário já está autenticado.
session_start();

// Bloqueia o acesso direto quando não há sessão ativa.
if(!isset($_SESSION["usuario"])){
    header("Location: ../index.php");
    exit();
}

// Reutiliza a conexão com o banco para cadastrar e listar usuários.
include("../infra/db/connect.php");

// Armazena e exibe mensagens relacionadas à exclusão de usuários.
if(isset($_SESSION["mensagem_exclusao"])){
    $mensagemExclusao = $_SESSION["mensagem_exclusao"];
    unset($_SESSION["mensagem_exclusao"]);
}

// Trata o envio do formulário de cadastro de um novo usuário.
if($_SERVER["REQUEST_METHOD"] == "POST"){
    // Recebe os dados informados no formulário.
    $novoUsuario = $_POST['usuario'];
    $novaSenha = $_POST['senha'];

    // Monta o comando SQL de inserção dos novos dados.
    $sql = "INSERT INTO usuarios (usuario,senha) 
    VALUES ('$novoUsuario','$novaSenha')";  

    // Informa ao usuário se o cadastro foi gravado com sucesso.
    if($conn->query($sql) === TRUE){
        echo "<script> alert('Usuário cadastrado com sucesso!')</script>";
    }else{
        echo "<script> alert('Erro ao cadastrar')</script>";
    }

};

?>

<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <!-- Exibe o nome do usuário autenticado na área interna do sistema. -->
    <h3>Bem-Vindo! <?php echo $_SESSION["usuario"]; ?></h3>
    <a href="logout.php"> Sair</a>

    <hr>
    <h4>Cadastro de Novo Usuário.</h4>
    <?php
        // Mostra o retorno da última tentativa de exclusão, caso exista.
        if(isset($mensagemExclusao)){
            echo "<p>$mensagemExclusao</p>";
        }
    ?>
    <!-- Formulário usado para inserir novos usuários no banco. -->
    <form method="POST">
        <label>Usuário:</label>
        <input type="text" name="usuario">
        <br>
        <label>Senha:</label>
        <input type="password" name="senha">
        <br>
        <?php
            // Campo reservado para exibir mensagens de validação, caso existam.
            if(isset($erro)){
                echo $erro;
            };
        ?>
        <br>
        <button type="submit">Cadastrar</button>
    </form>
    <hr>
    <?php
    // Inclui o componente responsável por listar os usuários cadastrados.
    include("components/table.php");

    ?>



</body>
</html>
