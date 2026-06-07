<?php
class CategoriaController extends Controller
{
    public function index()
    {
        Auth::exigirGerente(); // Admin OU Gerente
        Auth::renovar();
        $cm = new Categoria();
        $msg = $_GET["msg"] ?? "";
        $erros = [];
        if (isset($_GET["erro"])) $erros[] = $_GET["erro"];

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cadastrar"])) {
            $this->validarCsrf();
            $nome = htmlspecialchars(trim($_POST["nome"] ?? ""));

            if (empty($nome)) {
                $erros[] = "Nome obrigatório.";
            } elseif (strlen($nome) < 2) {
                $erros[] = "Nome muito curto.";
            } elseif ($cm->existe($nome)) {
                $erros[] = "Categoria já existe.";
            }

            if (empty($erros)) {
                if ($cm->inserir($nome)) {
                    header("Location: " . linkRota("categoria", "index", ["msg" => "Categoria criada com sucesso."]));
                    exit;
                } else {
                    $erros[] = "Erro ao criar categoria.";
                }
            }
        }

        $this->view("categoria/index", [
            "msg" => $msg,
            "erros" => $erros,
            "res" => $cm->listar(false)
        ]);
    }

    public function editar()
    {
        Auth::exigirGerente();
        $id = (int)($_GET["id"] ?? 0);
        $cm = new Categoria();
        $cat = $cm->buscarPorId($id);
        if (!$cat) {
            header("Location: " . linkRota("categoria", "index", ["erro" => "Categoria não encontrada."]));
            exit;
        }

        $erros = [];
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->validarCsrf();
            $nome = htmlspecialchars(trim($_POST["nome"] ?? ""));
            $ativo = isset($_POST["ativo"]) ? 1 : 0;

            if (empty($nome)) {
                $erros[] = "Nome obrigatório.";
            }

            if (empty($erros)) {
                if ($cm->atualizar($id, $nome, $ativo)) {
                    header("Location: " . linkRota("categoria", "index", ["msg" => "Categoria atualizada."]));
                    exit;
                } else {
                    $erros[] = "Erro ao atualizar.";
                }
            }
        }

        $this->view("categoria/editar", ["cat" => $cat, "erros" => $erros]);
    }

    public function excluir()
    {
        // Apenas admin pode excluir definitivo
        Auth::exigirAdmin();
        $id = (int)($_GET["id"] ?? 0);
        $cm = new Categoria();
        $cat = $cm->buscarPorId($id);

        if ($cat) {
            $uso = $cm->contarUsoEmProdutos($cat["nome"]);
            if ($uso > 0) {
                header("Location: " . linkRota("categoria", "index", ["erro" => "Categoria está em uso por {$uso} produto(s). Desative ao invés de excluir."]));
                exit;
            }
            $cm->excluir($id);
        }

        header("Location: " . linkRota("categoria", "index", ["msg" => "Categoria excluída."]));
        exit;
    }
}