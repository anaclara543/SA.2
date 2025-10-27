<?php
session_start();
require_once 'conexao.php';

if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit;
}

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $senha = $_POST['senha'];

    if (empty($email) || empty($senha)) {
        $mensagem = "<p class='error'>Preencha todos os campos.</p>";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, nome, senha FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch();

            if ($usuario && password_verify($senha, $usuario['senha'])) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                header('Location: dashboard.php');
                exit;
            } else {
                $mensagem = "<p class='error'>Email ou senha inválidos.</p>";
            }
        } catch (PDOException $e) { $mensagem = "<p class='error'>Erro de login: " . $e->getMessage() . "</p>"; }
    }
}
?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><title>Login - My Task Manager</title>
<style>
    /* VARIÁVEIS DE COR E TIPOGRAFIA (Paleta Lilás/Rosa/Preto) */
    :root {
        --cor-primaria: #6f42c1; /* Lilás/Roxo Escuro para destaque */
        --cor-secundaria: #8a79a6; 
        --cor-sucesso: #28a745;   
        --cor-perigo: #dc3545;    
        
        --cor-fundo-claro: #f8f9fa; 
        --cor-fundo-auth: #f3f3f8;  /* Fundo da tela de Login/Cadastro (Rosa claro sutil) */
        --cor-destaque-clara: #e9ecef; 
        
        --cor-texto-principal: #212529; /* Preto */
        --cor-header-fundo: #6f42c1; 
        
        --sombra-leve: 0 0.5rem 1rem rgba(0, 0, 0, 0.08);
        --fonte-principal: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
        font-family: var(--fonte-principal);
        margin: 0;
        padding: 0;
        background-color: var(--cor-fundo-claro);
        color: var(--cor-texto-principal);
        line-height: 1.6;
    }
    
    /* TELA DE AUTENTICAÇÃO */
    body.auth-body {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        background-color: var(--cor-fundo-auth);
    }
    .auth-body .container {
        max-width: 400px;
        padding: 40px;
        text-align: center;
        background: white;
        border-radius: 12px;
        box-shadow: var(--sombra-leve);
    }

    /* FORMULÁRIOS E INPUTS */
    input[type="email"], input[type="password"] {
        width: 100%;
        padding: 12px;
        margin: 8px 0 20px 0;
        border: 1px solid var(--cor-destaque-clara);
        background-color: #ffffff;
        border-radius: 6px;
        box-sizing: border-box;
        transition: border-color 0.3s, box-shadow 0.3s;
    }
    input:focus {
        border-color: var(--cor-primaria);
        box-shadow: 0 0 0 0.2rem rgba(111, 66, 193, 0.25); /* Sombra lilás */
        outline: none;
    }

    /* BOTÕES */
    button {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        width: 100%;
        font-weight: 600;
        transition: background-color 0.3s, transform 0.1s;
    }
    
    /* Botão Principal/Entrar (Lilás) */
    button[type="submit"] { background-color: var(--cor-primaria); color: white; }
    button[type="submit"]:hover { background-color: #5a349c; transform: translateY(-1px); }
    
    /* MENSAGENS DE FEEDBACK */
    .error {
        padding: 15px;
        border-radius: 6px;
        margin-bottom: 20px;
        font-weight: 500;
        color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb;
    }
    
    /* LINKS FORA DO BOTÃO */
    a { color: var(--cor-primaria); text-decoration: none; }
    a:hover { text-decoration: underline; }
</style>
</head><body class="auth-body">
    <div class="container">
        <h1>Login</h1>
        <?= $mensagem ?>
        <form action="login.php" method="POST">
            <label for="email">Email:</label><input type="email" id="email" name="email" required>
            <label for="senha">Senha:</label><input type="password" id="senha" name="senha" required>
            <button type="submit">Entrar</button>
            <p>Não tem conta? <a href="cadastrar.php">Cadastre-se</a></p>
        </form>
    </div>
</body></html>