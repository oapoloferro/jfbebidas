<?php
/**
 * ApoloHistoricoInsights
 * Endpoint interno para Top 5 Vendedores e Top 5 Produtos do Histórico.
 */

class ApoloHistoricoInsights
{
    private static function conn()
    {
        if (!class_exists('Database')) {
            return null;
        }

        try {
            return (new Database())->connect();
        } catch (Throwable $e) {
            return null;
        }
    }

    private static function tableExists($conn, string $table): bool
    {
        $safe = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
        $q = @mysqli_query($conn, "SHOW TABLES LIKE '" . mysqli_real_escape_string($conn, $safe) . "'");
        return $q && mysqli_num_rows($q) > 0;
    }

    private static function columns($conn, string $table): array
    {
        static $cache = [];

        if (isset($cache[$table])) {
            return $cache[$table];
        }

        $safe = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
        $q = @mysqli_query($conn, "SHOW COLUMNS FROM `{$safe}`");

        $cols = [];
        if ($q) {
            while ($row = mysqli_fetch_assoc($q)) {
                if (!empty($row['Field'])) {
                    $cols[] = $row['Field'];
                }
            }
        }

        $cache[$table] = $cols;
        return $cols;
    }

    private static function pickColumn($conn, string $table, array $candidates): ?string
    {
        $cols = self::columns($conn, $table);
        $map = array_flip($cols);

        foreach ($candidates as $candidate) {
            if (isset($map[$candidate])) {
                return $candidate;
            }
        }

        return null;
    }

    private static function escId(?string $identifier): ?string
    {
        if ($identifier === null || $identifier === '') {
            return null;
        }

        return preg_replace('/[^a-zA-Z0-9_]/', '', $identifier);
    }

    private static function money($value): string
    {
        $n = is_numeric($value) ? (float)$value : 0.0;
        return 'R$ ' . number_format($n, 2, ',', '.');
    }

    private static function applyPeriodWhere($conn, string $table, ?string $dateCol): string
    {
        if ($dateCol === null) {
            return '';
        }

        $dateCol = self::escId($dateCol);
        $periodo = (string)($_GET['periodo'] ?? $_GET['range'] ?? 'todos');
        $inicio = trim((string)($_GET['inicio'] ?? $_GET['data_inicio'] ?? $_GET['de'] ?? ''));
        $fim = trim((string)($_GET['fim'] ?? $_GET['data_fim'] ?? $_GET['ate'] ?? $_GET['até'] ?? ''));

        if ($inicio !== '' && $fim !== '') {
            $inicioEsc = mysqli_real_escape_string($conn, $inicio);
            $fimEsc = mysqli_real_escape_string($conn, $fim);
            return " WHERE DATE(`{$dateCol}`) BETWEEN '{$inicioEsc}' AND '{$fimEsc}' ";
        }

        if ($inicio !== '') {
            $inicioEsc = mysqli_real_escape_string($conn, $inicio);
            return " WHERE DATE(`{$dateCol}`) >= '{$inicioEsc}' ";
        }

        if ($fim !== '') {
            $fimEsc = mysqli_real_escape_string($conn, $fim);
            return " WHERE DATE(`{$dateCol}`) <= '{$fimEsc}' ";
        }

        switch ($periodo) {
            case 'hoje':
            case 'dia':
                return " WHERE DATE(`{$dateCol}`)=CURDATE() ";
            case 'mes':
            case 'mês':
            case 'mensal':
                return " WHERE YEAR(`{$dateCol}`)=YEAR(CURDATE()) AND MONTH(`{$dateCol}`)=MONTH(CURDATE()) ";
            case 'ano':
            case 'anual':
                return " WHERE YEAR(`{$dateCol}`)=YEAR(CURDATE()) ";
            default:
                return '';
        }
    }

