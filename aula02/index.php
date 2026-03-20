<?php
session_start();
require_once 'config.php';

// 1. PROTEÇÃO DE ACESSO: Se não houver sessão, volta ao login
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$nome_usuario = $_SESSION['user_nome'];

// Normalizar o tipo: remove espaços e força minúsculas
$tipo = strtolower(trim($_SESSION['user_tipo'])); 

// 2. SISTEMA DE MENSAGENS (Feedback visual)
$mensagem = $_SESSION['mensagem'] ?? "";
$tipo_msg = $_SESSION['tipo_msg'] ?? "";
unset($_SESSION['mensagem'], $_SESSION['tipo_msg']);
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Académico IPCA</title>
    <style>
        :root {
            --primary: #1a73e8;
            --bg: #f8f9fa;
            --white: #ffffff;
            --text: #202124;
            --shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        body { font-family: 'Segoe UI', system-ui, sans-serif; background: var(--bg); margin: 0; color: var(--text); }
        
        /* Navbar Estilo IPCA */
        .navbar { background: var(--white); padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 1px 3px rgba(0,0,0,0.1); border-bottom: 3px solid var(--primary); }
        .navbar-brand { font-size: 1.4rem; font-weight: bold; color: var(--primary); }
        .user-info { display: flex; align-items: center; gap: 15px; }
        .badge { background: #e8f0fe; color: var(--primary); padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; text-transform: uppercase; }
        .logout-btn { color: #d93025; text-decoration: none; font-weight: 600; font-size: 0.9rem; border: 1px solid #d93025; padding: 5px 10px; border-radius: 5px; }
        .logout-btn:hover { background: #d93025; color: white; }

        /* Layout */
        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 25px; }
        
        /* Cards */
        .card { background: var(--white); border-radius: 12px; padding: 25px; box-shadow: var(--shadow); border: 1px solid #e0e0e0; display: flex; flex-direction: column; justify-content: space-between; }
        .card h3 { margin-top: 0; color: var(--primary); font-size: 1.2rem; }
        .card p { font-size: 0.95rem; color: #5f6368; line-height: 1.5; flex-grow: 1; }
        
        .btn { display: block; background: var(--primary); color: white; text-decoration: none; padding: 12px; border-radius: 8px; text-align: center; font-weight: 600; transition: 0.3s; }
        .btn:hover { background: #1765cc; transform: translateY(-2px); }

        /* Alertas */
        .alert { padding: 15px; border-radius: 8px; margin-bottom: 30px; text-align: center; font-weight: 500; }
        .alert-success { background: #e6f4ea; color: #188038; border: 1px solid #ceead6; }
        .alert-error { background: #fce8e6; color: #d93025; border: 1px solid #fad2cf; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="navbar-brand">🎓 Serviços Académicos</div>
        <div class="user-info">
            <span class="badge"><?= htmlspecialchars($tipo) ?></span>
            <span>Olá, <strong><?= htmlspecialchars($nome_usuario) ?></strong></span>
            <a href="logout.php" class="logout-btn">Sair</a>
        </div>
    </nav>

    <div class="container">
        
        <?php if($mensagem): ?>
            <div class="alert alert-<?= $tipo_msg ?>"><?= $mensagem ?></div>
        <?php endif; ?>

        <header style="margin-bottom: 40px;">
            <h1 style="margin:0;">Painel de Controlo</h1>
            <p style="color: #666;">Bem-vindo ao sistema de gestão pedagógica. Selecione a operação pretendida:</p>
        </header>

        <div class="grid">

            <?php if ($tipo == 'aluno'): ?>
                <div class="card">
                    <h3>📝 Minha Ficha de Aluno</h3>
                    <p>Preencha os seus dados pessoais, contactos e faça o upload da sua fotografia oficial para validação do Gestor Pedagógico.</p>
                    <a href="ficha_aluno.php" class="btn">Gerir Ficha</a>
                </div>
                <div class="card">
                    <h3>✉️ Pedido de Matrícula</h3>
                    <p>Submeta o seu pedido de inscrição num curso e acompanhe em tempo real o estado da sua aprovação.</p>
                    <a href="pedido_matricula.php" class="btn">Solicitar Matrícula</a>
                </div>
            <?php endif; ?>

            <?php if (in_array($tipo, ['gestor', 'gestório', 'admin'])): ?>
                <div class="card">
                    <h3>🏗️ Cursos e Planos</h3>
                    <p>Gestão de Unidades Curriculares, configuração de anos letivos e semestres no Plano de Estudos.</p>
                    <a href="gestao_planos.php" class="btn">Configurar Estrutura</a>
                </div>
                <div class="card">
                    <h3>🔍 Validação de Fichas</h3>
                    <p>Analise as fichas submetidas pelos alunos, verifique as fotografias e emita pareceres (Aprovar/Rejeitar).</p>
                    <a href="validar_fichas.php" class="btn">Validar Alunos</a>
                </div>
            <?php endif; ?>

            <?php if (in_array($tipo, ['funcionario', 'funcionário', 'serviços', 'staff', 'admin'])): ?>
                <div class="card">
                    <h3>✅ Gestão de Matrículas</h3>
                    <p>Validar ou rejeitar pedidos de inscrição de alunos com registo de observações e auditoria.</p>
                    <a href="validar_matriculas.php" class="btn">Ver Pedidos</a>
                </div>
                <div class="card">
                    <h3>📑 Pautas de Avaliação</h3>
                    <p>Criar pautas por UC/Época e proceder ao lançamento de notas finais dos alunos elegíveis.</p>
                    <a href="gestao_pautas.php" class="btn">Gerir Notas</a>
                </div>
            <?php endif; ?>

        </div>
    </div>

</body>
</html>