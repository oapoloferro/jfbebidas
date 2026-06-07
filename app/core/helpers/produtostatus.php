<?php

if (!class_exists("ProdutoStatus")) {
    class ProdutoStatus
    {
        const TABELA_METRICAS = "produto_metricas_saida";

        private static $instalado = false;

        private static function conn()
        {
            if (!class_exists("Database")) {
                $dbFile = defined("APP_PATH") ? APP_PATH . "/config/database.php" : dirname(__DIR__, 3) . "/config/database.php";
                if (file_exists($dbFile)) {
                    require_once $dbFile;
                }
            }

            $db = new Database();
            return $db->connect();
        }

        public static function instalar()
        {
            if (self::$instalado) {
                return;
            }

            $conn = self::conn();

            $sql = "
                CREATE TABLE IF NOT EXISTS " . self::TABELA_METRICAS . " (
                    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
                    produto_id INT UNSIGNED NOT NULL,
                    data_referencia DATE NOT NULL,
                    quantidade INT UNSIGNED NOT NULL DEFAULT 0,
                    origem VARCHAR(40) NOT NULL DEFAULT 'PDV',
                    atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY uniq_produto_dia (produto_id, data_referencia),
                    KEY idx_produto (produto_id),
                    KEY idx_data (data_referencia)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ";

            mysqli_query($conn, $sql);
            self::$instalado = true;
        }

        public static function registrarCarrinho($carrinho, $origem = "PDV")
        {
            self::instalar();

            if (empty($carrinho) || !is_array($carrinho)) {
                return;
            }

            $conn = self::conn();
            $hoje = date("Y-m-d");
            $origem = substr(trim((string)$origem), 0, 40);

            foreach ($carrinho as $item) {
                if (!is_array($item)) {
                    continue;
                }

                $produtoId = (int)($item["id"] ?? $item["produto_id"] ?? $item["id_produto"] ?? 0);
                $qtd = (int)($item["qtd"] ?? $item["quantidade"] ?? $item["qtde"] ?? 1);

                if ($produtoId <= 0 || $qtd <= 0) {
                    continue;
                }

                $stmt = mysqli_prepare(
                    $conn,
                    "INSERT INTO " . self::TABELA_METRICAS . "
                     (produto_id, data_referencia, quantidade, origem)
                     VALUES (?, ?, ?, ?)
                     ON DUPLICATE KEY UPDATE quantidade = quantidade + VALUES(quantidade), origem = VALUES(origem), atualizado_em = NOW()"
                );

                if ($stmt) {
                    mysqli_stmt_bind_param($stmt, "isis", $produtoId, $hoje, $qtd, $origem);
                    mysqli_stmt_execute($stmt);
                    mysqli_stmt_close($stmt);
                }
            }
        }

        public static function listarStatusProdutos()
        {
            self::instalar();

            $conn = self::conn();
            $produtos = [];
            $metricas = self::metricasSemana();

            $sql = "SELECT id, nome, codigo, quantidade FROM produtos ORDER BY nome ASC";
            $res = mysqli_query($conn, $sql);

            if (!$res) {
                return [
                    "ok" => false,
                    "erro" => mysqli_error($conn),
                    "by_id" => new stdClass(),
                    "by_code" => new stdClass()
                ];
            }

            $semanaValores = array_values($metricas);
            $maxSemana = !empty($semanaValores) ? max($semanaValores) : 0;
            $mediaSemana = !empty($semanaValores) ? array_sum($semanaValores) / max(1, count(array_filter($semanaValores))) : 0;

            while ($p = mysqli_fetch_assoc($res)) {
                $id = (int)$p["id"];
                $estoque = (int)$p["quantidade"];
                $qtdSemana = (int)($metricas[$id] ?? 0);

                $estoqueInfo = self::estoqueStatus($estoque);
                $saidaInfo = self::saidaStatus($qtdSemana, $maxSemana, $mediaSemana);

                $item = [
                    "id" => $id,
                    "nome" => (string)$p["nome"],
                    "codigo" => (string)$p["codigo"],
                    "quantidade" => $estoque,
                    "estoque_status" => $estoqueInfo["status"],
                    "estoque_label" => $estoqueInfo["label"],
                    "estoque_classe" => $estoqueInfo["classe"],
                    "qtd_semana" => $qtdSemana,
                    "saida_label" => $saidaInfo["label"],
                    "saida_classe" => $saidaInfo["classe"],
                    "mais_pedido" => $saidaInfo["mais_pedido"],
                    "alta_saida" => $saidaInfo["alta_saida"]
                ];

                $produtos[] = $item;
            }

            $byId = [];
            $byCode = [];
            $byName = [];

            foreach ($produtos as $item) {
                $byId[(string)$item["id"]] = $item;

                $codigo = self::normalizar((string)$item["codigo"]);
                if ($codigo !== "") {
                    $byCode[$codigo] = $item;
                }

                $nome = self::normalizar((string)$item["nome"]);
                if ($nome !== "") {
                    $byName[$nome] = $item;
                }
            }

            return [
                "ok" => true,
                "gerado_em" => date("Y-m-d H:i:s"),
                "by_id" => $byId,
                "by_code" => $byCode,
                "by_name" => $byName
            ];
        }

        public static function estoqueStatus($quantidade)
        {
            $q = (int)$quantidade;

            if ($q <= 0) {
                return [
                    "status" => "esgotado",
                    "label" => "Esgotado",
                    "classe" => "esgotado"
                ];
            }

            if ($q <= 5) {
                return [
                    "status" => "esgotando",
                    "label" => "Esgotando",
                    "classe" => "esgotando"
                ];
            }

            return [
                "status" => "disponivel",
                "label" => "Disponível",
                "classe" => "disponivel"
            ];
        }

        private static function saidaStatus($qtdSemana, $maxSemana, $mediaSemana)
        {
            $qtdSemana = (int)$qtdSemana;
            $maxSemana = (int)$maxSemana;
            $mediaSemana = (float)$mediaSemana;

            if ($qtdSemana <= 0) {
                return [
                    "label" => "",
                    "classe" => "",
                    "mais_pedido" => false,
                    "alta_saida" => false
                ];
            }

            $limiteFrequente = max(3, (int)ceil($mediaSemana));

            if ($qtdSemana >= $limiteFrequente && $qtdSemana === $maxSemana) {
                return [
                    "label" => "Mais pedido",
                    "classe" => "mais-pedido",
                    "mais_pedido" => true,
                    "alta_saida" => true
                ];
            }

            if ($qtdSemana >= $limiteFrequente) {
                return [
                    "label" => "Alta saída semanal",
                    "classe" => "alta-saida",
                    "mais_pedido" => false,
                    "alta_saida" => true
                ];
            }

            return [
                "label" => "Saída semanal: " . $qtdSemana,
                "classe" => "saida-normal",
                "mais_pedido" => false,
                "alta_saida" => false
            ];
        }

        private static function metricasSemana()
        {
            self::instalar();

            $conn = self::conn();
            $out = [];

            $sql = "
                SELECT produto_id, SUM(quantidade) AS total
                FROM " . self::TABELA_METRICAS . "
                WHERE data_referencia >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                GROUP BY produto_id
            ";

            $res = mysqli_query($conn, $sql);

            if ($res) {
                while ($r = mysqli_fetch_assoc($res)) {
                    $out[(int)$r["produto_id"]] = (int)$r["total"];
                }
            }

            // Complemento: tenta ler tabelas de itens de venda já existentes, se houver.
            foreach (self::metricasSemanaExistentes() as $pid => $qtd) {
                $out[(int)$pid] = max((int)($out[(int)$pid] ?? 0), (int)$qtd);
            }

            return $out;
        }

        private static function metricasSemanaExistentes()
        {
            $conn = self::conn();
            $out = [];

            $tables = self::listarTabelas();

            foreach ($tables as $tabela) {
                $tn = strtolower($tabela);

                if (
                    strpos($tn, "item") === false &&
                    strpos($tn, "venda") === false &&
                    strpos($tn, "produto") === false
                ) {
                    continue;
                }

                $cols = self::colunas($tabela);

                if (empty($cols)) {
                    continue;
                }

                $produtoCol = self::primeiraColuna($cols, ["produto_id", "id_produto", "produto"]);
                $qtdCol = self::primeiraColuna($cols, ["quantidade", "qtd", "qtde"]);
                $dataCol = self::primeiraColuna($cols, ["data_referencia", "data", "data_venda", "criado_em", "created_at", "updated_at"]);

                if (!$produtoCol || !$qtdCol) {
                    continue;
                }

                if ($dataCol) {
                    $sql = "
                        SELECT `{$produtoCol}` AS pid, SUM(`{$qtdCol}`) AS total
                        FROM `{$tabela}`
                        WHERE DATE(`{$dataCol}`) >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
                        GROUP BY `{$produtoCol}`
                    ";

                    $res = @mysqli_query($conn, $sql);

                    if ($res) {
                        while ($r = mysqli_fetch_assoc($res)) {
                            $pid = (int)$r["pid"];
                            $out[$pid] = ($out[$pid] ?? 0) + (int)$r["total"];
                        }
                    }
                }
            }

            return $out;
        }

        private static function listarTabelas()
        {
            $conn = self::conn();
            $out = [];
            $res = mysqli_query($conn, "SHOW TABLES");

            if (!$res) {
                return $out;
            }

            while ($r = mysqli_fetch_array($res)) {
                $out[] = $r[0];
            }

            return $out;
        }

        private static function colunas($tabela)
        {
            $conn = self::conn();
            $cols = [];
            $safe = str_replace("`", "", $tabela);
            $res = @mysqli_query($conn, "SHOW COLUMNS FROM `{$safe}`");

            if (!$res) {
                return $cols;
            }

            while ($r = mysqli_fetch_assoc($res)) {
                $cols[] = $r["Field"];
            }

            return $cols;
        }

        private static function primeiraColuna($cols, $nomes)
        {
            $lower = [];
            foreach ($cols as $c) {
                $lower[strtolower($c)] = $c;
            }

            foreach ($nomes as $nome) {
                if (isset($lower[strtolower($nome)])) {
                    return $lower[strtolower($nome)];
                }
            }

            return null;
        }

        public static function normalizar($texto)
        {
            $texto = (string)$texto;

            if (function_exists("iconv")) {
                $conv = @iconv("UTF-8", "ASCII//TRANSLIT//IGNORE", $texto);
                if ($conv !== false) {
                    $texto = $conv;
                }
            }

            $texto = strtolower($texto);
            $texto = preg_replace('/[^a-z0-9\s]/i', ' ', $texto);
            $texto = preg_replace('/\s+/', ' ', $texto);

            return trim($texto);
        }
    }
}