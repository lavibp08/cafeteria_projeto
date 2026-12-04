<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Inicializa o carrinho se não existir
if (!isset($_SESSION['carrinho'])) {
    $_SESSION['carrinho'] = [];
}
function adicionarAoCarrinho($idProduto) {
    $id = (int)$idProduto;
    if ($id > 0) {
        if (isset($_SESSION['carrinho'][$id])) {
            $_SESSION['carrinho'][$id]++; // Aumenta a quantidade
        } else {
            $_SESSION['carrinho'][$id] = 1; // Adiciona 1 unidade
        }
    }
}
function removerDoCarrinho($idProduto) {
    $id = (int)$idProduto;
    if (isset($_SESSION['carrinho'][$id])) {
        unset($_SESSION['carrinho'][$id]);
    }
}

function limparCarrinho() {
    $_SESSION['carrinho'] = [];
}