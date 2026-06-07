<?php
/*
|--------------------------------------------------------------------------
| Gerador PDF puro - Relatório Mensal das Receitas Brutas MEI
|--------------------------------------------------------------------------
| Sem dependências externas. Usa PDF básico com Helvetica/Helvetica-Bold.
|--------------------------------------------------------------------------
*/

if (!function_exists("jfPdfMoney")) {
    function jfPdfMoney($valor)
    {
        return number_format((float)$valor, 2, ",", ".");
    }
}

if (!function_exists("jfPdfMesAno")) {
    function jfPdfMesAno($periodo)
    {
        if (!preg_match('/^\d{4}-\d{2}$/', (string)$periodo)) {
            $periodo = date("Y-m");
        }

        [$ano, $mes] = explode("-", $periodo);

        $meses = [
            "01" => "Janeiro",
            "02" => "Fevereiro",
            "03" => "Março",
            "04" => "Abril",
            "05" => "Maio",
            "06" => "Junho",
            "07" => "Julho",
            "08" => "Agosto",
            "09" => "Setembro",
            "10" => "Outubro",
            "11" => "Novembro",
            "12" => "Dezembro",
        ];

        return ($meses[$mes] ?? $mes) . "/" . $ano;
    }
}

if (!class_exists("JfMeiMiniPdf")) {
    class JfMeiMiniPdf
    {
        private $w = 595.28;
        private $h = 841.89;
        private $content = "";

        private function enc($text)
        {
            $text = (string)$text;
            $converted = @iconv("UTF-8", "Windows-1252//TRANSLIT", $text);
            if ($converted !== false) {
                $text = $converted;
            }
            $text = str_replace(["\\", "(", ")", "\r", "\n"], ["\\\\", "\\(", "\\)", " ", " "], $text);
            return $text;
        }

        public function line($x1, $y1, $x2, $y2, $width = 1)
        {
            $this->content .= sprintf("%.2F w %.2F %.2F m %.2F %.2F l S\n", $width, $x1, $y1, $x2, $y2);
        }

        public function rect($x, $y, $w, $h, $fill = false, $gray = null, $lineWidth = 1)
        {
            if ($gray !== null) {
                $this->content .= sprintf("%.3F g\n", $gray);
            }

            $op = $fill ? "B" : "S";
            $this->content .= sprintf("%.2F w %.2F %.2F %.2F %.2F re %s\n", $lineWidth, $x, $y, $w, $h, $op);

            if ($gray !== null) {
                $this->content .= "0 g\n";
            }
        }

        public function text($x, $y, $text, $size = 9, $bold = false)
        {
            $font = $bold ? "F2" : "F1";
            $this->content .= sprintf(
                "BT /%s %.2F Tf %.2F %.2F Td (%s) Tj ET\n",
                $font,
                $size,
                $x,
                $y,
                $this->enc($text)
            );
        }

        public function centeredText($x, $y, $w, $text, $size = 9, $bold = false)
        {
            $font = $bold ? "F2" : "F1";
            $safe = $this->enc($text);
            $this->content .= sprintf(
                "BT /%s %.2F Tf %.2F %.2F Td (%s) Tj ET\n",
                $font,
                $size,
                $x + 8,
                $y,
                $safe
            );
        }

        public function output()
        {
            $content = $this->content;

            $objects = [];
            $objects[] = "<< /Type /Catalog /Pages 2 0 R >>";
            $objects[] = "<< /Type /Pages /Kids [3 0 R] /Count 1 >>";
            $objects[] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 {$this->w} {$this->h}] /Resources << /Font << /F1 4 0 R /F2 5 0 R >> >> /Contents 6 0 R >>";
            $objects[] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>";
            $objects[] = "<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>";
            $objects[] = "<< /Length " . strlen($content) . " >>\nstream\n" . $content . "\nendstream";

            $pdf = "%PDF-1.4\n";
            $offsets = [0];

            foreach ($objects as $i => $obj) {
                $offsets[$i + 1] = strlen($pdf);
                $pdf .= ($i + 1) . " 0 obj\n" . $obj . "\nendobj\n";
            }

            $xref = strlen($pdf);
            $pdf .= "xref\n0 " . (count($objects) + 1) . "\n";
            $pdf .= "0000000000 65535 f \n";

            for ($i = 1; $i <= count($objects); $i++) {
                $pdf .= str_pad((string)$offsets[$i], 10, "0", STR_PAD_LEFT) . " 00000 n \n";
            }

            $pdf .= "trailer\n<< /Size " . (count($objects) + 1) . " /Root 1 0 R >>\n";
            $pdf .= "startxref\n" . $xref . "\n%%EOF";

            return $pdf;
        }
    }
}

