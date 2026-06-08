<?php
require_once __DIR__ . '/components/bootstrap.php';
require_once __DIR__ . '/components/auth_guard.php';

$idUsuario = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$idUsuario) {
    flash_add('error', 'Selecione um usuário válido para exclusão.');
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

$pageTitle = 'Confirmar exclusão';
$pageHeading = 'Confirmação em duas etapas';
$pageLead = 'A exclusão só acontece após a confirmação explícita nesta tela.';
$assetPrefix = '.';
$showUserBar = true;
include __DIR__ . '/components/page-header.php';
?>

<?php echo flash_render(); ?>

<section class="confirmation-card">
    <h2>Você está prestes a excluir este usuário</h2>
    <p class="lead">Confira os dados abaixo antes de confirmar. Depois da exclusão, o registro não poderá ser recuperado pela interface atual.</p>

    <div class="confirmation-box">
        <div class="confirmation-grid">
            <div class="confirmation-meta">
                <span>ID</span>
                <strong><?php echo htmlspecialchars((string) $usuario['id'], ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>
            <div class="confirmation-meta">
                <span>Usuário</span>
                <strong><?php echo htmlspecialchars($usuario['usuario'], ENT_QUOTES, 'UTF-8'); ?></strong>
            </div>
        </div>
    </div>

    <form method="POST" action="delete_user.php" class="actions-row">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars((string) $usuario['id'], ENT_QUOTES, 'UTF-8'); ?>">
        <a class="button button-ghost" href="home.php">Cancelar</a>
        <button class="button button-danger" type="submit">Confirmar exclusão</button>
    </form>
</section>

<?php include __DIR__ . '/components/page-footer.php'; ?>
