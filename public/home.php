<?php
require_once __DIR__ . '/components/bootstrap.php';
require_once __DIR__ . '/components/auth_guard.php';

// Processa o cadastro de um novo usuário.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novoUsuario = trim($_POST['usuario'] ?? '');
    $novaSenha = $_POST['senha'] ?? '';
    $confirmarSenha = $_POST['confirmar_senha'] ?? '';

    if ($novoUsuario === '' || $novaSenha === '' || $confirmarSenha === '') {
        flash_add('error', 'Preencha todos os campos para cadastrar um novo usuário.');
        header('Location: home.php');
        exit();
    }

    if (strlen($novoUsuario) < 3) {
        flash_add('error', 'O nome do usuário deve ter pelo menos 3 caracteres.');
        header('Location: home.php');
        exit();
    }

    if ($novaSenha !== $confirmarSenha) {
        flash_add('error', 'A confirmação de senha não confere.');
        header('Location: home.php');
        exit();
    }

    $stmtDuplicado = $conn->prepare('SELECT id FROM usuarios WHERE usuario = ? LIMIT 1');
    $stmtDuplicado->bind_param('s', $novoUsuario);
    $stmtDuplicado->execute();
    $resultadoDuplicado = $stmtDuplicado->get_result();
    $usuarioDuplicado = $resultadoDuplicado->fetch_assoc();
    $stmtDuplicado->close();

    if ($usuarioDuplicado) {
        flash_add('error', 'Já existe um usuário cadastrado com esse nome.');
        header('Location: home.php');
        exit();
    }

    $senhaHash = password_hash($novaSenha, PASSWORD_DEFAULT);
    $stmtInsercao = $conn->prepare('INSERT INTO usuarios (usuario, senha) VALUES (?, ?)');
    $stmtInsercao->bind_param('ss', $novoUsuario, $senhaHash);

    if ($stmtInsercao->execute()) {
        flash_add('success', 'Usuário cadastrado com sucesso.');
    } else {
        flash_add('error', 'Não foi possível cadastrar o usuário.');
    }

    $stmtInsercao->close();
    header('Location: home.php');
    exit();
}

$filtroBusca = trim($_GET['q'] ?? '');
$pageTitle = 'Área administrativa';
$pageHeading = 'Área interna do sistema';
$pageLead = 'Cadastre, pesquise, edite e exclua usuários com ajuda dos componentes reutilizáveis.';
$assetPrefix = '.';
$showUserBar = true;
include __DIR__ . '/components/page-header.php';
?>

<?php echo flash_render(); ?>

<div class="panel-grid">
    <section class="panel">
        <h2>Novo usuário</h2>
        <p class="lead">Use este formulário para cadastrar um novo acesso com senha confirmada e validação de duplicidade.</p>

        <form method="POST" class="form-grid">
            <div class="field">
                <label for="usuario">Usuário</label>
                <input type="text" id="usuario" name="usuario" required minlength="3" autocomplete="username">
            </div>

            <div class="field">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" required minlength="4" autocomplete="new-password">
            </div>

            <div class="field">
                <label for="confirmar_senha">Confirmar senha</label>
                <input type="password" id="confirmar_senha" name="confirmar_senha" required minlength="4" autocomplete="new-password">
            </div>

            <div class="actions-row">
                <button class="button button-primary" type="submit">Cadastrar usuário</button>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Pesquisa rápida</h2>
        <p class="lead">Filtre a listagem pelo nome de usuário para localizar registros com mais facilidade.</p>

        <form method="GET" class="form-grid">
            <div class="field">
                <label for="q">Buscar usuário</label>
                <input type="text" id="q" name="q" value="<?php echo htmlspecialchars($filtroBusca, ENT_QUOTES, 'UTF-8'); ?>" placeholder="Digite parte do nome">
            </div>

            <div class="actions-row">
                <button class="button button-secondary" type="submit">Pesquisar</button>
                <a class="button button-ghost" href="home.php">Limpar filtro</a>
            </div>
        </form>
    </section>
</div>

<section class="table-card">
    <h2>Usuários cadastrados</h2>
    <p class="lead">A senha fica oculta na listagem para evitar exposição desnecessária de dados sensíveis.</p>

    <?php include __DIR__ . '/components/table.php'; ?>
</section>

<?php include __DIR__ . '/components/page-footer.php'; ?>
