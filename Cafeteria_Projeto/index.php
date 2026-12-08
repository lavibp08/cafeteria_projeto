<?php include 'Componentes/cabecalho.php'; ?>

<style>
    /* Estilo do Banner Rotativo (sem setas) */
    #bannerPrincipal {
        position: relative;
        overflow: hidden;
        width: 100%;
    }
    #bannerPrincipal .carousel-item {
        display: none;
        width: 100%;
    }
    #bannerPrincipal .carousel-item.active {
        display: block;
    }
    .slide-banner {
        height: 280px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #FFFFFF;
        text-align: center;
        padding: 20px;
    }
    .slide-banner h1 {
        color: #FFFFFF;
        font-weight: 700;
        margin-bottom: 10px;
    }
    .slide-banner p {
        color: #FFFFFF;
        font-size: 1.1rem;
        margin: 0;
    }
    /* Tracinhos centralizados */
    #bannerPrincipal .carousel-indicators {
        position: absolute;
        bottom: 15px;
        left: 0;
        right: 0;
        margin: 0 auto;
        display: flex;
        justify-content: center;
        gap: 8px;
        width: fit-content;
    }
    #bannerPrincipal .carousel-indicators button {
        width: 30px;
        height: 5px;
        background-color: #FFFFFF;
        border: none;
        border-radius: 3px;
        opacity: 0.5;
        cursor: pointer;
    }
    #bannerPrincipal .carousel-indicators button.active {
        opacity: 1;
    }

    /* Seções Mais Pedidos e Brindes centralizadas com margem */
    .bloco-conteudo-home {
        width: 88%;
        max-width: 1120px;
        margin: 50px auto;
    }
    .bloco-conteudo-home .card-produto {
        padding: 20px;
    }
    .bloco-conteudo-home .btn-lima {
        padding: 8px 24px;
        margin-top: 10px;
        display: inline-block;
    }

        .img-banner {
        width: 100%;
        height: 280px; /* Mesma altura dos slides anteriores */
        object-fit: cover; /* Ajusta a foto sem distorcer */
        display: block;
    }

     .img-banner {
        width: 100%;
        height: auto;
        display: block;
    }

       .img-banner {
        width: 100%;
        height: 360px; /* Ajuste este valor (ex: 320px, 350px, 380px) até ficar no tamanho ideal */
        object-fit: contain;
        background-color: #F765A3; /* Mesmo rosa do fundo do banner para preencher as laterais */
        display: block;
    }

    #bannerPrincipal {
        width: 88%;
        max-width: 1120px; /* Mesma largura exata dos cards de Mais Pedidos */
        margin: 25px auto 0 auto;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 8px 20px rgba(247, 101, 163, 0.25);
    }

    .img-banner {
        width: 100%;
        height: auto; /* Mostra 100% da arte sem cortar e sem sobras */
        display: block;
    }

</style>

<!-- Banner Rotativo -->
<div id="bannerPrincipal">
    <div class="carousel-indicators">
        <button type="button" class="active"></button>
        <button type="button"></button>
        <button type="button"></button>
    </div>

    <div class="carousel-inner">
        <!-- Slide 1 -->
        <div class="carousel-item active">
            <img src="imagens/banner1.jpeg" alt="Banner 1" class="img-banner">
        </div>

        <!-- Slide 2 -->
        <div class="carousel-item">
            <img src="Imagens/banner3.jpeg" alt="Banner 2" class="img-banner">
        </div>

        <!-- Slide 3 -->
        <div class="carousel-item">
            <img src="Imagens/banner2.jpeg" alt="Banner 3" class="img-banner">
        </div>
    </div>
</div>

<!-- Seção Mais Pedidos -->
<main class="bloco-conteudo-home">
    <h3 class="titulo-secao">Mais Pedidos</h3>
    <div class="grade-4-colunas">
        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/jisso.png" alt="Sorappang" class="img-produto">
            <h5>Sorappang</h5>
            <p class="preco">R$ 25,00</p>
            <a href="Telas/menuDoces.php" class="btn-lima">Ver Menu</a>
        </div>
        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/soda.png" alt="Soda de pink limonade" class="img-produto">
            <h5>Soda de pink limonade</h5>
            <p class="preco">R$ 8,50</p>
            <a href="Telas/menuB.php" class="btn-lima">Ver Menu</a>
        </div>
        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/kebab.jpeg" alt="Kebab" class="img-produto">
            <h5>Kebab</h5>
            <p class="preco">R$ 9,00</p>
            <a href="Telas/menuSalgados.php" class="btn-lima">Ver Menu</a>
        </div>
        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/biscoito.png" alt="Biscoitos do Enhypen" class="img-produto">
            <h5>Biscoitos do Enhypen</h5>
            <p class="preco">R$ 28,00</p>
            <a href="Telas/menuDoces.php" class="btn-lima">Ver Menu</a>
        </div>
    </div>
</main>

<!-- Faixa Rosa Intermediária -->
<section class="banner-rosa">
    <h2>Conheça nossos Brindes Exclusivos!</h2>
</section>

<!-- Seção Brindes -->
<section class="bloco-conteudo-home">
    <h3 class="titulo-secao">Brindes</h3>
    <div class="grade-4-colunas">
        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/chaveiro-foto.jpeg" alt="Chaveiro com foto" class="img-produto">
            <h5>Chaveiro</h5>
            <a href="Telas/brindes.php" class="btn-lima">Conferir</a>
        </div>
        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/id-perso.jpeg" alt="ID personalizado" class="img-produto">
            <h5>ID de Kpop</h5>
            <a href="Telas/brindes.php" class="btn-lima">Conferir</a>
        </div>
        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/cortis.jpeg" alt="Cortis poyoyoi" class="img-produto">
            <h5>Cortis poyoyoi</h5>
            <a href="Telas/brindes.php" class="btn-lima">Conferir</a>
        </div>
        <div class="card-produto">
            <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/miniEsp.jpeg" alt="Mini de espelho" class="img-produto">
            <h5>Espelho de bolsa</h5>
            <a href="Telas/brindes.php" class="btn-lima">Conferir</a>
        </div>
    </div>
</section>

<footer class="rodape-cafeteria">
    <p class="mb-0">Dingga Coffee - Todos os direitos reservados</p>
</footer>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const slides = document.querySelectorAll("#bannerPrincipal .carousel-item");
    const indicadores = document.querySelectorAll("#bannerPrincipal .carousel-indicators button");
    let atual = 0;

    function mostrarSlide(indice) {
        slides.forEach((s, i) => {
            s.classList.toggle("active", i === indice);
            if (indicadores[i]) indicadores[i].classList.toggle("active", i === indice);
        });
        atual = indice;
    }

    indicadores.forEach((ind, i) => {
        ind.addEventListener("click", () => mostrarSlide(i));
    });

    setInterval(() => {
        mostrarSlide((atual + 1) % slides.length);
    }, 4000);
});
</script>

</body>
</html>