<?php
    namespace CafeteriaK\Projeto\Telas;
 
    require_once('../DAO/conexao.php');

    require_once('../DAO/menuB.php');//Adicionar na DAO
 
    use Cafeteria\Projeto\DAO\Conexao;
    use Cafeteria\Projeto\DAO\menuB;//Adicionar na DAO
 
    $conexao = new Conexao();
    $atualizar = new menuB();//Adicionar na DAO
    $mensagem = "";
?>
