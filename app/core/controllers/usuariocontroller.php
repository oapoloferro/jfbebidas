<?php
class UsuarioController extends Controller
{
    private $tiposValidos = ["admin", "gerente", "vendedor"];

    public function index()
    {
        Auth::exigirAdmin();
        $um = new Usuario();
        $msg = $_GET["msg"] ?? "";
        $erros = [];
        if (isset($_GET["erro"])) $erros[] = $_GET["erro"];

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cadastrar"])) {
            $this->validarCsrf();
            $nome = htmlspecialchars(trim($_POST["nome"] ?? ""));
            $email = htmlspecialchars(trim($_POST["email"] ?? ""));
            $senha = $_POST["senha"] ?? "";
            $tipo = htmlspecialchars(trim($_POST["tipo"] ?? "vendedor"));

            if (!in_array($tipo, $this->tiposValidos)) $tipo = "vendedor";

            if (empty($nome)) $erros[] = "Nome obrigatório.";
            if (empty($email)) $erros[] = "Email obrigatório.";
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = "Email inválido.";
            if (strlen($senha) < 6) $erros[] = "Senha mínimo 6 caracteres.";
            if (empty($erros) && $um->buscarPorEmail($email)) $erros[] = "Email já cadastrado.";

            if (empty($erros)) {
                if ($um->inserir($nome, $email, $senha, $tipo)) {
                    header("Location: " . linkRota("usuario", "index", ["msg" => "Usuário cadastrado."]));
                    exit;
                } else {
                    $erros[] = "Erro ao cadastrar.";
                }
            }
        }

        $this->view("usuario/index", [
            "msg" => $msg,
            "erros" => $erros,
            "res" => $um->listar()
        ]);
    }

    public function editar()
    {
        Auth::exigirAdmin();
        $um = new Usuario();
        $id = (int)($_GET["id"] ?? 0);
        $user = $um->buscarPorId($id);
        if (!$user) {
            header("Location: " . linkRota("usuario", "index", ["erro" => "Usuário não encontrado."]));
            exit;
        }

        $erros = [];
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->validarCsrf();
            $nome = htmlspecialchars(trim($_POST["nome"] ?? ""));
            $email = htmlspecialchars(trim($_POST["email"] ?? ""));
            $senha = $_POST["senha"] ?? "";
            $tipo = htmlspecialchars(trim($_POST["tipo"] ?? "vendedor"));

            if (!in_array($tipo, $this->tiposValidos)) $tipo = "vendedor";

            if (empty($nome)) $erros[] = "Nome obrigatório.";
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = "Email inválido.";

            // Não permite o próprio admin se rebaixar
            if ($id === Auth::id() && $tipo !== "admin") {
                $erros[] = "Você não pode alterar seu próprio nível de admin.";
            }

            $chk = $um->buscarPorEmail($email);
            if ($chk && $chk["id"] != $id) $erros[] = "Email já pertence a outro usuário.";

            if (empty($erros)) {
                $pwd = !empty($senha) ? $senha : null;
                if ($um->atualizar($id, $nome, $email, $tipo, $pwd)) {
                    header("Location: " . linkRota("usuario", "index", ["msg" => "Usuário atualizado."]));
                    exit;
                } else {
                    $erros[] = "Erro ao atualizar.";
                }
            }
        }

        $this->view("usuario/editar", [
            "user" => $user,
            "msg" => "",
            "erros" => $erros
        ]);
    }

    public function excluir()
    {
        Auth::exigirAdmin();
        $id = (int)($_GET["id"] ?? 0);
        if ($id === Auth::id()) {
            header("Location: " . linkRota("usuario", "index", ["erro" => "Não pode excluir a si mesmo."]));
            exit;
        }
        $um = new Usuario();
        $um->excluir($id);
        header("Location: " . linkRota("usuario", "index", ["msg" => "Usuário excluído."]));
        exit;
    }

    public function minhaConta()
    {
        Auth::exigirLogin();
        $um = new Usuario();
        $uid = Auth::id();
        $user = $um->buscarPorId($uid);
        $msg = "";
        $erros = [];

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->validarCsrf();
            $sa = $_POST["senha_atual"] ?? "";
            $sn = $_POST["nova_senha"] ?? "";
            $sc = $_POST["confirmar_senha"] ?? "";

            if (empty($sa) || empty($sn) || empty($sc)) $erros[] = "Preencha todos os campos.";
            elseif (!password_verify($sa, (string)$user["senha"])) $erros[] = "Senha atual incorreta.";
            elseif (strlen($sn) < 6) $erros[] = "Nova senha mínimo 6 caracteres.";
            elseif ($sn !== $sc) $erros[] = "Senhas não coincidem.";

            if (empty($erros)) {
                $hash = password_hash($sn, PASSWORD_DEFAULT);
                if ($um->alterarSenha($uid, $hash)) {
                    $msg = "Senha alterada com sucesso.";
                } else {
                    $erros[] = "Erro ao alterar senha.";
                }
            }
        }

        $this->view("minha_conta", [
            "user" => $user,
            "msg" => $msg,
            "erros" => $erros
        ]);
    }
}