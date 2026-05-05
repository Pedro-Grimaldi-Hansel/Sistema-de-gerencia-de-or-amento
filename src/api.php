<?php
// ============================================
// API PHP — ENDPOINTS PARA O PAINEL
// ============================================
// Todos os endpoints retornam JSON.
// O jQuery consome essa API via AJAX.
// ============================================

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once 'config.php';

$acao = $_GET['acao'] ?? $_POST['acao'] ?? '';

switch ($acao) {

    // ------------------------------------------
    // Retorna resumo de todos os setores
    // Usado pelas barras de progresso do painel
    // ------------------------------------------
    case 'resumo_setores':
        $pdo = getConexao();

        $sql = "
            SELECT
                s.id,
                s.nome,
                s.sigla,
                s.orcamento_total,
                COALESCE(SUM(d.valor), 0) AS total_gasto,
                (s.orcamento_total - COALESCE(SUM(d.valor), 0)) AS saldo_restante
            FROM setores s
            LEFT JOIN despesas d ON d.setor_id = s.id
            GROUP BY s.id, s.nome, s.sigla, s.orcamento_total
            ORDER BY s.nome ASC
        ";

        $stmt = $pdo->query($sql);
        $setores = $stmt->fetchAll();

        // Calcula percentual gasto para cada setor
        foreach ($setores as &$setor) {
            $setor['percentual_gasto'] = $setor['orcamento_total'] > 0
                ? round(($setor['total_gasto'] / $setor['orcamento_total']) * 100, 1)
                : 0;
        }

        echo json_encode(['sucesso' => true, 'dados' => $setores]);
        break;

    // ------------------------------------------
    // Retorna totais gerais para os cards do topo
    // ------------------------------------------
    case 'totais_gerais':
        $pdo = getConexao();

        $sql = "
            SELECT
                SUM(s.orcamento_total)              AS orcamento_global,
                COALESCE(SUM(d.valor), 0)           AS total_gasto_global,
                SUM(s.orcamento_total) - COALESCE(SUM(d.valor), 0) AS saldo_global,
                COUNT(DISTINCT s.id)                AS total_setores,
                COUNT(d.id)                         AS total_despesas
            FROM setores s
            LEFT JOIN despesas d ON d.setor_id = s.id
        ";

        $stmt = $pdo->query($sql);
        $totais = $stmt->fetch();

        $totais['percentual_global'] = $totais['orcamento_global'] > 0
            ? round(($totais['total_gasto_global'] / $totais['orcamento_global']) * 100, 1)
            : 0;

        echo json_encode(['sucesso' => true, 'dados' => $totais]);
        break;

    // ------------------------------------------
    // Retorna despesas de um setor específico
    // Usado no modal de detalhes
    // ------------------------------------------
    case 'despesas_setor':
        $setor_id = filter_input(INPUT_GET, 'setor_id', FILTER_VALIDATE_INT);

        if (!$setor_id) {
            echo json_encode(['sucesso' => false, 'erro' => 'setor_id inválido.']);
            break;
        }

        $pdo = getConexao();

        $sql = "
            SELECT
                d.id,
                d.descricao,
                d.categoria,
                d.valor,
                d.data_despesa,
                s.nome AS setor_nome
            FROM despesas d
            INNER JOIN setores s ON s.id = d.setor_id
            WHERE d.setor_id = :setor_id
            ORDER BY d.data_despesa DESC
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([':setor_id' => $setor_id]);
        $despesas = $stmt->fetchAll();

        echo json_encode(['sucesso' => true, 'dados' => $despesas]);
        break;

    // ------------------------------------------
    // Retorna gastos agrupados por categoria
    // Usado no gráfico de barras
    // ------------------------------------------
    case 'gastos_por_categoria':
        $pdo = getConexao();

        $sql = "
            SELECT
                categoria,
                SUM(valor) AS total
            FROM despesas
            GROUP BY categoria
            ORDER BY total DESC
        ";

        $stmt = $pdo->query($sql);
        $categorias = $stmt->fetchAll();

        echo json_encode(['sucesso' => true, 'dados' => $categorias]);
        break;

    // ------------------------------------------
    // Cadastra uma nova despesa (POST)
    // Chamado pelo formulário cadastro.php via AJAX
    // ------------------------------------------
    case 'cadastrar_despesa':
        // Coleta e sanitiza os dados recebidos via POST
        $setor_id    = filter_input(INPUT_POST, 'setor_id',    FILTER_VALIDATE_INT);
        $descricao   = trim(filter_input(INPUT_POST, 'descricao',  FILTER_SANITIZE_SPECIAL_CHARS));
        $categoria   = trim(filter_input(INPUT_POST, 'categoria',  FILTER_SANITIZE_SPECIAL_CHARS));
        $valor       = filter_input(INPUT_POST, 'valor',       FILTER_VALIDATE_FLOAT);
        $data        = trim(filter_input(INPUT_POST, 'data_despesa', FILTER_SANITIZE_SPECIAL_CHARS));

        // Validação no servidor (nunca confiar só no frontend)
        $erros = [];
        if (!$setor_id)                                     $erros[] = 'Setor inválido.';
        if (strlen($descricao) < 3)                         $erros[] = 'Descrição muito curta.';
        if (!in_array($categoria, ['Pessoal','Material','Serviços','Investimento','Outros'])) $erros[] = 'Categoria inválida.';
        if ($valor === false || $valor <= 0)                $erros[] = 'Valor inválido.';
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data))  $erros[] = 'Data inválida.';

        if (!empty($erros)) {
            http_response_code(422);
            echo json_encode(['sucesso' => false, 'erro' => implode(' ', $erros)]);
            break;
        }

        $pdo = getConexao();

        $sql = "
            INSERT INTO despesas (setor_id, descricao, categoria, valor, data_despesa)
            VALUES (:setor_id, :descricao, :categoria, :valor, :data_despesa)
        ";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':setor_id'    => $setor_id,
            ':descricao'   => $descricao,
            ':categoria'   => $categoria,
            ':valor'       => $valor,
            ':data_despesa'=> $data,
        ]);

        echo json_encode(['sucesso' => true, 'mensagem' => 'Despesa cadastrada com sucesso.']);
        break;

    default:
        http_response_code(400);
        echo json_encode(['sucesso' => false, 'erro' => 'Ação não reconhecida.']);
        break;
}