    private static function topVendedores($conn): array
    {
        if (!self::tableExists($conn, 'vendas')) {
            return [];
        }

        $valorCol = self::pickColumn($conn, 'vendas', ['valor_total', 'valor_final', 'total', 'valor', 'total_venda', 'receita_bruta']);
        $dateCol = self::pickColumn($conn, 'vendas', ['created_at', 'data', 'data_venda', 'dt_venda', 'criado_em']);
        $usuarioIdCol = self::pickColumn($conn, 'vendas', ['usuario_id', 'vendedor_id', 'operador_id', 'id_usuario', 'id_vendedor']);
        $usuarioNomeCol = self::pickColumn($conn, 'vendas', ['usuario_nome', 'vendedor_nome', 'operador', 'nome_usuario', 'atendente']);

        $valorExpr = $valorCol ? "COALESCE(SUM(v.`" . self::escId($valorCol) . "`),0)" : "0";
        $where = self::applyPeriodWhere($conn, 'vendas', $dateCol);

        $sql = '';

        if ($usuarioIdCol && self::tableExists($conn, 'usuarios')) {
            $uNome = self::pickColumn($conn, 'usuarios', ['nome', 'usuario', 'name']);
            $uId = self::pickColumn($conn, 'usuarios', ['id']);
            if ($uNome && $uId) {
                $sql = "
                    SELECT COALESCE(u.`" . self::escId($uNome) . "`, CONCAT('Usuário #', v.`" . self::escId($usuarioIdCol) . "`)) AS nome,
                           COUNT(*) AS qtd,
                           {$valorExpr} AS total
                    FROM vendas v
                    LEFT JOIN usuarios u ON u.`" . self::escId($uId) . "` = v.`" . self::escId($usuarioIdCol) . "`
                    {$where}
                    GROUP BY nome
                    ORDER BY total DESC, qtd DESC
                    LIMIT 5
                ";
            }
        }

        if ($sql === '' && $usuarioNomeCol) {
            $col = self::escId($usuarioNomeCol);
            $sql = "
                SELECT COALESCE(NULLIF(v.`{$col}`, ''), 'Operador') AS nome,
                       COUNT(*) AS qtd,
                       {$valorExpr} AS total
                FROM vendas v
                {$where}
                GROUP BY nome
                ORDER BY total DESC, qtd DESC
                LIMIT 5
            ";
        }

        if ($sql === '') {
            $sql = "
                SELECT 'Operador' AS nome,
                       COUNT(*) AS qtd,
                       {$valorExpr} AS total
                FROM vendas v
                {$where}
                LIMIT 5
            ";
        }

        $q = @mysqli_query($conn, $sql);
        if (!$q) {
            return [];
        }

        $out = [];
        while ($row = mysqli_fetch_assoc($q)) {
            $out[] = [
                'nome' => (string)($row['nome'] ?? 'Operador'),
                'qtd' => (int)($row['qtd'] ?? 0),
                'total' => self::money($row['total'] ?? 0),
                'total_num' => (float)($row['total'] ?? 0),
            ];
        }

        return $out;
    }

    private static function detectItemTable($conn): ?string
    {
        $candidates = [
            'itens_venda',
            'venda_itens',
            'itens_vendas',
            'vendas_itens',
            'item_venda',
            'pedido_itens',
            'itens_pedido',
        ];

        foreach ($candidates as $table) {
            if (self::tableExists($conn, $table)) {
                return $table;
            }
        }

        return null;
    }

