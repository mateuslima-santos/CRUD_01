<?php
require_once __DIR__ . '/components/bootstrap.php';
require_once __DIR__ . '/components/auth_guard.php';

$idUsuario = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$idUsuario) {
    flash_add('error', 'Selecione um usuário válido para edição.');
    header('Location: home.php');
    exit();
}

$stmtUsuario = $conn->prepare('SELECT id, usuario FROM usuarios WHERE id = ? LIMIT 1');
$stmtUsuario->bind_param('i', $idUsuario);
$stmtUsuario->execute();
$resultadoUsuario = $stmtUsuario->get_result();
$usuario = $resultadoUsuario->fetch_assoc();
$stmtUsuario->close();

if (!$usuario) {
    flash_add('error', 'O usuário selecionado não foi encontrado.');
    header('Location: home.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novoUsuario = trim($_POST['usuario'] ?? '');
    $novaSenha = $_POST['senha'] ?? '';
    $confirmarSenha = $_POST['confirmar_senha'] ?? '';

    if ($novoUsuario === '') {
        flash_add('error', 'Informe um nome de usuário para salvar a alteração.');
        header('Location: editar.php?id=' . $idUsuario);
        exit();
    }

    if (($novaSenha !== '' || $confirmarSenha !== '') && $novaSenha !== $confirmarSenha) {
        flash_add('error', 'A confirmação da nova senha não confere.');
        header('Location: editar.php?id=' . $idUsuario);
        exit();
    }

    $stmtDuplicado = $conn->prepare('SELECT id FROM usuarios WHERE usuario = ? AND id <> ? LIMIT 1');
    $stmtDuplicado->bind_param('si', $novoUsuario, $idUsuario);
    $stmtDuplicado->execute();
    $resultadoDuplicado = $stmtDuplicado->get_result();
    $usuarioDuplicado = $resultadoDuplicado->fetch_assoc();
    $stmtDuplicado->close();

    if ($usuarioDuplicado) {
        flash_add('error', 'Já existe outro usuário com esse nome.');
        header('Location: editar.php?id=' . $idUsuario);
        exit();
    }

    if ($novaSenha !== '') {
        $senhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);
        $stmtAtualizacao = $conn->prepare('UPDATE usuarios SET usuario = ?, senha = ? WHERE id = ?');
        $stmtAtualizacao->bind_param('ssi', $novoUsuario, $senhaHash, $idUsuario);
    } else {
        $stmtAtualizacao = $conn->prepare('UPDATE usuarios SET usuario = ? WHERE id = ?');
        $stmtAtualizacao->bind_param('si', $novoUsuario, $idUsuario);
    }

    if ($stmtAtualizacao->execute()) {
        flash_add('success', 'Usuário atualizado com sucesso.');
        $stmtAtualizacao->close();
        header('Location: home.php');
        exit();
    }

    $stmtAtualizacao->close();
    flash_add('error', 'Não foi possível atualizar o usuário.');
    header('Location: editar.php?id=' . $idUsuario);
    exit();
}

$pageTitle = 'Editar usuário';
$pageHeading = 'Editar usuário';
$pageLead = 'Atualize o nome de acesso e, se desejar, a senha também.';
$assetPrefix = '.';
$showUserBar = true;
include __DIR__ . '/components/page-header.php';
?>

<?php echo flash_render(); ?>

<section class="panel" style="max-width: 620px;">
    <form method="POST" class="form-grid">
        <div class="field">
            <label for="usuario">Usuário</label>
            <input type="text" id="usuario" name="usuario" value="<?php echo htmlspecialchars($usuario['usuario'], ENT_QUOTES, 'UTF-8'); ?>" required minlength="3">
        </div>

        <div class="field">
            <label for="senha">Nova senha</label>
            <input type="password" id="senha" name="senha" autocomplete="new-password" placeholder="Deixe em branco para manter a senha atual">
        </div>

        <div class="field">
            <label for="confirmar_senha">Confirmar nova senha</label>
            <input type="password" id="confirmar_senha" name="confirmar_senha" autocomplete="new-password" placeholder="Informe novamente a nova senha">
        </div>

        <div class="actions-row">
            <button class="button button-primary" type="submit">Salvar alterações</button>
            <a class="button button-ghost" href="home.php">Cancelar</a>
        </div>
    </form>
</section>

<?php include __DIR__ . '/components/page-footer.php'; ?>
