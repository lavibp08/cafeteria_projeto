<?php
namespace Cafeteria\Projeto\Telas;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$avisoResgate = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resgatar_brinde'])) {
    if (!isset($_SESSION['cliente_id'])) {
        $avisoResgate = "erro:Você precisa estar logado para trocar pontos por brindes!";
    } else {
        $custoPontos = (int) $_POST['custo_pontos'];
        $nomeBrinde = $_POST['nome_brinde'];
        $saldoAtual = $_SESSION['cliente_pontos'] ?? 0;

        if ($saldoAtual >= $custoPontos) {
            $_SESSION['cliente_pontos'] -= $custoPontos;
            // FUTURAMENTE AQUI: UPDATE cliente SET pontos = pontos - $custoPontos WHERE id = ...
            $avisoResgate = "sucesso:Brinde '{$nomeBrinde}' resgatado com sucesso! Retire no balcão ou peça junto com sua entrega.";
        } else {
            $faltam = $custoPontos - $saldoAtual;
            $avisoResgate = "erro:Pontos insuficientes! Faltam {$faltam} pontos para este brinde.";
        }
    }
}
?>

<?php include '../Componentes/cabecalho.php'; ?>
<link rel="stylesheet" href="../Css/brindes.css">

<style>
    .box-aviso-brinde {
        max-width: 650px !important;
        margin: 25px auto 0 auto !important;
        padding: 0 15px !important;
    }
    .alerta-brinde {
        padding: 15px 25px !important;
        border-radius: 30px !important;
        text-align: center !important;
        font-weight: 700 !important;
        font-size: 1rem !important;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08) !important;
        display: block !important;
    }
    .alerta-brinde.sucesso {
        background-color: #D6F8A8 !important;
        color: #2E4A16 !important;
        border: 2px solid #B5E86C !important;
    }
    .alerta-brinde.erro {
        background-color: #FFFFFF !important;
        color: #D90429 !important;
        border: 2px solid #F765A3 !important;
    }
</style>

<section class="banner-brindes">
    <h1>Brindes Exclusivos</h1>
    <?php if (isset($_SESSION['cliente_id'])): ?>
        <p class="mb-0">Seu saldo atual: <strong><?= $_SESSION['cliente_pontos'] ?? 0 ?> pontos</strong></p>
    <?php else: ?>
        <p class="mb-0"><a href="login.php" style="color: #D6F8A8; font-weight: 700;">Faça login</a> para ver seus pontos e resgatar brindes!</p>
    <?php endif; ?>
</section>

<?php if (!empty($avisoResgate)): ?>
    <?php list($tipo, $texto) = explode(':', $avisoResgate, 2); ?>
    <div class="box-aviso-brinde">
        <div class="alerta-brinde <?= $tipo === 'sucesso' ? 'sucesso' : 'erro' ?>">
            <?= htmlspecialchars($texto) ?>
        </div>
    </div>
<?php endif; ?>

