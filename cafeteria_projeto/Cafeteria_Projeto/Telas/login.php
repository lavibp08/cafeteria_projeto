<?php
namespace Cafeteria\Projeto\Telas;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Se o cliente já estiver logado, redireciona para a página inicial
if (isset($_SESSION['cliente_id'])) {
    header("Location: ../index.php");
    exit;
}

$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    // AQUI VOCÊ VAI CONECTAR COM O SEU DAO/cliente.php FUTURAMENTE
    // Exemplo temporário para testar o funcionamento agora:
    if ($email === 'cliente@email.com' && $senha === '123456') {
        $_SESSION['cliente_id'] = 1;
        $_SESSION['cliente_nome'] = 'Cliente Teste';
        header("Location: ../index.php");
        exit;
    } else {
        $erro = "E-mail ou senha inválidos!";
    }
}
?>

<?php include '../Componentes/cabecalho.php'; ?>

<main class="auth-container">
    <!-- Coloque o caminho da sua logo aqui se ela estiver na pasta Imagens -->
    <!-- <img src="../Imagens/logo.png" alt="Dinada Cafes" class="auth-logo"> -->
    
    <h2 class="auth-titulo">Bem-Vindo de volta! <br> (*^ - ^*)</h2>

    <?php if (!empty($erro)): ?>
        <div class="alert alert-danger rounded-pill"><?= $erro ?></div>
    <?php endif; ?>

    <div class="card-rosa">
        <form method="POST" action="login.php">
            <input type="email" class="form-control" name="email" required placeholder="E-mail">
            
            <!-- Use 'cpf' ou 'senha' conforme a coluna do seu banco -->
            <input type="text" class="form-control" name="cpf" required placeholder="CPF">

            <div class="auth-links">
                <a href="cadastro.php">Não possui conta?</a>
                <br>
                <button type="submit" class="btn-lima"> Entrar</button>
                </br>            
            </div>
        </form>
    </div>
</main>

<footer class="rodape-cafeteria">
    <p class="mb-0">Dingga Coffee - Mais do que um café, um momento que fica!</p>
</footer>

</body>
</html>