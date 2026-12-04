<?php
    namespace CafeteriaK\Projeto\Telas;
 
    require_once('../DAO/conexao.php');
    require_once('../DAO/menuC.php');//Adicionar na DAO
 
    use Cafeteria\Projeto\DAO\Conexao;
    use Cafeteria\Projeto\DAO\menuC;//Adicionar na DAO
 
    $conexao = new Conexao();
    $atualizar = new menuC();//Adicionar na DAO
    $mensagem = "";
?>
<a href="carrinho.php?acao=add&id=<?php echo $produto['id']; ?>">
    Adicionar ao Carrinho
</a>
