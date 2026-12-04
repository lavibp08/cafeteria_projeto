<?php
    namespace CafeteriaK\Projeto\Telas;
 
    require_once('../DAO/conexao.php');
    require_once('../DAO/salgados.php');//Adicionar na DAO
 
    use Cafeteria\Projeto\DAO\Conexao;
    use Cafeteria\Projeto\DAO\salgados;//Adicionar na DAO
 
    $conexao = new Conexao();
    $atualizar = new salgados();//Adicionar na DAO
    $mensagem = "";
?>
<a href="carrinho.php?acao=add&id=<?php echo $produto['id']; ?>">
    Adicionar ao Carrinho
</a>
<?php
// No DAO/produto.php, crie uma função para buscar por categoria:
function buscarProdutosPorCategoria($pdo, $idCategoria) {
    $sql = "SELECT * FROM produto WHERE id_categoria = :id_categoria";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id_categoria', $idCategoria, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>