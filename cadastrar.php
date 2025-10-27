<?php
session_start();
require_once 'conexao.php';

$mensagem = ''; $nome = ''; $email = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = trim($_POST['nome']);
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];
    $confirmar_senha = $_POST['confirmar_senha'];

    // Lógica de validação e inserção...
    // ... (Mantida a mesma do código anterior)
    
    if (empty($nome) || empty($email) || empty($senha) || empty($confirmar_senha)) {
        $mensagem = "<p class='error'>Todos os campos são obrigatórios.</p>";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagem = "<p class='error'>Email inválido.</p>";
    } elseif ($senha !== $confirmar_senha) {
        $mensagem = "<p class='error'>As senhas não coincidem.</p>";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->rowCount() > 0) {
                $mensagem = "<p class='error'>Este email já está cadastrado.</p>";
            } else {
                $hash_senha = password_hash($senha, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
                $stmt->execute([$nome, $email, $hash_senha]);

                $mensagem = "<p class='success'>Usuário cadastrado com sucesso! <a href='login.php'>Faça login</a>.</p>";
                $nome = ''; $email = '';
            }
        } catch (PDOException $e) { $mensagem = "<p class='error'>Erro ao cadastrar: " . $e->getMessage() . "</p>"; }
    }
}
?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><title>Cadastro - My Task Manager</title>
<style>
    /* Repetir o bloco de estilo do login.php aqui, mas com foco no body.auth-body */
    :root {
        --cor-primaria: #6f42c1; 
        --cor-fundo-auth: #f3f3f8;  
        --cor-destaque-clara: #e9ecef; 
        --cor-texto-principal: #212529; 
        --sombra-leve: 0 0.5rem 1rem rgba(0, 0, 0, 0.08);
        --fonte-principal: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    body { font-family: var(--fonte-principal); margin: 0; padding: 0; background-color: var(--cor-fundo-claro); color: var(--cor-texto-principal); line-height: 1.6; }
    .container { max-width: 960px; margin: 40px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: var(--sombra-leve); }
    body.auth-body { display: flex; justify-content: center; align-items: center; min-height: 100vh; background-color: var(--cor-fundo-auth); }
    .auth-body .container { max-width: 400px; padding: 40px; text-align: center; }
    input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 12px; margin: 8px 0 20px 0; border: 1px solid var(--cor-destaque-clara); background-color: #ffffff; border-radius: 6px; box-sizing: border-box; transition: border-color 0.3s, box-shadow 0.3s; }
    input:focus { border-color: var(--cor-primaria); box-shadow: 0 0 0 0.2rem rgba(111, 66, 193, 0.25); outline: none; }
    button { padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; width: 100%; font-weight: 600; transition: background-color 0.3s, transform 0.1s; }
    button[type="submit"] { background-color: var(--cor-primaria); color: white; }
    button[type="submit"]:hover { background-color: #5a349c; transform: translateY(-1px); }
    .error { color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 15px; border-radius: 6px; margin-bottom: 20px; font-weight: 500;}
    .success { color: #155724; background-color: #d4edda; border: 1px solid #c3e6cb; padding: 15px; border-radius: 6px; margin-bottom: 20px; font-weight: 500;}
    a { color: var(--cor-primaria); text-decoration: none; }
    a:hover { text-decoration: underline; }
</style>
</head><body class="auth-body">
    <div class="container">
        <h1>Cadastre-se</h1>
        <?= $mensagem ?>
        <form action="cadastrar.php" method="POST">
            <label for="nome">Nome:</label><input type="text" id="nome" name="nome" required value="<?= htmlspecialchars($nome) ?>">
            <label for="email">Email:</label><input type="email" id="email" name="email" required value="<?= htmlspecialchars($email) ?>">
            <label for="senha">Senha:</label><input type="password" id="senha" name="senha" required>
            <label for="confirmar_senha">Confirme a Senha:</label><input type="password" id="confirmar_senha" name="confirmar_senha" required>
            <button type="submit">Cadastrar</button>
            <p>Já tem conta? <a href="login.php">Faça login</a></p>
        </form>
    </div>
</body></html>