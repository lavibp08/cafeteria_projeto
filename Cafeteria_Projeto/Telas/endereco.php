<?php
namespace Cafeteria\Projeto\Telas;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Se o carrinho estiver vazio, volta para o menu
if (empty($_SESSION['carrinho'])) {
    header("Location: menuB.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['entrega'] = [
        'cep'         => trim($_POST['cep'] ?? ''),
        'rua'         => trim($_POST['rua'] ?? ''),
        'numero'      => trim($_POST['numero'] ?? ''),
        'complemento' => trim($_POST['complemento'] ?? ''),
        'bairro'      => trim($_POST['bairro'] ?? ''),
        'cidade'      => trim($_POST['cidade'] ?? ''),
        'pagamento'   => trim($_POST['pagamento'] ?? 'Pix')
    ];

    header("Location: finalizarPedido.php");
    exit;
}
?>

<?php include '../Componentes/cabecalho.php'; ?>

<style>
    html, body {
        background-color: #E3F9F1 !important;
    }
    .entrega-wrapper {
        max-width: 550px;
        margin: 40px auto 60px auto;
        padding: 0 15px;
        text-align: center;
    }
    .entrega-titulo {
        color: #5C8D89 !important;
        font-size: 1.35rem;
        font-weight: 700;
        margin-bottom: 22px;
    }
    .card-entrega-rosa {
        background-color: #F765A3 !important;
        border-radius: 35px !important;
        padding: 35px 30px !important;
        box-shadow: 0 10px 25px rgba(247, 101, 163, 0.25) !important;
        text-align: left;
    }
    .linha-dupla {
        display: flex;
        gap: 12px;
    }
    .input-entrega {
        width: 100% !important;
        background-color: #FFFFFF !important;
        color: #3A3A3A !important;
        border: none !important;
        border-radius: 25px !important;
        padding: 12px 20px !important;
        margin-bottom: 16px !important;
        font-size: 0.95rem !important;
        box-sizing: border-box !important;
    }
    .input-entrega::placeholder {
        color: #888888 !important;
        opacity: 1 !important;
    }
    .input-entrega:focus {
        outline: 3px solid #B5E86C !important;
    }
    .rodape-entrega {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 12px;
    }
    .link-voltar-carrinho {
        color: #FFFFFF !important;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.92rem;
    }
    .link-voltar-carrinho:hover {
        text-decoration: underline;
    }
    .btn-confirmar-entrega {
        background-color: #B5E86C !important;
        color: #2E4A16 !important;
        border: none !important;
        border-radius: 25px !important;
        padding: 10px 28px !important;
        font-weight: 700 !important;
        font-size: 0.95rem !important;
        cursor: pointer;
    }
    .btn-confirmar-entrega:hover {
        background-color: #a3dc53 !important;
    }
</style>

<main class="entrega-wrapper">
    <h2 class="entrega-titulo">Onde vamos entregar seu pedido?</h2>

    <div class="card-entrega-rosa">
        <form method="POST" action="endereco.php">
            <div class="linha-dupla">
                <input type="text" class="input-entrega" style="flex: 1;" name="cep" id="cep" required placeholder="CEP" maxlength="9" onblur="buscarCEP(this.value)">
                <input type="text" class="input-entrega" style="flex: 1.5;" name="cidade" id="cidade" required placeholder="Cidade">
            </div>

            <input type="text" class="input-entrega" name="rua" id="rua" required placeholder="Rua / Avenida">

            <div class="linha-dupla">
                <input type="text" class="input-entrega" style="flex: 0.7;" name="numero" required placeholder="Número">
                <input type="text" class="input-entrega" style="flex: 1.5;" name="complemento" placeholder="Complemento (opcional)">
            </div>

            <input type="text" class="input-entrega" name="bairro" id="bairro" required placeholder="Bairro">

            <select name="pagamento" class="input-entrega" required>
                <option value="Pix">Pagamento via Pix</option>
                <option value="Cartão na Entrega">Cartão na Entrega</option>
                <option value="Dinheiro">Dinheiro</option>
            </select>

            <div class="rodape-entrega">
                <a href="carrinho.php" class="link-voltar-carrinho">← Voltar ao Carrinho</a>
                <button type="submit" class="btn-confirmar-entrega">Finalizar Pedido</button>
            </div>
        </form>
    </div>
</main>

<script>
function buscarCEP(cep) {
    cep = cep.replace(/\D/g, '');
    if (cep.length === 8) {
        fetch(`https://viacep.com.br{cep}/json/`)
            .then(res => res.json())
            .then(dados => {
                if (!dados.erro) {
                    document.getElementById('rua').value = dados.logradouro;
                    document.getElementById('bairro').value = dados.bairro;
                    document.getElementById('cidade').value = dados.localidade;
                }
            });
    }
}
</script>

<footer class="rodape-cafeteria">
    <p class="mb-0">Dingga Coffee - Todos os direitos reservados</p>
</footer>

</body>
</html>