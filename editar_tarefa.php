<?php
require_once 'verifica_login.php';
require_once 'conexao.php';
// ... (Lógica de busca e atualização, mantida a mesma)

$mensagem = ''; $usuario_id = $_SESSION['usuario_id']; $tarefa = null;
$status_opcoes = ['Pendente', 'Em Andamento', 'Concluída'];
$tarefa_id = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;

if ($tarefa_id <= 0) { header('Location: dashboard.php?msg=erro_id'); exit; }

try {
    $stmt = $pdo->prepare("SELECT * FROM tarefas WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$tarefa_id, $usuario_id]);
    $tarefa = $stmt->fetch();
    if (!$tarefa) { header('Location: dashboard.php?msg=nao_autorizado'); exit; }
} catch (PDOException $e) { die("Erro ao carregar dados da tarefa: " . $e->getMessage()); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = trim($_POST['titulo']); $descricao = trim($_POST['descricao']); $status = $_POST['status']; 

    if (empty($titulo)) {
        $mensagem = "<p class='error'>O título da tarefa é obrigatório.</p>";
    } elseif (!in_array($status, $status_opcoes)) {
        $mensagem = "<p class='error'>Status inválido.</p>";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE tarefas SET titulo = ?, descricao = ?, status = ? WHERE id = ? AND usuario_id = ?");
            $stmt->execute([$titulo, $descricao, $status, $tarefa_id, $usuario_id]);
            header('Location: dashboard.php?msg=sucesso_edicao');
            exit;
        } catch (PDOException $e) { $mensagem = "<p class='error'>Erro ao atualizar tarefa: " . $e->getMessage() . "</p>"; }
    }
}
$titulo_atual = $tarefa['titulo']; $descricao_atual = $tarefa['descricao']; $status_atual = $tarefa['status'];
?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><title>Editar Tarefa</title>
<style>
    /* Estilos do Formulário de Edição (semelhante ao cadastrar_tarefa.php) */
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

    input[type="text"], textarea, select { width: 100%; padding: 12px; margin: 8px 0 20px 0; border: 1px solid var(--cor-destaque-clara); background-color: #ffffff; border-radius: 6px; box-sizing: border-box; transition: border-color 0.3s, box-shadow 0.3s; }
    input:focus, textarea:focus, select:focus { border-color: var(--cor-primaria); box-shadow: 0 0 0 0.2rem rgba(111, 66, 193, 0.25); outline: none; }

    .btn-primary { background-color: var(--cor-primaria); color: white; padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; display: inline-block; font-weight: 600; transition: background-color 0.3s, transform 0.1s; }
    .btn-primary:hover { background-color: #5a349c; transform: translateY(-1px); }
    .error, .success { padding: 15px; border-radius: 6px; margin-bottom: 20px; font-weight: 500; border: 1px solid; }
    .error { color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; }
    .success { color: #155724; background-color: #d4edda; border-color: #c3e6cb; }
</style>
</head><body>
    <header><div class="logo"><h2>My Task Manager</h2></div><nav><a href="dashboard.php" class="btn-link">Voltar</a></nav></header>
    <div class="container">
        <h1>Editar Tarefa: <?= htmlspecialchars($titulo_atual) ?></h1>
        <?= $mensagem ?>
        <form action="editar_tarefa.php?id=<?= $tarefa_id ?>" method="POST">
            <label for="titulo">Título:</label><input type="text" id="titulo" name="titulo" required value="<?= htmlspecialchars($titulo_atual) ?>">
            <label for="descricao">Descrição:</label><textarea id="descricao" name="descricao" rows="5"><?= htmlspecialchars($descricao_atual) ?></textarea>
            <label for="status">Status:</label>
            <select id="status" name="status">
                <?php foreach ($status_opcoes as $opcao): ?>
                    <option value="<?= $opcao ?>" <?= ($opcao == $status_atual) ? 'selected' : '' ?>><?= $opcao ?></option>
                <?php endforeach; ?>
            </select><br>
            <button type="submit" class="btn-primary">Salvar Alterações</button>
        </form>
    </div>
</body></html>