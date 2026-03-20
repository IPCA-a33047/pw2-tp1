<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_tipo'], ['funcionario', 'admin'])) {
    header("Location: index.php"); exit();
}

// 1. CRIAR NOVA PAUTA
if (isset($_POST['criar_pauta'])) {
    $disc_id = (int)$_POST['disciplina_id'];
    $ano = $_POST['ano_letivo'];
    $epoca = $_POST['epoca'];
    $criado_por = $_SESSION['user_id'];

    $stmt = $conn->prepare("INSERT INTO pautas (disciplina_id, ano_letivo, epoca, criado_por) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("issi", $disc_id, $ano, $epoca, $criado_por);
    $stmt->execute();
    $_SESSION['mensagem'] = "Pauta criada!";
}

// 2. LANÇAR NOTA
if (isset($_POST['lancar_nota'])) {
    $pauta_id = (int)$_POST['pauta_id'];
    $aluno_id = (int)$_POST['aluno_id'];
    $nota = $_POST['nota'];

    $stmt = $conn->prepare("INSERT INTO avaliacoes (pauta_id, aluno_id, nota_final) VALUES (?, ?, ?) 
                            ON DUPLICATE KEY UPDATE nota_final = ?");
    $stmt->bind_param("iidd", $pauta_id, $aluno_id, $nota, $nota);
    $stmt->execute();
    $_SESSION['mensagem'] = "Nota registada!";
}

$disciplinas = $conn->query("SELECT * FROM disciplinas");
$pautas = $conn->query("SELECT p.*, d.nome_disciplina FROM pautas p JOIN disciplinas d ON p.disciplina_id = d.Id_disciplina");
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Pautas - IPCA</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 20px; }
        .section { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        input, select { padding: 8px; margin: 5px; }
        .btn { background: #1a73e8; color: white; border: none; padding: 8px 15px; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>Gestão de Pautas e Notas</h2>

    <div class="section">
        <h3>1. Criar Nova Pauta</h3>
        <form method="POST">
            <select name="disciplina_id" required>
                <?php while($d = $disciplinas->fetch_assoc()) echo "<option value='{$d['Id_disciplina']}'>{$d['nome_disciplina']}</option>"; ?>
            </select>
            <input type="text" name="ano_letivo" placeholder="Ex: 2025/26" required>
            <select name="epoca">
                <option value="Normal">Normal</option>
                <option value="Recurso">Recurso</option>
                <option value="Especial">Especial</option>
            </select>
            <button type="submit" name="criar_pauta" class="btn">Gerar Pauta</button>
        </form>
    </div>

    <div class="section">
        <h3>2. Lançar Notas nas Pautas Existentes</h3>
        <?php while($p = $pautas->fetch_assoc()): ?>
            <div style="border: 1px solid #ddd; padding: 10px; margin-top: 10px;">
                <strong><?= $p['nome_disciplina'] ?> (<?= $p['epoca'] ?> - <?= $p['ano_letivo'] ?>)</strong>
                <form method="POST" style="margin-top: 10px;">
                    <input type="hidden" name="pauta_id" value="<?= $p['id'] ?>">
                    <select name="aluno_id" required>
                        <option value="">Selecionar Aluno Matriculado...</option>
                        <?php 
                        // Só mostra alunos que pediram matrícula e foram aprovados
                        $alunos = $conn->query("SELECT u.id, u.nome FROM utilizadores u 
                                                JOIN pedidos_matricula pm ON u.id = pm.aluno_id 
                                                WHERE pm.estado = 'Aprovado'");
                        while($a = $alunos->fetch_assoc()) echo "<option value='{$a['id']}'>{$a['nome']}</option>";
                        ?>
                    </select>
                    <input type="number" step="0.01" name="nota" placeholder="Nota (0-20)" min="0" max="20" required>
                    <button type="submit" name="lancar_nota" class="btn">Gravar Nota</button>
                </form>
            </div>
        <?php endwhile; ?>
    </div>

    <br><a href="index.php">Voltar ao Dashboard</a>
</body>
</html>