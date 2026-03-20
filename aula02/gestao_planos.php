<?php
session_start();
require_once 'config.php';

// Proteção: Só Gestores ou Admins entram
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['user_tipo'], ['gestor', 'admin'])) {
    header("Location: index.php");
    exit();
}

$mensagem = "";

// 1. CRIAR CURSO
if (isset($_POST['add_curso'])) {
    $nome = trim($_POST['nome_curso']);
    $stmt = $conn->prepare("INSERT INTO cursos (Nome) VALUES (?)");
    $stmt->bind_param("s", $nome);
    $stmt->execute();
    $mensagem = "Curso criado com sucesso!";
}

// 2. CRIAR UNIDADE CURRICULAR (UC)
if (isset($_POST['add_uc'])) {
    $nome_uc = trim($_POST['nome_uc']);
    $stmt = $conn->prepare("INSERT INTO disciplinas (nome_disciplina) VALUES (?)");
    $stmt->bind_param("s", $nome_uc);
    $stmt->execute();
    $mensagem = "Unidade Curricular criada!";
}

// 3. VINCULAR AO PLANO DE ESTUDOS (Ano/Semestre)
if (isset($_POST['vincular_plano'])) {
    $c_id = (int)$_POST['curso_id'];
    $d_id = (int)$_POST['disciplina_id'];
    $ano  = (int)$_POST['ano'];
    $sem  = (int)$_POST['semestre'];

    $stmt = $conn->prepare("INSERT INTO plano_estudos (cursos, disciplinas, ano_curricular, semestre) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiii", $c_id, $d_id, $ano, $sem);
    
    if ($stmt->execute()) {
        $mensagem = "Plano atualizado!";
    } else {
        $mensagem = "Erro: Esta UC já existe neste curso/ano/semestre.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Gestão de Planos - IPCA</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; padding: 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        h2, h3 { color: #1a73e8; }
        input, select { width: 100%; padding: 8px; margin: 10px 0; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        .btn { background: #1a73e8; color: white; border: none; padding: 10px; width: 100%; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .msg { background: #e6f4ea; color: #1e8e3e; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 0.9rem; }
        th, td { border-bottom: 1px solid #eee; padding: 8px; text-align: left; }
    </style>
</head>
<body>

    <a href="index.php">← Voltar ao Painel</a>
    <h2>Gestão de Cursos e Planos (RF2)</h2>

    <?php if($mensagem) echo "<div class='msg'>$mensagem</div>"; ?>

    <div class="grid">
        <div class="card">
            <h3>Novo Curso</h3>
            <form method="POST">
                <input type="text" name="nome_curso" placeholder="Ex: Engenharia de Sistemas" required>
                <button type="submit" name="add_curso" class="btn">Criar Curso</button>
            </form>
        </div>

        <div class="card">
            <h3>Nova Disciplina (UC)</h3>
            <form method="POST">
                <input type="text" name="nome_uc" placeholder="Ex: Programação Web" required>
                <button type="submit" name="add_uc" class="btn">Criar UC</button>
            </form>
        </div>

        <div class="card">
            <h3>Configurar Plano de Estudos</h3>
            <form method="POST">
                <label>Curso:</label>
                <select name="curso_id" required>
                    <?php 
                    $res = $conn->query("SELECT * FROM cursos ORDER BY Nome");
                    while($c = $res->fetch_assoc()) echo "<option value='{$c['Id_cursos']}'>{$c['Nome']}</option>";
                    ?>
                </select>

                <label>Disciplina:</label>
                <select name="disciplina_id" required>
                    <?php 
                    $res = $conn->query("SELECT * FROM disciplinas ORDER BY nome_disciplina");
                    while($d = $res->fetch_assoc()) echo "<option value='{$d['Id_disciplina']}'>{$d['nome_disciplina']}</option>";
                    ?>
                </select>

                <div style="display:flex; gap:10px;">
                    <select name="ano"><option value="1">1º Ano</option><option value="2">2º Ano</option><option value="3">3º Ano</option></select>
                    <select name="semestre"><option value="1">1º Sem</option><option value="2">2º Sem</option></select>
                </div>
                <button type="submit" name="vincular_plano" class="btn">Adicionar ao Plano</button>
            </form>
        </div>
    </div>

    <div class="card" style="margin-top:20px;">
        <h3>Plano de Estudos Atual</h3>
        <table>
            <thead>
                <tr>
                    <th>Curso</th>
                    <th>Ano/Sem</th>
                    <th>Disciplina</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $plano = $conn->query("SELECT c.Nome as c_nome, d.nome_disciplina as d_nome, p.ano_curricular, p.semestre 
                                      FROM plano_estudos p 
                                      JOIN cursos c ON p.cursos = c.Id_cursos 
                                      JOIN disciplinas d ON p.disciplinas = d.Id_disciplina 
                                      ORDER BY c.Nome, p.ano_curricular, p.semestre");
                while($row = $plano->fetch_assoc()):
                ?>
                <tr>
                    <td><?= htmlspecialchars($row['c_nome']) ?></td>
                    <td><?= $row['ano_curricular'] ?>ºA / <?= $row['semestre'] ?>ºS</td>
                    <td><?= htmlspecialchars($row['d_nome']) ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</body>
</html>