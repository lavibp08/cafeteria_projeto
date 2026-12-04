<?php
    namespace CafeteriaK\Projeto\Telas;
 
    require_once('../DAO/conexao.php');
    require_once('../DAO/doces.php');//Adicionar na DAO
 
    use Cafeteria\Projeto\DAO\Conexao;
    use Cafeteria\Projeto\DAO\doces;//Adicionar na DAO
 
    $conexao = new Conexao();
    $atualizar = new doces();//Adicionar na DAO
    $mensagem = "";
?>
<a href="carrinho.php?acao=add&id=<?php echo $produto['id']; ?>">
    Adicionar ao Carrinho
</a>


