<?php
namespace Cafeteria\Projeto\Telas;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Se o carrinho estiver vazio, manda de volta para os produtos
if (empty($_SESSION['carrinho'])) {
    header("Location: menuB.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Salva os dados de entrega na sessão para usar no resumo do pedido
    $_SESSION['entrega'] = [
        'cep'         => $_POST['cep'] ?? '',
        'rua'         => $_POST['rua'] ?? '',
        'numero'      => $_POST['numero'] ?? '',
        'complemento' => $_POST['complemento'] ?? '',
        'bairro'      => $_POST['bairro'] ?? '',
        'cidade'      => $_POST['cidade'] ?? '',
        'pagamento'   => $_POST['pagamento'] ?? 'Pix'
    ];

    // Redireciona para a confirmação ou finalização do pedido
    header("Location: finalizarPedido.php");
    exit;
}
?>

<?php include '../Componentes/cabecalho.php'; ?>

<main class="auth-container" style="max-width: 550px;">
    <h2 class="auth-titulo">Onde vamos entregar seu pedido?</h2>

    <div class="card-rosa">
        <form method="POST" action="endereco.php">
            <div class="row">
                <div class="col-md-5">
                    <input type="text" class="form-control" name="cep" id="cep" required placeholder="CEP (ex: 09850-000)" maxlength="9" onblur="buscarCEP(this.value)">
                </div>
                <div class="col-md-7">
                    <input type="text" class="form-control" name="cidade" id="cidade" required placeholder="Cidade">
                </div>
            </div>

            <input type="text" class="form-control" name="rua" id="rua" required placeholder="Rua / Avenida">

            <div class="row">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="numero" required placeholder="Número">
                </div>
                <div class="col-md-8">
                    <input type="text" class="form-control" name="complemento" placeholder="Complemento (Apto, Bloco...)">
                </div>
            </div>

            <input type="text" class="form-control" name="bairro" id="bairro" required placeholder="Bairro">

            <select name="pagamento" class="form-control" required>
                <option value="Pix">Pagamento via Pix</option>
                <option value="Cartão na Entrega">Cartão na Entrega</option>
                <option value="Dinheiro">Dinheiro</option>
            </select>

            <div class="auth-links mt-3">
                <a href="carrinho.php">← Voltar ao Carrinho</a>
                <button type="submit" class="btn-lima">Confirmar Pedido</button>
            </div>
        </form>
    </div>
</main>

<!-- Preenchimento automático do endereço pelo CEP -->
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