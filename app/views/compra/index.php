<?php
$total = $total ?? ["total" => 0, "subtotal" => 0];
$res = $res ?? null;

if (!function_exists("jfHistSvg")) {
    function jfHistSvg($nome) {
        $icons = [
            "historico" => '<circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l4 2"></path>',
            "vendas" => '<path d="M3 3v18h18"></path><path d="M7 15l4-4 3 3 5-6"></path>',
            "dinheiro" => '<line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>',
            "ticket" => '<path d="M4 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-3a2 2 0 0 0 0-4V7z"></path>',
            "mei" => '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><path d="M14 2v6h6"></path><path d="M8 13h8"></path><path d="M8 17h6"></path>',
            "busca" => '<circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path>',
            "filtro" => '<path d="M22 3H2l8 9v7l4 2v-9l8-9z"></path>',
            "csv" => '<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path><path d="M7 10l5 5 5-5"></path><path d="M12 15V3"></path>',
            "print" => '<path d="M6 9V2h12v7"></path><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path><path d="M6 14h12v8H6z"></path>',
            "calendario" => '<rect x="3" y="4" width="18" height="17" rx="2"></rect><path d="M16 2v4"></path><path d="M8 2v4"></path><path d="M3 10h18"></path>',
            "produto" => '<rect x="3" y="3" width="18" height="18" rx="3"></rect><path d="M7 8h10"></path><path d="M7 12h10"></path><path d="M7 16h6"></path>',
            "codigo" => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>',
            "qtd" => '<path d="M12 5v14"></path><path d="M5 12h14"></path>',
            "user" => '<path d="M20 21a8 8 0 0 0-16 0"></path><circle cx="12" cy="7" r="4"></circle>',
            "empresa" => '<path d="M3 21h18"></path><path d="M5 21V7l8-4v18"></path><path d="M19 21V11l-6-4"></path><path d="M9 9h.01"></path><path d="M9 13h.01"></path><path d="M9 17h.01"></path>',
        ];
        $path = $icons[$nome] ?? $icons["historico"];
        return '<span class="jf-hist-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">' . $path . '</svg></span>';
    }
}

$compras = [];
if ($res && $res instanceof mysqli_result) {
    while ($r = mysqli_fetch_assoc($res)) {
        $compras[] = $r;
    }
}

$totalVendas = (int)($total["total"] ?? count($compras));
$valorTotal = (float)($total["subtotal"] ?? 0);

if ($valorTotal <= 0 && !empty($compras)) {
    foreach ($compras as $c) {
        $valorTotal += (float)($c["subtotal"] ?? 0);
    }
}

$periodoAtual = date("Y-m");
$ticketMedio = $totalVendas > 0 ? ($valorTotal / $totalVendas) : 0;

$empresa = [
    "cnpj" => defined("EMPRESA_CNPJ") ? EMPRESA_CNPJ : "CNPJ não configurado",
    "razao" => defined("EMPRESA_RAZAO_SOCIAL") ? EMPRESA_RAZAO_SOCIAL : "Razão social não configurada",
    "porte" => defined("EMPRESA_PORTE") ? EMPRESA_PORTE : "Microempreendedor Individual (MEI)",
    "situacao" => defined("EMPRESA_SITUACAO") ? EMPRESA_SITUACAO : "Ativa",
    "capital" => defined("EMPRESA_CAPITAL_SOCIAL") ? EMPRESA_CAPITAL_SOCIAL : 10000,
];

require_once APP_PATH . "/app/views/partials/topo.php";
?>

