<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dingga Coffee</title>
    <link rel="stylesheet" href="/cafeteria_projeto/Cafeteria_Projeto/Css/estilo.css">
    <style>
        /* Garante a barra horizontal sem depender de link externo */
        .navbar-dingga {
            background-color: #F765A3;
            padding: 12px 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }
        .lista-nav-dingga {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 18px;
            width: 100%;
        }
        .lista-nav-dingga a {
            color: #FFFFFF;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.98rem;
        }
        .lista-nav-dingga a:hover {
            opacity: 0.85;
        }
        .item-direita {
            margin-left: auto;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .texto-cliente-nav {
            color: #D6F8A8;
            font-weight: 700;
        }
        .btn-sair-nav {
            background-color: #B5E86C;
            color: #2E4A16 !important;
            border-radius: 20px;
            padding: 6px 18px;
            font-weight: 700;
        }
        .btn-sair-nav:hover {
            background-color: #a3dc53;
        }

         /* ... mantenha o código que já estava no seu <style> ... */

    /* Ajusta todas as imagens dos produtos sem fundo preto e sem cortar */
    .card-produto img,
    .card-brinde img,
    .img-produto {
        width: 100% !important;
        max-width: 100% !important;
        height: 150px !important;
        object-fit: contain !important;
        background-color: transparent !important;
        border-radius: 15px !important;
        margin-bottom: 12px !important;
        display: block !important;
    }

    /* Estiliza o campo de quantidade e o botão rosa + Adicionar */
    .form-compra {
        display: flex !important;
        justify-content: center !important;
        align-items: center !important;
        gap: 8px !important;
    }
    .input-qtd {
        width: 55px !important;
        text-align: center !important;
        border: 2px solid #B5E86C !important;
        border-radius: 15px !important;
        padding: 4px !important;
        background-color: #FFFFFF !important;
        color: #3A3A3A !important;
        font-weight: 700 !important;
    }
    .btn-comprar {
        background-color: #F765A3 !important;
        color: #FFFFFF !important;
        border: none !important;
        border-radius: 20px !important;
        padding: 6px 16px !important;
        font-weight: 700 !important;
        cursor: pointer !important;
    }
    .btn-comprar:hover {
        background-color: #e0488a !important;
    }

     .card-produto img,
    .card-brinde img,
    .img-produto {
        width: 100% !important;
        height: 140px !important; /* Mesma altura exata dos retângulos cinzas */
        object-fit: cover !important; /* Preenche o retângulo arredondado sem sobras */
        border-radius: 15px !important;
        margin: 0 auto 12px auto !important;
        display: block !important;
    }

    /* Garante que todos os cards da linha tenham exatamente o mesmo alinhamento interno */
    .card-produto,
    .card-brinde {
        display: flex !important;
        flex-direction: column !important;
        justify-content: space-between !important;
        align-items: center !important;
    }

</style>
</head>
<body>
<nav class="navbar-dingga">
  <ul class="lista-nav-dingga">
    <li><a href="/cafeteria_projeto/Cafeteria_Projeto/index.php">Home</a></li>
    <li><a href="/cafeteria_projeto/Cafeteria_Projeto/Telas/menuB.php">Bebidas</a></li>
    <li><a href="/cafeteria_projeto/Cafeteria_Projeto/Telas/menuDoces.php">Doces</a></li>
    <li><a href="/cafeteria_projeto/Cafeteria_Projeto/Telas/menuSalgados.php">Salgados</a></li>
    <li><a href="/cafeteria_projeto/Cafeteria_Projeto/Telas/brindes.php">Brindes</a></li>
    <li><a href="/cafeteria_projeto/Cafeteria_Projeto/Telas/contato.php">Contato</a></li>
    <li><a href="/cafeteria_projeto/Cafeteria_Projeto/Telas/carrinho.php">Carrinho</a></li>

    <?php if (!empty($_SESSION['cliente_id'])): ?>
        <li class="item-direita">
            <span class="texto-cliente-nav">
                Olá, <?= htmlspecialchars($_SESSION['cliente_nome']) ?> (<?= $_SESSION['cliente_pontos'] ?? 0 ?> pts)
            </span>
            <a href="/cafeteria_projeto/Cafeteria_Projeto/Telas/logout.php" class="btn-sair-nav">Sair</a>
        </li>
    <?php else: ?>
        <li class="item-direita">
            <a href="/cafeteria_projeto/Cafeteria_Projeto/Telas/login.php">Login</a>
        </li>
    <?php endif; ?>
  </ul>
</nav>
</body>
</html>