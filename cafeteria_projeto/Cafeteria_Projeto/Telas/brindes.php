<?php
namespace Cafeteria\Projeto\Telas;
?>

<?php include '../Componentes/cabecalho.php'; ?>
<link rel="stylesheet" href="../Css/brindes.css">

<!-- Faixa Rosa de Título -->
<section class="banner-brindes">
    <h1>Brindes Exclusivos</h1>
    <p class="mb-0">Leve a Dingga Coffee com você no dia a dia!</p>
</section>

<!-- Grade de Brindes (4 colunas) -->
<main class="grade-brindes">

    <!-- Brinde 1 -->
    <div class="card-brinde">
        <div class="img-brinde-placeholder">PNG</div>
        <h5>Chaveiro Mascote</h5>
        <p class="preco-brinde">R$ 15,00</p>
        <form action="carrinho.php?acao=adicionar&id=501" method="POST" class="form-brinde">
            <input type="hidden" name="nome" value="Chaveiro Mascote">
            <input type="hidden" name="preco" value="15.00">
            <input type="number" name="quantidade" value="1" min="1" class="qtd-brinde">
            <button type="submit" class="btn-resgatar-brinde">+ Adicionar ao Carrinho</button>
        </form>
    </div>

    <!-- Brinde 2 -->
    <div class="card-brinde">
        <div class="img-brinde-placeholder">PNG</div>
        <h5>Cartela de Adesivos</h5>
        <p class="preco-brinde">R$ 8,00</p>
        <form action="carrinho.php?acao=adicionar&id=502" method="POST" class="form-brinde">
            <input type="hidden" name="nome" value="Cartela de Adesivos">
            <input type="hidden" name="preco" value="8.00">
            <input type="number" name="quantidade" value="1" min="1" class="qtd-brinde">
            <button type="submit" class="btn-resgatar-brinde">+ Adicionar ao Carrinho</button>
        </form>
    </div>

    <!-- Brinde 3 -->
    <div class="card-brinde">
        <div class="img-brinde-placeholder">PNG</div>
        <h5>Kit Bottons Dingga</h5>
        <p class="preco-brinde">R$ 12,00</p>
        <form action="carrinho.php?acao=adicionar&id=503" method="POST" class="form-brinde">
            <input type="hidden" name="nome" value="Kit Bottons Dingga">
            <input type="hidden" name="preco" value="12.00">
            <input type="number" name="quantidade" value="1" min="1" class="qtd-brinde">
            <button type="submit" class="btn-resgatar-brinde">+ Adicionar ao Carrinho</button>
        </form>
    </div>

    <!-- Brinde 4 -->
    <div class="card-brinde">
        <div class="img-brinde-placeholder">PNG</div>
        <h5>Copo Térmico Rosa</h5>
        <p class="preco-brinde">R$ 35,00</p>
        <form action="carrinho.php?acao=adicionar&id=504" method="POST" class="form-brinde">
            <input type="hidden" name="nome" value="Copo Térmico Rosa">
            <input type="hidden" name="preco" value="35.00">
            <input type="number" name="quantidade" value="1" min="1" class="qtd-brinde">
            <button type="submit" class="btn-resgatar-brinde">+ Adicionar ao Carrinho</button>
        </form>
    </div>

</main>

<footer class="rodape-cafeteria">
    <p class="mb-0">Dingga Coffee - Todos os direitos reservados</p>
</footer>

</body>
</html>
