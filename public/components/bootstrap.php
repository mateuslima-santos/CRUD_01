<?php
// Inicia a sessão uma única vez para todas as páginas públicas.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Reaproveita a conexão com o banco em toda a área pública do sistema.
require_once __DIR__ . '/../../infra/db/connect.php';

// Carrega os helpers usados para mensagens e pequenos retornos de interface.
require_once __DIR__ . '/flash.php';
