<?php
require_once __DIR__ . '/public/components/bootstrap.php';

// Se o usuário já estiver autenticado, a tela de login não precisa ser exibida.
if (isset($_SESSION['usuario'])) {
    header('Location: public/home.php');
    exit();
}

// Processa a tentativa de autenticação enviada pelo formulário.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($usuario === '' || $senha === '') {
        flash_add('error', 'Preencha usuário e senha para entrar no sistema.');
        header('Location: index.php');
        exit();
    }

    $stmt = $conn->prepare('SELECT id, usuario, senha FROM usuarios WHERE usuario = ? LIMIT 1');
    $stmt->bind_param('s', $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $usuarioEncontrado = $resultado->fetch_assoc();
    $stmt->close();

    $senhaValida = $usuarioEncontrado && (
        password_verify($senha, $usuarioEncontrado['senha']) ||
        hash_equals($usuarioEncontrado['senha'], $senha)
    );

    if ($senhaValida) {
        $_SESSION['usuario'] = $usuarioEncontrado['usuario'];
        flash_add('success', 'Acesso liberado. Bem-vindo ao sistema.');
        header('Location: public/home.php');
        exit();
    }

    flash_add('error', 'Usuário ou senha inválidos. Confira os dados e tente novamente.');
    header('Location: index.php');
    exit();
}

$pageTitle = 'Acesso ao sistema';
$pageHeading = 'Sistema de Login Simples';
$pageLead = 'Entre com suas credenciais para acessar a área administrativa.';
$assetPrefix = 'public';
include __DIR__ . '/public/components/page-header.php';
?>

<section class="panel" style="max-width: 520px;">
    <?php echo flash_render(); ?>

    <form method="POST" class="form-grid">
        <div class="field">
            <label for="usuario">Usuário</label>
            <input type="text" id="usuario" name="usuario" autocomplete="username" required>
        </div>

        <div class="field">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" autocomplete="current-password" required>
        </div>

        <div class="actions-row">
            <button class="button button-primary" type="submit">Entrar</button>
        </div>
    </form>
</section>

<?php include __DIR__ . '/public/components/page-footer.php'; ?>
