<?php
session_start();
require_once '../DAO/carrinho.php';
require_once '../DAO/produto.php'; // Onde você busca os dados do produto no BD
// Verifica se o usuário clicou em adicionar ou remover
if (isset($_GET['acao']) && isset($_GET['id'])) {
    if ($_GET['acao'] === 'add') {
        adicionarAoCarrinho($_GET['id']);
    } elseif ($_GET['acao'] === 'del') {
        removerDoCarrinho($_GET['id']);
    }
    // Redireciona para limpar a URL e evitar duplicar ao atualizar (F5)
    header('Location: carrinho.php');
    exit;
}
?>
<!-- HTML da tela do carrinho -->
<h2>Seu Carrinho</h2>

<?php if (empty($_SESSION['carrinho'])): ?>
    <p>Seu carrinho está vazio.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Produto</th>
            <th>Qtd</th>
            <th>Preço Unit.</th>
            <th>Subtotal</th>
            <th>Ação</th>
        </tr>
        <?php 
        $totalGeral = 0;
        foreach ($_SESSION['carrinho'] as $idProduto => $quantidade): 
            // Aqui você usa uma função do seu DAO/produto.php para buscar nome e valor
            $produto = buscarProdutoPorId($idProduto); 
            $subtotal = $produto['preco'] * $quantidade;
            $totalGeral += $subtotal;
        ?>
         <tr>
            <td><?php echo $produto['nome']; ?></td>
            <td><?php echo $quantidade; ?></td>
            <td>R$ <?php echo number_format($produto['preco'], 2, ',', '.'); ?></td>
            <td>R$ <?php echo number_format($subtotal, 2, ',', '.'); ?></td>
            <td><a href="carrinho.php?acao=del&id=<?php echo $idProduto; ?>">Remover</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
     h3>Total: R$ <?php echo number_format($totalGeral, 2, ',', '.'); ?></h3>
    
    <!-- Botão que vai enviar os dados para o DAO/pedido.php salvar no banco -->
    <form action="../DAO/pedido.php" method="POST">
        <button type="submit" name="finalizar">Finalizar Pedido</button>
    </form>
<?php endif; ?>