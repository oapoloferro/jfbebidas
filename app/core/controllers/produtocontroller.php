<?php
class ProdutoController extends Controller
{
    private function processarUploadImagem()
    {
        if (!isset($_FILES["imagem"]) || !is_array($_FILES["imagem"])) {
            return null;
        }

        $erroUpload = (int)($_FILES["imagem"]["error"] ?? UPLOAD_ERR_NO_FILE);

        if ($erroUpload === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($erroUpload !== UPLOAD_ERR_OK) {
            return null;
        }

        $tmp = (string)($_FILES["imagem"]["tmp_name"] ?? "");

        if ($tmp === "" || !is_uploaded_file($tmp)) {
            return null;
        }

        $maxBytes = 2 * 1024 * 1024;

        if ((int)($_FILES["imagem"]["size"] ?? 0) > $maxBytes) {
            return null;
        }

        $mime = "";

        if (function_exists("finfo_open")) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);

            if ($finfo) {
                $mime = (string)finfo_file($finfo, $tmp);
                finfo_close($finfo);
            }
        }

        if ($mime === "" && function_exists("mime_content_type")) {
            $mime = (string)@mime_content_type($tmp);
        }

        $permitidos = [
            "image/jpeg" => "jpg",
            "image/png" => "png",
            "image/webp" => "webp",
        ];

        if (!isset($permitidos[$mime])) {
            return null;
        }

        $info = @getimagesize($tmp);

        if ($info === false) {
            return null;
        }

        $dir = APP_PATH . "/assets/uploads/produtos";

        if (!is_dir($dir) && !@mkdir($dir, 0775, true)) {
            return null;
        }

        if (!is_writable($dir)) {
            return null;
        }

        $nome = uniqid("prod_", true) . "." . $permitidos[$mime];
        $destino = $dir . "/" . $nome;

        if (move_uploaded_file($tmp, $destino)) {
            return $nome;
        }

