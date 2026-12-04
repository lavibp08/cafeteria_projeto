<?php
    namespace CafeteriaK\Projeto\Telas;
 
    require_once('../conexao.php');

    require_once('../DAO/menuB.php');//Adicionar na DAO
 
    use Cafeteria\Projeto\DAO\Conexao;
    use Cafeteria\Projeto\DAO\menuB;//Adicionar na DAO
 
    $conexao = new Conexao();
    $atualizar = new menuB();//Adicionar na DAO
    $mensagem = "";
?>
<a href="carrinho.php?acao=add&id=<?php echo $produto['id']; ?>">
    Adicionar ao Carrinho
</a>

<?php
session_start();
require_once '../DAO/produto.php';
// require_once '../DAO/conexao.php'; // Sua conexão $pdo

// Exemplo: Categoria 1 = Bebidas (mude esse número nos outros arquivos de menu)
$produtos = listarProdutosPorCategoria($pdo, 1);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cardápio de Bebidas</title>
    <link rel="stylesheet" href="../Css/estilo.css">
</head>
<body>
    <?php include '../Componentes/cabecalho.php'; ?>
    <main class="container-menu">
        <h2>Bebidas</h2>
        <div class="lista-produtos">
            <?php if (empty($produtos)): ?>
                <p>Nenhum produto disponível nesta categoria no momento.</p>
            <?php else: ?>
                <?php foreach ($produtos as $prod): ?>
                    <div class="card-produto">
                        <h3><?php echo htmlspecialchars($prod['nome']); ?></h3>
                        
                        <?php if (!empty($prod['descricao'])): ?>
                            <p class="descricao"><?php echo htmlspecialchars($prod['descricao']); ?></p>
                        <?php endif; ?>

                        <p class="preco">R$ <?php echo number_format($prod['preco'], 2, ',', '.'); ?></p>

                        <!-- Envia o 'codigo' do produto para o carrinho -->
                        <a href="carrinho.php?acao=add&id=<?php echo $prod['codigo']; ?>" class="btn-adicionar">
                            Adicionar ao Carrinho
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

</body>
</html>