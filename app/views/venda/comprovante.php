<?php
$vendaBase = $vendaBase ?? null;
$itens = $itens ?? null;
require_once APP_PATH. "/app/views/partials/topo.php"; // Helpers locais para formatação térmica (48 colunas 80mm)
function formatarLinhaTermica($esq, $dir, $colunas = 48) { $espacos = $colunas - mb_strlen($esq, 'UTF-8') - mb_strlen($dir, 'UTF-8'); if ($espacos < 0) $espacos = 1; return $esq. str_repeat(" ", $espacos). $dir;
}
function centerText($text, $width = 48) { $len = mb_strlen($text, 'UTF-8'); if ($len >= $width) return $text; $pad = floor(($width - $len) / 2); return str_repeat(" ", $pad). $text;
} // Resumo geral a partir do item base
// A sua query trouxe apenas a linha da tabela compras.
// Para gerar o cupom certinho, vamos recalcular o total.
$totalItens = 0;
$totalVenda = 0;
$linhasItens = ""; $itensLista = [];
if ($itens && mysqli_num_rows($itens) > 0) { while ($i = mysqli_fetch_assoc($itens)) { $itensLista[] = $i; $totalItens += $i["quantidade"]; $totalVenda += $i["subtotal"]; }
} // Mock de dados para o cupom (já que não temos tabela de configurações)
$cnpj = defined("EMPRESA_CNPJ") ? EMPRESA_CNPJ : "CNPJ não configurado";
$razaoSocial = defined("EMPRESA_RAZAO_SOCIAL") ? EMPRESA_RAZAO_SOCIAL : "Razão social não configurada";
$nomeFantasia = defined("EMPRESA_NOME_FANTASIA") ? EMPRESA_NOME_FANTASIA : APP_NAME;
$endereco = defined("EMPRESA_ENDERECO_COMPLETO") ? EMPRESA_ENDERECO_COMPLETO : "Endereço a informar";
$dataHora = date("d/m/Y H:i", strtotime($vendaBase["created_at"]));
$cupomId = str_pad($vendaBase["id"], 6, "0", STR_PAD_LEFT);
$vendedor = strtoupper(substr($vendaBase["usuario_nome"], 0, 15)); // Pagamento (MOCK: assumindo dinheiro se não houver coluna)
$pgto = "DINHEIRO";
$valorPago = $totalVenda;
$troco = 0;
$obs = "";
?>
<style>.comprovante-wrapper{display:flex;flex-direction:column;align-items:center;padding:20px;animation:fadeInUp.4s ease-out}
@keyframes fadeInUp{from{opacity:0;transform:translateY(15px)}to{opacity:1;transform:translateY(0)}}.alerta-sucesso{background:rgba(39,174,96,.1);border:1px solid #27AE60;color:#27AE60;padding:16px 24px;border-radius:8px;display:flex;align-items:center;gap:12px;font-weight:700;margin-bottom:24px;font-size:16px}
body.dark.alerta-sucesso{background:rgba(46,204,113,.15);color:#2ECC71;border-color:#2ECC71}.papel-termico{ background:#FFFFFF; color:#000000; font-family:'Courier New', Courier, monospace; font-size:13px; /* Aproximadamente 48 colunas em 300px */ line-height:1.2; padding:20px; width:340px; /* Largura ideal na tela simulando 80mm */ box-shadow:0 10px 30px rgba(0,0,0,.15); position:relative; white-space:pre; /* Mantém os espaços exatos do cupom */
}.papel-termico::before{ content:"";position:absolute;top:-5px;left:0;right:0;height:5px; background-image:linear-gradient(135deg,transparent 50%,#FFF 50%),linear-gradient(45deg,transparent 50%,#FFF 50%); background-size:10px 10px;
}.papel-termico::after{ content:"";position:absolute;bottom:-5px;left:0;right:0;height:5px; background-image:linear-gradient(135deg,#FFF 50%,transparent 50%),linear-gradient(45deg,#FFF 50%,transparent 50%); background-size:10px 10px;
}.acoes-cupom{display:flex;gap:12px;margin-top:24px;width:340px}.btn-print{flex:1;background:#2C2C2C;color:#FFF;border:none;padding:12px;border-radius:6px;font-weight:700;text-transform:uppercase;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:all.2s}.btn-print:hover{background:#000}.btn-novo{flex:1;background:var(--primary);color:#1A1A1A;border:none;padding:12px;border-radius:6px;font-weight:700;text-transform:uppercase;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:8px;transition:all.2s}.btn-novo:hover{background:var(--primary-dark)} /* ESCONDER TUDO EXCETO O CUPOM NA IMPRESSÃO */
@media print { body * { visibility: hidden; } body { background: #FFF; margin:0; padding:0; }.papel-termico,.papel-termico * { visibility: visible; }.papel-termico { position: absolute; left: 0; top: 0; width: 80mm; /* Força 80mm na impressora térmica */ box-shadow: none; padding:0; margin:0; font-size: 11px; /* Ajuste para caber as 48 colunas no papel real */ }.papel-termico::before,.papel-termico::after { display: none; }
}






</style> <div class="comprovante-wrapper"> <div class="alerta-sucesso"> <?php echo icone("check", 24); ?> Venda Finalizada com Sucesso! </div> <!-- O bloco abaixo formata exatamente 48 colunas --> <div class="papel-termico" id="cupom">
<?php
// CABEÇALHO
echo centerText(mb_strtoupper($nomeFantasia, 'UTF-8')). "\n";
echo centerText("CNPJ: ". $cnpj). "\n";
echo centerText(mb_substr($razaoSocial, 0, 46, "UTF-8")). "\n";
if (!empty($endereco) && $endereco !== "Endereço a informar") {
    echo centerText(mb_substr($endereco, 0, 46, "UTF-8")). "\n";
}
echo str_repeat("=", 48). "\n"; // DATA E CUPOM
echo formatarLinhaTermica($dataHora, "CUPOM: ". $cupomId). "\n";
echo str_repeat("-", 48). "\n"; // TÍTULO
echo centerText("COMPROVANTE DE PAGAMENTO"). "\n";
echo str_repeat("-", 48). "\n"; // CABEÇALHO ITENS
// PRODUTO (24) | QTD (5) | UN (4) | VALOR (12)
echo "PRODUTO QTD UN VALOR\n";
echo str_repeat("-", 48). "\n"; // ITENS
foreach ($itensLista as $i) { // Trunca nome do produto em 24 caracteres $nome = mb_substr($i["produto_nome"], 0, 24, 'UTF-8'); $nome = mb_str_pad($nome, 24, " ", STR_PAD_RIGHT); $qtd = str_pad($i["quantidade"], 4, " ", STR_PAD_LEFT); $un = " UN "; $valor = str_pad(number_format($i["subtotal"], 2, ",", "."), 12, " ", STR_PAD_LEFT); echo "{$nome}{$qtd}{$un}{$valor}\n";
} echo "\n". str_repeat("-", 48). "\n"; // TOTAIS
echo formatarLinhaTermica("QTD. TOTAL DE ITENS", strval($totalItens)). "\n";
echo formatarLinhaTermica("VALOR TOTAL R$", number_format($totalVenda, 2, ",", ".")). "\n";
echo str_repeat("-", 48). "\n"; // PAGAMENTO
echo formatarLinhaTermica("FORMA DE PAGAMENTO", $pgto). "\n\n"; echo centerText("CONVERSAO E VALOR PAGO EM REAIS"). "\n";
echo str_repeat("=", 48). "\n"; // FINALIZAÇÃO
echo centerText("CONSUMIDOR NAO IDENTIFICADO"). "\n";
echo str_repeat("=", 48). "\n";
echo centerText("Vendedor: ". $vendedor). "\n";
echo centerText("Obrigado pela preferencia!"). "\n";
echo centerText("Volte sempre."). "\n\n\n";
?>
</div> <div class="acoes-cupom"> <button class="btn-print" onclick="window.print()">🖨️ IMPRIMIR RECIBO</button> <a href="<?php echo linkRota("venda", "pdv"); ?>" class="btn-novo"><?php echo icone("caixa", 18); ?> NOVO CAIXA</a> </div>
</div> <?php
// Função auxiliar local para padding correto com acentuação
function mb_str_pad($input, $pad_length, $pad_string = ' ', $pad_type = STR_PAD_RIGHT, $encoding = 'UTF-8') { $diff = $pad_length - mb_strlen($input, $encoding); return match ($pad_type) { STR_PAD_RIGHT => $input. str_repeat($pad_string, max(0, $diff)), STR_PAD_LEFT => str_repeat($pad_string, max(0, $diff)). $input, STR_PAD_BOTH => str_repeat($pad_string, max(0, floor($diff / 2))). $input. str_repeat($pad_string, max(0, ceil($diff / 2))), default => $input, };
}
require_once APP_PATH. "/app/views/partials/rodape.php";
?>