<style id="jf-mei-oficial-inline">
.jf-hist-ico{display:inline-flex;align-items:center;justify-content:center;width:18px;height:18px;min-width:18px;color:var(--primary);vertical-align:-3px}
.jf-hist-ico svg{width:100%;height:100%;display:block}
.hist-page-mei{display:grid;gap:18px;animation:jfHistIn .22s ease-out both}
@keyframes jfHistIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
.hist-hero-mei{border:1px solid var(--cb);border-radius:24px;padding:22px;background:radial-gradient(circle at top right,rgba(255,184,0,.12),transparent 34%),linear-gradient(180deg,var(--cd),var(--bg2));box-shadow:0 16px 42px var(--sh);display:flex;align-items:flex-start;justify-content:space-between;gap:18px;flex-wrap:wrap}
.hist-title-mei{display:flex;align-items:center;gap:13px}
.hist-title-mei>.jf-hist-ico{width:46px;height:46px;border-radius:15px;background:var(--gold-grad);color:#111;padding:12px;box-shadow:0 12px 24px rgba(255,184,0,.18)}
.hist-title-mei h1{margin:0;color:var(--tx);font-size:26px;line-height:1;font-weight:950;letter-spacing:-.035em}
.hist-title-mei p{margin:8px 0 0;color:var(--tx-soft);font-size:13px;line-height:1.45;font-weight:650}
.hist-hero-actions{display:flex;gap:10px;flex-wrap:wrap}
.hist-action-btn{width:auto!important;min-width:138px;height:40px;margin:0!important;padding:0 13px!important;border-radius:14px!important;border:1px solid var(--cb)!important;background:var(--cd)!important;color:var(--tx)!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:8px!important;font:inherit!important;font-size:11px!important;font-weight:950!important;text-transform:uppercase!important;box-shadow:0 8px 18px var(--sh)!important;cursor:pointer!important;text-decoration:none!important}
.hist-action-btn.primary{border:0!important;background:var(--gold-grad)!important;color:#111!important}
.hist-action-btn.primary .jf-hist-ico{color:#111}
.hist-metrics-mei{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}
.hist-metric-card{border:1px solid var(--cb);border-radius:20px;background:var(--cd);box-shadow:0 10px 28px var(--sh);padding:18px;display:grid;grid-template-columns:42px minmax(0,1fr);gap:14px;align-items:center;transition:.16s ease}
.hist-metric-card:hover{transform:translateY(-1px);border-color:rgba(255,184,0,.45)}
.hist-metric-icon{width:42px;height:42px;border-radius:14px;display:inline-flex;align-items:center;justify-content:center;background:rgba(255,184,0,.08);border:1px solid rgba(255,184,0,.36)}
.hist-metric-icon .jf-hist-ico{width:20px;height:20px}
.hist-metric-card small,.hist-mei-box small{display:block;color:var(--tx-soft);font-size:10px;font-weight:900;text-transform:uppercase;letter-spacing:.055em;margin-bottom:6px}
.hist-metric-card strong,.hist-mei-box strong{display:block;color:var(--tx);font-size:20px;line-height:1.05;font-weight:950}
.hist-mei-panel,.hist-filter-panel,.hist-table-panel,.hist-empresa-panel{border:1px solid var(--cb);border-radius:22px;background:var(--cd);box-shadow:0 12px 32px var(--sh);overflow:hidden}
.hist-section-head{min-height:58px;padding:0 20px;border-bottom:1px solid var(--cb);display:flex;align-items:center;justify-content:space-between;gap:12px}
.hist-section-head h2{margin:0!important;padding:0!important;border:0!important;color:var(--tx)!important;display:flex!important;align-items:center!important;gap:10px!important;font-size:15px!important;font-weight:950!important;text-transform:uppercase!important;letter-spacing:.035em!important}
.hist-section-head small{color:var(--tx-soft);font-size:11px;font-weight:800}
.hist-empresa-grid,.hist-mei-grid{padding:20px;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}
.hist-mei-box{border:1px solid var(--cb);border-radius:16px;padding:16px;background:rgba(255,255,255,.02)}
.hist-mei-note{margin:0 20px 20px;border:1px dashed rgba(255,184,0,.42);border-radius:16px;padding:14px;background:rgba(255,184,0,.07);color:var(--tx-soft);font-size:12px;line-height:1.5;font-weight:700}
.hist-mei-note b{color:var(--tx)}
.hist-filter-grid{padding:20px;display:grid;grid-template-columns:2fr 1fr 1fr 1fr 1fr;gap:14px;align-items:end}
.hist-field label{display:flex!important;align-items:center!important;gap:8px!important;margin:0 0 8px!important;color:var(--tx-soft)!important;font-size:10px!important;font-weight:900!important;text-transform:uppercase!important;letter-spacing:.06em!important}
.hist-field input,.hist-field select{width:100%!important;height:44px!important;margin:0!important;padding:0 13px!important;background:var(--ib)!important;color:var(--it)!important;font:inherit!important;font-size:13px!important;font-weight:700!important;border-radius:14px!important;border:1px solid var(--ir)!important}
.hist-table-wrap{overflow:auto;max-height:620px}
.hist-table-final{width:100%;border-collapse:separate!important;border-spacing:0!important;border:0!important;box-shadow:none!important;font-size:12px!important}
.hist-table-final th{position:sticky;top:0;z-index:1;padding:13px 14px!important;background:var(--th)!important;color:var(--tt)!important;font-size:10px!important;font-weight:950!important;text-transform:uppercase!important;letter-spacing:.04em!important;white-space:nowrap}
.hist-table-final td{padding:13px 14px!important;background:var(--td)!important;color:var(--tv)!important;vertical-align:middle!important;border-bottom:1px solid var(--tb)!important}
.hist-table-final tr:hover td{background:var(--ho)!important}
.hist-code{display:inline-flex;align-items:center;min-height:24px;padding:0 8px;border-radius:999px;background:rgba(255,184,0,.08);border:1px solid rgba(255,184,0,.36);color:var(--primary);font-size:10px;font-weight:950;font-family:ui-monospace,Menlo,Consolas,monospace}
.hist-empty{text-align:center;padding:34px!important;color:var(--tx-soft)!important;font-weight:700}
.hist-row-hidden{display:none!important}
body:not(.dark) .hist-hero-mei,body:not(.dark) .hist-metric-card,body:not(.dark) .hist-mei-panel,body:not(.dark) .hist-filter-panel,body:not(.dark) .hist-table-panel,body:not(.dark) .hist-empresa-panel{border-color:rgba(17,24,39,.13)!important;background:linear-gradient(180deg,rgba(255,255,255,.99),rgba(248,248,248,.95))!important;box-shadow:0 14px 34px rgba(17,24,39,.065)!important}
@media(max-width:1050px){.hist-metrics-mei,.hist-mei-grid,.hist-empresa-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.hist-filter-grid{grid-template-columns:1fr 1fr}.hist-field:first-child{grid-column:1/-1}}
@media(max-width:700px){.hist-hero-mei{border-radius:18px}.hist-title-mei h1{font-size:22px}.hist-hero-actions,.hist-action-btn{width:100%!important}.hist-metrics-mei,.hist-mei-grid,.hist-empresa-grid,.hist-filter-grid{grid-template-columns:1fr}}
@media print{header,footer,.nv-links,.user-bar,.hist-hero-actions,.hist-filter-panel,script{display:none!important}.ct,body{background:#fff!important;color:#111!important;margin:0!important;padding:0!important;max-width:none!important}.hist-table-wrap{max-height:none!important;overflow:visible!important}.hist-hero-mei,.hist-mei-panel,.hist-table-panel,.hist-empresa-panel{box-shadow:none!important;border:1px solid #ddd!important;margin-bottom:14px!important}.hist-table-final th,.hist-table-final td{color:#111!important;background:#fff!important;border-bottom:1px solid #ddd!important}}
</style>

<div class="hist-page-mei">
    <section class="apolo-page-hero apolo-page-hero-historico">
    <div class="apolo-page-hero-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7"></path><path d="M3 3v6h6"></path><path d="M12 7v5l3 2"></path></svg>
    </div>
    <div class="apolo-page-hero-content">
        
        
    </div>
</section>
<div class="apolo-header-substituido"><section class="hist-hero-mei">
        <div class="hist-title-mei">
            <?php echo jfHistSvg("mei"); ?>
            <div>
                <h1>Relatórios MEI</h1>
                <p>Relatório Mensal das Receitas Brutas padronizado, com dados oficiais da empresa e vendas do período.</p>
            </div>
        </div>

        <div class="hist-hero-actions">
            <button type="button" class="hist-action-btn" id="btnHistCsv"><?php echo jfHistSvg("csv"); ?> Exportar CSV</button>
            <button type="button" class="hist-action-btn" id="btnHistPrint"><?php echo jfHistSvg("print"); ?> Imprimir</button>
            <a href="<?php echo linkRota("compra", "meiPdf", ["periodo" => $periodoAtual, "tipo_receita" => "dispensa"]); ?>" class="hist-action-btn primary" id="btnHistMeiPdf" target="_blank"><?php echo jfHistSvg("mei"); ?> PDF Oficial MEI</a>
        </div>
    </section></div>

    <section class="hist-empresa-panel">
        <div class="hist-section-head">
            <h2><?php echo jfHistSvg("empresa"); ?> Dados da empresa</h2>
            <small>Usados nos relatórios e comprovantes.</small>
        </div>

        <div class="hist-empresa-grid">
            <div class="hist-mei-box"><small>CNPJ</small><strong><?php echo htmlspecialchars($empresa["cnpj"], ENT_QUOTES, "UTF-8"); ?></strong></div>
            <div class="hist-mei-box"><small>Razão Social</small><strong><?php echo htmlspecialchars($empresa["razao"], ENT_QUOTES, "UTF-8"); ?></strong></div>
            <div class="hist-mei-box"><small>Porte</small><strong><?php echo htmlspecialchars($empresa["porte"], ENT_QUOTES, "UTF-8"); ?></strong></div>
            <div class="hist-mei-box"><small>Situação</small><strong><?php echo htmlspecialchars($empresa["situacao"], ENT_QUOTES, "UTF-8"); ?></strong></div>
        </div>
    </section>

    <section class="hist-metrics-mei">
        <div class="hist-metric-card">
            <div class="hist-metric-icon"><?php echo jfHistSvg("vendas"); ?></div>
            <div><small>Total de vendas</small><strong><?php echo (int)$totalVendas; ?></strong></div>
        </div>
        <div class="hist-metric-card">
            <div class="hist-metric-icon"><?php echo jfHistSvg("dinheiro"); ?></div>
            <div><small>Faturamento total</small><strong><?php echo formatarPrecoBR($valorTotal); ?></strong></div>
        </div>
        <div class="hist-metric-card">
            <div class="hist-metric-icon"><?php echo jfHistSvg("ticket"); ?></div>
            <div><small>Ticket médio</small><strong><?php echo formatarPrecoBR($ticketMedio); ?></strong></div>
        </div>
        <div class="hist-metric-card">
            <div class="hist-metric-icon"><?php echo jfHistSvg("mei"); ?></div>
            <div><small>Capital Social</small><strong><?php echo formatarPrecoBR($empresa["capital"]); ?></strong></div>
        </div>
    </section>

    <section class="hist-mei-panel" id="histMeiPanel">
        <div class="hist-section-head">
            <h2><?php echo jfHistSvg("mei"); ?> Relatório Mensal das Receitas Brutas</h2>
            <small>Modelo padronizado para MEI.</small>
        </div>

        <div class="hist-mei-grid">
            <div class="hist-mei-box"><small>Período selecionado</small><strong id="meiPeriodoLabel">Todos os registros</strong></div>
            <div class="hist-mei-box"><small>Vendas no período</small><strong id="meiTotalVendas"><?php echo (int)$totalVendas; ?></strong></div>
            <div class="hist-mei-box"><small>Receita bruta</small><strong id="meiReceitaBruta"><?php echo formatarPrecoBR($valorTotal); ?></strong></div>
            <div class="hist-mei-box"><small>Itens vendidos</small><strong id="meiItensVendidos">0</strong></div>
        </div>

        <div class="hist-mei-note">
            <b>Classificação padrão:</b> as vendas do sistema entram como “Revenda de mercadorias com dispensa de emissão de documento fiscal”.
            Se precisar lançar em “documento fiscal emitido”, altere o campo abaixo antes de gerar o PDF.
        </div>
    </section>

    <section class="hist-filter-panel">
        <div class="hist-section-head">
            <h2><?php echo jfHistSvg("filtro"); ?> Filtros</h2>
            <small>O PDF usa o mês escolhido abaixo.</small>
        </div>

        <div class="hist-filter-grid">
            <div class="hist-field">
                <label><?php echo jfHistSvg("busca"); ?> Buscar</label>
                <input type="search" id="histBusca" placeholder="Produto, código, vendedor, data...">
            </div>

            <div class="hist-field">
                <label><?php echo jfHistSvg("calendario"); ?> Mês do MEI</label>
                <input type="month" id="histMesMei" value="<?php echo date("Y-m"); ?>">
            </div>

            <div class="hist-field">
                <label><?php echo jfHistSvg("filtro"); ?> Receita</label>
                <select id="histTipoReceita">
                    <option value="dispensa">I - Dispensa de documento fiscal</option>
                    <option value="documento">II - Documento fiscal emitido</option>
                </select>
            </div>

            <div class="hist-field">
                <label><?php echo jfHistSvg("calendario"); ?> Período visual</label>
                <select id="histPeriodo">
                    <option value="todos">Todos</option>
                    <option value="hoje">Hoje</option>
                    <option value="semana">Últimos 7 dias</option>
                    <option value="mes">Mês atual</option>
                </select>
            </div>

            <div class="hist-field">
                <label><?php echo jfHistSvg("mei"); ?> PDF</label>
                <a href="<?php echo linkRota("compra", "meiPdf", ["periodo" => $periodoAtual, "tipo_receita" => "dispensa"]); ?>" class="hist-action-btn primary" id="btnPdfMeiFiltro" target="_blank" style="height:44px;width:100%!important"><?php echo jfHistSvg("mei"); ?> Gerar</a>
            </div>
        </div>
    </section>

    <section class="hist-table-panel">
        <div class="hist-section-head">
            <h2><?php echo jfHistSvg("historico"); ?> Vendas registradas</h2>
            <small><span id="histResultadoCount"><?php echo count($compras); ?></span> registro(s) visível(is).</small>
        </div>

        <div class="hist-table-wrap">
            <table class="hist-table-final" id="histTabela">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th><?php echo jfHistSvg("produto"); ?> Produto</th>
                        <th><?php echo jfHistSvg("codigo"); ?> Código</th>
                        <th><?php echo jfHistSvg("qtd"); ?> Qtd</th>
                        <th><?php echo jfHistSvg("dinheiro"); ?> Preço Un.</th>
                        <th><?php echo jfHistSvg("dinheiro"); ?> Subtotal</th>
                        <th><?php echo jfHistSvg("user"); ?> Vendedor</th>
                        <th><?php echo jfHistSvg("calendario"); ?> Data</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($compras)): ?>
                    <?php foreach ($compras as $r): ?>
                        <?php
                            $dataRaw = (string)($r["created_at"] ?? "");
                            $dataDia = substr($dataRaw, 0, 10);
                            $subtotalLinha = (float)($r["subtotal"] ?? 0);
                            $qtdLinha = (int)($r["quantidade"] ?? 0);
                            $search = implode(" ", [
                                $r["id"] ?? "",
                                $r["produto_nome"] ?? "",
                                $r["codigo"] ?? "",
                                $qtdLinha,
                                $r["preco_unitario"] ?? "",
                                $subtotalLinha,
                                $r["usuario_nome"] ?? "",
                                $dataRaw
                            ]);
                        ?>
                        <tr
                            data-hist-row="1"
                            data-date="<?php echo htmlspecialchars($dataDia, ENT_QUOTES, "UTF-8"); ?>"
                            data-subtotal="<?php echo htmlspecialchars((string)$subtotalLinha, ENT_QUOTES, "UTF-8"); ?>"
                            data-qtd="<?php echo (int)$qtdLinha; ?>"
                            data-search="<?php echo htmlspecialchars(mb_strtolower($search, "UTF-8"), ENT_QUOTES, "UTF-8"); ?>"
                        >
                            <td><?php echo (int)($r["id"] ?? 0); ?></td>
                            <td><b><?php echo htmlspecialchars($r["produto_nome"] ?? "", ENT_QUOTES, "UTF-8"); ?></b></td>
                            <td><span class="hist-code"><?php echo htmlspecialchars($r["codigo"] ?? "", ENT_QUOTES, "UTF-8"); ?></span></td>
                            <td><?php echo $qtdLinha; ?></td>
                            <td><?php echo formatarPrecoBR($r["preco_unitario"] ?? 0); ?></td>
                            <td><b><?php echo formatarPrecoBR($subtotalLinha); ?></b></td>
                            <td><?php echo htmlspecialchars($r["usuario_nome"] ?? "", ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo !empty($dataRaw) ? date("d/m/Y H:i", strtotime($dataRaw)) : "-"; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="8" class="hist-empty">Nenhuma venda registrada.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const busca = document.getElementById("histBusca");
    const periodo = document.getElementById("histPeriodo");
    const mesMei = document.getElementById("histMesMei");
    const tipoReceita = document.getElementById("histTipoReceita");
    const pdfTopo = document.getElementById("btnHistMeiPdf");
    const pdfFiltro = document.getElementById("btnPdfMeiFiltro");
    const csv = document.getElementById("btnHistCsv");
    const print = document.getElementById("btnHistPrint");

    const fmt = new Intl.NumberFormat("pt-BR", { style: "currency", currency: "BRL" });

    function norm(s) {
        return String(s || "").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
    }

    function rows() {
        return Array.from(document.querySelectorAll("#histTabela tbody tr[data-hist-row='1']"));
    }

    function today() {
        return new Date().toISOString().slice(0, 10);
    }

    function addDays(ymd, days) {
        const d = new Date(ymd + "T00:00:00");
        d.setDate(d.getDate() + days);
        return d.toISOString().slice(0, 10);
    }

    function monthStart() {
        const d = new Date();
        return d.getFullYear() + "-" + String(d.getMonth() + 1).padStart(2, "0") + "-01";
    }

    function range() {
        const p = periodo ? periodo.value : "todos";
        const h = today();
        if (p === "hoje") return [h, h];
        if (p === "semana") return [addDays(h, -6), h];
        if (p === "mes") return [monthStart(), h];
        return ["0000-01-01", "9999-12-31"];
    }

    function updatePdfLinks() {
        const mes = mesMei && mesMei.value ? mesMei.value : "<?php echo date("Y-m"); ?>";
        const tipo = tipoReceita && tipoReceita.value ? tipoReceita.value : "dispensa";
        const url = "<?php echo BASE_URL; ?>/index.php?url=compra/meiPdf&periodo=" + encodeURIComponent(mes) + "&tipo_receita=" + encodeURIComponent(tipo);

        if (pdfTopo) pdfTopo.href = url;
        if (pdfFiltro) pdfFiltro.href = url;
    }

    function apply() {
        const q = norm(busca ? busca.value : "");
        const r = range();
        let count = 0;
        let receita = 0;
        let itens = 0;

        rows().forEach(function (tr) {
            const date = tr.dataset.date || "";
            const text = norm(tr.dataset.search || tr.textContent || "");
            const okText = !q || text.indexOf(q) >= 0;
            const okDate = date >= r[0] && date <= r[1];
            const visible = okText && okDate;

            tr.classList.toggle("hist-row-hidden", !visible);

            if (visible) {
                count++;
                receita += Number(tr.dataset.subtotal || 0);
                itens += Number(tr.dataset.qtd || 0);
            }
        });

        const countEl = document.getElementById("histResultadoCount");
        const meiTotal = document.getElementById("meiTotalVendas");
        const meiReceita = document.getElementById("meiReceitaBruta");
        const meiItens = document.getElementById("meiItensVendidos");
        const meiPeriodo = document.getElementById("meiPeriodoLabel");

        if (countEl) countEl.textContent = String(count);
        if (meiTotal) meiTotal.textContent = String(count);
        if (meiReceita) meiReceita.textContent = fmt.format(receita);
        if (meiItens) meiItens.textContent = String(itens);
        if (meiPeriodo) meiPeriodo.textContent = mesMei && mesMei.value ? mesMei.value : "Todos os registros";

        updatePdfLinks();
    }

    function exportCsv() {
        apply();

        const visibleRows = rows().filter(tr => !tr.classList.contains("hist-row-hidden"));
        const lines = [["ID", "Produto", "Código", "Qtd", "Preço Unitário", "Subtotal", "Vendedor", "Data"]];

        visibleRows.forEach(function (tr) {
            lines.push(Array.from(tr.children).map(td => td.textContent.replace(/\s+/g, " ").trim()));
        });

        const csvText = lines.map(line => line.map(v => '"' + String(v).replace(/"/g, '""') + '"').join(";")).join("\n");
        const blob = new Blob(["\ufeff" + csvText], { type: "text/csv;charset=utf-8" });
        const url = URL.createObjectURL(blob);
        const a = document.createElement("a");
        a.href = url;
        a.download = "historico_mei_" + (mesMei && mesMei.value ? mesMei.value : "<?php echo date("Y-m"); ?>") + ".csv";
        document.body.appendChild(a);
        a.click();
        a.remove();
        URL.revokeObjectURL(url);
    }

    [busca, periodo, mesMei, tipoReceita].forEach(function (el) {
        if (!el) return;
        el.addEventListener("input", apply);
        el.addEventListener("change", apply);
    });

    if (csv) csv.addEventListener("click", exportCsv);
    if (print) print.addEventListener("click", function () { apply(); window.print(); });

    apply();
});
</script>


<!-- APOLO_HISTORICO_ORGANIZACAO_ICONS_START -->
<style id="apolo-historico-organizacao-icons-style">
/* =========================================================
   APOLO - Histórico/Relatórios: organização, fontes e ícones
   Escopo visual. Não altera lógica.
   ========================================================= */

/* Página mais respirada */
.hist-page-mei{
    gap:16px!important;
}

/* Hero: reduz exageros e melhora hierarquia */
.hist-title-mei h1{
    font-size:23px!important;
    line-height:1.08!important;
    letter-spacing:-.028em!important;
}

.hist-title-mei p{
    max-width:760px!important;
    font-size:12px!important;
    line-height:1.38!important;
    font-weight:650!important;
}

.hist-title-mei > .jf-hist-ico{
    width:42px!important;
    height:42px!important;
    min-width:42px!important;
}

/* Cards de métricas superiores mais discretos */
.hist-metric-card{
    padding:15px 16px!important;
    grid-template-columns:38px minmax(0,1fr)!important;
    gap:12px!important;
    border-radius:18px!important;
}

.hist-metric-icon{
    width:38px!important;
    height:38px!important;
    border-radius:13px!important;
}

.hist-metric-icon .jf-hist-ico{
    width:18px!important;
    height:18px!important;
}

.hist-metric-card small,
.hist-mei-box small{
    font-size:9.5px!important;
    line-height:1.15!important;
    letter-spacing:.05em!important;
    margin-bottom:5px!important;
}

.hist-metric-card strong{
    font-size:18px!important;
    line-height:1.05!important;
}

.hist-mei-box strong{
    font-size:17px!important;
    line-height:1.15!important;
}

/* Cabeçalhos das seções */
.hist-section-head{
    min-height:54px!important;
    padding:0 18px!important;
}

.hist-section-head h2{
    font-size:13px!important;
    line-height:1.15!important;
    letter-spacing:.03em!important;
    gap:8px!important;
}

.hist-section-head h2 .jf-hist-ico{
    width:16px!important;
    height:16px!important;
    min-width:16px!important;
}

.hist-section-head small{
    font-size:10px!important;
    line-height:1.2!important;
}

/* Dados da empresa e relatório mensal com melhor organização */
.hist-empresa-grid,
.hist-mei-grid{
    padding:18px!important;
    gap:12px!important;
}

.hist-mei-box{
    position:relative!important;
    display:grid!important;
    grid-template-columns:34px minmax(0,1fr)!important;
    align-items:center!important;
    gap:11px!important;
    min-height:78px!important;
    padding:14px 15px!important;
    border-radius:16px!important;
}

.hist-mei-box > small,
.hist-mei-box > strong{
    grid-column:2!important;
}

.apolo-hist-card-icon{
    grid-row:1 / span 2!important;
    grid-column:1!important;
    width:34px!important;
    height:34px!important;
    border-radius:12px!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    color:var(--primary)!important;
    background:rgba(255,184,0,.08)!important;
    border:1px solid rgba(255,184,0,.30)!important;
}

.apolo-hist-card-icon svg{
    width:17px!important;
    height:17px!important;
    display:block!important;
    stroke:currentColor!important;
}

/* Observação / Classificação padrão */
.hist-mei-note{
    position:relative!important;
    display:grid!important;
    grid-template-columns:34px minmax(0,1fr)!important;
    gap:11px!important;
    align-items:flex-start!important;
    margin:0 18px 18px!important;
    padding:14px 15px!important;
    font-size:11px!important;
    line-height:1.42!important;
    font-weight:650!important;
}

.hist-mei-note b{
    font-size:11px!important;
    font-weight:900!important;
}

.apolo-hist-note-icon{
    width:34px!important;
    height:34px!important;
    border-radius:12px!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    color:var(--primary)!important;
    background:rgba(255,184,0,.10)!important;
    border:1px solid rgba(255,184,0,.34)!important;
}

.apolo-hist-note-icon svg{
    width:17px!important;
    height:17px!important;
    display:block!important;
    stroke:currentColor!important;
}

/* Filtros e tabela: fontes menores e mais consistentes */
.hist-field label{
    font-size:9.5px!important;
    letter-spacing:.055em!important;
}

.hist-field input,
.hist-field select{
    height:42px!important;
    font-size:12px!important;
    font-weight:700!important;
    border-radius:13px!important;
}

.hist-action-btn{
    height:38px!important;
    min-width:128px!important;
    font-size:10px!important;
    border-radius:13px!important;
}

.hist-table-final{
    font-size:11px!important;
}

.hist-table-final th{
    padding:11px 12px!important;
    font-size:9px!important;
}

.hist-table-final td{
    padding:11px 12px!important;
    font-size:11px!important;
}

.hist-code{
    min-height:22px!important;
    font-size:9px!important;
}

/* Tema claro */
body:not(.dark) .apolo-hist-card-icon,
body:not(.dark) .apolo-hist-note-icon{
    background:rgba(255,184,0,.10)!important;
    border-color:rgba(255,184,0,.36)!important;
    color:#d49400!important;
}

/* Responsivo */
@media(max-width:1050px){
    .hist-mei-box{
        min-height:74px!important;
    }
}

@media(max-width:700px){
    .hist-title-mei h1{
        font-size:20px!important;
    }

    .hist-title-mei p{
        font-size:11px!important;
    }

    .hist-empresa-grid,
    .hist-mei-grid{
        padding:14px!important;
    }

    .hist-mei-note{
        margin:0 14px 14px!important;
    }

    .hist-mei-box{
        grid-template-columns:32px minmax(0,1fr)!important;
        min-height:70px!important;
    }
}
</style>

<script id="apolo-historico-organizacao-icons-script">
(function(){
    if (window.__apoloHistoricoOrganizacaoIcons) return;
    window.__apoloHistoricoOrganizacaoIcons = true;

    function norm(s){
        return String(s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function svg(name){
        var icons = {
            cnpj: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"></rect><path d="M7 8h10"></path><path d="M7 12h10"></path><path d="M7 16h6"></path></svg>',
            razao: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"></path><path d="M5 21V7l7-4 7 4v14"></path><path d="M9 10h.01"></path><path d="M12 10h.01"></path><path d="M15 10h.01"></path><path d="M9 14h.01"></path><path d="M12 14h.01"></path><path d="M15 14h.01"></path></svg>',
            porte: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19V5"></path><path d="M4 5h11l-1 4 1 4H4"></path><path d="M4 19h16"></path></svg>',
            situacao: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M8.5 12.5l2.2 2.2 4.8-5.4"></path></svg>',
            periodo: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="17" rx="2"></rect><path d="M16 2v4"></path><path d="M8 2v4"></path><path d="M3 10h18"></path></svg>',
            vendas: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"></path><path d="M7 15l4-4 3 3 5-6"></path></svg>',
            receita: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1v22"></path><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>',
            itens: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8 12 3 3 8l9 5 9-5z"></path><path d="M3 8v8l9 5 9-5V8"></path><path d="M12 13v8"></path></svg>',
            info: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><path d="M12 16v-4"></path><path d="M12 8h.01"></path></svg>'
        };

        return icons[name] || icons.info;
    }

    function iconFor(label){
        label = norm(label);

        if (label === 'cnpj') return 'cnpj';
        if (label === 'razao social' || label === 'razão social') return 'razao';
        if (label === 'porte') return 'porte';
        if (label === 'situacao' || label === 'situação') return 'situacao';

        if (label === 'periodo selecionado' || label === 'período selecionado') return 'periodo';
        if (label === 'vendas no periodo' || label === 'vendas no período') return 'vendas';
        if (label === 'receita bruta') return 'receita';
        if (label === 'itens vendidos') return 'itens';

        return null;
    }

    function aplicarIconesCards(){
        var boxes = Array.prototype.slice.call(document.querySelectorAll('.hist-empresa-panel .hist-mei-box, #histMeiPanel .hist-mei-box'));

        boxes.forEach(function(box){
            if (box.querySelector('.apolo-hist-card-icon')) return;

            var small = box.querySelector('small');
            if (!small) return;

            var iconName = iconFor(small.textContent);
            if (!iconName) return;

            var span = document.createElement('span');
            span.className = 'apolo-hist-card-icon';
            span.setAttribute('aria-hidden', 'true');
            span.innerHTML = svg(iconName);

            box.insertBefore(span, box.firstChild);
        });
    }

    function aplicarIconeNota(){
        var notes = Array.prototype.slice.call(document.querySelectorAll('.hist-mei-note'));

        notes.forEach(function(note){
            if (note.querySelector('.apolo-hist-note-icon')) return;

            var text = norm(note.textContent);
            if (text.indexOf('classificacao padrao') < 0 && text.indexOf('classificação padrão') < 0) return;

            var icon = document.createElement('span');
            icon.className = 'apolo-hist-note-icon';
            icon.setAttribute('aria-hidden', 'true');
            icon.innerHTML = svg('info');

            var wrap = document.createElement('div');
            while (note.firstChild) {
                wrap.appendChild(note.firstChild);
            }

            note.appendChild(icon);
            note.appendChild(wrap);
        });
    }

    function aplicar(){
        aplicarIconesCards();
        aplicarIconeNota();
    }

    document.addEventListener('DOMContentLoaded', aplicar);
    setTimeout(aplicar, 100);
    setTimeout(aplicar, 500);
})();
</script>
<!-- APOLO_HISTORICO_ORGANIZACAO_ICONS_END -->


<!-- APOLO_HISTORICO_CARDS_ALINHAMENTO_START -->
<style id="apolo-historico-cards-alinhamento-style">
/* =========================================================
   APOLO - Histórico/Relatórios: alinhamento fino dos cards
   Apenas visual. Não altera lógica.
   ========================================================= */

/* Cards-alvo: Dados da empresa e Relatório Mensal */
.hist-empresa-panel .hist-mei-box,
#histMeiPanel .hist-mei-box{
    display:grid!important;
    grid-template-columns:38px minmax(0,1fr)!important;
    grid-template-rows:auto auto!important;
    column-gap:12px!important;
    row-gap:1px!important;
    align-items:center!important;
    min-height:74px!important;
    padding:13px 15px!important;
}

/* Ícone centralizado no bloco inteiro */
.hist-empresa-panel .hist-mei-box .apolo-hist-card-icon,
#histMeiPanel .hist-mei-box .apolo-hist-card-icon{
    grid-column:1!important;
    grid-row:1 / span 2!important;
    align-self:center!important;
    justify-self:center!important;
    width:36px!important;
    height:36px!important;
    min-width:36px!important;
    min-height:36px!important;
    border-radius:13px!important;
    margin:0!important;
}

/* Título perto do dado */
.hist-empresa-panel .hist-mei-box > small,
#histMeiPanel .hist-mei-box > small{
    grid-column:2!important;
    grid-row:1!important;
    align-self:end!important;
    display:block!important;
    margin:0 0 2px!important;
    padding:0!important;
    color:var(--tx-soft)!important;
    font-size:9.2px!important;
    line-height:1.05!important;
    font-weight:950!important;
    letter-spacing:.055em!important;
    text-transform:uppercase!important;
}

/* Dado logo abaixo, alinhado com o título */
.hist-empresa-panel .hist-mei-box > strong,
#histMeiPanel .hist-mei-box > strong{
    grid-column:2!important;
    grid-row:2!important;
    align-self:start!important;
    display:block!important;
    margin:0!important;
    padding:0!important;
    color:var(--tx)!important;
    font-size:15px!important;
    line-height:1.18!important;
    font-weight:950!important;
    letter-spacing:-.01em!important;
}

/* Ajuste para textos longos */
.hist-empresa-panel .hist-mei-box.apolo-hist-box-razao > strong,
.hist-empresa-panel .hist-mei-box.apolo-hist-box-porte > strong{
    font-size:13.2px!important;
    line-height:1.22!important;
    font-weight:900!important;
}

#histMeiPanel .hist-mei-box.apolo-hist-box-periodo > strong{
    font-size:14px!important;
    line-height:1.2!important;
}

#histMeiPanel .hist-mei-box.apolo-hist-box-receita > strong{
    color:var(--primary)!important;
    font-size:16px!important;
}

/* Mantém legível no escuro */
body.dark .hist-empresa-panel .hist-mei-box > strong,
body.dark #histMeiPanel .hist-mei-box > strong{
    color:#F4F4F5!important;
}

body.dark #histMeiPanel .hist-mei-box.apolo-hist-box-receita > strong{
    color:var(--primary)!important;
}

