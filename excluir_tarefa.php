<?php
require_once 'verifica_login.php';
require_once 'conexao.php';

$usuario_id = $_SESSION['usuario_id'];
$tarefa_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($tarefa_id <= 0) { header('Location: dashboard.php?msg=erro_id'); exit; }

try {
    $stmt = $pdo->prepare("DELETE FROM tarefas WHERE id = ? AND usuario_id = ?");
    $stmt->execute([$tarefa_id, $usuario_id]);

    if ($stmt->rowCount() > 0) {
        header('Location: dashboard.php?msg=sucesso_exclusao');
    } else {
        header('Location: dashboard.php?msg=nao_autorizado');
    }
    exit;

} catch (PDOException $e) {
    header('Location: dashboard.php?msg=erro_bd_exclusao');
    exit;
}
?>