    private static function topProdutosFromItems($conn, string $itemTable): array
    {
        $produtoIdCol = self::pickColumn($conn, $itemTable, ['produto_id', 'id_produto', 'produto']);
        $produtoNomeCol = self::pickColumn($conn, $itemTable, ['produto_nome', 'nome_produto', 'descricao', 'produto_descricao', 'nome']);
        $qtdCol = self::pickColumn($conn, $itemTable, ['quantidade', 'qtd', 'qtde', 'qtd_vendida']);
        $valorCol = self::pickColumn($conn, $itemTable, ['subtotal', 'total', 'valor_total', 'valor', 'preco_total']);
        $vendaIdCol = self::pickColumn($conn, $itemTable, ['venda_id', 'id_venda']);

        $qtdExpr = $qtdCol ? "COALESCE(SUM(i.`" . self::escId($qtdCol) . "`),0)" : "COUNT(*)";
        $valorExpr = $valorCol ? "COALESCE(SUM(i.`" . self::escId($valorCol) . "`),0)" : "0";

        $joinProdutos = false;
        $produtoNomeSelect = null;

        if ($produtoIdCol && self::tableExists($conn, 'produtos')) {
            $pNome = self::pickColumn($conn, 'produtos', ['nome', 'produto', 'descricao']);
            $pId = self::pickColumn($conn, 'produtos', ['id']);

            if ($pNome && $pId) {
                $joinProdutos = true;
                $produtoNomeSelect = "COALESCE(p.`" . self::escId($pNome) . "`, CONCAT('Produto #', i.`" . self::escId($produtoIdCol) . "`))";
            }
        }

        if (!$produtoNomeSelect && $produtoNomeCol) {
            $produtoNomeSelect = "COALESCE(NULLIF(i.`" . self::escId($produtoNomeCol) . "`, ''), 'Produto')";
        }

        if (!$produtoNomeSelect && $produtoIdCol) {
            $produtoNomeSelect = "CONCAT('Produto #', i.`" . self::escId($produtoIdCol) . "`)";
        }

        if (!$produtoNomeSelect) {
            return [];
        }

        $join = '';
        if ($joinProdutos) {
            $join = " LEFT JOIN produtos p ON p.`id` = i.`" . self::escId($produtoIdCol) . "` ";
        }

        $where = '';
        if ($vendaIdCol && self::tableExists($conn, 'vendas')) {
            $dateCol = self::pickColumn($conn, 'vendas', ['created_at', 'data', 'data_venda', 'dt_venda', 'criado_em']);
            if ($dateCol) {
                $periodWhere = self::applyPeriodWhere($conn, 'vendas', $dateCol);
                if ($periodWhere !== '') {
                    $join .= " LEFT JOIN vendas v ON v.`id` = i.`" . self::escId($vendaIdCol) . "` ";
                    $where = str_replace('WHERE', 'WHERE', $periodWhere);
                }
            }
        }

        $sql = "
            SELECT {$produtoNomeSelect} AS nome,
                   {$qtdExpr} AS qtd,
                   {$valorExpr} AS total
            FROM `" . self::escId($itemTable) . "` i
            {$join}
            {$where}
            GROUP BY nome
            ORDER BY qtd DESC, total DESC
            LIMIT 5
        ";

        $q = @mysqli_query($conn, $sql);
        if (!$q) {
            return [];
        }

        $out = [];
        while ($row = mysqli_fetch_assoc($q)) {
            $out[] = [
                'nome' => (string)($row['nome'] ?? 'Produto'),
                'qtd' => (float)($row['qtd'] ?? 0),
                'total' => self::money($row['total'] ?? 0),
                'total_num' => (float)($row['total'] ?? 0),
            ];
        }

        return $out;
    }

    private static function topProdutosFallback($conn): array
    {
        if (!self::tableExists($conn, 'produtos')) {
            return [];
        }

        $nomeCol = self::pickColumn($conn, 'produtos', ['nome', 'produto', 'descricao']);
        $vendidoCol = self::pickColumn($conn, 'produtos', ['vendidos', 'qtd_vendida', 'total_vendido', 'saidas']);
        $estoqueCol = self::pickColumn($conn, 'produtos', ['quantidade', 'estoque', 'qtd', 'saldo']);

        if (!$nomeCol || (!$vendidoCol && !$estoqueCol)) {
            return [];
        }

        $qtdCol = self::escId($vendidoCol ?: $estoqueCol);
        $nomeCol = self::escId($nomeCol);

        $sql = "
            SELECT `{$nomeCol}` AS nome,
                   COALESCE(`{$qtdCol}`,0) AS qtd,
                   0 AS total
            FROM produtos
            ORDER BY qtd DESC
            LIMIT 5
        ";

        $q = @mysqli_query($conn, $sql);
        if (!$q) {
            return [];
        }

        $out = [];
        while ($row = mysqli_fetch_assoc($q)) {
            $out[] = [
                'nome' => (string)($row['nome'] ?? 'Produto'),
                'qtd' => (float)($row['qtd'] ?? 0),
                'total' => self::money($row['total'] ?? 0),
                'total_num' => 0,
            ];
        }

        return $out;
    }

    private static function topProdutos($conn): array
    {
        $itemTable = self::detectItemTable($conn);
        if ($itemTable) {
            $rows = self::topProdutosFromItems($conn, $itemTable);
            if (!empty($rows)) {
                return $rows;
            }
        }

        return self::topProdutosFallback($conn);
    }

    public static function handleEndpoint(): void
    {
        if (!isset($_GET['apolo_historico_insights']) || (string)$_GET['apolo_historico_insights'] !== '1') {
            return;
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }

        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

        if (empty($_SESSION['login'])) {
            echo json_encode(['ok' => false, 'message' => 'Não autenticado.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $conn = self::conn();
        if (!$conn) {
            echo json_encode([
                'ok' => false,
                'message' => 'Não foi possível conectar ao banco.',
                'top_vendedores' => [],
                'top_produtos' => [],
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $topVendedores = self::topVendedores($conn);
        $topProdutos = self::topProdutos($conn);

        echo json_encode([
            'ok' => true,
            'top_vendedores' => $topVendedores,
            'top_produtos' => $topProdutos,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}