        return null;
    }

    public function index()
    {
        Auth::exigirLogin();
        Auth::renovar();
        Cookie::processarAceite();
        Cookie::registrarVisita();

        $pm = new Produto();
        $cm = new Compra();
        $catModel = new Categoria();
        $msg = $_GET["msg"] ?? "";
        $erros = [];

        if (isset($_GET["erro"])) $erros[] = $_GET["erro"];

        if (isset($_GET["vender"])) {
            $id_venda = (int) $_GET["vender"];
            $p = $pm->buscarPorId($id_venda);
            if ($p && $p["quantidade"] > 0) {
                if ($pm->registrarVendaEstoque($p["id"])) {
                    $cm->registrar($p["id"], $p["nome"], $p["codigo"], 1, $p["preco"], $p["preco"], Auth::id(), Auth::nome());
                    Cookie::set("ultimo_vendido", $p["nome"], 3600);
                    header("Location: " . linkRota("produto", "index", ["msg" => "Venda: " . $p["nome"]]));
                    exit;
                }
            } else {
                $erros[] = "Produto esgotado.";
            }
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cadastrar"])) {
            if (!Auth::podeGerenciar()) {
                $erros[] = "Apenas gerentes e administradores podem cadastrar produtos.";
            } else {
                $this->validarCsrf();
                $nome = htmlspecialchars(trim($_POST["nome"] ?? ""));
                $cat = htmlspecialchars(trim($_POST["categoria"] ?? ""));
                $cod = htmlspecialchars(trim($_POST["codigo"] ?? ""));
                $preco = limparPrecoForm($_POST["preco"] ?? "0");
                $qtd = (int)($_POST["quantidade"] ?? 0);
                $desc = htmlspecialchars(trim($_POST["descricao"] ?? ""));
                $imagem = $this->processarUploadImagem();

                if (empty($nome)) $erros[] = "Nome obrigatório.";
                if (empty($cat)) $erros[] = "Categoria obrigatória.";
                if (empty($cod)) $erros[] = "Código obrigatório.";
                if ($preco <= 0) $erros[] = "Preço deve ser maior que zero.";
                if ($qtd < 0) $erros[] = "Quantidade inválida.";
                if (empty($erros) && $pm->verificarCodigoDuplicado($cod)) $erros[] = "Código duplicado.";

                if (empty($erros)) {
                    if ($pm->inserir($nome, $cat, $cod, $preco, $qtd, $desc, $imagem)) {
                        header("Location: " . linkRota("produto", "index", ["msg" => "Produto cadastrado."]));
                        exit;
                    } else {
                        $erros[] = "Erro ao cadastrar.";
                    }
                }
            }
        }

        $pesquisa = htmlspecialchars($_GET["pesquisa"] ?? "");
        $filtro = htmlspecialchars($_GET["filtro"] ?? "");

        $estatisticas = null;
        if (Auth::podeVerEstatisticas()) {
            $em = new Estatistica();
            $estatisticas = [
                "hoje" => $em->vendasHoje(),
                "semana" => $em->vendasSemana(),
                "mes" => $em->vendasMes(),
                "total" => $em->vendasTotal(),
                "ticket" => $em->ticketMedio(),
                "lucro" => $em->lucroEstimado(),
                "topProdutos" => $em->topProdutos(5),
                "topVendedores" => $em->topVendedores(5),
                "porCategoria" => $em->vendasPorCategoria()
            ];
        }

        $form = [
            "nome" => $_POST["nome"] ?? "",
            "categoria" => $_POST["categoria"] ?? "",
            "codigo" => $_POST["codigo"] ?? "",
            "preco" => $_POST["preco"] ?? "",
            "quantidade" => $_POST["quantidade"] ?? "",
            "descricao" => $_POST["descricao"] ?? ""
        ];

        $this->view("dashboard", [
            "msg" => $msg,
            "erros" => $erros,
            "res" => $pm->listar($pesquisa, $filtro),
            "resumo" => $pm->resumo(),
            "categorias" => $catModel->listarNomes(true),
            "form" => $form,
            "pesquisa" => $pesquisa,
            "filtro" => $filtro,
            "estatisticas" => $estatisticas
        ]);
    }

    public function editar()
    {
        Auth::exigirLogin();
        if (!Auth::podeGerenciar()) {
            header("Location: " . linkRota("produto", "index", ["erro" => "Sem permissão para editar produtos."]));
            exit;
        }

        $id = (int)($_GET["id"] ?? 0);
        $pm = new Produto();
        $catModel = new Categoria();
        $prod = $pm->buscarPorId($id);

        if (!$prod) {
            header("Location: " . linkRota("produto", "index", ["erro" => "Produto não encontrado."]));
            exit;
        }

        $erros = [];
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->validarCsrf();
            $nome = htmlspecialchars(trim($_POST["nome"] ?? ""));
            $cat = htmlspecialchars(trim($_POST["categoria"] ?? ""));
            $cod = htmlspecialchars(trim($_POST["codigo"] ?? ""));
            $preco = limparPrecoForm($_POST["preco"] ?? "0");
            $qtd = (int)($_POST["quantidade"] ?? 0);
            $desc = htmlspecialchars(trim($_POST["descricao"] ?? ""));

            // Mantém imagem antiga por padrão.
            // $alterarImagem só fica true quando o usuário envia nova imagem ou pede remoção.
            $imagemFinal = $prod["imagem"] ?? null;
            $alterarImagem = false;

            $novaImagem = $this->processarUploadImagem();

            if ($novaImagem !== null) {
                $imagemFinal = $novaImagem;
                $alterarImagem = true;
            }

            if (isset($_POST["remover_imagem"]) && $_POST["remover_imagem"] == "1") {
                $imagemFinal = null;
                $alterarImagem = true;
            }

            if (empty($nome)) $erros[] = "Nome obrigatório.";
            if ($preco <= 0) $erros[] = "Preço inválido.";
            if (empty($erros) && $pm->verificarCodigoDuplicado($cod, $id)) $erros[] = "Código duplicado.";

            if (empty($erros)) {
                if ($pm->atualizar($id, $nome, $cat, $cod, $preco, $qtd, $desc, $imagemFinal, $alterarImagem)) {
                    header("Location: " . linkRota("produto", "index", ["msg" => "Produto atualizado."]));
                    exit;
                } else {
                    $erros[] = "Erro ao atualizar.";
                }
            }

            // atualiza memória local para preview
            $prod["nome"] = $nome;
            $prod["categoria"] = $cat;
            $prod["codigo"] = $cod;
            $prod["preco"] = $preco;
            $prod["quantidade"] = $qtd;
            $prod["descricao"] = $desc;
            $prod["imagem"] = $imagemFinal;
        }

        $this->view("produto/editar", [
            "prod" => $prod,
            "categorias" => $catModel->listarNomes(true),
            "erros" => $erros,
            "msg" => ""
        ]);
    }

    public function excluir()
    {
        Auth::exigirAdmin();
        $id = (int)($_GET["id"] ?? 0);
        $pm = new Produto();
        $pm->excluir($id);
        header("Location: " . linkRota("produto", "index", ["msg" => "Produto excluído."]));
        exit;
    }
}