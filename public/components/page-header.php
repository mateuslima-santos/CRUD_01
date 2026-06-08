<?php
$pageTitle = $pageTitle ?? 'CRUD_01';
$pageHeading = $pageHeading ?? 'CRUD_01';
$pageLead = $pageLead ?? '';
$assetPrefix = $assetPrefix ?? '.';
$showUserBar = $showUserBar ?? false;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="<?php echo $assetPrefix; ?>/assets/css/style.css">
</head>
<body>
    <div class="app-shell">
        <header class="page-header">
            <div>
                <p class="eyebrow">CRUD_01</p>
                <h1><?php echo htmlspecialchars($pageHeading, ENT_QUOTES, 'UTF-8'); ?></h1>
                <?php if ($pageLead !== ''): ?>
                    <p class="lead"><?php echo htmlspecialchars($pageLead, ENT_QUOTES, 'UTF-8'); ?></p>
                <?php endif; ?>
            </div>

            <?php if ($showUserBar && isset($_SESSION['usuario'])): ?>
                <div class="user-bar">
                    <span>Olá, <?php echo htmlspecialchars($_SESSION['usuario'], ENT_QUOTES, 'UTF-8'); ?></span>
                    <a class="button button-ghost" href="<?php echo $assetPrefix; ?>/logout.php">Sair</a>
                </div>
            <?php endif; ?>
        </header>
        <main class="page-content">
