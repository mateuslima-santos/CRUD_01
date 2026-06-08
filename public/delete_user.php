<?php
require_once __DIR__ . '/components/bootstrap.php';
require_once __DIR__ . '/components/auth_guard.php';

// Garante que a exclusão só seja executada a partir da tela de confirmação.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    flash_add('error', 'Use a tela de confirmação para excluir um usuário.');
    header('Location: home.php');
    exit();
}

$idUsuario = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$idUsuario) {
    flash_add('error', 'Não foi possível identificar o usuário selecionado.');
    header('Location: home.php');
    exit();
}

$stmtVerificacao = $conn->prepare('SELECT id FROM usuarios WHERE id = ? LIMIT 1');
$stmtVerificacao->bind_param('i', $idUsuario);
$stmtVerificacao->execute();
$resultadoVerificacao = $stmtVerificacao->get_result();
$usuarioEncontrado = $resultadoVerificacao->fetch_assoc();
$stmtVerificacao->close();

if (!$usuarioEncontrado) {
    flash_add('error', 'O usuário informado não foi encontrado.');
    header('Location: home.php');
    exit();
}

$stmtExclusao = $conn->prepare('DELETE FROM usuarios WHERE id = ?');
$stmtExclusao->bind_param('i', $idUsuario);

if ($stmtExclusao->execute()) {
    flash_add('success', 'Usuário excluído com sucesso.');
} else {
    flash_add('error', 'Não foi possível excluir o usuário no momento.');
}

$stmtExclusao->close();

header('Location: home.php');
exit();
