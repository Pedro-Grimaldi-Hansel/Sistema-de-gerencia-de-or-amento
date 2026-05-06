<?php
require_once 'auth.php';
$paginaAtual = 'painel';
?>


<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Orçamento — Setor Público</title>

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

    <!-- Estilos próprios -->
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>

<?php $paginaAtual = 'painel'; include 'nav.php'; ?>

<!-- Botão atualizar (fora do header pra não conflitar com o nav) -->
<div class="container" style="padding-top: 20px; display:flex; justify-content:flex-end; gap:12px">
    <div class="header-badge">
        <span class="dot-live"></span>
        PAINEL ATIVO
    </div>
    <button class="btn-refresh" id="btn-refresh">
        <span class="refresh-icon" style="display:inline-block">↻</span>
        Atualizar
    </button>
</div>

<!-- ========== CONTEÚDO PRINCIPAL ========== -->
<main>
    <div class="container">

        <!-- Cards de Totais Gerais -->
        <p class="section-title">Visão geral</p>
        <div class="cards-grid" id="cards-totais">
            <div class="loading"><div class="spinner"></div>Carregando...</div>
        </div>

        <!-- Barras de Progresso por Setor -->
        <p class="section-title">Orçamento por setor — clique para ver despesas</p>
        <div class="setores-grid" id="setores-container">
            <div class="loading"><div class="spinner"></div>Carregando setores...</div>
        </div>

        <!-- Gráfico de barras por categoria -->
        <p class="section-title">Gastos por categoria</p>
        <div class="card categorias-section">
            <div id="categorias-container">
                <div class="loading"><div class="spinner"></div>Carregando categorias...</div>
            </div>
        </div>

    </div><!-- /container -->
</main>

<!-- ========== MODAL DE DESPESAS ========== -->
<div id="overlay" class="overlay">
    <div class="ex-modal">
        <div class="ex-modal-header">
            <span class="ex-modal-title" id="modal-title">Despesas do Setor</span>
            <button class="btn-fechar" id="btn-fechar">✕</button>
        </div>
        <div class="ex-modal-body" id="modal-body">
            <!-- Preenchido via jQuery AJAX -->
        </div>
    </div>
</div>

<!-- ========== SCRIPTS ========== -->
<!-- jQuery (CDN oficial) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Lógica do painel (nosso arquivo jQuery) -->
<script src="assets/painel.js"></script>

</body>
</html>