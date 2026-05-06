<?php
$paginaAtual = $paginaAtual ?? 'painel';
?>
<header>
    <div class="container">
        <div class="header-inner">

            <div class="logo">
                <div class="logo-icon">🏛️</div>
                <div>
                    <div class="logo-text">OrcamentoPúblico</div>
                    <div class="logo-sub">Sistema de Controle — Setor Público</div>
                </div>
            </div>

            <nav class="nav-links">
                <a href="index.php"    class="nav-link <?= $paginaAtual === 'painel'   ? 'active' : '' ?>">📊 Painel</a>
                <a href="despesa.php" class="nav-link <?= $paginaAtual === 'despesa' ? 'active' : '' ?>">➕ Nova Despesa</a>
            </nav>

            <div class="nav-usuario">
                <span class="nav-nome">👤 <?= htmlspecialchars($_SESSION['usuario_nome'] ?? '') ?></span>
                <a href="logout.php" class="nav-sair">Sair</a>
            </div>

        </div>
    </div>
</header>