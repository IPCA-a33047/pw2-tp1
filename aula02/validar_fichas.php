<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_tipo'], ['gestor', 'admin'])) {
    header("Location: index.php"); exit();
}

// Lógica de Decisão (Aprovar/Rejeitar)
if (isset($_POST['decisao'])) {
    $ficha_id = (int)$_POST['ficha_id'];
    $novo_estado = $_POST['estado'];
    $obs = $_POST['observacoes'];
    $gestor_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("UPDATE fichas_aluno SET estado = ?, observacoes = ?, validado_por = ?, data_validacao = NOW() WHERE id = ?");
    $stmt->bind_param("ssii", $novo_estado, $obs, $gestor_id, $ficha_id);
    $stmt->execute();
    $_SESSION['mensagem'] = "Ficha atualizada!";
    $_SESSION['tipo_msg'] = "success";
}

$fichas = $conn->query("SELECT f.*, u.nome, c.Nome as nome_curso FROM fichas_aluno f 
                        JOIN utilizadores u ON f.utilizador_id = u.id 
                        JOIN cursos c ON f.curso_pretendido = c.Id_cursos 
                        WHERE f.estado = 'Submetida'");
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Validar Fichas - IPCA</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 20px; }
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 15px; border-bottom: 1px solid #ddd; text-align: left; }
        .foto { width: 50px; height: 50px; border-radius: 50%; object-fit: cover; }
        textarea { width: 100%; border: 1px solid #ddd; border-radius: 4px; }
        .btn-app { background: #188038; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 3px; }
        .btn-rej { background: #d93025; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 3px; }
    </style>
</head>
<body>
    <h2>Fichas de Aluno Pendentes</h2>
    <table>
        <tr>
            <th>Foto</th>
            <th>Aluno</th>
            <th>Curso</th>
            <th>Observações</th>
            <th>Ação</th>
        </tr>
        <?php while($f = $fichas->fetch_assoc()): ?>
        <tr>
            <td><img src="<?= $f['foto_path'] ?>" class="foto"></td>
            <td><?= htmlspecialchars($f['nome']) ?></td>
            <td><?= htmlspecialchars($f['nome_curso']) ?></td>
            <form method="POST">
                <td>
                    <input type="hidden" name="ficha_id" value="<?= $f['id'] ?>">
                    <textarea name="observacoes" placeholder="Justificação..."></textarea>
                </td>
                <td>
                    <button type="submit" name="decisao" value="Aprovada" class="btn-app">Aprovar</button>
                    <button type="submit" name="decisao" value="Rejeitada" class="btn-rej" style="margin-top:5px;">Rejeitar</button>
                    <input type="hidden" name="estado" id="estado_input_<?= $f['id'] ?>" value="Aprovada">
                </td>
                <script>
                    // Pequeno ajuste para o botão definir o estado
                    document.querySelectorAll('button[name="decisao"]').forEach(btn => {
                        btn.onclick = function() { this.form.querySelector('input[name="estado"]').value = this.value; };
                    });
                </script>
            </form>
        </tr>
        <?php endwhile; ?>
    </table>
    <br><a href="index.php">Voltar</a>
</body>
</html>