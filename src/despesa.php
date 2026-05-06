<?php
require_once 'auth.php';
$paginaAtual = 'cadastro';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nova Despesa — OrcamentoPúblico</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/styles.css">
</head>
<body>

<?php
include 'nav.php';
?>

<main>
    <div class="container">

        <p class="section-title" style="margin-top: 32px">Nova despesa</p>

        <div class="form-card">

            <!-- Feedback de sucesso/erro (preenchido via jQuery) -->
            <div id="feedback" style="display:none"></div>

            <div class="form-grid">

                <!-- Setor -->
                <div class="campo campo-full">
                    <label class="campo-label" for="setor_id">Setor</label>
                    <select id="setor_id" class="campo-input">
                        <option value="">Carregando setores...</option>
                    </select>
                    <span class="campo-erro" id="erro-setor"></span>
                </div>

                <!-- Descrição -->
                <div class="campo campo-full">
                    <label class="campo-label" for="descricao">Descrição da Despesa</label>
                    <input type="text" id="descricao" class="campo-input"
                           placeholder="Ex: Compra de material de escritório">
                    <span class="campo-erro" id="erro-descricao"></span>
                </div>

                <!-- Categoria -->
                <div class="campo">
                    <label class="campo-label" for="categoria">Categoria</label>
                    <select id="categoria" class="campo-input">
                        <option value="">Selecione...</option>
                        <option value="Pessoal">Pessoal</option>
                        <option value="Material">Material</option>
                        <option value="Serviços">Serviços</option>
                        <option value="Investimento">Investimento</option>
                        <option value="Outros">Outros</option>
                    </select>
                    <span class="campo-erro" id="erro-categoria"></span>
                </div>

                <!-- Data -->
                <div class="campo">
                    <label class="campo-label" for="data_despesa">Data da Despesa</label>
                    <input type="date" id="data_despesa" class="campo-input">
                    <span class="campo-erro" id="erro-data"></span>
                </div>

                <!-- Valor -->
                <div class="campo campo-full">
                    <label class="campo-label" for="valor">Valor (R$)</label>
                    <input type="text" id="valor" class="campo-input"
                           placeholder="0,00" inputmode="decimal">
                    <span class="campo-erro" id="erro-valor"></span>

                    <!-- Preview do impacto no orçamento (aparece ao selecionar setor + valor) -->
                    <div id="preview-orcamento" style="display:none" class="preview-box">
                        <span id="preview-texto"></span>
                    </div>
                </div>

            </div><!-- /form-grid -->

            <!-- Botão submit -->
            <div style="margin-top: 28px; display:flex; gap: 12px; align-items:center">
                <button id="btn-salvar" class="btn-salvar">
                    ➕ Registrar Despesa
                </button>
                <a href="index.php" class="btn-cancelar">Cancelar</a>
                <span id="salvando" style="display:none; color: var(--text-muted); font-family: var(--mono); font-size:13px">
                    <span class="spinner" style="display:inline-block; vertical-align:middle; margin-right:6px"></span>
                    Salvando...
                </span>
            </div>

        </div><!-- /form-card -->

    </div>
</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/despesa.js"></script>

</body>
</html>