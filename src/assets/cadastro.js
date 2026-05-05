// =============================================
// cadastro.js — jQuery para o formulário
// =============================================
// Responsabilidades:
//  1. Carregar setores via AJAX (dropdown)
//  2. Validar campos em tempo real
//  3. Mostrar preview do impacto no orçamento
//  4. Enviar o formulário via AJAX (sem recarregar)
//  5. Redirecionar ao painel após sucesso
// =============================================

$(document).ready(function () {

    // Define a data de hoje como padrão no campo de data
    const hoje = new Date().toISOString().split('T')[0];
    $('#data_despesa').val(hoje);

    // ------------------------------------------
    // 1. Carrega setores no dropdown via AJAX
    // ------------------------------------------
    $.ajax({
        url: 'api.php',
        method: 'GET',
        data: { acao: 'resumo_setores' },
        dataType: 'json',
        success: function (resposta) {
            if (!resposta.sucesso) return;

            let options = '<option value="">Selecione o setor...</option>';

            $.each(resposta.dados, function (i, setor) {
                const saldo = parseFloat(setor.saldo_restante);
                const saldoFormatado = formatarMoeda(saldo);

                options += `<option value="${setor.id}"
                    data-orcamento="${setor.orcamento_total}"
                    data-gasto="${setor.total_gasto}"
                    data-saldo="${saldo}"
                    data-nome="${setor.nome}">
                    ${setor.nome} (${setor.sigla}) — Saldo: ${saldoFormatado}
                </option>`;
            });

            $('#setor_id').html(options);
        },
        error: function () {
            $('#setor_id').html('<option value="">Erro ao carregar setores</option>');
        }
    });

    // ------------------------------------------
    // 2. Preview do impacto ao mudar valor/setor
    // ------------------------------------------
    function atualizarPreview() {
        const $setor    = $('#setor_id option:selected');
        const valorStr  = $('#valor').val().replace(',', '.');
        const valor     = parseFloat(valorStr);
        const saldo     = parseFloat($setor.data('saldo'));
        const nomeSetor = $setor.data('nome');

        if (!nomeSetor || isNaN(valor) || valor <= 0) {
            $('#preview-orcamento').hide();
            return;
        }

        const novoSaldo = saldo - valor;
        const $preview  = $('#preview-orcamento');
        const $texto    = $('#preview-texto');

        if (novoSaldo < 0) {
            $preview.attr('class', 'preview-box preview-danger');
            $texto.html(`⚠️ <strong>Saldo insuficiente!</strong> Esta despesa excede o saldo de ${formatarMoeda(saldo)} em ${formatarMoeda(Math.abs(novoSaldo))}.`);
        } else if (novoSaldo / parseFloat($setor.data('orcamento')) < 0.1) {
            $preview.attr('class', 'preview-box preview-warning');
            $texto.html(`🟡 Após este lançamento o saldo de <strong>${nomeSetor}</strong> ficará em apenas <strong>${formatarMoeda(novoSaldo)}</strong>.`);
        } else {
            $preview.attr('class', 'preview-box preview-ok');
            $texto.html(`✅ Saldo restante após o lançamento: <strong>${formatarMoeda(novoSaldo)}</strong>`);
        }

        $preview.show();
    }

    $('#setor_id, #valor').on('change input', atualizarPreview);

    // ------------------------------------------
    // 3. Validação em tempo real por campo
    // ------------------------------------------
    $('#descricao').on('input', function () {
        const val = $(this).val().trim();
        mostrarErro('descricao', val.length < 3 ? 'Descrição muito curta.' : '');
    });

    $('#valor').on('input', function () {
        const val = parseFloat($(this).val().replace(',', '.'));
        mostrarErro('valor', isNaN(val) || val <= 0 ? 'Informe um valor válido maior que zero.' : '');
    });

    // ------------------------------------------
    // 4. Submit via AJAX
    // ------------------------------------------
    $('#btn-salvar').on('click', function () {

        // Coleta e valida todos os campos
        const setor_id    = $('#setor_id').val();
        const descricao   = $('#descricao').val().trim();
        const categoria   = $('#categoria').val();
        const valor       = $('#valor').val().replace(',', '.');
        const data        = $('#data_despesa').val();

        let valido = true;

        if (!setor_id) {
            mostrarErro('setor', 'Selecione um setor.');
            valido = false;
        } else {
            mostrarErro('setor', '');
        }

        if (descricao.length < 3) {
            mostrarErro('descricao', 'Informe uma descrição com pelo menos 3 caracteres.');
            valido = false;
        } else {
            mostrarErro('descricao', '');
        }

        if (!categoria) {
            mostrarErro('categoria', 'Selecione uma categoria.');
            valido = false;
        } else {
            mostrarErro('categoria', '');
        }

        if (isNaN(parseFloat(valor)) || parseFloat(valor) <= 0) {
            mostrarErro('valor', 'Informe um valor válido maior que zero.');
            valido = false;
        } else {
            mostrarErro('valor', '');
        }

        if (!data) {
            mostrarErro('data', 'Informe a data da despesa.');
            valido = false;
        } else {
            mostrarErro('data', '');
        }

        if (!valido) return;

        // Mostra feedback de salvando
        $('#btn-salvar').prop('disabled', true);
        $('#salvando').show();
        $('#feedback').hide();

        // Envia para a API via AJAX POST
        $.ajax({
            url: 'api.php',
            method: 'POST',
            data: {
                acao:        'cadastrar_despesa',
                setor_id:    setor_id,
                descricao:   descricao,
                categoria:   categoria,
                valor:       valor,
                data_despesa: data
            },
            dataType: 'json',
            success: function (resposta) {
                $('#salvando').hide();
                $('#btn-salvar').prop('disabled', false);

                if (resposta.sucesso) {
                    // Mostra mensagem de sucesso
                    mostrarFeedback('sucesso', '✅ Despesa registrada com sucesso! Redirecionando para o painel...');

                    // Aguarda 1.5s e redireciona para o painel
                    // O painel vai recarregar os dados automaticamente e
                    // o usuário verá o impacto da despesa nas barras de progresso
                    setTimeout(function () {
                        window.location.href = 'index.php';
                    }, 1500);
                } else {
                    mostrarFeedback('erro', '❌ Erro: ' + (resposta.erro || 'Falha ao salvar.'));
                }
            },
            error: function () {
                $('#salvando').hide();
                $('#btn-salvar').prop('disabled', false);
                mostrarFeedback('erro', '❌ Erro de conexão. Tente novamente.');
            }
        });
    });

    // ------------------------------------------
    // HELPERS
    // ------------------------------------------

    function mostrarErro(campo, msg) {
        $('#erro-' + campo).text(msg);
    }

    function mostrarFeedback(tipo, msg) {
        const classe = tipo === 'sucesso' ? 'feedback-sucesso' : 'feedback-erro';
        $('#feedback').attr('class', 'feedback-box ' + classe).html(msg).show();
        $('html, body').animate({ scrollTop: 0 }, 300);
    }

    function formatarMoeda(valor) {
        return 'R$ ' + parseFloat(valor).toLocaleString('pt-BR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }
});