<?php
// Armazena uma mensagem temporária para exibição na próxima resposta.
function flash_add(string $type, string $message): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (!isset($_SESSION['flash_messages'])) {
        $_SESSION['flash_messages'] = [];
    }

    $_SESSION['flash_messages'][] = [
        'type' => $type,
        'message' => $message,
    ];
}

// Renderiza e limpa as mensagens temporárias da sessão.
function flash_render(): string
{
    if (empty($_SESSION['flash_messages'])) {
        return '';
    }

    $html = '<div class="flash-stack">';

    foreach ($_SESSION['flash_messages'] as $flash) {
        $type = htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8');
        $message = htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8');

        $html .= '<div class="flash flash-' . $type . '">' . $message . '</div>';
    }

    $html .= '</div>';

    unset($_SESSION['flash_messages']);

    return $html;
}
