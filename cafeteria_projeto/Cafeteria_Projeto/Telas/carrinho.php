<?php
namespace Cafeteria\Projeto\Telas;

require_once '../DAO/carrinho.php';

$carrinhoDAO = new \CarrinhoDAO();

if (isset($_GET['acao'])) {
    $acao = $_GET['acao'];
    $id = $_GET['id'] ?? null;

    if ($acao === 'adicionar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $nome = $_POST['nome'];
        $preco = $_POST['preco'];
        $qtd = $_POST['quantidade'] ?? 1;
        $carrinhoDAO->adicionar($id, $nome, $preco, $qtd);
    } elseif ($acao === 'remover' && $id) {
        $carrinhoDAO->remover($id);
    } elseif ($acao === 'limpar') {
        $carrinhoDAO->limpar();
    }

    header("Location: carrinho.php");
    exit;
}

$itens = $carrinhoDAO->listar();
$total = $carrinhoDAO->calcularTotal();
?>

<?php include '../Componentes/cabecalho.php'; ?>
<link rel="stylesheet" href="../Css/carrinho.css">

<section class="banner-carrinho">
    <h1>Seu Carrinho</h1>
    <p class="mb-0">Confira seus itens antes de ir para a entrega</p>
</section>

<main class="px-3">
    <?php if (empty($itens)): ?>
        <div class="caixa-carrinho text-center py-5">
            <h4 class="mb-3" style="color: #5C8D89;">Seu carrinho está vazio!</h4>
            <p class="mb-4">Que tal escolher um café, doce ou salgado delicioso?</p>
            <a href="menuB.php" class="btn-verde-acao">Ver Cardápio</a>
        </div>
    <?php else: ?>
        <div class="caixa-carrinho">
            <div style="overflow-x: auto;">
                <table class="lista-itens">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Preço Unit.</th>
                            <th style="text-align: center;">Qtd.</th>
                            <th>Subtotal</th>
                            <th style="text-align: right;">Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($itens as $item): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($item['nome']) ?></strong></td>
                                <td>R$ <?= number_format($item['preco'], 2, ',', '.') ?></td>
                                <td style="text-align: center;">
                                    <span class="qtd-pilula"><?= $item['quantidade'] ?></span>
                                </td>
                                <td style="color: #F765A3; font-weight: 700;">
                                    R$ <?= number_format($item['preco'] * $item['quantidade'], 2, ',', '.') ?>
                                </td>
                                <td style="text-align: right;">
                                    <a href="carrinho.php?acao=remover&id=<?= $item['id'] ?>" class="link-remover">Remover</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="linha-total">
                <span style="font-size: 1.15rem; font-weight: 600; color: #5C8D89;">Total do Pedido:</span>
                <span style="font-size: 1.6rem; font-weight: 800; color: #F765A3;">
                    R$ <?= number_format($total, 2, ',', '.') ?>
                </span>
            </div>

            <div class="botoes-rodape-carrinho">
                <div>
                    <a href="carrinho.php?acao=limpar" style="color: #D90429; text-decoration: none; font-weight: 600; margin-right: 15px;">Esvaziar Carrinho</a>
                    <a href="menuB.php" class="btn-menta-voltar">Continuar Comprando</a>
                </div>
                <a href="endereco.php" class="btn-verde-acao">Prosseguir para Entrega →</a>
            </div>
        </div>
    <?php endif; ?>
</main>

<footer class="rodape-cafeteria">
    <p class="mb-0">Dingga Coffee - Todos os direitos reservados</p>
</footer>

</body>
</html>