/* Evita que o grid antigo interfira */
.hist-empresa-panel .hist-mei-box > *,
#histMeiPanel .hist-mei-box > *{
    min-width:0!important;
}

/* Responsivo */
@media(max-width:700px){
    .hist-empresa-panel .hist-mei-box,
    #histMeiPanel .hist-mei-box{
        grid-template-columns:36px minmax(0,1fr)!important;
        min-height:70px!important;
        padding:12px 14px!important;
    }

    .hist-empresa-panel .hist-mei-box .apolo-hist-card-icon,
    #histMeiPanel .hist-mei-box .apolo-hist-card-icon{
        width:34px!important;
        height:34px!important;
        min-width:34px!important;
        min-height:34px!important;
    }

    .hist-empresa-panel .hist-mei-box > strong,
    #histMeiPanel .hist-mei-box > strong{
        font-size:14px!important;
    }

    .hist-empresa-panel .hist-mei-box.apolo-hist-box-razao > strong,
    .hist-empresa-panel .hist-mei-box.apolo-hist-box-porte > strong{
        font-size:12.6px!important;
    }
}
</style>

<script id="apolo-historico-cards-alinhamento-script">
(function(){
    if (window.__apoloHistoricoCardsAlinhamento) return;
    window.__apoloHistoricoCardsAlinhamento = true;

    function norm(s){
        return String(s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function aplicarClasses(){
        var boxes = Array.prototype.slice.call(document.querySelectorAll('.hist-empresa-panel .hist-mei-box, #histMeiPanel .hist-mei-box'));

        boxes.forEach(function(box){
            var small = box.querySelector('small');
            if (!small) return;

            var label = norm(small.textContent);

            box.classList.remove(
                'apolo-hist-box-cnpj',
                'apolo-hist-box-razao',
                'apolo-hist-box-porte',
                'apolo-hist-box-situacao',
                'apolo-hist-box-periodo',
                'apolo-hist-box-vendas',
                'apolo-hist-box-receita',
                'apolo-hist-box-itens'
            );

            if (label === 'cnpj') box.classList.add('apolo-hist-box-cnpj');
            if (label === 'razao social' || label === 'razão social') box.classList.add('apolo-hist-box-razao');
            if (label === 'porte') box.classList.add('apolo-hist-box-porte');
            if (label === 'situacao' || label === 'situação') box.classList.add('apolo-hist-box-situacao');

            if (label === 'periodo selecionado' || label === 'período selecionado') box.classList.add('apolo-hist-box-periodo');
            if (label === 'vendas no periodo' || label === 'vendas no período') box.classList.add('apolo-hist-box-vendas');
            if (label === 'receita bruta') box.classList.add('apolo-hist-box-receita');
            if (label === 'itens vendidos') box.classList.add('apolo-hist-box-itens');
        });
    }

    document.addEventListener('DOMContentLoaded', aplicarClasses);
    setTimeout(aplicarClasses, 100);
    setTimeout(aplicarClasses, 500);
})();
</script>
<!-- APOLO_HISTORICO_CARDS_ALINHAMENTO_END -->


<!-- APOLO_HEADER_PADRAO_ESTOQUE_STYLE_START -->
<style id="apolo-header-padrao-estoque-style">
/* =========================================================
   APOLO - Header padrão Estoque replicado em páginas internas
   Histórico, Categorias, Equipe, Logs e Conta.
   ========================================================= */

.apolo-page-hero{
    position:relative!important;
    min-height:132px!important;
    margin:0 0 22px!important;
    padding:24px 26px!important;
    border-radius:24px!important;
    border:1px solid rgba(255,255,255,.10)!important;
    background:
        radial-gradient(circle at top left, rgba(255,184,0,.15), transparent 35%),
        radial-gradient(circle at bottom right, rgba(255,184,0,.055), transparent 32%),
        linear-gradient(180deg, rgba(255,255,255,.045), rgba(255,255,255,.016)),
        var(--cd, #171717)!important;
    box-shadow:
        0 20px 55px rgba(0,0,0,.20),
        inset 0 1px 0 rgba(255,255,255,.045)!important;
    display:flex!important;
    align-items:center!important;
    gap:18px!important;
    overflow:hidden!important;
}

body:not(.dark) .apolo-page-hero{
    border-color:rgba(17,24,39,.10)!important;
    background:
        radial-gradient(circle at top left, rgba(255,184,0,.15), transparent 35%),
        radial-gradient(circle at bottom right, rgba(255,184,0,.060), transparent 32%),
        linear-gradient(180deg, rgba(255,255,255,.98), rgba(247,247,247,.95))!important;
    box-shadow:
        0 16px 42px rgba(17,24,39,.07),
        inset 0 1px 0 rgba(255,255,255,.80)!important;
}

.apolo-page-hero::before{
    content:""!important;
    position:absolute!important;
    inset:0!important;
    pointer-events:none!important;
    background:linear-gradient(135deg, rgba(255,184,0,.10), transparent 28%, transparent 72%, rgba(255,184,0,.04))!important;
}

.apolo-page-hero::after{
    content:""!important;
    position:absolute!important;
    left:26px!important;
    right:26px!important;
    bottom:0!important;
    height:1px!important;
    background:linear-gradient(90deg, rgba(255,184,0,.55), transparent)!important;
    opacity:.6!important;
}

.apolo-page-hero-icon{
    position:relative!important;
    z-index:1!important;
    width:58px!important;
    height:58px!important;
    min-width:58px!important;
    border-radius:20px!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    color:var(--primary, #FFB800)!important;
    background:rgba(255,184,0,.095)!important;
    border:1px solid rgba(255,184,0,.34)!important;
    box-shadow:inset 0 1px 0 rgba(255,255,255,.05)!important;
}

body:not(.dark) .apolo-page-hero-icon{
    background:rgba(255,184,0,.12)!important;
    border-color:rgba(255,184,0,.42)!important;
    color:#c28700!important;
}

.apolo-page-hero-icon svg{
    width:28px!important;
    height:28px!important;
    display:block!important;
    stroke:currentColor!important;
}

.apolo-page-hero-content{
    position:relative!important;
    z-index:1!important;
    min-width:0!important;
    display:flex!important;
    flex-direction:column!important;
    gap:6px!important;
}

.apolo-page-hero-kicker{
    width:max-content!important;
    max-width:100%!important;
    min-height:26px!important;
    padding:0 11px!important;
    border-radius:999px!important;
    border:1px solid rgba(255,184,0,.28)!important;
    background:rgba(255,184,0,.08)!important;
    color:var(--primary, #FFB800)!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    font-family:'Inter', system-ui, sans-serif!important;
    font-size:10px!important;
    line-height:1!important;
    font-weight:900!important;
    text-transform:uppercase!important;
    letter-spacing:.05em!important;
}

body:not(.dark) .apolo-page-hero-kicker{
    background:rgba(255,184,0,.11)!important;
    color:#b98200!important;
}

.apolo-page-hero h1{
    margin:0!important;
    color:var(--tx, #F5F5F5)!important;
    font-family:'Inter', system-ui, sans-serif!important;
    font-size:26px!important;
    line-height:1.06!important;
    font-weight:950!important;
    letter-spacing:-.035em!important;
}

body:not(.dark) .apolo-page-hero h1{
    color:#202020!important;
}

.apolo-page-hero p{
    margin:0!important;
    max-width:780px!important;
    color:var(--tx-soft, rgba(255,255,255,.68))!important;
    font-family:'Inter', system-ui, sans-serif!important;
    font-size:13px!important;
    line-height:1.42!important;
    font-weight:650!important;
}

body:not(.dark) .apolo-page-hero p{
    color:rgba(32,32,32,.66)!important;
}

/* Oculta headers antigos apenas quando substituídos pelo padrão Apolo */
.apolo-header-substituido{
    display:none!important;
}

@media(max-width:720px){
    .apolo-page-hero{
        min-height:auto!important;
        padding:20px 18px!important;
        border-radius:20px!important;
        align-items:flex-start!important;
    }

    .apolo-page-hero-icon{
        width:48px!important;
        height:48px!important;
        min-width:48px!important;
        border-radius:17px!important;
    }

    .apolo-page-hero-icon svg{
        width:24px!important;
        height:24px!important;
    }

    .apolo-page-hero h1{
        font-size:22px!important;
    }

    .apolo-page-hero p{
        font-size:12px!important;
    }
}
</style>
<!-- APOLO_HEADER_PADRAO_ESTOQUE_STYLE_END -->

<?php require_once APP_PATH . "/app/views/partials/rodape.php"; ?>