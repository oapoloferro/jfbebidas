<?php
/**
 * ApoloNotificacoes
 * Notificações internas do painel JF Bebidas.
 */

class ApoloNotificacoes
{
    const ESTOQUE_BAIXO_LIMITE = 5;
    const VENDA_ALTA_LIMITE = 100.00;

    private static function dir(): string
    {
        $base = defined('APP_PATH') ? APP_PATH : dirname(__DIR__, 3);
        return $base . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'storage' . DIRECTORY_SEPARATOR . 'apolo_notificacoes';
    }

    private static function ensureDir(): void
    {
        $dir = self::dir();

        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
    }

    private static function path(string $name): string
    {
        self::ensureDir();
        return self::dir() . DIRECTORY_SEPARATOR . $name . '.json';
    }

    private static function read(string $name, $default)
    {
        $file = self::path($name);

        if (!is_file($file)) {
            return $default;
        }

        $json = @file_get_contents($file);
        $data = json_decode((string)$json, true);

        return is_array($data) ? $data : $default;
    }

    private static function write(string $name, $data): void
    {
        $file = self::path($name);
        @file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), LOCK_EX);
    }

    private static function userName(): string
    {
        if (class_exists('Auth') && method_exists('Auth', 'nome')) {
            $nome = (string)Auth::nome();
            return $nome !== '' ? $nome : 'Usuário';
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }

        return (string)($_SESSION['nome'] ?? $_SESSION['usuario_nome'] ?? 'Usuário');
    }

    private static function userId(): string
    {
        if (class_exists('Auth') && method_exists('Auth', 'id')) {
            return (string)Auth::id();
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }

        return (string)($_SESSION['id'] ?? $_SESSION['usuario_id'] ?? session_id());
    }

    private static function userRole(): string
    {
        if (class_exists('Auth') && method_exists('Auth', 'tipo')) {
            return mb_strtolower((string)Auth::tipo(), 'UTF-8');
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }

        return mb_strtolower((string)($_SESSION['tipo'] ?? $_SESSION['nivel'] ?? $_SESSION['perfil'] ?? ''), 'UTF-8');
    }

    private static function canSee(string $audience, string $role): bool
    {
        if ($audience === 'all' || $audience === '') {
            return true;
        }

        if ($audience === 'admin_gerente') {
            return in_array($role, ['admin', 'administrador', 'gerente'], true);
        }

        return true;
    }

    public static function publish(string $type, string $title, string $message, string $audience = 'all', array $extra = []): void
    {
        self::ensureDir();

        $items = self::read('notifications', []);

        $dedup = (string)($extra['dedup'] ?? '');
        if ($dedup !== '') {
            foreach (array_reverse($items) as $item) {
                $extraOld = is_array($item['extra'] ?? null) ? $item['extra'] : [];
                if (($item['type'] ?? '') === $type && (string)($extraOld['dedup'] ?? '') === $dedup) {
                    return;
                }
            }
        }

        $items[] = [
            'id' => uniqid('apn_', true),
            'ts' => time(),
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'audience' => $audience,
            'extra' => $extra,
        ];

        $items = array_slice($items, -300);

        self::write('notifications', $items);
    }

    public static function loginFalhou(string $identificador = ''): void
    {
        $identificador = trim($identificador);
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'IP não identificado';

        $msg = 'Tentativa de acesso com credenciais inválidas';
        if ($identificador !== '') {
            $msg .= ' para: ' . $identificador;
        }
        $msg .= '. IP: ' . $ip;

        self::publish(
            'login_failed',
            'Tentativa de login falhou',
            $msg,
            'admin_gerente',
            [
                'ip' => $ip,
                'login' => $identificador,
            ]
        );
    }

    private static function formatMoney($value): string
    {
        $n = is_numeric($value) ? (float)$value : 0.0;
        return 'R$ ' . number_format($n, 2, ',', '.');
    }

    private static function firstValue(array $row, array $keys, $default = '')
    {
        foreach ($keys as $key) {
            if (array_key_exists($key, $row) && $row[$key] !== null && $row[$key] !== '') {
                return $row[$key];
            }
        }

        return $default;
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

        foreach ($candidates as $c) {
            if (isset($map[$c])) {
                return $c;
            }
        }

        return null;
    }

    private static function latestRow($conn, string $table): ?array
    {
        if (!self::tableExists($conn, $table)) {
            return null;
        }

        $safe = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
        $q = @mysqli_query($conn, "SELECT * FROM `{$safe}` ORDER BY id DESC LIMIT 1");

        if (!$q) {
            return null;
        }

        $row = mysqli_fetch_assoc($q);
        return is_array($row) ? $row : null;
    }

    private static function getConn()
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

    private static function registrarNovosCadastrosEVendas($conn, array &$state): void
    {
        $map = [
            'vendas' => [
                'state' => 'last_venda_id',
                'type' => 'venda',
            ],
            'produtos' => [
                'state' => 'last_produto_id',
                'type' => 'produto',
            ],
            'categorias' => [
                'state' => 'last_categoria_id',
                'type' => 'categoria',
            ],
        ];

        foreach ($map as $table => $cfg) {
            $row = self::latestRow($conn, $table);
            if (!$row || empty($row['id'])) {
                continue;
            }

            $id = (int)$row['id'];
            $stateKey = $cfg['state'];

            if (!isset($state[$stateKey])) {
                $state[$stateKey] = $id;
                continue;
            }

            if ($id <= (int)$state[$stateKey]) {
                continue;
            }

            $state[$stateKey] = $id;

            if ($cfg['type'] === 'venda') {
                $valor = self::firstValue($row, ['valor_total', 'valor_final', 'total', 'valor', 'total_venda', 'receita_bruta'], 0);
                $vendedor = self::firstValue($row, ['usuario_nome', 'vendedor_nome', 'operador', 'nome_usuario', 'atendente'], '');

                if ($vendedor === '' && !empty($row['usuario_id']) && self::tableExists($conn, 'usuarios')) {
                    $uid = (int)$row['usuario_id'];
                    $q = @mysqli_query($conn, "SELECT nome FROM usuarios WHERE id = {$uid} LIMIT 1");
                    if ($q && ($u = mysqli_fetch_assoc($q))) {
                        $vendedor = $u['nome'] ?? '';
                    }
                }

                if ($vendedor === '') {
                    $vendedor = 'Operador';
                }

                self::publish(
                    'venda',
                    'Venda confirmada',
                    'Venda de ' . self::formatMoney($valor) . ' registrada por ' . $vendedor . '.',
                    'all',
                    [
                        'valor' => self::formatMoney($valor),
                        'vendedor' => $vendedor,
                        'id' => $id,
                        'dedup' => 'venda_' . $id,
                    ]
                );

                self::detectarVendaEspecial($row, $id, $valor, $vendedor);
            }

            if ($cfg['type'] === 'produto') {
                $nome = (string)self::firstValue($row, ['nome', 'produto', 'descricao'], 'Novo produto');
                self::publish('produto', 'Produto cadastrado', 'Novo produto cadastrado: ' . $nome . '.', 'all', ['id' => $id, 'nome' => $nome, 'dedup' => 'produto_' . $id]);
            }

            if ($cfg['type'] === 'categoria') {
                $nome = (string)self::firstValue($row, ['nome', 'categoria', 'descricao'], 'Nova categoria');
                self::publish('categoria', 'Categoria cadastrada', 'Nova categoria cadastrada: ' . $nome . '.', 'all', ['id' => $id, 'nome' => $nome, 'dedup' => 'categoria_' . $id]);
            }
        }
    }

    private static function detectarVendaEspecial(array $row, int $id, $valor, string $vendedor): void
    {
        $valorNum = is_numeric($valor) ? (float)$valor : 0.0;
        $desconto = self::firstValue($row, ['desconto', 'valor_desconto', 'desconto_total'], 0);
        $descontoNum = is_numeric($desconto) ? (float)$desconto : 0.0;

        if ($descontoNum > 0) {
            self::publish(
                'desconto',
                'Venda com desconto',
                'Venda #' . $id . ' teve desconto de ' . self::formatMoney($descontoNum) . '. Operador: ' . $vendedor . '.',
                'all',
                ['id' => $id, 'dedup' => 'desconto_venda_' . $id]
            );
        }

        if ($valorNum >= self::VENDA_ALTA_LIMITE) {
            self::publish(
                'venda_alta',
                'Venda de valor alto',
                'Venda de ' . self::formatMoney($valorNum) . ' registrada por ' . $vendedor . '.',
                'all',
                ['id' => $id, 'dedup' => 'venda_alta_' . $id]
            );
        }
    }

    private static function detectarEstoqueEProdutos($conn, array &$state): void
    {
        if (!self::tableExists($conn, 'produtos')) {
            return;
        }

        $qtyCol = self::pickColumn($conn, 'produtos', ['quantidade', 'estoque', 'qtd', 'saldo']);
        $nameCol = self::pickColumn($conn, 'produtos', ['nome', 'produto', 'descricao']);
        $priceCol = self::pickColumn($conn, 'produtos', ['preco', 'valor', 'preco_venda', 'valor_venda']);

        if ($qtyCol === null || $nameCol === null) {
            return;
        }

        $safeQty = preg_replace('/[^a-zA-Z0-9_]/', '', $qtyCol);
        $safeName = preg_replace('/[^a-zA-Z0-9_]/', '', $nameCol);
        $safePrice = $priceCol ? preg_replace('/[^a-zA-Z0-9_]/', '', $priceCol) : null;

        $select = "`id`, `{$safeName}` AS nome, `{$safeQty}` AS quantidade";
        if ($safePrice !== null) {
            $select .= ", `{$safePrice}` AS preco";
        }

        $q = @mysqli_query($conn, "SELECT {$select} FROM produtos ORDER BY id DESC LIMIT 500");
        if (!$q) {
            return;
        }

        if (!isset($state['produto_status']) || !is_array($state['produto_status'])) {
            $state['produto_status'] = [];
        }

        if (!isset($state['produto_preco_zero']) || !is_array($state['produto_preco_zero'])) {
            $state['produto_preco_zero'] = [];
        }

        while ($row = mysqli_fetch_assoc($q)) {
            $id = (int)($row['id'] ?? 0);
            if ($id <= 0) {
                continue;
            }

            $nome = trim((string)($row['nome'] ?? 'Produto'));
            $qtd = (int)($row['quantidade'] ?? 0);

            $status = 'ok';
            if ($qtd <= 0) {
                $status = 'out';
            } elseif ($qtd <= self::ESTOQUE_BAIXO_LIMITE) {
                $status = 'low';
            }

            $old = (string)($state['produto_status'][(string)$id] ?? 'new');

            if ($status !== $old) {
                $state['produto_status'][(string)$id] = $status;

                if ($status === 'out') {
                    self::publish(
                        'estoque_zero',
                        'Produto esgotado',
                        $nome . ' ficou sem estoque.',
                        'all',
                        ['id' => $id, 'produto' => $nome, 'dedup' => 'produto_out_' . $id . '_' . date('Ymd')]
                    );
                } elseif ($status === 'low') {
                    self::publish(
                        'estoque_baixo',
                        'Estoque baixo',
                        $nome . ' está com apenas ' . $qtd . ' unidade(s) em estoque.',
                        'all',
                        ['id' => $id, 'produto' => $nome, 'qtd' => $qtd, 'dedup' => 'produto_low_' . $id . '_' . date('Ymd')]
                    );
                }
            }

            if ($safePrice !== null) {
                $preco = $row['preco'] ?? null;
                $precoNum = is_numeric($preco) ? (float)$preco : 0.0;

                if ($precoNum <= 0 && empty($state['produto_preco_zero'][(string)$id])) {
                    $state['produto_preco_zero'][(string)$id] = true;
                    self::publish(
                        'produto_sem_preco',
                        'Produto sem preço',
                        $nome . ' está cadastrado com preço zerado ou inválido.',
                        'all',
                        ['id' => $id, 'produto' => $nome, 'dedup' => 'produto_preco_zero_' . $id]
                    );
                }
            }
        }
    }

    private static function detectarResumoDiarioEMetas($conn, array &$state): void
    {
        if (!self::tableExists($conn, 'vendas')) {
            return;
        }

        $dateCol = self::pickColumn($conn, 'vendas', ['created_at', 'data', 'data_venda', 'dt_venda', 'criado_em']);
        $valueCol = self::pickColumn($conn, 'vendas', ['valor_total', 'valor_final', 'total', 'valor', 'total_venda', 'receita_bruta']);

        if ($dateCol === null) {
            return;
        }

        $safeDate = preg_replace('/[^a-zA-Z0-9_]/', '', $dateCol);
        $safeValue = $valueCol ? preg_replace('/[^a-zA-Z0-9_]/', '', $valueCol) : null;

        $sumExpr = $safeValue ? "COALESCE(SUM(`{$safeValue}`),0)" : "0";
        $sql = "SELECT COUNT(*) AS total_vendas, {$sumExpr} AS receita FROM vendas WHERE DATE(`{$safeDate}`)=CURDATE()";
        $q = @mysqli_query($conn, $sql);
        if (!$q) {
            return;
        }

        $row = mysqli_fetch_assoc($q);
        if (!$row) {
            return;
        }

        $total = (int)($row['total_vendas'] ?? 0);
        $receita = (float)($row['receita'] ?? 0);
        $dia = date('Y-m-d');

        if (!isset($state['resumos']) || !is_array($state['resumos'])) {
            $state['resumos'] = [];
        }

        if ($total > 0 && empty($state['resumos'][$dia])) {
            $state['resumos'][$dia] = true;

            self::publish(
                'resumo_dia',
                'Resumo do caixa hoje',
                'Hoje já foram registradas ' . $total . ' venda(s), totalizando ' . self::formatMoney($receita) . '.',
                'all',
                ['dia' => $dia, 'dedup' => 'resumo_dia_' . $dia]
            );
        }

        if (!isset($state['metas_vendas']) || !is_array($state['metas_vendas'])) {
            $state['metas_vendas'] = [];
        }

        foreach ([10, 20, 50, 100] as $meta) {
            $key = $dia . '_' . $meta;

            if ($total >= $meta && empty($state['metas_vendas'][$key])) {
                $state['metas_vendas'][$key] = true;

                self::publish(
                    'meta_vendas',
                    'Meta de vendas atingida',
                    'O painel atingiu ' . $meta . ' vendas hoje. Receita atual: ' . self::formatMoney($receita) . '.',
                    'all',
                    ['meta' => $meta, 'dia' => $dia, 'dedup' => 'meta_vendas_' . $key]
                );
            }
        }
    }

    private static function detectarEventosBanco(): void
    {
        $conn = self::getConn();
        if (!$conn) {
            return;
        }

        $state = self::read('state', []);

        self::registrarNovosCadastrosEVendas($conn, $state);
        self::detectarEstoqueEProdutos($conn, $state);
        self::detectarResumoDiarioEMetas($conn, $state);

        self::write('state', $state);
    }

        private static function heartbeat(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }

        if (empty($_SESSION['login'])) {
            return;
        }

        $presence = self::read('presence', []);

        if (!is_array($presence)) {
            $presence = [];
        }

        $now = time();
        $sid = session_id();
        $name = self::userName();
        $uid = self::userId();

        /*
         * Pente fino Apolo:
         * Mantém presença interna, mas não publica mais "usuário entrou/saiu"
         * no sino de notificações. Esses eventos geravam ruído excessivo.
         */
        $presence[$sid] = [
            'user_id' => $uid,
            'name' => $name,
            'last_seen' => $now,
            'offline' => false,
        ];

        foreach ($presence as $key => $data) {
            if ($key === $sid) {
                continue;
            }

            $last = (int)($data['last_seen'] ?? 0);

            if ($last <= 0) {
                unset($presence[$key]);
                continue;
            }

            if (($now - $last) > 300) {
                $presence[$key]['offline'] = true;
            }

            if (($now - $last) > 3600) {
                unset($presence[$key]);
            }
        }

        self::write('presence', $presence);
    }

        private static function seenKey(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }

        $uid = trim((string)self::userId());
        if ($uid !== '' && $uid !== '0') {
            return 'user_' . preg_replace('/[^a-zA-Z0-9_\-]/', '_', $uid);
        }

        $login = trim((string)($_SESSION['login'] ?? ''));
        if ($login !== '') {
            return 'login_' . sha1($login);
        }

        return 'session_' . session_id();
    }



            public static function handleEndpoint(): void
    {
        $isPopupRequest = isset($_GET['apolo_notificacoes']) && (string)$_GET['apolo_notificacoes'] === '1';
        $isListRequest = isset($_GET['apolo_notificacoes_lista']) && (string)$_GET['apolo_notificacoes_lista'] === '1';

        if (!$isPopupRequest && !$isListRequest) {
            return;
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }

        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

        if (empty($_SESSION['login'])) {
            echo json_encode(['ok' => false, 'notifications' => []], JSON_UNESCAPED_UNICODE);
            exit;
        }

        self::detectarEventosBanco();
        self::heartbeat();

        $role = self::userRole();
        $items = self::read('notifications', []);
        if (!is_array($items)) {
            $items = [];
        }

        if ($isListRequest) {
            $recentLimit = 10;
            $recent = [];

            foreach ($items as $item) {
                if (!is_array($item)) {
                    continue;
                }

                $audience = (string)($item['audience'] ?? 'all');
                if (!self::canSee($audience, $role)) {
                    continue;
                }

                if (empty($item['id'])) {
                    $item['id'] = 'legacy_' . sha1(
                        (string)($item['ts'] ?? '') . '|' .
                        (string)($item['type'] ?? '') . '|' .
                        (string)($item['title'] ?? '') . '|' .
                        (string)($item['message'] ?? '')
                    );
                }

                $recent[] = $item;
            }

            usort($recent, function ($a, $b) {
                return (int)($b['ts'] ?? 0) <=> (int)($a['ts'] ?? 0);
            });

            echo json_encode([
                'ok' => true,
                'limit' => $recentLimit,
                'total' => count($recent),
                'notifications' => array_slice($recent, 0, $recentLimit),
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            exit;
        }

        $seenKey = self::seenKey();
        $sessionKey = session_id();
        $maxReturn = 5;

        $seen = self::read('seen', []);
        if (!is_array($seen)) {
            $seen = [];
        }

        // Migração suave: se a sessão atual já tinha marcador antigo, usa como base do usuário.
        if (!array_key_exists($seenKey, $seen) && isset($seen[$sessionKey])) {
            $seen[$seenKey] = (int)$seen[$sessionKey];
        }

        $lastSeen = (int)($seen[$seenKey] ?? 0);
        $candidates = [];
        $maxTs = $lastSeen;

        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $ts = (int)($item['ts'] ?? 0);
            $audience = (string)($item['audience'] ?? 'all');

            if ($ts <= $lastSeen) {
                continue;
            }

            if (!self::canSee($audience, $role)) {
                continue;
            }

            if (empty($item['id'])) {
                $item['id'] = 'legacy_' . sha1(
                    $ts . '|' .
                    (string)($item['type'] ?? '') . '|' .
                    (string)($item['title'] ?? '') . '|' .
                    (string)($item['message'] ?? '')
                );
            }

            $candidates[] = $item;

            if ($ts > $maxTs) {
                $maxTs = $ts;
            }
        }

        // Mostra somente as mais recentes. As antigas ficam marcadas como vistas para não criar fila infinita.
        usort($candidates, function ($a, $b) {
            return (int)($b['ts'] ?? 0) <=> (int)($a['ts'] ?? 0);
        });

        $limited = array_slice($candidates, 0, $maxReturn);
        $out = array_reverse($limited);

        $seen[$seenKey] = max($maxTs, time() - 1);
        $seen[$sessionKey] = $seen[$seenKey];

        // Limpa chaves de sessões muito antigas para o arquivo seen.json não crescer indefinidamente.
        if (count($seen) > 250) {
            arsort($seen);
            $seen = array_slice($seen, 0, 220, true);
        }

        self::write('seen', $seen);

        echo json_encode([
            'ok' => true,
            'limit' => $maxReturn,
            'unseen_count' => count($candidates),
            'notifications' => $out,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }




}
