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
