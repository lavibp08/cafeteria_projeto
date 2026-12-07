<?php
namespace Cafeteria\Projeto\Telas;

require_once '../DAO/carrinho.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$carrinhoDAO = new \CarrinhoDAO();
$itens = $carrinhoDAO->listar();
$total = $carrinhoDAO->calcularTotal();
$entrega = $_SESSION['entrega'] ?? null;

if (empty($itens) || !$entrega) {
    header("Location: menuB.php");
    exit;
}

// Dá 1 ponto para cada R$ 1,00 gasto se o cliente estiver logado
$pontosGanhos = 0;
if (!empty($_SESSION['cliente_id'])) {
    $pontosGanhos = (int) floor($total);
    $_SESSION['cliente_pontos'] = ($_SESSION['cliente_pontos'] ?? 0) + $pontosGanhos;
}

// Limpa o carrinho após finalizar
$carrinhoDAO->limpar();
?>

<?php include '../Componentes/cabecalho.php'; ?>

<style>
    html, body {
        background-color: #E3F9F1 !important;
    }
    .caixa-sucesso-pedido {
        background-color: #FFFFFF !important;
        color: #3A3A3A !important;
        border-radius: 30px !important;
        padding: 40px 30px !important;
        max-width: 600px;
        margin: 50px auto;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    }
    .box-pontos {
        background-color: #D6F8A8 !important;
        color: #2E4A16 !important;
        padding: 16px;
        border-radius: 20px;
        margin: 22px 0;
        font-size: 0.98rem;
    }
    .box-visitante {
        background-color: #FFE5EC !important;
        color: #D90429 !important;
        padding: 16px;
        border-radius: 20px;
        margin: 22px 0;
        font-size: 0.95rem;
    }
    .btn-ir-brindes {
        background-color: #B5E86C !important;
        color: #2E4A16 !important;
        padding: 10px 28px;
        border-radius: 25px;
        text-decoration: none;
        font-weight: 700;
        display: inline-block;
        margin-top: 15px;
    }
</style>

<main class="px-3">
    <div class="caixa-sucesso-pedido">
        <h2 style="color: #F765A3 !important; font-weight: 800; margin-bottom: 10px;">Pedido Confirmado!</h2>
        <p>Seu pedido no valor de <strong>R$ <?= number_format($total, 2, ',', '.') ?></strong> já está sendo preparado.</p>

        <?php if (!empty($_SESSION['cliente_id'])): ?>
            <div class="box-pontos">
                <strong>Parabéns, <?= htmlspecialchars($_SESSION['cliente_nome']) ?>!</strong><br>
                Você ganhou <strong>+<?= $pontosGanhos ?> pontos</strong> nesta compra.<br>
                Seu saldo atual agora é de <strong><?= $_SESSION['cliente_pontos'] ?> pontos</strong>!
            </div>
        <?php else: ?>
            <div class="box-visitante">
                Você comprou como visitante. <a href="login.php" style="color: #F765A3; font-weight: 800;">Faça login ou cadastre-se</a> na próxima vez para ganhar pontos e trocar por brindes!
            </div>
        <?php endif; ?>

        <p style="color: #5C8D89; font-size: 0.95rem;">
            <strong>Endereço de entrega:</strong><br>
            <?= htmlspecialchars($entrega['rua']) ?>, <?= htmlspecialchars($entrega['numero']) ?>
            <?= !empty($entrega['complemento']) ? ' - ' . htmlspecialchars($entrega['complemento']) : '' ?><br>
            <?= htmlspecialchars($entrega['bairro']) ?> - <?= htmlspecialchars($entrega['cidade']) ?> (CEP: <?= htmlspecialchars($entrega['cep']) ?>)<br>
            <strong>Forma de pagamento:</strong> <?= htmlspecialchars($entrega['pagamento']) ?>
        </p>

        <a href="brindes.php" class="btn-ir-brindes">Ver Brindes Disponíveis</a>
    </div>
</main>

<footer class="rodape-cafeteria">
    <p class="mb-0">Dingga Coffee - Todos os direitos reservados</p>
</footer>

</body>
</html>
