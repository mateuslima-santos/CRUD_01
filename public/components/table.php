<?php
// Evita aviso caso o componente seja reutilizado sem filtro de busca.
$filtroBusca = $filtroBusca ?? '';

// Monta a consulta da tabela com filtro opcional por nome de usuário.
$sqlUsuarios = 'SELECT id, usuario FROM usuarios';
$parametroBusca = '';

if (!empty($filtroBusca)) {
    $sqlUsuarios .= ' WHERE usuario LIKE ?';
    $parametroBusca = '%' . $filtroBusca . '%';
}

$sqlUsuarios .= ' ORDER BY usuario ASC, id ASC';

$stmtUsuarios = $conn->prepare($sqlUsuarios);

if ($parametroBusca !== '') {
    $stmtUsuarios->bind_param('s', $parametroBusca);
}

$stmtUsuarios->execute();
$resultadoUsuarios = $stmtUsuarios->get_result();
?>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuário</th>
                <th>Senha</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($resultadoUsuarios->num_rows === 0): ?>
                <tr>
                    <td colspan="4">
                        <div class="empty-state">Nenhum usuário encontrado para o filtro informado.</div>
                    </td>
                </tr>
            <?php endif; ?>

            <?php while ($linha = $resultadoUsuarios->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars((string) $linha['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><?php echo htmlspecialchars($linha['usuario'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><span class="password-mask">Oculta</span></td>
                    <td>
                        <div class="row-actions">
                            <a class="button button-danger" href="excluir.php?id=<?php echo urlencode((string) $linha['id']); ?>">Excluir</a>
                            <a class="button button-secondary" href="editar.php?id=<?php echo urlencode((string) $linha['id']); ?>">Editar</a>
                        </div>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php
$stmtUsuarios->close();
?>
