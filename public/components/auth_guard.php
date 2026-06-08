<?php
// Garante que apenas usuários autenticados acessem as rotas internas.
if (!isset($_SESSION['usuario'])) {
    header('Location: ../index.php');
    exit();
}
