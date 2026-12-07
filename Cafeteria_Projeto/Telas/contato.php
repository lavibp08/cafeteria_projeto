<?php
namespace Cafeteria\Projeto\Telas;

$mensagemEnviada = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = htmlspecialchars($_POST['nome'] ?? '');
    $mensagemEnviada = "Obrigada pelo contato, {$nome}! Recebemos sua mensagem e responderemos em breve.";
}
?>

<?php include '../Componentes/cabecalho.php'; ?>
<link rel="stylesheet" href="../Css/contato.css">

<section class="banner-contato">
    <h1>Fale Conosco</h1>
    <p class="mb-0">Dúvidas, encomendas especiais ou sugestões? Mande uma mensagem!</p>
</section>

<main class="contato-wrapper">

    <!-- Lado Esquerdo: Informações da Cafeteria -->
    <div class="card-info-contato">
        <h4>Dingga Coffee</h4>

        <div class="item-contato">
            <strong>Endereço</strong>
            <span>Avenida Senador Vergueiro, 400 - Rudge Ramos, São Bernardo do Campo</span>
        </div>

        <div class="item-contato">
            <strong>Horário de Funcionamento</strong>
            <span>Segunda a Sábado: 08h às 20h<br>Domingos e Feriados: 09h às 18h</span>
        </div>

        <div class="item-contato">
            <strong>WhatsApp / Telefone</strong>
            <span>(11)4336-7900</span>
        </div>

        <div class="item-contato">
            <strong>E-mail & Redes Sociais</strong>
            <span>contato@dinggacoffee.com.br<br>@dinggacoffee</span>
        </div>
    </div>

    <!-- Lado Direito: Formulário no Card Rosa -->
    <div class="card-form-contato">
        <h4>Envie sua Mensagem</h4>

        <?php if (!empty($mensagemEnviada)): ?>
            <div class="alerta-sucesso-contato">
                <?= $mensagemEnviada ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="contato.php">
            <input type="text" name="nome" class="campo-contato" required placeholder="Seu nome">
            <input type="email" name="email" class="campo-contato" required placeholder="Seu e-mail">
            <input type="text" name="assunto" class="campo-contato" required placeholder="Assunto (ex: Encomenda, Dúvida...)">
            <textarea name="mensagem" class="campo-contato" required placeholder="Escreva sua mensagem aqui..."></textarea>

            <button type="submit" class="btn-enviar-contato">Enviar Mensagem</button>
        </form>
    </div>

</main>

<footer class="rodape-cafeteria">
    <p class="mb-0">Dingga Coffee - Todos os direitos reservados</p>
</footer>

</body>
</html>
