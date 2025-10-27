<?php
require_once 'verifica_login.php';
require_once 'conexao.php';
// ... (Lógica de inserção, mantida a mesma)

$mensagem = ''; $titulo = ''; $descricao = ''; $usuario_id = $_SESSION['usuario_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = trim($_POST['titulo']); $descricao = trim($_POST['descricao']);

    if (empty($titulo)) {
        $mensagem = "<p class='error'>O título da tarefa é obrigatório.</p>";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO tarefas (titulo, descricao, status, usuario_id) VALUES (?, ?, 'Pendente', ?)");
            $stmt->execute([$titulo, $descricao, $usuario_id]);
            header('Location: dashboard.php?msg=sucesso_cadastro');
            exit;
        } catch (PDOException $e) { $mensagem = "<p class='error'>Erro ao cadastrar tarefa: " . $e->getMessage() . "</p>"; }
    }
}
?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><title>Cadastrar Tarefa</title>
<style>
    /* Estilos do Formulário (header e inputs) com a paleta Lilás */
    :root {
        --cor-primaria: #6f42c1; 
        --cor-destaque-clara: #e9ecef; 
        --cor-texto-principal: #212529; 
        --cor-header-fundo: #6f42c1;
        --sombra-leve: 0 0.5rem 1rem rgba(0, 0, 0, 0.08);
        --fonte-principal: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    body { font-family: var(--fonte-principal); margin: 0; padding: 0; background-color: #f8f9fa; color: var(--cor-texto-principal); line-height: 1.6; }
    .container { max-width: 600px; margin: 40px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: var(--sombra-leve); }
    header { background-color: var(--cor-header-fundo); color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }
    header h2 { margin: 0; font-weight: 600; }
    nav a { color: white; text-decoration: none; padding: 8px 12px; border-radius: 6px; transition: background-color 0.3s; }
    nav a:hover { background-color: rgba(255, 255, 255, 0.15); }
    .btn-link { background: none; padding: 0; }

    input[type="text"], textarea { width: 100%; padding: 12px; margin: 8px 0 20px 0; border: 1px solid var(--cor-destaque-clara); background-color: #ffffff; border-radius: 6px; box-sizing: border-box; transition: border-color 0.3s, box-shadow 0.3s; }
    input:focus, textarea:focus { border-color: var(--cor-primaria); box-shadow: 0 0 0 0.2rem rgba(111, 66, 193, 0.25); outline: none; }

    .btn-primary { background-color: var(--cor-primaria); color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; display: inline-block; font-weight: 600; transition: background-color 0.3s, transform 0.1s; }
    .btn-primary:hover { background-color: #5a349c; transform: translateY(-1px); }
    .error { padding: 15px; border-radius: 6px; margin-bottom: 20px; font-weight: 500; color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; }
</style>
</head><body>
    <header><div class="logo"><h2>My Task Manager</h2></div><nav><a href="dashboard.php" class="btn-link">Voltar</a></nav></header>
    <div class="container">
        <h1>Cadastrar Nova Tarefa</h1>
        <?= $mensagem ?>
        <form action="cadastrar_tarefa.php" method="POST">
            <label for="titulo">Título:</label><input type="text" id="titulo" name="titulo" required value="<?= htmlspecialchars($titulo) ?>">
            <label for="descricao">Descrição:</label><textarea id="descricao" name="descricao" rows="5"><?= htmlspecialchars($descricao) ?></textarea>
            <button type="submit" class="btn-primary">Salvar Tarefa</button>
        </form>
    </div>
</body></html>