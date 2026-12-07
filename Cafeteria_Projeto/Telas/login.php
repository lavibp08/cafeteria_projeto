<?php
namespace Cafeteria\Projeto\Telas;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['cliente_id'])) {
    header("Location: ../index.php");
    exit;
}

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');

    // Verifica o cadastro recém-feito na sessão OU o login de teste
    if (isset($_SESSION['cadastro_temp']) && $_SESSION['cadastro_temp']['email'] === $email && $_SESSION['cadastro_temp']['senha'] === $senha) {
        $_SESSION['cliente_id']     = 1;
        $_SESSION['cliente_nome']   = $_SESSION['cadastro_temp']['nome'];
        $_SESSION['cliente_pontos'] = $_SESSION['cliente_pontos'] ?? 10;
        header("Location: ../index.php");
        exit;
    } elseif ($email === 'cliente@email.com' && $senha === '123456') {
        $_SESSION['cliente_id']     = 1;
        $_SESSION['cliente_nome']   = 'Cliente Teste';
        $_SESSION['cliente_pontos'] = $_SESSION['cliente_pontos'] ?? 50;
        header("Location: ../index.php");
        exit;
    } else {
        $erro = "E-mail ou senha incorretos!";
    }
}
?>

<?php include '../Componentes/cabecalho.php'; ?>

<style>
    body {
        background-color: #E3F9F1 !important;
    }
    .auth-wrapper {
        max-width: 460px;
        margin: 45px auto 60px auto;
        text-align: center;
        padding: 0 15px;
    }
    .auth-saudacao {
        color: #5C8D89 !important;
        font-size: 1.3rem;
        font-weight: 700;
        margin-bottom: 22px;
        line-height: 1.4;
    }
    .card-auth-rosa {
        background-color: #F765A3 !important;
        border-radius: 35px !important;
        padding: 35px 30px !important;
        box-shadow: 0 10px 25px rgba(247, 101, 163, 0.25) !important;
        text-align: left;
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
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 10px;
    }
    .link-trocar-auth {
        color: #FFFFFF !important;
        font-size: 0.9rem;
        text-decoration: none;
        font-weight: 600;
    }
    .link-trocar-auth:hover {
        text-decoration: underline;
    }
    .btn-auth-lima {
        background-color: #B5E86C !important;
        color: #2E4A16 !important;
        border: none !important;
        border-radius: 25px !important;
        padding: 9px 32px !important;
        font-weight: 700 !important;
        font-size: 0.95rem !important;
        cursor: pointer;
    }
    .btn-auth-lima:hover {
        background-color: #a3dc53 !important;
    }

        .aviso-erro-login {
        background-color: #FFE5EC !important;
        color: #D90429 !important;
        border: 2px solid #FFB3C6 !important;
        border-radius: 25px !important;
        padding: 12px 20px !important;
        margin-bottom: 20px !important;
        font-weight: 700 !important;
        text-align: center !important;
    }


</style>

<main class="auth-wrapper">
    <h2 class="auth-saudacao">Bem-Vindo de volta! <br> (*^ - ^*)</h2>

    <?php if (!empty($erro)): ?>
        <div class="aviso-erro-login"><?= $erro ?></div>
    <?php endif; ?>

    <div class="card-auth-rosa">
        <form method="POST" action="login.php">
            <input type="email" name="email" class="input-auth" required placeholder="E-mail">
            <input type="password" name="senha" class="input-auth" required placeholder="Senha">

            <div class="rodape-card-auth">
                <a href="cadastro.php" class="link-trocar-auth">Não possui conta?</a>
                <button type="submit" class="btn-auth-lima">Entrar</button>
            </div>
        </form>
    </div>
</main>

<footer class="rodape-cafeteria">
    <p class="mb-0">Dingga Coffee - Todos os direitos reservados</p>
</footer>

</body>
</html>
