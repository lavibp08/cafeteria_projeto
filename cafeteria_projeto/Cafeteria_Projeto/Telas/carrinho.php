<?php
namespace Cafeteria\Projeto\Telas;

require_once '../DAO/carrinho.php';
use Cafeteria\Projeto\DAO\CarrinhoDAO;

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

<section class="banner-rosa" style="padding: 40px 20px;">
    <h1>Seu Carrinho</h1>
    <p>Confira seus itens antes de ir para a entrega</p>
</section>

<main class="container my-5" style="max-width: 850px;">

    <?php if (empty($itens)): ?>
        <div class="card-carrinho text-center py-5">
            <h4 class="mb-3" style="color: #5C8D89;">Seu carrinho está vazio!</h4>
            <p class="mb-4">Que tal escolher um café, doce ou salgado delicioso?</p>
            <a href="menuB.php" class="btn-lima text-decoration-none">Ver Cardápio</a>
        </div>
    <?php else: ?>
        <div class="card-carrinho">
            <div class="table-responsive">
                <table class="table table-borderless align-middle tabela-carrinho">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Preço Unit.</th>
                            <th class="text-center">Qtd.</th>
                            <th>Subtotal</th>
                            <th class="text-end">Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($itens as $item): ?>
                            <tr>
                                <td class="fw-bold"><?= htmlspecialchars($item['nome']) ?></td>
                                <td>R$ <?= number_format($item['preco'], 2, ',', '.') ?></td>
                                <td class="text-center">
                                    <span class="badge-qtd"><?= $item['quantidade'] ?></span>
                                </td>
                                <td class="fw-bold" style="color: var(--rosa-vibrante);">
                                    R$ <?= number_format($item['preco'] * $item['quantidade'], 2, ',', '.') ?>
                                </td>
                                <td class="text-end">
                                    <a href="carrinho.php?acao=remover&id=<?= $item['id'] ?>" class="btn-remover">Remover</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="resumo-carrinho">
                <span class="texto-total">Total do Pedido:</span>
                <span class="valor-total">R$ <?= number_format($total, 2, ',', '.') ?></span>
            </div>

            <div class="acoes-carrinho">
                <div>
                    <a href="carrinho.php?acao=limpar" class="btn-esvaziar">Esvaziar Carrinho</a>
                    <a href="menuB.php" class="btn-continuar">Continuar Comprando</a>
                </div>
                <a href="endereco.php" class="btn-lima text-decoration-none">Prosseguir para Entrega →</a>
            </div>
        </div>
    <?php endif; ?>

</main>

<footer class="rodape-cafeteria">
    <p class="mb-0">Dingga Coffee - Todos os direitos reservados</p>
</footer>

</body>
</html>
