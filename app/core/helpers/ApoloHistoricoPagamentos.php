<?php
/**
 * ApoloHistoricoPagamentos
 * Endpoint interno para complementar a tabela do Histórico com forma de pagamento.
 */

class ApoloHistoricoPagamentos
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

    private static function cleanId(?string $identifier): ?string
    {
        if ($identifier === null || $identifier === '') {
            return null;
        }

        return preg_replace('/[^a-zA-Z0-9_]/', '', $identifier);
    }

    private static function normalizePayment(string $raw): string
    {
        $value = mb_strtolower(trim($raw), 'UTF-8');

        $map = [
            'á'=>'a','à'=>'a','â'=>'a','ã'=>'a','ä'=>'a',
            'é'=>'e','è'=>'e','ê'=>'e','ë'=>'e',
            'í'=>'i','ì'=>'i','î'=>'i','ï'=>'i',
            'ó'=>'o','ò'=>'o','ô'=>'o','õ'=>'o','ö'=>'o',
            'ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u',
            'ç'=>'c',
        ];
        $value = strtr($value, $map);

        if (strpos($value, 'pix') !== false || strpos($value, 'qrcode') !== false || strpos($value, 'qr code') !== false) {
            return 'PIX';
        }

        if (strpos($value, 'dinheiro') !== false || strpos($value, 'especie') !== false || strpos($value, 'cash') !== false) {
            return 'Dinheiro';
        }

        if (
            strpos($value, 'cartao') !== false ||
            strpos($value, 'credito') !== false ||
            strpos($value, 'debito') !== false ||
            strpos($value, 'visa') !== false ||
            strpos($value, 'master') !== false ||
            strpos($value, 'elo') !== false ||
            strpos($value, 'maquininha') !== false ||
            strpos($value, 'tef') !== false
        ) {
            return 'Cartão';
        }

        if (strpos($value, 'cancel') !== false || strpos($value, 'estorno') !== false || strpos($value, 'anulad') !== false) {
            return 'Cancelada';
        }

        return $raw !== '' ? $raw : 'Não informado';
    }

    private static function normalizeStatus(string $raw): string
    {
        $value = mb_strtolower(trim($raw), 'UTF-8');

        $map = [
            'á'=>'a','à'=>'a','â'=>'a','ã'=>'a','ä'=>'a',
            'é'=>'e','è'=>'e','ê'=>'e','ë'=>'e',
            'í'=>'i','ì'=>'i','î'=>'i','ï'=>'i',
            'ó'=>'o','ò'=>'o','ô'=>'o','õ'=>'o','ö'=>'o',
            'ú'=>'u','ù'=>'u','û'=>'u','ü'=>'u',
            'ç'=>'c',
        ];
        $value = strtr($value, $map);

        if (strpos($value, 'cancel') !== false || strpos($value, 'estorno') !== false || strpos($value, 'anulad') !== false) {
            return 'Cancelada';
        }

        return $raw;
    }

    private static function money($value): string
    {
        $n = is_numeric($value) ? (float)$value : 0.0;
        return 'R$ ' . number_format($n, 2, ',', '.');
    }

    private static function dateWhere($conn, ?string $dateCol): string
    {
        if ($dateCol === null) {
            return '';
        }

        $dateCol = self::cleanId($dateCol);
        $inicio = trim((string)($_GET['inicio'] ?? $_GET['data_inicio'] ?? $_GET['de'] ?? ''));
        $fim = trim((string)($_GET['fim'] ?? $_GET['data_fim'] ?? $_GET['ate'] ?? $_GET['até'] ?? ''));

        if ($inicio !== '' && $fim !== '') {
            $inicioEsc = mysqli_real_escape_string($conn, $inicio);
            $fimEsc = mysqli_real_escape_string($conn, $fim);
            return " WHERE DATE(`{$dateCol}`) BETWEEN '{$inicioEsc}' AND '{$fimEsc}' ";
        }

        return '';
    }

    public static function handleEndpoint(): void
    {
        if (!isset($_GET['apolo_historico_pagamentos']) || (string)$_GET['apolo_historico_pagamentos'] !== '1') {
            return;
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }

        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

        if (empty($_SESSION['login'])) {
            echo json_encode(['ok' => false, 'message' => 'Não autenticado.', 'vendas' => []], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $conn = self::conn();
        if (!$conn || !self::tableExists($conn, 'vendas')) {
            echo json_encode(['ok' => false, 'message' => 'Tabela vendas não encontrada.', 'vendas' => []], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $idCol = self::pickColumn($conn, 'vendas', ['id']);
        $payCol = self::pickColumn($conn, 'vendas', [
            'forma_pagamento',
            'metodo_pagamento',
            'tipo_pagamento',
            'pagamento',
            'forma',
            'forma_pgto',
            'forma_pagto',
            'payment_method',
            'meio_pagamento'
        ]);
        $statusCol = self::pickColumn($conn, 'vendas', ['status', 'situacao', 'situação', 'estado', 'cancelada']);
        $dateCol = self::pickColumn($conn, 'vendas', ['created_at', 'data', 'data_venda', 'dt_venda', 'criado_em']);
        $valueCol = self::pickColumn($conn, 'vendas', ['valor_total', 'valor_final', 'total', 'valor', 'total_venda', 'receita_bruta']);

        if (!$idCol) {
            echo json_encode(['ok' => false, 'message' => 'Coluna ID não encontrada em vendas.', 'vendas' => []], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $select = [];
        $select[] = "`" . self::cleanId($idCol) . "` AS id";
        $select[] = $payCol ? "`" . self::cleanId($payCol) . "` AS pagamento_raw" : "'' AS pagamento_raw";
        $select[] = $statusCol ? "`" . self::cleanId($statusCol) . "` AS status_raw" : "'' AS status_raw";
        $select[] = $dateCol ? "`" . self::cleanId($dateCol) . "` AS data_raw" : "'' AS data_raw";
        $select[] = $valueCol ? "`" . self::cleanId($valueCol) . "` AS valor_raw" : "0 AS valor_raw";

        $where = self::dateWhere($conn, $dateCol);
        $orderCol = $dateCol ? self::cleanId($dateCol) : self::cleanId($idCol);

        $sql = "SELECT " . implode(", ", $select) . " FROM vendas {$where} ORDER BY `{$orderCol}` DESC, `" . self::cleanId($idCol) . "` DESC LIMIT 1000";

        $q = @mysqli_query($conn, $sql);
        if (!$q) {
            echo json_encode([
                'ok' => false,
                'message' => 'Falha ao consultar vendas.',
                'sql_error' => mysqli_error($conn),
                'vendas' => [],
            ], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $vendas = [];
        while ($row = mysqli_fetch_assoc($q)) {
            $pagamento = self::normalizePayment((string)($row['pagamento_raw'] ?? ''));
            $status = self::normalizeStatus((string)($row['status_raw'] ?? ''));

            if ($status === 'Cancelada') {
                $pagamento = 'Cancelada';
            }

            $vendas[] = [
                'id' => (string)($row['id'] ?? ''),
                'pagamento' => $pagamento,
                'status' => $status,
                'data' => (string)($row['data_raw'] ?? ''),
                'valor' => self::money($row['valor_raw'] ?? 0),
                'valor_num' => (float)($row['valor_raw'] ?? 0),
            ];
        }

        echo json_encode([
            'ok' => true,
            'payment_column_found' => $payCol !== null,
            'payment_column' => $payCol,
            'status_column' => $statusCol,
            'vendas' => $vendas,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}
