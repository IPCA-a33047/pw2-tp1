<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_tipo'], ['funcionario', 'admin'])) {
    header("Location: index.php"); exit();
}

if (isset($_POST['decisao_mat'])) {
    $pedido_id = (int)$_POST['pedido_id'];
    $estado = $_POST['estado'];
    $obs = $_POST['obs'];
    $func_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("UPDATE pedidos_matricula SET estado = ?, observacoes = ?, funcionario_id = ?, data_decisao = NOW() WHERE id = ?");
    $stmt->bind_param("ssii", $estado, $obs, $func_id, $pedido_id);
    $stmt->execute();
    $_SESSION['mensagem'] = "Matrícula processada!";
    $_SESSION['tipo_msg'] = "success";
}

$pedidos = $conn->query("SELECT p.*, u.nome as nome_aluno, c.Nome as nome_curso 
                         FROM pedidos_matricula p 
                         JOIN utilizadores u ON p.aluno_id = u.id 
                         JOIN cursos c ON p.curso_id = c.Id_cursos 
                         WHERE p.estado = 'Pendente'");
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Validar Matrículas - IPCA</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 20px; }
        .tabela { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; }
        th { background: #1a73e8; color: white; }
        .btn-ok { background: #188038; color: white; border: none; padding: 8px; cursor: pointer; border-radius: 4px; }
        .btn-no { background: #d93025; color: white; border: none; padding: 8px; cursor: pointer; border-radius: 4px; }
    </style>
</head>
<body>
    <h2>Pedidos de Matrícula Pendentes</h2>
    <table class="tabela">
        <tr>
            <th>Aluno</th>
            <th>Curso</th>
            <th>Ano Letivo</th>
            <th>Observações</th>
            <th>Ação</th>
        </tr>
        <?php while($p = $pedidos->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($p['nome_aluno']) ?></td>
            <td><?= htmlspecialchars($p['nome_curso']) ?></td>
            <td><?= $p['ano_letivo'] ?></td>
            <form method="POST">
                <td><input type="text" name="obs" placeholder="Motivo..."></td>
                <td>
                    <input type="hidden" name="pedido_id" value="<?= $p['id'] ?>">
                    <button type="submit" name="decisao_mat" value="Aprovado" class="btn-ok" onclick="this.form.estado.value='Aprovado'">Aprovar</button>
                    <button type="submit" name="decisao_mat" value="Rejeitado" class="btn-no" onclick="this.form.estado.value='Rejeitado'">Rejeitar</button>
                    <input type="hidden" name="estado" value="">
                </td>
            </form>
        </tr>
        <?php endwhile; ?>
    </table>
    <br><a href="index.php">Voltar</a>
</body>
</html>