<?php
require_once APP_PATH . "/app/core/helpers/produtostatus.php";

class VendaController extends Controller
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
private function isAjax()
    {
        $xrw = strtolower($_SERVER["HTTP_X_REQUESTED_WITH"] ?? "");
        $accept = strtolower($_SERVER["HTTP_ACCEPT"] ?? "");

        return isset($_GET["ajax"]) || $xrw === "xmlhttprequest" || strpos($accept, "application/json") !== false;
    }

    private function responderJson($payload, $status = 200)
    {
        http_response_code($status);
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    private function payloadCarrinho($ok = true, $msg = "", $erro = "")
    {
        Auth::iniciar();

        $carrinho = $_SESSION["carrinho"] ?? [];
        $itens = [];
        $totalItens = 0;
        $total = 0.0;

        foreach ($carrinho as $item) {
            if (!is_array($item)) {
                continue;
            }

            $id = (int)($item["id"] ?? 0);
            $qtd = max(1, (int)($item["qtd"] ?? 1));
            $preco = (float)($item["preco"] ?? 0);
            $estoque = (int)($item["estoque"] ?? 9999);
            $subtotal = $preco * $qtd;

            $totalItens += $qtd;
            $total += $subtotal;

            $itens[] = [
                "id" => $id,
                "nome" => (string)($item["nome"] ?? ""),
                "codigo" => (string)($item["codigo"] ?? ""),
                "preco" => $preco,
                "preco_formatado" => formatarPrecoBR($preco),
                "qtd" => $qtd,
                "estoque" => $estoque,
                "subtotal" => $subtotal,
                "subtotal_formatado" => formatarPrecoBR($subtotal),
                "updateUrl" => linkRota("venda", "pdv", ["upd" => $id]),
                "removeUrl" => linkRota("venda", "pdv", ["rem" => $id]),
            ];
        }

        return [
            "ok" => (bool)$ok,
            "msg" => $msg,
            "erro" => $erro,
            "itens" => $itens,
            "totalItens" => $totalItens,
            "totalProdutos" => count($itens),
            "total" => $total,
            "totalFormatado" => formatarPrecoBR($total),
        ];
    }

    private function redirectOuJson($url, $ok = true, $msg = "", $erro = "")
    {
        if ($this->isAjax()) {
            $this->responderJson($this->payloadCarrinho($ok, $msg, $erro), $ok ? 200 : 422);
        }

        header("Location: " . $url);
        exit;
    }

    public function pdv()
    {
        Auth::exigirVendedor();
        Auth::renovar();

        $pm = new Produto();
        $vm = new Venda();
        $catModel = new Categoria();

        $pesquisa = htmlspecialchars($_GET["pesquisa"] ?? "", ENT_QUOTES, "UTF-8");
        $categoriaFiltro = htmlspecialchars($_GET["cat"] ?? "", ENT_QUOTES, "UTF-8");

        Auth::iniciar();
        if (!isset($_SESSION["carrinho"]) || !is_array($_SESSION["carrinho"])) {
            $_SESSION["carrinho"] = [];
        }

        $msg = $_GET["msg"] ?? "";
        $erro = $_GET["erro"] ?? "";

        if (isset($_GET["ajax_cart"])) {
            $this->responderJson($this->payloadCarrinho(true, $msg, $erro));
        }

        if (isset($_GET["add"])) {
            $id = (int)$_GET["add"];
            $qtd = max(1, (int)($_GET["qtd"] ?? 1));
            $p = $pm->buscarPorId($id);

            if ($p && (int)$p["quantidade"] > 0) {
                $estoque = (int)$p["quantidade"];
                $qtdAtual = (int)($_SESSION["carrinho"][$id]["qtd"] ?? 0);
                $novaQtd = $qtdAtual + $qtd;

                if ($novaQtd <= $estoque) {
                    if (isset($_SESSION["carrinho"][$id])) {
                        $_SESSION["carrinho"][$id]["qtd"] = $novaQtd;
                        $_SESSION["carrinho"][$id]["estoque"] = $estoque;
                    } else {
                        $_SESSION["carrinho"][$id] = [
                            "id" => (int)$p["id"],
                            "nome" => (string)$p["nome"],
                            "codigo" => (string)$p["codigo"],
                            "preco" => (float)$p["preco"],
                            "qtd" => $qtd,
                            "estoque" => $estoque,
                        ];
                    }

                    $this->redirectOuJson(linkRota("venda", "pdv"), true, "Produto adicionado ao carrinho.");
                }

                $this->redirectOuJson(
                    linkRota("venda", "pdv", ["erro" => "Estoque insuficiente para este produto."]),
                    false,
                    "",
                    "Estoque insuficiente para este produto."
                );
            }

            $this->redirectOuJson(
                linkRota("venda", "pdv", ["erro" => "Produto sem estoque disponível para venda."]),
                false,
                "",
                "Produto sem estoque disponível para venda."
            );
        }

        if (isset($_GET["rem"])) {
            $id = (int)$_GET["rem"];
            unset($_SESSION["carrinho"][$id]);
            $this->redirectOuJson(linkRota("venda", "pdv"), true, "Item removido do carrinho.");
        }

        if (isset($_GET["upd"]) && isset($_GET["qtd"])) {
            $id = (int)$_GET["upd"];
            $qtd = max(1, (int)$_GET["qtd"]);

            if (isset($_SESSION["carrinho"][$id])) {
                $p = $pm->buscarPorId($id);
                if ($p) {
                    $estoque = (int)$p["quantidade"];
                    $qtd = min($qtd, max(1, $estoque));
                    $_SESSION["carrinho"][$id]["qtd"] = $qtd;
                    $_SESSION["carrinho"][$id]["estoque"] = $estoque;
                    $this->redirectOuJson(linkRota("venda", "pdv"), true, "Quantidade atualizada.");
                }
            }

            $this->redirectOuJson(linkRota("venda", "pdv"), false, "", "Item não encontrado no carrinho.");
        }

        if (isset($_GET["limpar"])) {
            $_SESSION["carrinho"] = [];
            $this->redirectOuJson(linkRota("venda", "pdv"), true, "Carrinho limpo.");
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["finalizar"])) {
            if (class_exists("ProdutoStatus")) {
                ProdutoStatus::registrarCarrinho(
                    $_SESSION["carrinho"] ?? ($_SESSION["carrinho_pdv"] ?? ($_SESSION["pedido"] ?? [])),
                    "PDV"
                );
            }

            $this->validarCsrf();
            $formaPagamento = $this->normalizarFormaPagamento($_POST["forma_pagamento"] ?? "dinheiro");
            $valorPago = limparPrecoForm($_POST["valor_pago"] ?? "0");
            $desconto = limparPrecoForm($_POST["desconto"] ?? "0");
            $observacao = htmlspecialchars(trim($_POST["observacao"] ?? ""), ENT_QUOTES, "UTF-8");
            $itens = array_values($_SESSION["carrinho"]);

            $resultado = $vm->finalizar($itens, Auth::id(), Auth::nome(), $formaPagamento, $valorPago, $desconto, $observacao);

            if ($resultado["ok"]) {
                $_SESSION["carrinho"] = [];
                $_SESSION["ultima_venda"] = $resultado;
                header("Location: " . linkRota("venda", "comprovante", ["id" => $resultado["venda_id"]]));
                exit;
            }

            $erro = $resultado["msg"];
        }

        $totalCarrinho = 0;
        foreach ($_SESSION["carrinho"] as $item) {
            $totalCarrinho += ((float)$item["preco"]) * ((int)$item["qtd"]);
        }

        $produtos = $pm->listar($pesquisa, "");
        $totaisHoje = $vm->totaisDoUsuarioHoje(Auth::id());

        $this->view("venda/pdv", [
            "produtos" => $produtos,
            "carrinho" => $_SESSION["carrinho"],
            "totalCarrinho" => $totalCarrinho,
            "categorias" => $catModel->listarNomes(true),
            "pesquisa" => $pesquisa,
            "categoriaFiltro" => $categoriaFiltro,
            "msg" => $msg,
            "erro" => $erro,
            "totaisHoje" => $totaisHoje,
        ]);
    }

    public function comprovante()
    {
        Auth::exigirVendedor();

        $id = (int)($_GET["id"] ?? 0);
        $conn = (new Database())->connect();

        $stmt = mysqli_prepare($conn, "SELECT * FROM vendas WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $venda = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        if (!$venda) {
            header("Location: " . linkRota("venda", "pdv", ["erro" => "Venda não encontrada."]));
            exit;
        }

        $stmt = mysqli_prepare(
            $conn,
            "SELECT * FROM compras WHERE usuario_id = ? AND created_at BETWEEN DATE_SUB(?, INTERVAL 5 SECOND) AND DATE_ADD(?, INTERVAL 5 SECOND) ORDER BY id ASC"
        );
        mysqli_stmt_bind_param($stmt, "iss", $venda["usuario_id"], $venda["created_at"], $venda["created_at"]);
        mysqli_stmt_execute($stmt);
        $itens = mysqli_stmt_get_result($stmt);

        $this->view("venda/comprovante", [
            "vendaBase" => $venda,
            "itens" => $itens,
        ]);
    }
}