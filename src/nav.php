<?php
// ============================================
// nav.php — Navegação compartilhada
// Incluído em todas as páginas com: include 'nav.php'
// A variável $paginaAtual define qual aba fica ativa
// ============================================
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
                <a href="index.php"    class="nav-link <?= $paginaAtual === 'painel'   ? 'active' : '' ?>">
                    📊 Painel
                </a>
                <a href="cadastro.php" class="nav-link <?= $paginaAtual === 'cadastro' ? 'active' : '' ?>">
                    ➕ Nova Despesa
                </a>
            </nav>

        </div>
    </div>
</header>