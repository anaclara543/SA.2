<?php
require_once 'verifica_login.php'; 
require_once 'conexao.php';
// ... (Lógica de obtenção de tarefas e mensagens, mantida a mesma)

$usuario_id = $_SESSION['usuario_id'];
$usuario_nome = $_SESSION['usuario_nome'];
$tarefas = [];
$mensagem = '';

if (isset($_GET['msg'])) {
    if ($_GET['msg'] == 'sucesso_cadastro') $mensagem = "<p class='success'>Tarefa cadastrada com sucesso!</p>";
    if ($_GET['msg'] == 'sucesso_edicao') $mensagem = "<p class='success'>Tarefa atualizada com sucesso!</p>";
    if ($_GET['msg'] == 'sucesso_exclusao') $mensagem = "<p class='success'>Tarefa excluída com sucesso!</p>";
    if ($_GET['msg'] == 'status_alterado') $mensagem = "<p class='success'>Status da tarefa alterado!</p>";
    if ($_GET['msg'] == 'nao_autorizado') $mensagem = "<p class='error'>Ação não autorizada ou tarefa inexistente.</p>";
}

try {
    $stmt = $pdo->prepare("SELECT * FROM tarefas WHERE usuario_id = ? ORDER BY status, data_criacao DESC");
    $stmt->execute([$usuario_id]);
    $tarefas = $stmt->fetchAll();
} catch (PDOException $e) { $mensagem = "<p class='error'>Erro ao carregar tarefas: " . $e->getMessage() . "</p>"; }
?>
<!DOCTYPE html><html lang="pt-BR"><head><meta charset="UTF-8"><title>Dashboard - My Task Manager</title>
<style>
    /* VARIÁVEIS DE COR E TIPOGRAFIA (Paleta Lilás/Rosa/Preto) */
    :root {
        --cor-primaria: #6f42c1; /* Lilás/Roxo Escuro para destaque */
        --cor-secundaria: #8a79a6; 
        --cor-sucesso: #28a745;   
        --cor-perigo: #dc3545;    
        
        --cor-fundo-claro: #f8f9fa; 
        --cor-texto-principal: #212529; /* Preto */
        --cor-header-fundo: #6f42c1; /* Lilás */
        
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
    .container { max-width: 960px; margin: 40px auto; padding: 30px; background: white; border-radius: 12px; box-shadow: var(--sombra-leve); }
    /* HEADER / NAVEGAÇÃO */
    header { background-color: var(--cor-header-fundo); color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); }
    header h2 { margin: 0; font-weight: 600; }
    nav span { color: #fff; opacity: 0.9; margin-right: 15px; }
    nav a { color: white; text-decoration: none; padding: 8px 12px; border-radius: 6px; transition: background-color 0.3s; }
    nav a:hover { background-color: rgba(255, 255, 255, 0.15); }
    .btn-link { background: none; padding: 0; }
    /* BOTÕES GERAIS */
    .btn { padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; display: inline-block; font-weight: 600; transition: background-color 0.3s, transform 0.1s; }
    .btn-success { background-color: var(--cor-sucesso); color: white; }
    .btn-success:hover { background-color: #1e7e34; }
    .btn-danger { background-color: var(--cor-perigo); color: white; }
    .btn-danger:hover { background-color: #c82333; }
    .btn-info, .btn-action { background-color: var(--cor-secundaria); color: white; }
    .btn-info:hover, .btn-action:hover { background-color: #796695; }
    /* MENSAGENS DE FEEDBACK */
    .error, .success { padding: 15px; border-radius: 6px; margin-bottom: 20px; font-weight: 500; border: 1px solid; }
    .error { color: #721c24; background-color: #f8d7da; border-color: #f5c6cb; }
    .success { color: #155724; background-color: #d4edda; border-color: #c3e6cb; }
    /* LISTAGEM DE TAREFAS */
    .tarefas-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-top: 25px; }
    .tarefa-card { padding: 20px; border-left: 6px solid; background-color: white; border-radius: 8px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05); display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s; }
    .tarefa-card:hover { transform: translateY(-3px); }
    .tarefa-info h3 { margin-top: 0; margin-bottom: 10px; color: var(--cor-texto-principal); }
    .tarefa-info p { margin-bottom: 15px; font-size: 0.95em; color: var(--cor-secundaria); }
    .tarefa-info small { font-size: 0.85em; font-weight: 600; }
    .tarefa-actions { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 15px; }
    .tarefa-actions .btn-action { padding: 6px 10px; font-size: 0.8em; }
    /* INDICADORES DE STATUS */
    .status-pendente { border-left-color: var(--cor-perigo); } 
    .status-em-andamento { border-left-color: var(--cor-primaria); } /* Lilás */
    .status-concluida { border-left-color: var(--cor-sucesso); }
</style>
</head><body>
    <header>
        <div class="logo"><h2>My Task Manager</h2></div>
        <nav><span>Bem-vindo(a), <?= htmlspecialchars($usuario_nome) ?>!</span><a href="logout.php" class="btn-link">Sair</a></nav>
    </header>
    <div class="container">
        <h1>Minhas Tarefas</h1>
        <p><a href="cadastrar_tarefa.php" class="btn-success"> + Adicionar Nova Tarefa</a></p>
        <?= $mensagem ?>
        <?php if (empty($tarefas)): ?>
            <p>Você não tem nenhuma tarefa cadastrada.</p>
        <?php else: ?>
            <div class="tarefas-list">
                <?php foreach ($tarefas as $tarefa): ?>
                    <div class="tarefa-card status-<?= strtolower(str_replace(' ', '-', $tarefa['status'])) ?>">
                        <div class="tarefa-info">
                            <h3><?= htmlspecialchars($tarefa['titulo']) ?></h3>
                            <p><?= nl2br(htmlspecialchars($tarefa['descricao'])) ?></p>
                            <small>Status: **<?= htmlspecialchars($tarefa['status']) ?>**</small>
                        </div>
                        
                        <div class="tarefa-actions">
                            <a href="editar_tarefa.php?id=<?= $tarefa['id'] ?>" class="btn-action">Editar</a>
                            <a href="excluir_tarefa.php?id=<?= $tarefa['id'] ?>" class="btn-action btn-danger" onclick="return confirm('Tem certeza que deseja excluir esta tarefa?')">Excluir</a>
                            
                            <?php if ($tarefa['status'] !== 'Concluída'): ?>
                                <a href="mudar_status.php?id=<?= $tarefa['id'] ?>&status=Concluída" class="btn-action btn-success">Concluir</a>
                            <?php elseif ($tarefa['status'] === 'Concluída'): ?>
                                <a href="mudar_status.php?id=<?= $tarefa['id'] ?>&status=Pendente" class="btn-action btn-info">Reabrir</a>
                            <?php endif; ?>
                            <?php if ($tarefa['status'] === 'Pendente'): ?>
                                <a href="mudar_status.php?id=<?= $tarefa['id'] ?>&status=Em Andamento" class="btn-action btn-info">Em Andamento</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body></html>