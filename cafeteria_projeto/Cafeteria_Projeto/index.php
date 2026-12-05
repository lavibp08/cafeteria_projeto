<?php
    namespace Cafeteria\Projeto;
?>
    <?php include 'Componentes/cabecalho.php'; ?>

<div id="bannerPrincipal" class="carousel slide" data-bs-ride="carousel">
    
    <!-- Indicadores (bolinhas/tracinhos na parte de baixo) -->
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#bannerPrincipal" data-bs-slide-to="0" class="active"></button>
        <button type="button" data-bs-target="#bannerPrincipal" data-bs-slide-to="1"></button>
        <button type="button" data-bs-target="#bannerPrincipal" data-bs-slide-to="2"></button>
    </div>

    <!-- Slides do Banner -->
    <div class="carousel-inner">
        
        <!-- Slide 1 (Ativo inicialmente) -->
        <div class="carousel-item active">
            <div class="slide-banner" style="background-color: #F765A3;">
                <!-- Se quiser usar imagem, descomente a linha abaixo e apague o h1/p -->
                <!-- <img src="Imagens/banner1.png" class="d-block w-100" alt="Banner 1"> -->
                <h1>Bem-vindo à Dingga Coffee!</h1>
                <p>Os melhores cafés, doces e salgados feitos na hora.</p>
            </div>
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
            <div class="slide-banner" style="background-color: #5C8D89;">
                <h1>Combo Café + Donut</h1>
                <p>Peça agora pelo nosso cardápio digital e ganhe pontos!</p>
            </div>
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item">
            <div class="slide-banner" style="background-color: #F765A3;">
                <h1>Brindes Exclusivos Dingga</h1>
                <p>Confira nossos copos térmicos, chaveiros e bottons.</p>
            </div>
        </div>

    </div>

    <!-- Setas de Anterior e Próximo -->
    <button class="carousel-control-prev" type="button" data-bs-target="#bannerPrincipal" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#bannerPrincipal" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>

<!-- Seção de Destaques -->
<main class="container my-5">
    <h3 class="titulo-secao">Mais Pedidos</h3>
    <div class="grade-4-colunas">
        <!-- Card 1 -->
        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Café Gelado</h5>
            <p class="preco">R$ 12,00</p>
            <a href="Telas/menuB.php" class="btn-lima btn-sm">Ver Menu</a>
        </div>
        <!-- Card 2 -->
        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Donut Chocolate</h5>
            <p class="preco">R$ 8,50</p>
            <a href="Telas/menuDoces.php" class="btn-lima btn-sm">Ver Menu</a>
        </div>
        <!-- Card 3 -->
        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Bolo de Laranja</h5>
            <p class="preco">R$ 9,00</p>
            <a href="Telas/menuDoces.php" class="btn-lima btn-sm">Ver Menu</a>
        </div>
        <!-- Card 4 -->
        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Capuccino</h5>
            <p class="preco">R$ 10,00</p>
            <a href="Telas/menuB.php" class="btn-lima btn-sm">Ver Menu</a>
        </div>
    </div>
</main>

<!-- Segunda Faixa Rosa (Meio da Home no Figma) -->
<section class="banner-rosa">
    <h2>Conheça nossos Brindes Exclusivos!</h2>
</section>

<!-- Seção de Brindes em Destaque -->
<section class="container my-5">
    <h3 class="titulo-secao">Brindes</h3>
    <div class="grade-4-colunas">
        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Chaveiro</h5>
            <a href="Telas/brindes.php" class="btn-lima btn-sm">Conferir</a>
        </div>
        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Adesivos</h5>
            <a href="Telas/brindes.php" class="btn-lima btn-sm">Conferir</a>
        </div>
        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Bottons</h5>
            <a href="Telas/brindes.php" class="btn-lima btn-sm">Conferir</a>
        </div>
        <div class="card-produto">
            <div class="img-placeholder">PNG</div>
            <h5>Copo Térmico</h5>
            <a href="Telas/brindes.php" class="btn-lima btn-sm">Conferir</a>
        </div>
    </div>
</section>

<footer class="rodape-cafeteria">
    <p class="mb-0">Dinada Cafés - Todos os direitos reservados</p>
</footer>


</body>
</html>