<?php
namespace Cafeteria\Projeto\Telas;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$sucesso = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $senha    = trim($_POST['senha'] ?? '');

    $_SESSION['cadastro_temp'] = [
        'nome'     => $nome,
        'email'    => $email,
        'telefone' => $telefone,
        'senha'    => $senha
    ];
    $_SESSION['cliente_pontos'] = 10;

    $sucesso = "Conta criada com sucesso! Você ganhou 10 pontos de boas-vindas.";
}
?>

<?php include '../Componentes/cabecalho.php'; ?>
<main class="aviso-sucesso-cadastro">
<style>
    html, body {
        background-color: #E3F9F1 !important; /* Fundo verde-menta igual ao Login */
        margin: 0 !important;
        padding: 0 !important;
        min-height: 100vh !important;
        display: flex !important;
        flex-direction: column !important;
    }
    .auth-wrapper {
        width: 100%;
        max-width: 460px;
        margin: 40px auto;
        text-align: center;
        padding: 0 15px;
        box-sizing: border-box;
    }
    .auth-saudacao {
        color: #5C8D89 !important;
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 22px;
        line-height: 1.4;
    }

     .card-auth-rosa {
        width: 100% !important;
        background-color: #F765A3 !important;
        border-radius: 35px !important;
        padding: 35px 30px !important;
        box-shadow: 0 10px 25px rgba(247, 101, 163, 0.25) !important;
        text-align: left !important;
        box-sizing: border-box !important;
    }

     .input-auth {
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

    .input-auth::placeholder {
        color: #888888 !important;
        opacity: 1 !important;
    }
    .input-auth:focus {
        outline: 3px solid #B5E86C !important;
    }
    .rodape-card-auth {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        margin-top: 10px !important;
    }
    .link-trocar-auth {
        color: #FFFFFF !important; /* Força o branco para aparecer no card rosa */
        font-size: 0.9rem !important;
        text-decoration: none !important;
        font-weight: 600 !important;
        display: inline-block !important;
    }
    .link-trocar-auth:hover {
        text-decoration: underline !important;
    }
    .btn-auth-lima {
        background-color: #B5E86C !important;
        color: #2E4A16 !important;
        border: none !important;
        border-radius: 25px !important;
        padding: 9px 32px !important;
        font-weight: 700 !important;
        font-size: 0.95rem !important;
        cursor: pointer !important;
    }
    .btn-auth-lima:hover {
        background-color: #a3dc53 !important;
    }
    /* Fixa o rodapé de ponta a ponta lá embaixo */
    .rodape-cafeteria {
        width: 100% !important;
        margin: auto 0 0 0 !important;
        padding: 25px 20px !important;
        background-color: #B5E86C !important;
        color: #2E4A16 !important;
        text-align: center !important;
        box-sizing: border-box !important;
    }

        .navbar-dingga {
        width: 100% !important;
        box-sizing: border-box !important;
    }

    .auth-wrapper {
        width: 100% !important;
        max-width: 460px !important;
        margin: 40px auto !important;
        align-self: center !important; /* Centraliza o card exatamente no meio da tela */
        text-align: center !important;
        padding: 0 15px !important;
        box-sizing: border-box !important;
    }

</style>

<section style="width: 420px !important; max-width: 90% !important; min-width: 0 !important; margin: 45px auto 60px auto !important; align-self: center !important; text-align: center !important; display: block !important;">
    
    <h2 class="auth-saudacao">Novo por aqui? <br> Sinta-se à vontade!</h2>

    <!-- ... mantenha o aviso de sucesso e o <div class="card-auth-rosa"> aqui dentro ... -->

</section>


    <div class="card-auth-rosa" style="width: 440px !important; max-width: 90vw !important; min-width: 0 !important; margin: 0 auto !important; box-sizing: border-box !important;">
    <form method="POST" action="cadastro.php" style="width: 100% !important;">
        <input type="text" name="nome" class="input-auth" required placeholder="Nome">
        <input type="email" name="email" class="input-auth" required placeholder="E-mail">
        <input type="text" name="telefone" class="input-auth" required placeholder="Telefone / WhatsApp">
        <input type="password" name="senha" class="input-auth" required placeholder="Crie uma senha">

        <div class="rodape-card-auth">
            <a href="login.php" class="link-trocar-auth">Já possui conta?</a>
            <button type="submit" class="btn-auth-lima">Cadastrar</button>
        </div>
    </form>
    <div>
</main>

<footer class="rodape-cafeteria">
    <p class="mb-0">Dingga Coffee - Todos os direitos reservados</p>
</footer>

</body>
</html>

