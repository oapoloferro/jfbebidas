<?php
if (!class_exists("Venda")) {
    class Venda extends Model
    {
        
        private function normalizarFormaPagamento($valor)
        {
            $valor = mb_strtolower(trim((string)$valor), "UTF-8");

            $map = [
                "á" => "a", "à" => "a", "â" => "a", "ã" => "a", "ä" => "a",
                "é" => "e", "è" => "e", "ê" => "e", "ë" => "e",
                "í" => "i", "ì" => "i", "î" => "i", "ï" => "i",
                "ó" => "o", "ò" => "o", "ô" => "o", "õ" => "o", "ö" => "o",
                "ú" => "u", "ù" => "u", "û" => "u", "ü" => "u",
                "ç" => "c",
            ];

            $valor = strtr($valor, $map);
            $valor = preg_replace('/[^a-z0-9_\s-]/', '', $valor);
            $valor = str_replace([" ", "-"], "_", (string)$valor);

            if (strpos($valor, "pix") !== false || strpos($valor, "qr") !== false) {
                return "pix";
            }

            if (strpos($valor, "dinheiro") !== false || strpos($valor, "especie") !== false || strpos($valor, "cash") !== false) {
                return "dinheiro";
            }

            if (
                strpos($valor, "cartao") !== false ||
                strpos($valor, "credito") !== false ||
                strpos($valor, "debito") !== false ||
                strpos($valor, "visa") !== false ||
                strpos($valor, "master") !== false ||
                strpos($valor, "elo") !== false ||
                strpos($valor, "maquininha") !== false
            ) {
                return "cartao";
            }

            return "dinheiro";
        }
/**
         * Finaliza uma venda (transação atômica)
         * @param array $itens [['id'=>1,'qtd'=>2,'preco'=>10.00,'nome'=>'...','codigo'=>'...']]
         */
        public function finalizar($itens, $usuarioId, $usuarioNome, $formaPagamento, $valorPago, $desconto = 0, $observacao = "")
        {
            if (empty($itens)) return ["ok" => false, "msg" => "Carrinho vazio."];

            mysqli_begin_transaction($this->conn);
            try {
                $formaPagamento = $this->normalizarFormaPagamento($formaPagamento);
                $valorPago = (float)$valorPago;
                $desconto = max(0.0, (float)$desconto);

                $total = 0.0;
                foreach ($itens as $item) {
                    $total += ((float)$item["preco"]) * ((int)$item["qtd"]);
                }

                $totalComDesconto = $total - $desconto;
                if ($totalComDesconto < 0) $totalComDesconto = 0.0;

                if ($formaPagamento === "dinheiro") {
                    if ($valorPago < $totalComDesconto) {
                        throw new Exception("Valor pago insuficiente para pagamento em dinheiro.");
                    }

                    $troco = max(0.0, $valorPago - $totalComDesconto);
                } else {
                    $valorPago = $totalComDesconto;
                    $troco = 0.0;
                }

                // Insere a venda principal
                $stmt = mysqli_prepare($this->conn,
                    "INSERT INTO vendas (usuario_id, usuario_nome, total, desconto, forma_pagamento, valor_pago, troco, observacao)
                     VALUES (?,?,?,?,?,?,?,?)");
                mysqli_stmt_bind_param($stmt, "isddsdds", $usuarioId, $usuarioNome, $totalComDesconto, $desconto, $formaPagamento, $valorPago, $troco, $observacao);
                if (!mysqli_stmt_execute($stmt)) throw new Exception("Erro ao registrar venda");
                $vendaId = mysqli_insert_id($this->conn);
                mysqli_stmt_close($stmt);

                // Insere cada item como uma "compra" (histórico) e atualiza estoque
                foreach ($itens as $item) {
                    // Verifica estoque novamente
                    $check = mysqli_prepare($this->conn, "SELECT quantidade FROM produtos WHERE id = ? FOR UPDATE");
                    mysqli_stmt_bind_param($check, "i", $item["id"]);
                    mysqli_stmt_execute($check);
                    $r = mysqli_fetch_assoc(mysqli_stmt_get_result($check));
                    mysqli_stmt_close($check);

                    if (!$r || $r["quantidade"] < $item["qtd"]) {
                        throw new Exception("Estoque insuficiente para: " . $item["nome"]);
                    }

                    // Atualiza estoque
                    $upd = mysqli_prepare($this->conn, "UPDATE produtos SET quantidade = quantidade - ? WHERE id = ?");
                    mysqli_stmt_bind_param($upd, "ii", $item["qtd"], $item["id"]);
                    if (!mysqli_stmt_execute($upd)) throw new Exception("Erro ao atualizar estoque");
                    mysqli_stmt_close($upd);

                    // Registra na tabela compras (histórico antigo)
                    $sub = $item["preco"] * $item["qtd"];
                    $reg = mysqli_prepare($this->conn,
                        "INSERT INTO compras (produto_id, produto_nome, codigo, quantidade, preco_unitario, subtotal, usuario_id, usuario_nome)
                         VALUES (?,?,?,?,?,?,?,?)");
                    mysqli_stmt_bind_param($reg, "issiddis", $item["id"], $item["nome"], $item["codigo"], $item["qtd"], $item["preco"], $sub, $usuarioId, $usuarioNome);
                    if (!mysqli_stmt_execute($reg)) throw new Exception("Erro ao registrar item");
                    mysqli_stmt_close($reg);
                }

                mysqli_commit($this->conn);
                return ["ok" => true, "venda_id" => $vendaId, "total" => $totalComDesconto, "troco" => $troco];
            } catch (Exception $e) {
                mysqli_rollback($this->conn);
                return ["ok" => false, "msg" => $e->getMessage()];
            }
        }

        public function vendasDoUsuario($usuarioId, $limite = 10)
        {
            $stmt = mysqli_prepare($this->conn,
                "SELECT * FROM vendas WHERE usuario_id = ? ORDER BY created_at DESC LIMIT ?");
            mysqli_stmt_bind_param($stmt, "ii", $usuarioId, $limite);
            mysqli_stmt_execute($stmt);
            return mysqli_stmt_get_result($stmt);
        }

        public function totaisDoUsuarioHoje($usuarioId)
        {
            $stmt = mysqli_prepare($this->conn,
                "SELECT COUNT(*) as total, IFNULL(SUM(total),0) as valor FROM vendas WHERE usuario_id = ? AND DATE(created_at) = CURDATE()");
            mysqli_stmt_bind_param($stmt, "i", $usuarioId);
            mysqli_stmt_execute($stmt);
            $r = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
            mysqli_stmt_close($stmt);
            return ["total" => (int)$r["total"], "valor" => (float)$r["valor"]];
        }
    }
}