<main class="grade-brindes">
    <!-- Brinde 1 -->
    <div class="card-brinde">
        <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/miniMKUP.jpeg" alt="Mini maquiagem" class="img-produto">
        <h5>Mini maquiagem de bolsa</h5>
        <p class="preco-brinde">15 pontos</p>
        <form method="POST" action="brindes.php" class="form-brinde">
            <input type="hidden" name="nome_brinde" value="Chaveiro Mascote">
            <input type="hidden" name="custo_pontos" value="50">
            <button type="submit" name="resgatar_brinde" class="btn-resgatar-brinde">Trocar Pontos</button>
        </form>
    </div>

    <!-- Brinde 2 -->
    <div class="card-brinde">
        <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/holder.jpeg" alt="Holder simples" class="img-produto">
        <h5>Holder simples</h5>
        <p class="preco-brinde">10 pontos</p>
        <form method="POST" action="brindes.php" class="form-brinde">
            <input type="hidden" name="nome_brinde" value="Cartela de Adesivos">
            <input type="hidden" name="custo_pontos" value="30">
            <button type="submit" name="resgatar_brinde" class="btn-resgatar-brinde">Trocar Pontos</button>
        </form>
    </div>

    <!-- Brinde 3 -->
    <div class="card-brinde">
        <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/bernice.jpeg" alt="Chaveiro NewJeans" class="img-produto">
        <h5>Chaveiro NewJeans</h5>
        <p class="preco-brinde">70 pontos</p>
        <form method="POST" action="brindes.php" class="form-brinde">
            <input type="hidden" name="nome_brinde" value="Kit Bottons Dingga">
            <input type="hidden" name="custo_pontos" value="40">
            <button type="submit" name="resgatar_brinde" class="btn-resgatar-brinde">Trocar Pontos</button>
        </form>
    </div>

    <!-- Brinde 4 -->
    <div class="card-brinde">
        <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/apito.jpeg" alt="Apito Illit" class="img-produto">
        <h5>Apito do Illit</h5>
        <p class="preco-brinde">120 pontos</p>
        <form method="POST" action="brindes.php" class="form-brinde">
            <input type="hidden" name="nome_brinde" value="Copo Térmico Rosa">
            <input type="hidden" name="custo_pontos" value="120">
            <button type="submit" name="resgatar_brinde" class="btn-resgatar-brinde">Trocar Pontos</button>
        </form>
    </div>
    <div class="card-brinde">
        <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/bottons.jpeg" alt="Bottons Personalizados" class="img-produto">
        <h5>Bottons Personalizados</h5>
        <p class="preco-brinde">5 pontos</p>
        <form method="POST" action="brindes.php" class="form-brinde">
            <input type="hidden" name="nome_brinde" value="Copo Térmico Rosa">
            <input type="hidden" name="custo_pontos" value="120">
            <button type="submit" name="resgatar_brinde" class="btn-resgatar-brinde">Trocar Pontos</button>
        </form>
    </div>
    <div class="card-brinde">
        <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/caixa-de-foneFio.jpeg" alt="Caixa de fone com fio" class="img-produto">
        <h5>Caixinha para fone com fio</h5>
        <p class="preco-brinde">50 pontos</p>
        <form method="POST" action="brindes.php" class="form-brinde">
            <input type="hidden" name="nome_brinde" value="Copo Térmico Rosa">
            <input type="hidden" name="custo_pontos" value="120">
            <button type="submit" name="resgatar_brinde" class="btn-resgatar-brinde">Trocar Pontos</button>
        </form>
    </div>
    <div class="card-brinde">
        <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/tamagochi.jpeg" alt="Tamagochi" class="img-produto">
        <h5>Tamagochi</h5>
        <p class="preco-brinde">150 pontos</p>
        <form method="POST" action="brindes.php" class="form-brinde">
            <input type="hidden" name="nome_brinde" value="Copo Térmico Rosa">
            <input type="hidden" name="custo_pontos" value="120">
            <button type="submit" name="resgatar_brinde" class="btn-resgatar-brinde">Trocar Pontos</button>
        </form>
    </div>
    <div class="card-brinde">
        <img src="/cafeteria_projeto/Cafeteria_Projeto/Imagens/tincase.jpeg" alt="Tincase" class="img-produto">
        <h5>Tincase</h5>
        <p class="preco-brinde">130 pontos</p>
        <form method="POST" action="brindes.php" class="form-brinde">
            <input type="hidden" name="nome_brinde" value="Copo Térmico Rosa">
            <input type="hidden" name="custo_pontos" value="120">
            <button type="submit" name="resgatar_brinde" class="btn-resgatar-brinde">Trocar Pontos</button>
        </form>
    </div>
</main>

<footer class="rodape-cafeteria">
    <p class="mb-0">Dingga Coffee - Todos os direitos reservados</p>
</footer>

</body>
</html>
