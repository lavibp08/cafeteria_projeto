<?php
    namespace CafeteriaK\Projeto\Telas;
 
   // require_once('../DAO/conexao.php');
   // require_once('../DAO/salgados.php');//Adicionar na DAO
 
   // use Cafeteria\Projeto\DAO\Conexao;
   // use Cafeteria\Projeto\DAO\salgados;//Adicionar na DAO
 
    // $conexao = new Conexao();
   // $atualizar = new salgados();//Adicionar na DAO
    $mensagem = "";
?>
<?php
namespace Cafeteria\Projeto\Telas;
?>

<?php include '../Componentes/cabecalho.php'; ?>

<!-- Adiciona a classe para deixar o fundo verde-pastel igual ao Figma -->
<script>document.body.classList.add('pagina-menu');</script>

<!-- Faixa Rosa de Título -->
<section class="banner-rosa" style="padding: 45px 20px;">
    <h1>Menu de Salgados</h1>
    <p>Croissants, pães de queijo e lanches artesanais Dingga Coffee</p>
</section>

<!-- Grade de Produtos (4 colunas) -->
<main class="container my-5">
    <div class="grade-4-colunas">

        <!-- Salgado 1 -->
        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Croissant de Queijo</h5>
            <p class="preco">R$ 10,50</p>
            <form action="carrinho.php?acao=adicionar&id=401" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Croissant de Queijo">
                <input type="hidden" name="preco" value="10.50">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <!-- Salgado 2 -->
        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Pão de Queijo Recheado</h5>
            <p class="preco">R$ 7,00</p>
            <form action="carrinho.php?acao=adicionar&id=402" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Pão de Queijo Recheado">
                <input type="hidden" name="preco" value="7.00">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <!-- Salgado 3 -->
        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Empada de Frango</h5>
            <p class="preco">R$ 8,50</p>
            <form action="carrinho.php?acao=adicionar&id=403" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Empada de Frango">
                <input type="hidden" name="preco" value="8.50">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <!-- Salgado 4 -->
        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Sanduíche Natural</h5>
            <p class="preco">R$ 13,50</p>
            <form action="carrinho.php?acao=adicionar&id=404" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Sanduíche Natural">
                <input type="hidden" name="preco" value="13.50">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Sanduíche Natural</h5>
            <p class="preco">R$ 13,50</p>
            <form action="carrinho.php?acao=adicionar&id=404" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Sanduíche Natural">
                <input type="hidden" name="preco" value="13.50">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Sanduíche Natural</h5>
            <p class="preco">R$ 13,50</p>
            <form action="carrinho.php?acao=adicionar&id=404" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Sanduíche Natural">
                <input type="hidden" name="preco" value="13.50">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Sanduíche Natural</h5>
            <p class="preco">R$ 13,50</p>
            <form action="carrinho.php?acao=adicionar&id=404" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Sanduíche Natural">
                <input type="hidden" name="preco" value="13.50">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Sanduíche Natural</h5>
            <p class="preco">R$ 13,50</p>
            <form action="carrinho.php?acao=adicionar&id=404" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Sanduíche Natural">
                <input type="hidden" name="preco" value="13.50">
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
 