<?php
namespace Cafeteria\Projeto\Telas;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$mensagem = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $senha = $_POST['senha'] ?? '';

    // AQUI VOCÊ VAI SALVAR NO BANCO USANDO O DAO/cliente.php FUTURAMENTE
    // Por enquanto, exibe uma mensagem de sucesso para testar o fluxo:
    $mensagem = "Cadastro realizado com sucesso! Você já pode fazer login.";
}
?>

<?php include '../Componentes/cabecalho.php'; ?>

<main class="container mt-5" style="max-width: 450px;">
    <h2 class="mb-4 text-center">Criar Conta</h2>

    <?php if (!empty($mensagem)): ?>
        <div class="alert alert-success">
            <?= $mensagem ?> <a href="login.php" class="alert-link">Ir para o Login</a>
        </div>
    <?php endif; ?>

    <form method="POST" action="cadastro.php">
        <div class="mb-3">
            <label for="nome" class="form-label">Nome Completo</label>
            <input type="text" class="form-control" id="nome" name="nome" required placeholder="Seu nome">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">E-mail</label>
            <input type="email" class="form-control" id="email" name="email" required placeholder="seu@email.com">
        </div>

        <div class="mb-3">
            <label for="telefone" class="form-label">Telefone</label>
            <input type="text" class="form-control" id="telefone" name="telefone" placeholder="(11) 99999-9999">
        </div>

        <div class="mb-3">
            <label for="senha" class="form-label">Senha</label>
            <input type="password" class="form-control" id="senha" name="senha" required placeholder="Crie uma senha">
        </div>

        <button type="submit" class="btn btn-dark w-100">Cadastrar</button>
    </form>

    <div class="mt-3 text-center">
        <p>Já tem uma conta? <a href="login.php">Faça login aqui</a></p>
    </div>
</main>

</body>
</html>