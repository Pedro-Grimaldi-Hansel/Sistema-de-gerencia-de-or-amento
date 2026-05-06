<?php
// Se já estiver logado, vai direto pro painel
session_start();
if (!empty($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

require_once 'config.php';

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
    $senha = $_POST['senha'] ?? '';

    if (empty($email) || empty($senha)) {
        $erro = 'Preencha e-mail e senha.';
    } else { 
        $pdo  = getConexao();
        $stmt = $pdo->prepare("SELECT id, nome, senha_hash FROM usuarios WHERE email = :email AND ativo = TRUE");
        $stmt->execute([':email' => $email]);
        $usuario = $stmt->fetch();

        // password_verify() compara a senha digitada com o hash bcrypt do banco
        if ($usuario && $senha === $usuario['senha_hash']) {
            // Login correto — inicia a sessãos
            $_SESSION['usuario_id']   = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];

            header('Location: index.php');
            exit;
        } else {
            $erro = 'E-mail ou senha incorretos.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — OrcamentoPúblico</title>
    <link rel="stylesheet" href="assets/styles.css">
    <style>
        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: var(--bg);
        }

        .login-wrap {
            width: 100%;
            max-width: 400px;
            padding: 0 24px;
        }

        .login-logo {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-icon {
            font-size: 40px;
            display: block;
            margin-bottom: 12px;
        }

        .login-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--text);
        }

        .login-sub {
            font-size: 12px;
            color: var(--text-muted);
            font-family: var(--mono);
            margin-top: 4px;
        }

        .login-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 32px;
        }

        .login-card .campo { margin-bottom: 20px; }

        .btn-login {
            width: 100%;
            background: var(--accent);
            border: none;
            color: #fff;
            padding: 12px;
            border-radius: 8px;
            font-size: 15px;
            font-family: var(--sans);
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.15s;
            margin-top: 8px;
        }

        .btn-login:hover    { opacity: 0.85; }
        .btn-login:disabled { opacity: 0.5; cursor: not-allowed; }

        .login-erro {
            background: rgba(248,113,113,0.08);
            border: 1px solid rgba(248,113,113,0.3);
            color: var(--danger);
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .login-hint {
            text-align: center;
            margin-top: 20px;
            font-size: 11px;
            font-family: var(--mono);
            color: var(--text-muted);
        }
    </style>
</head>
<body>

<div class="login-wrap">

    <div class="login-logo">
        <span class="login-icon">🏛️</span>
        <div class="login-title">OrcamentoPúblico</div>
        <div class="login-sub">Sistema de Controle — Setor Público</div>
    </div>

    <div class="login-card">

        <?php if ($erro): ?>
            <div class="login-erro">⚠️ <?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">

            <div class="campo">
                <label class="campo-label" for="email">E-mail</label>
                <input type="email" id="email" name="email" class="campo-input"
                       placeholder="seu@email.com"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       autocomplete="email" required>
            </div>

            <div class="campo">
                <label class="campo-label" for="senha">Senha</label>
                <input type="password" id="senha" name="senha" class="campo-input"
                       placeholder="••••••••"
                       autocomplete="current-password" required>
            </div>

            <button type="submit" class="btn-login">Entrar</button>

        </form>

    </div>

</div>

</body>
</html>