if (!function_exists("jfGerarRelatorioMeiPdf")) {
    function jfGerarRelatorioMeiPdf($dados)
    {
        $pdf = new JfMeiMiniPdf();

        $x = 40;
        $w = 515;
        $y = 800;

        $periodo = $dados["periodo"] ?? date("Y-m");
        $periodoLabel = jfPdfMesAno($periodo);

        $cnpj = $dados["cnpj"] ?? (defined("EMPRESA_CNPJ") ? EMPRESA_CNPJ : "");
        $empreendedor = $dados["empreendedor"] ?? (defined("EMPRESA_RAZAO_SOCIAL") ? EMPRESA_RAZAO_SOCIAL : "");
        $localData = $dados["local_data"] ?? ((defined("EMPRESA_CIDADE_UF") ? EMPRESA_CIDADE_UF : "Local a informar") . ", " . date("d/m/Y"));

        $revendaDispensa = (float)($dados["revenda_dispensa"] ?? 0);
        $revendaDocumento = (float)($dados["revenda_documento"] ?? 0);
        $revendaTotal = $revendaDispensa + $revendaDocumento;

        $industriaDispensa = (float)($dados["industria_dispensa"] ?? 0);
        $industriaDocumento = (float)($dados["industria_documento"] ?? 0);
        $industriaTotal = $industriaDispensa + $industriaDocumento;

        $servicosDispensa = (float)($dados["servicos_dispensa"] ?? 0);
        $servicosDocumento = (float)($dados["servicos_documento"] ?? 0);
        $servicosTotal = $servicosDispensa + $servicosDocumento;

        $totalGeral = $revendaTotal + $industriaTotal + $servicosTotal;

        $pdf->rect($x, 36, $w, 770, false, null, 2);

        $pdf->rect($x, $y - 28, $w, 28, true, 0.88, 1);
        $pdf->text($x + 146, $y - 18, "RELATÓRIO MENSAL DAS RECEITAS BRUTAS", 11, true);

        $y -= 58;
        $pdf->rect($x, $y, $w, 30, false, null, 1);
        $pdf->text($x + 6, $y + 11, "CNPJ:", 9, false);
        $pdf->text($x + 65, $y + 11, $cnpj, 9, true);

        $y -= 30;
        $pdf->rect($x, $y, $w, 30, false, null, 1);
        $pdf->text($x + 6, $y + 11, "Empreendedor individual:", 9, false);
        $pdf->text($x + 155, $y + 11, $empreendedor, 8.5, true);

        $y -= 30;
        $pdf->rect($x, $y, $w, 30, false, null, 1);
        $pdf->text($x + 6, $y + 11, "Período de apuração:", 9, false);
        $pdf->text($x + 145, $y + 11, $periodoLabel, 9, true);

        $labelW = 360;
        $valueW = $w - $labelW;

        $section = function ($title) use (&$pdf, $x, $w, &$y) {
            $y -= 28;
            $pdf->rect($x, $y, $w, 28, true, 0.88, 1);
            $pdf->text($x + 6, $y + 10, $title, 8.2, true);
        };

        $row = function ($label, $value, $bold = false, $height = 36, $secondLine = "") use (&$pdf, $x, $labelW, $valueW, &$y) {
            $y -= $height;
            $pdf->rect($x, $y, $labelW, $height, false, null, 1);
            $pdf->rect($x + $labelW, $y, $valueW, $height, false, null, 1);
            $pdf->text($x + 6, $y + $height - 15, $label, 7.8, $bold);
            if ($secondLine !== "") {
                $pdf->text($x + 6, $y + $height - 28, $secondLine, 7.8, $bold);
            }
            $pdf->text($x + $labelW + 7, $y + $height - 15, "R$ " . jfPdfMoney($value), 8.5, $bold);
        };

        $section("RECEITA BRUTA MENSAL - REVENDA DE MERCADORIAS (COMÉRCIO)");
        $row("I - Revenda de mercadorias com dispensa de emissão de documento fiscal", $revendaDispensa);
        $row("II - Revenda de mercadorias com documento fiscal emitido", $revendaDocumento);
        $row("III - Total das receitas com revenda de mercadorias (I + II)", $revendaTotal);

        $section("RECEITA BRUTA MENSAL - VENDA DE PRODUTOS INDUSTRIALIZADOS (INDÚSTRIA)");
        $row("IV - Venda de produtos industrializados com dispensa de emissão de", $industriaDispensa, false, 44, "documento fiscal");
        $row("V - Venda de produtos industrializados com documento fiscal emitido", $industriaDocumento);
        $row("VI - Total das receitas com venda de produtos industrializados (IV + V)", $industriaTotal);

        $section("RECEITA BRUTA MENSAL - PRESTAÇÃO DE SERVIÇOS");
        $row("VII - Receita com prestação de serviços com dispensa de emissão de", $servicosDispensa, false, 44, "documento fiscal");
        $row("VIII - Receita com prestação de serviços com documento fiscal emitido", $servicosDocumento);
        $row("IX - Total das receitas com prestação de serviços (VII + VIII)", $servicosTotal);

        $row("X - Total geral das receitas brutas no mês (III + VI + IX)", $totalGeral, true);

        $y -= 58;
        $pdf->rect($x, $y, $labelW, 58, false, null, 1);
        $pdf->rect($x + $labelW, $y, $valueW, 58, false, null, 1);
        $pdf->text($x + 6, $y + 42, "LOCAL E DATA:", 8, false);
        $pdf->text($x + 6, $y + 26, $localData, 8.2, true);
        $pdf->text($x + $labelW + 7, $y + 42, "ASSINATURA DO EMPRESÁRIO:", 8, false);

        $y -= 75;
        $pdf->rect($x, $y, $w, 75, false, null, 1);
        $pdf->text($x + 6, $y + 59, "ENCONTRAM-SE ANEXADOS A ESTE RELATÓRIO:", 7.5, false);
        $pdf->text($x + 6, $y + 44, "- Os documentos fiscais comprobatórios das entradas de mercadorias e serviços tomados referentes ao período;", 7, false);
        $pdf->text($x + 6, $y + 30, "- As notas fiscais relativas às operações ou prestações realizadas eventualmente emitidas.", 7, false);

        return $pdf->output();
    }
}