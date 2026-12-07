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

<style>
    .card-produto img,
    .card-brinde img,
    .img-produto {
        width: 100% !important;
        max-width: 100% !important;
        height: 150px !important;
        object-fit: cover !important; /* Se cortar muito a bebida, troque 'cover' por 'contain' */
        border-radius: 15px !important;
        margin-bottom: 12px !important;
        display: block !important;
    }
</style>

<!-- Adiciona a classe para deixar o fundo verde-pastel igual ao Figma -->
<script>document.body.classList.add('pagina-menu');</script>

<!-- Faixa Rosa de Título -->
<section class="banner-rosa" style="padding: 45px 20px;">
    <h1>Menu de Salgados</h1>
    <p>Lanches artesanais</p>
</section>

<!-- Grade de Produtos (4 colunas) -->
<main class="container my-5">
    <div class="grade-4-colunas">

        <!-- Salgado 1 -->
        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/pao-de-queijo.jpeg" alt="Pão de queijo" class="img-produto">
            <h5>Pão de queijo</h5>
            <p class="preco">R$ 6,50</p>
            <form action="carrinho.php?acao=adicionar&id=401" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Croissant de Queijo">
                <input type="hidden" name="preco" value="10.50">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <!-- Salgado 2 -->
        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/pao-na-chapa.jpeg" alt="Pão na chapa" class="img-produto">
            <h5>Pão na chapa</h5>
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
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/sanduiche.jpeg" alt="Sanduiche de frios" class="img-produto">
            <h5>Sanduiche de frios</h5>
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
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/baguete.jpeg" alt="Baguete de frios" class="img-produto">
            <h5>Baguete de frios</h5>
            <p class="preco">R$ 13,50</p>
            <form action="carrinho.php?acao=adicionar&id=404" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Sanduíche Natural">
                <input type="hidden" name="preco" value="13.50">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/onigiri.jpeg" alt="Onigiri de salmão" class="img-produto">
            <h5>Onigiri de salmão</h5>
            <p class="preco">R$ 16,00</p>
            <form action="carrinho.php?acao=adicionar&id=404" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Sanduíche Natural">
                <input type="hidden" name="preco" value="13.50">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/mandu.jpeg" alt="Mandu de carne" class="img-produto">
            <h5>Mandu de carne</h5>
            <p class="preco">R$ 18,50</p>
            <form action="carrinho.php?acao=adicionar&id=404" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Sanduíche Natural">
                <input type="hidden" name="preco" value="13.50">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/empadinha.jpeg" alt="Empadinha" class="img-produto">
            <h5>Empadinha</h5>
            <p class="preco">R$ 12,00</p>
            <form action="carrinho.php?acao=adicionar&id=404" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Sanduíche Natural">
                <input type="hidden" name="preco" value="13.50">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/tortar-de-queijo.jpeg" alt="Torta de queijo" class="img-produto">
            <h5>Torta de queijo</h5>
            <p class="preco">R$ 13,90</p>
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
 