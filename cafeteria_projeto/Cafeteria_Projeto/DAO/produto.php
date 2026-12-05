<?php
// Inclua aqui o seu arquivo de conexão com o banco de dados
// require_once 'conexao.php'; 
function buscarProdutoPorId($pdo, $id) {
    $sql = "SELECT id, nome, preco FROM produto WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', (int)$id, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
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