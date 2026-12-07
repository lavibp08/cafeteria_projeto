<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Limpa os dados de login e pontos da sessão atual
unset($_SESSION['cliente_id']);
unset($_SESSION['cliente_nome']);
unset($_SESSION['cliente_pontos']);

// Redireciona de volta para a tela de login
header("Location: login.php");
exit;