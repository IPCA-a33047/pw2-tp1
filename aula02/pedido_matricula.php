<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_tipo'] !== 'aluno') {
    header("Location: index.php"); exit();
}

$user_id = (int)$_SESSION['user_id'];
$mensagem = "";

// Verificar se já tem ficha aprovada (Requisito para matrícula)
$stmt_ficha = $conn->prepare("SELECT estado, curso_pretendido FROM fichas_aluno WHERE utilizador_id = ?");
$stmt_ficha->bind_param("i", $user_id);
$stmt_ficha->execute();
$ficha = $stmt_ficha->get_result()->fetch_assoc();

if (isset($_POST['pedir_matricula'])) {
    if (!$ficha || $ficha['estado'] !== 'Aprovada') {
        $mensagem = "Erro: A tua ficha de aluno deve estar 'Aprovada' antes de pedires matrícula.";
    } else {
        $curso_id = $ficha['curso_pretendido'];
        $ano_letivo = "2025/2026";
        
        $stmt = $conn->prepare("INSERT INTO pedidos_matricula (aluno_id, curso_id, ano_letivo, estado) VALUES (?, ?, ?, 'Pendente')");
        $stmt->bind_param("iis", $user_id, $curso_id, $ano_letivo);
        
        if($stmt->execute()) {
            $_SESSION['mensagem'] = "Pedido de matrícula submetido!";
            $_SESSION['tipo_msg'] = "success";
            header("Location: index.php"); exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Matrícula - IPCA</title>
    <style>
        body { font-family: sans-serif; background: #f4f7f6; padding: 50px; text-align: center; }
        .card { background: white; padding: 30px; border-radius: 10px; display: inline-block; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .btn { background: #1a73e8; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        .error { color: #d93025; background: #fce8e6; padding: 10px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Solicitar Matrícula Oficial</h2>
        <?php if($mensagem) echo "<p class='error'>$mensagem</p>"; ?>
        <p>Ao clicar abaixo, irá solicitar a inscrição no curso definido na sua ficha.</p>
        <form method="POST">
            <button type="submit" name="pedir_matricula" class="btn">Confirmar Pedido de Matrícula</button>
        </form>
        <br><a href="index.php">Voltar</a>
    </div>
</body>
</html>