// =============================================
// SISTEMA DE CONTROLE DE ORÇAMENTO PÚBLICO
// assets/js/main.js — jQuery + AJAX
// =============================================
// Este arquivo é responsável por TODA a
// interatividade do painel. Ele:
//  1. Faz chamadas AJAX para api.php
//  2. Atualiza o DOM com os dados recebidos
//  3. Anima as barras de progresso
//  4. Controla o modal de detalhes
// =============================================

$(document).ready(function () {

    // ------------------------------------------
    // INICIALIZAÇÃO
    // Carrega todos os dados quando a página abre
    // ------------------------------------------
    carregarTotaisGerais();
    carregarResumoSetores();
    carregarGraficoCategoria();

    // Botão de atualizar painel
    $('#btn-refresh').on('click', function () {
        const $icon = $(this).find('.refresh-icon');
        $icon.css('animation', 'spin 0.7s linear infinite');

        // Recarrega tudo
        carregarTotaisGerais();
        carregarResumoSetores();
        carregarGraficoCategoria();

        setTimeout(function () {
            $icon.css('animation', '');
        }, 1000);
    });

    // ------------------------------------------
    // FUNÇÃO: Carrega os cards de totais gerais
    // Endpoint: api.php?acao=totais_gerais
    // ------------------------------------------
    function carregarTotaisGerais() {
        $('#cards-totais').html(loadingHtml('Carregando totais...'));

        $.ajax({
            url: 'api.php',
            method: 'GET',
            data: { acao: 'totais_gerais' },
            dataType: 'json',
            success: function (resposta) {
                if (!resposta.sucesso) return;

                const d = resposta.dados;

                const html = `
                    <div class="card" style="--card-accent: #3b82f6">
                        <div class="card-label">Orçamento Global</div>
                        <div class="card-value">${formatarMoeda(d.orcamento_global)}</div>
                        <div class="card-sub">${d.total_setores} setores cadastrados</div>
                    </div>
                    <div class="card" style="--card-accent: #f87171">
                        <div class="card-label">Total Gasto</div>
                        <div class="card-value danger">${formatarMoeda(d.total_gasto_global)}</div>
                        <div class="card-sub">${d.percentual_global}% do orçamento utilizado</div>
                    </div>
                    <div class="card" style="--card-accent: #34d399">
                        <div class="card-label">Saldo Disponível</div>
                        <div class="card-value success">${formatarMoeda(d.saldo_global)}</div>
                        <div class="card-sub">Disponível para uso</div>
                    </div>
                    <div class="card" style="--card-accent: #fbbf24">
                        <div class="card-label">Total de Despesas</div>
                        <div class="card-value warning">${d.total_despesas}</div>
                        <div class="card-sub">Lançamentos registrados</div>
                    </div>
                `;

                $('#cards-totais').html(html);
            },
            error: function () {
                $('#cards-totais').html('<p style="color:#f87171; padding:20px;">Erro ao carregar totais.</p>');
            }
        });
    }

    // ------------------------------------------
    // FUNÇÃO: Carrega as barras de progresso
    // Endpoint: api.php?acao=resumo_setores
    // ------------------------------------------
    function carregarResumoSetores() {
        $('#setores-container').html(loadingHtml('Carregando setores...'));

        $.ajax({
            url: 'api.php',
            method: 'GET',
            data: { acao: 'resumo_setores' },
            dataType: 'json',
            success: function (resposta) {
                if (!resposta.sucesso) return;

                let html = '';

                $.each(resposta.dados, function (i, setor) {
                    const classeBar = setor.percentual_gasto >= 90 ? 'critico'
                                    : setor.percentual_gasto >= 70 ? 'alerta'
                                    : 'ok';

                    html += `
                        <div class="setor-card" data-id="${setor.id}" data-nome="${setor.nome}">
                            <div class="setor-header">
                                <span class="setor-nome">${setor.nome}</span>
                                <span class="setor-sigla">${setor.sigla}</span>
                            </div>
                            <div class="setor-valores">
                                <span class="setor-gasto">▲ ${formatarMoeda(setor.total_gasto)}</span>
                                <span class="setor-saldo">▼ ${formatarMoeda(setor.saldo_restante)}</span>
                            </div>
                            <div class="progress-track">
                                <div class="progress-bar ${classeBar}" data-pct="${setor.percentual_gasto}"></div>
                            </div>
                            <div class="progress-legenda">
                                <span>Orçamento: ${formatarMoeda(setor.orcamento_total)}</span>
                                <span class="pct">${setor.percentual_gasto}% usado</span>
                            </div>
                        </div>
                    `;
                });

                $('#setores-container').html(html);

                // Anima as barras após inserir no DOM
                // Pequeno delay para garantir que o CSS transition funcione
                setTimeout(function () {
                    $('.progress-bar').each(function () {
                        const pct = $(this).data('pct');
                        $(this).css('width', pct + '%');
                    });
                }, 100);

                // Clique no card abre o modal de despesas
                $('.setor-card').on('click', function () {
                    const id   = $(this).data('id');
                    const nome = $(this).data('nome');
                    abrirModalDespesas(id, nome);
                });
            },
            error: function () {
                $('#setores-container').html('<p style="color:#f87171; padding:20px;">Erro ao carregar setores.</p>');
            }
        });
    }

    // ------------------------------------------
    // FUNÇÃO: Carrega gráfico de barras por categoria
    // Endpoint: api.php?acao=gastos_por_categoria
    // ------------------------------------------
    function carregarGraficoCategoria() {
        $('#categorias-container').html(loadingHtml('Carregando categorias...'));

        $.ajax({
            url: 'api.php',
            method: 'GET',
            data: { acao: 'gastos_por_categoria' },
            dataType: 'json',
            success: function (resposta) {
                if (!resposta.sucesso) return;

                const dados = resposta.dados;
                if (!dados.length) {
                    $('#categorias-container').html('<p style="color: #64748b; padding: 20px;">Nenhuma despesa encontrada.</p>');
                    return;
                }

                // Maior valor para calcular percentual relativo das barras
                const maximo = Math.max(...dados.map(d => parseFloat(d.total)));
                let html = '<div class="bar-chart">';

                $.each(dados, function (i, item) {
                    const pct = ((item.total / maximo) * 100).toFixed(1);
                    html += `
                        <div class="bar-row">
                            <div class="bar-label">${item.categoria}</div>
                            <div class="bar-track">
                                <div class="bar-fill" data-pct="${pct}"></div>
                            </div>
                            <div class="bar-value">${formatarMoeda(item.total)}</div>
                        </div>
                    `;
                });

                html += '</div>';
                $('#categorias-container').html(html);

                // Anima as barras
                setTimeout(function () {
                    $('.bar-fill').each(function () {
                        $(this).css('width', $(this).data('pct') + '%');
                    });
                }, 100);
            },
            error: function () {
                $('#categorias-container').html('<p style="color:#f87171">Erro ao carregar categorias.</p>');
            }
        });
    }

    // ------------------------------------------
    // FUNÇÃO: Abre modal com despesas do setor
    // Endpoint: api.php?acao=despesas_setor&setor_id=X
    // ------------------------------------------
    function abrirModalDespesas(setorId, setorNome) {
        $('#modal-title').text('Despesas — ' + setorNome);
        $('#modal-body').html(loadingHtml('Carregando despesas...'));

        // Exibe a overlay e o modal
        $('#overlay').fadeIn(200);

        $.ajax({
            url: 'api.php',
            method: 'GET',
            data: { acao: 'despesas_setor', setor_id: setorId },
            dataType: 'json',
            success: function (resposta) {
                if (!resposta.sucesso) return;

                const despesas = resposta.dados;

                if (!despesas.length) {
                    $('#modal-body').html('<p style="color: #64748b; text-align: center; padding: 30px;">Nenhuma despesa registrada neste setor.</p>');
                    return;
                }

                let html = `
                    <table class="tabela">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Descrição</th>
                                <th>Categoria</th>
                                <th style="text-align:right">Valor</th>
                            </tr>
                        </thead>
                        <tbody>
                `;

                $.each(despesas, function (i, d) {
                    html += `
                        <tr>
                            <td style="color:#64748b; font-family: var(--mono); white-space:nowrap">${formatarData(d.data_despesa)}</td>
                            <td>${d.descricao}</td>
                            <td><span class="badge-categoria">${d.categoria}</span></td>
                            <td style="text-align:right; font-family: var(--mono); color: #f87171">${formatarMoeda(d.valor)}</td>
                        </tr>
                    `;
                });

                html += '</tbody></table>';
                $('#modal-body').html(html);
            },
            error: function () {
                $('#modal-body').html('<p style="color:#f87171">Erro ao carregar despesas.</p>');
            }
        });
    }

    // Fecha o modal ao clicar em fechar ou na overlay
    $('#btn-fechar, #overlay').on('click', function (e) {
        if (e.target === this) {
            $('#overlay').fadeOut(200);
        }
    });

    // Impede que clique dentro do modal feche a overlay
    $('.modal').on('click', function (e) {
        e.stopPropagation();
    });

    // ------------------------------------------
    // HELPERS
    // ------------------------------------------

    function formatarMoeda(valor) {
        return 'R$ ' + parseFloat(valor).toLocaleString('pt-BR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function formatarData(dataStr) {
        const partes = dataStr.split('-');
        return partes[2] + '/' + partes[1] + '/' + partes[0];
    }

    function loadingHtml(msg) {
        return `<div class="loading"><div class="spinner"></div>${msg}</div>`;
    }

});