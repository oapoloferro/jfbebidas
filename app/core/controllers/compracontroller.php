<?php
class CompraController extends Controller
{
    public function index()
    {
        Auth::exigirLogin();
        Auth::renovar();
        Cookie::processarAceite();

        $cm = new Compra();
        $res = $cm->listar();
        $total = $cm->totais();

        $this->view("compra/index", ["res" => $res, "total" => $total]);
    }

    public function meiPdf()
    {
        Auth::exigirLogin();
        Auth::renovar();

        require_once APP_PATH . "/app/core/helpers/mei_pdf.php";
        if (file_exists(APP_PATH . "/config/empresa.php")) {
            require_once APP_PATH . "/config/empresa.php";
        }

        $periodo = $_GET["periodo"] ?? date("Y-m");
        if (!preg_match('/^\d{4}-\d{2}$/', $periodo)) {
            $periodo = date("Y-m");
        }

        $tipoReceita = $_GET["tipo_receita"] ?? "dispensa";
        if (!in_array($tipoReceita, ["dispensa", "documento"], true)) {
            $tipoReceita = "dispensa";
        }

        $conn = (new Database())->connect();

        $inicio = $periodo . "-01";
        $fim = date("Y-m-t", strtotime($inicio));

        $stmt = mysqli_prepare(
            $conn,
            "SELECT IFNULL(SUM(subtotal),0) AS total, IFNULL(SUM(quantidade),0) AS itens, COUNT(*) AS vendas
             FROM compras
             WHERE DATE(created_at) BETWEEN ? AND ?"
        );
        mysqli_stmt_bind_param($stmt, "ss", $inicio, $fim);
        mysqli_stmt_execute($stmt);
        $r = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        mysqli_stmt_close($stmt);

        $receitaTotal = (float)($r["total"] ?? 0);

        $dados = [
            "periodo" => $periodo,
            "cnpj" => defined("EMPRESA_CNPJ") ? EMPRESA_CNPJ : "CNPJ não configurado",
            "empreendedor" => defined("EMPRESA_RAZAO_SOCIAL") ? EMPRESA_RAZAO_SOCIAL : "Razão social não configurada",
            "local_data" => (defined("EMPRESA_CIDADE_UF") ? EMPRESA_CIDADE_UF : "Cidade/UF a informar") . ", " . date("d/m/Y"),
            "revenda_dispensa" => $tipoReceita === "dispensa" ? $receitaTotal : 0,
            "revenda_documento" => $tipoReceita === "documento" ? $receitaTotal : 0,
            "industria_dispensa" => 0,
            "industria_documento" => 0,
            "servicos_dispensa" => 0,
            "servicos_documento" => 0,
        ];

        $pdf = jfGerarRelatorioMeiPdf($dados);

        $filename = "relatorio_mensal_receitas_brutas_mei_" . $periodo . ".pdf";

        header("Content-Type: application/pdf");
        header("Content-Disposition: inline; filename=\"" . $filename . "\"");
        header("Content-Length: " . strlen($pdf));
        echo $pdf;
        exit;
    }
}