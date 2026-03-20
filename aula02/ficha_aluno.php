<?php
session_start();
require_once 'config.php';

// Proteção: Só alunos entram aqui
if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'aluno') {
    header("Location: index.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$mensagem = "";
$tipo_msg = "";

// 1. CARREGAR DADOS EXISTENTES (Se houver)
$stmt = $conn->prepare("SELECT * FROM fichas_aluno WHERE utilizador_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$dados_atuais = $stmt->get_result()->fetch_assoc();

// 2. PROCESSAR SUBMISSÃO
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submeter_ficha'])) {
    $morada = trim($_POST['morada']);
    $telemovel = trim($_POST['telemovel']);
    $curso_id = (int)$_POST['curso_id'];
    $estado = "Submetida"; // Ao clicar no botão, passa de rascunho a submetida

    // Tratar Upload da Foto
    $foto_path = $dados_atuais['foto_path'] ?? ""; // Mantém a antiga se não enviar nova
    
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $extensao = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $formatos_permitidos = ['jpg', 'jpeg', 'png'];

        if (in_array($extensao, $formatos_permitidos)) {
            $novo_nome = "foto_" . $user_id . "_" . time() . "." . $extensao;
            $destino = "uploads/" . $novo_nome;

            if (move_uploaded_file($_FILES['foto']['tmp_name'], $destino)) {
                $foto_path = $destino;
            } else {
                $mensagem = "Erro ao guardar a foto.";
                $tipo_msg = "error";
            }
        } else {
            $mensagem = "Apenas formatos JPG, JPEG e PNG são permitidos.";
            $tipo_msg = "error";
        }
    }

    if (empty($mensagem)) {
        // Se já existe ficha, faz UPDATE. Se não, faz INSERT.
        if ($dados_atuais) {
            $stmt = $conn->prepare("UPDATE fichas_aluno SET morada=?, telemovel=?, foto_path=?, curso_pretendido=?, estado=? WHERE utilizador_id=?");
            $stmt->bind_param("sssisi", $morada, $telemovel, $foto_path, $curso_id, $estado, $user_id);
        } else {
            $stmt = $conn->prepare("INSERT INTO fichas_aluno (utilizador_id, morada, telemovel, foto_path, curso_pretendido, estado) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isssis", $user_id, $morada, $telemovel, $foto_path, $curso_id, $estado);
        }

        if ($stmt->execute()) {
            $_SESSION['mensagem'] = "Ficha submetida com sucesso para validação!";
            $_SESSION['tipo_msg'] = "success";
            header("Location: index.php");
            exit();
        } else {
            $mensagem = "Erro ao guardar no sistema.";
            $tipo_msg = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Minha Ficha - IPCA</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f4f7f6; display: flex; justify-content: center; padding: 40px; }
        .form-card { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        h2 { color: #1a73e8; margin-top: 0; }
        label { display: block; margin-top: 15px; font-weight: 600; font-size: 0.9rem; }
        input, select { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; }
        .btn-submit { background: #1a73e8; color: white; border: none; padding: 12px; width: 100%; border-radius: 6px; cursor: pointer; margin-top: 25px; font-weight: bold; }
        .status-badge { display: inline-block; padding: 5px 10px; border-radius: 15px; font-size: 0.8rem; margin-bottom: 20px; }
        .status-pendente { background: #fff3cd; color: #856404; }
        .foto-preview { width: 100px; height: 100px; border-radius: 50%; object-fit: cover; border: 2px solid #1a73e8; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="form-card">
    <a href="index.php" style="text-decoration: none; font-size: 0.8rem; color: #666;">← Voltar ao Painel</a>
    <h2>Ficha de Aluno</h2>
    
    <?php if($dados_atuais): ?>
        <div class="status-badge status-pendente">Estado Atual: <strong><?= $dados_atuais['estado'] ?></strong></div>
    <?php endif; ?>

    <?php if($mensagem): ?>
        <p style="color: red;"><?= $mensagem ?></p>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <?php if(!empty($dados_atuais['foto_path'])): ?>
            <center><img src="<?= $dados_atuais['foto_path'] ?>" class="foto-preview"></center>
        <?php endif; ?>

        <label>Fotografia de Rosto (JPG/PNG):</label>
        <input type="file" name="foto" <?= $dados_atuais ? "" : "required" ?>>

        <label>Morada Completa:</label>
        <input type="text" name="morada" value="<?= $dados_atuais['morada'] ?? '' ?>" placeholder="Rua, Número, Código Postal" required>

        <label>Telemóvel:</label>
        <input type="text" name="telemovel" value="<?= $dados_atuais['telemovel'] ?? '' ?>" placeholder="9xxxxxxxx" required>

        <label>Curso Pretendido:</label>
        <select name="curso_id" required>
            <option value="">-- Selecione o curso --</option>
            <?php 
            $cursos = $conn->query("SELECT * FROM cursos ORDER BY Nome");
            while($c = $cursos->fetch_assoc()):
                $selected = ($dados_atuais['curso_pretendido'] == $c['Id_cursos']) ? "selected" : "";
            ?>
                <option value="<?= $c['Id_cursos'] ?>" <?= $selected ?>><?= htmlspecialchars($c['Nome']) ?></option>
            <?php endwhile; ?>
        </select>

        <button type="submit" name="submeter_ficha" class="btn-submit">Submeter para Validação</button>
    </form>
</div>

</body>
</html>