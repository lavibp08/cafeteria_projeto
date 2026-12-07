<?php
    namespace CafeteriaK\Projeto\Telas;
 
   // require_once('../conexao.php');

   // require_once('../DAO/menuB.php');//Adicionar na DAO
 
   // use Cafeteria\Projeto\DAO\Conexao;
   // use Cafeteria\Projeto\DAO\menuB;//Adicionar na DAO
 
   // $conexao = new Conexao();
   // $atualizar = new menuB();//Adicionar na DAO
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
    <h1>Menu de Bebidas</h1>
    <p>Bebidas especiais Dingga Coffee</p>
</section>

<!-- Grade de Produtos (4 colunas) -->
<main class="container my-5">
    <div class="grade-4-colunas">

        <!-- Produto 1 -->
        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/morango-latte.jpeg" alt="Frappe de Morango" class="img-produto">
            <h5>Frappe de Morango</h5>
            <p class="preco">R$ 18,00</p>
            <form action="carrinho.php?acao=adicionar&id=101" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Soda Italiana">
                <input type="hidden" name="preco" value="11.00">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <!-- Produto 2 -->
        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/azulEamarelo.png" alt="Chá gelado de mirtilo" class="img-produto">
            <h5>Chá gelado de mirtilo</h5>
            <p class="preco">R$ 19,50</p>
            <form action="carrinho.php?acao=adicionar&id=102" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Chá Gelado Pêssego">
                <input type="hidden" name="preco" value="9.50">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <!-- Produto 3 -->
        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/cha-framboesa.png.jpeg" alt="Chá gelado de framboesa" class="img-produto">
            <h5>Latte gelado de morango</h5>
            <p class="preco">R$ 15,00</p>
            <form action="carrinho.php?acao=adicionar&id=103" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Milkshake Morango">
                <input type="hidden" name="preco" value="15.00">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <!-- Produto 4 -->
        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/latte-matcha.png.jpeg" alt="Latte gelado de matcha" class="img-produto">
            <h5>Smoothie Frutas Vermelhas</h5>
            <p class="preco">R$ 14,00</p>
            <form action="carrinho.php?acao=adicionar&id=104" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Smoothie Frutas Vermelhas">
                <input type="hidden" name="preco" value="14.00">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/cappuccino.jpeg" alt="Cappuccino" class="img-produto">
            <h5>Cappuccino</h5>
            <p class="preco">R$ 10,00</p>
            <form action="carrinho.php?acao=adicionar&id=104" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Smoothie Frutas Vermelhas">
                <input type="hidden" name="preco" value="14.00">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/chocolate-quente.jpeg" alt="Chocolate quente" class="img-produto">
            <h5>Chocolate quente</h5>
            <p class="preco">R$ 8,00</p>
            <form action="carrinho.php?acao=adicionar&id=104" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Smoothie Frutas Vermelhas">
                <input type="hidden" name="preco" value="14.00">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/expresso.jpeg" alt="Expresso" class="img-produto">
            <h5>Expresso</h5>
            <p class="preco">R$ 5,50</p>
            <form action="carrinho.php?acao=adicionar&id=104" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Smoothie Frutas Vermelhas">
                <input type="hidden" name="preco" value="14.00">
                <input type="number" name="quantidade" value="1" min="1" class="input-qtd">
                <button type="submit" class="btn-comprar">+ Adicionar</button>
            </form>
        </div>

        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/macchiato.jpeg" alt="Macchiato" class="img-produto">
            <h5>Macchiato de caramelo</h5>
            <p class="preco">R$ 14,50</p>
            <form action="carrinho.php?acao=adicionar&id=104" method="POST" class="form-compra">
                <input type="hidden" name="nome" value="Smoothie Frutas Vermelhas">
                <input type="hidden" name="preco" value="14.00">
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