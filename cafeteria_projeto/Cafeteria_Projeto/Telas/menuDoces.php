<?php
    namespace CafeteriaK\Projeto\Telas;
 
    // require_once('../DAO/conexao.php');
    // require_once('../DAO/doces.php');//Adicionar na DAO
 
    // use Cafeteria\Projeto\DAO\Conexao;
    // use Cafeteria\Projeto\DAO\doces;//Adicionar na DAO
 
    // $conexao = new Conexao();
    // $atualizar = new doces();//Adicionar na DAO
    $mensagem = "";
?>


<html>
<body>
<?php
namespace Cafeteria\Projeto\Telas;
?>

<?php include '../Componentes/cabecalho.php'; ?>

<!-- Adiciona a classe para deixar o fundo verde-pastel igual ao Figma -->
<script>document.body.classList.add('pagina-menu');</script>

<!-- Faixa Rosa de Título -->
<section class="banner-rosa" style="padding: 45px 20px;">
    <h1>Menu de Doces</h1>
    <p>Bolos, donuts e sobremesas artesanais Dingga Coffee</p>
</section>

<!-- Grade de Produtos (4 colunas) -->
<main class="container my-5">
    <div class="grade-4-colunas">

        <!-- Doce 1 -->
        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Donut de Chocolate</h5>
            <p class="preco">R$ 8,50</p>
            <form action="carrinho.php?acao=adicionar&id=301" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Donut de Chocolate">
                <input type="hidden" name="preco" value="8.50">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <!-- Doce 2 -->
        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Bolo de Laranja</h5>
            <p class="preco">R$ 9,00</p>
            <form action="carrinho.php?acao=adicionar&id=302" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Bolo de Laranja">
                <input type="hidden" name="preco" value="9.00">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <!-- Doce 3 -->
        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Cookie Gotas de Chocolate</h5>
            <p class="preco">R$ 7,50</p>
            <form action="carrinho.php?acao=adicionar&id=303" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Cookie Gotas de Chocolate">
                <input type="hidden" name="preco" value="7.50">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <!-- Doce 4 -->
        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Torta de Morango</h5>
            <p class="preco">R$ 13,00</p>
            <form action="carrinho.php?acao=adicionar&id=304" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Torta de Morango">
                <input type="hidden" name="preco" value="13.00">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Torta de Morango</h5>
            <p class="preco">R$ 13,00</p>
            <form action="carrinho.php?acao=adicionar&id=304" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Torta de Morango">
                <input type="hidden" name="preco" value="13.00">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Torta de Morango</h5>
            <p class="preco">R$ 13,00</p>
            <form action="carrinho.php?acao=adicionar&id=304" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Torta de Morango">
                <input type="hidden" name="preco" value="13.00">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Torta de Morango</h5>
            <p class="preco">R$ 13,00</p>
            <form action="carrinho.php?acao=adicionar&id=304" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Torta de Morango">
                <input type="hidden" name="preco" value="13.00">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Torta de Morango</h5>
            <p class="preco">R$ 13,00</p>
            <form action="carrinho.php?acao=adicionar&id=304" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Torta de Morango">
                <input type="hidden" name="preco" value="13.00">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

    </div>
</main>

<footer class="rodape-cafeteria">
    <p class="mb-0">Dingga Coffee - Todos os direitos reservados</p>
</footer>

</body>
</html>

