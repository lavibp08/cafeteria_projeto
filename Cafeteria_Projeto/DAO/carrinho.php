<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class CarrinhoDAO {

    public function __construct() {
        if (!isset($_SESSION['carrinho'])) {
            $_SESSION['carrinho'] = [];
        }
    }

    // Adiciona um produto ou soma a quantidade se já existir
    public function adicionar($id, $nome, $preco, $quantidade = 1) {
        if (isset($_SESSION['carrinho'][$id])) {
            $_SESSION['carrinho'][$id]['quantidade'] += $quantidade;
        } else {
            $_SESSION['carrinho'][$id] = [
                'id' => $id,
                'nome' => $nome,
                'preco' => (float)$preco,
                'quantidade' => (int)$quantidade
            ];
        }
    }

    // Remove um item específico
    public function remover($id) {
        if (isset($_SESSION['carrinho'][$id])) {
            unset($_SESSION['carrinho'][$id]);
        }
    }

    // Atualiza a quantidade diretamente
    public function atualizarQuantidade($id, $quantidade) {
        if ($quantidade <= 0) {
            $this->remover($id);
        } elseif (isset($_SESSION['carrinho'][$id])) {
            $_SESSION['carrinho'][$id]['quantidade'] = (int)$quantidade;
        }
    }

    // Retorna todos os itens do carrinho
    public function listar() {
        return $_SESSION['carrinho'];
    }

    // Calcula o valor total da compra
    public function calcularTotal() {
        $total = 0;
        foreach ($_SESSION['carrinho'] as $item) {
            $total += $item['preco'] * $item['quantidade'];
        }
        return $total;
    }

    // Esvazia o carrinho (útil após finalizar o pedido)
    public function limpar() {
        $_SESSION['carrinho'] = [];
    }
}
?>