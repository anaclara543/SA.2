<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];
$tarefa_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$novo_status = isset($_GET['status']) ? $_GET['status'] : '';

$status_validos = ['Pendente', 'Em Andamento', 'Concluída'];

if ($tarefa_id <= 0 || !in_array($novo_status, $status_validos)) {
    header('Location: dashboard.php?msg=erro_status');
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE tarefas SET status = ? WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$novo_status, $tarefa_id, $usuario_id]);

    if ($stmt->rowCount() > 0) {
        header('Location: dashboard.php?msg=status_alterado');
    } else {
        header('Location: dashboard.php?msg=nao_autorizado');
    }
    exit;

} catch (PDOException $e) {
    header('Location: dashboard.php?msg=erro_bd_status');
    exit;
}
?>