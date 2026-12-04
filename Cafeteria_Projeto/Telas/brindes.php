<?php
    namespace CafeteriaK\Projeto\Telas;
 
    require_once('../DAO/conexao.php');
    require_once('../DAO/brindes.php');//Adicionar na DAO
 
    use Cafeteria\Projeto\DAO\Conexao;
    use Cafeteria\Projeto\DAO\brindes;//Adicionar na DAO
 
    $conexao = new Conexao();
    $atualizar = new brindes();//Adicionar na DAO
    $mensagem = "";
?>
