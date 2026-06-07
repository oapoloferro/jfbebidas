<?php
$logs = $logs ?? [];

if (!function_exists("jfLogsSvg")) {
    function jfLogsSvg($nome) {
        $icons = [
            "logs" => '<path d="M8 6h13"></path><path d="M8 12h13"></path><path d="M8 18h13"></path><path d="M3 6h.01"></path><path d="M3 12h.01"></path><path d="M3 18h.01"></path>',
            "check" => '<path d="M20 6 9 17l-5-5"></path>',
            "alerta" => '<circle cx="12" cy="12" r="10"></circle><path d="M12 8v4"></path><path d="M12 16h.01"></path>',
            "sair" => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><path d="M16 17l5-5-5-5"></path><path d="M21 12H9"></path>',
            "busca" => '<circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path>',
            "shield" => '<path d="M12 2 4 5v6c0 5 3.5 9 8 11 4.5-2 8-6 8-11V5l-8-3z"></path><path d="m9 12 2 2 4-5"></path>',
        ];
        $path = $icons[$nome] ?? $icons["logs"];
        return '<span class="jf-log-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">' . $path . '</svg></span>';
    }
}

$entradas = [];

foreach ($logs as $linha) {
    $item = [
        "data" => "",
        "hora" => "",
        "ip" => "",
        "email" => "",
        "acao" => "",
        "nivel" => "",
        "detalhes" => "",
        "ua" => "",
        "classe" => "info",
    ];

    if (preg_match("/\[(.*?)\] \| IP: (.*?) \| EMAIL: (.*?) \| ACAO: (.*?) \| (.*?) - (.*?) \| UA: (.*)/", $linha, $m)) {
        $dt = trim($m[1]);
        $item["ip"] = trim($m[2]);
        $item["email"] = trim($m[3]);
        $item["acao"] = trim($m[4]);
        $item["nivel"] = trim($m[5]);
        $item["detalhes"] = trim($m[6]);
        $item["ua"] = trim($m[7]);

        if (strpos($dt, " ") !== false) {
            [$item["data"], $item["hora"]] = explode(" ", $dt, 2);
        } else {
            $item["data"] = $dt;
        }
    } else {
        $item["detalhes"] = $linha;
    }

    $acao = strtoupper($item["acao"]);

    if (strpos($acao, "FALHA") !== false || strpos($acao, "NEGADO") !== false || strpos($acao, "INVALID") !== false) {
        $item["classe"] = "err";
    } elseif (strpos($acao, "LOGOUT") !== false || strpos($acao, "EXPIRED") !== false) {
        $item["classe"] = "warn";
    } elseif (strpos($acao, "LOGIN_OK") !== false || strpos($acao, "OK") !== false) {
        $item["classe"] = "ok";
    }

    $entradas[] = $item;
}

$totalEntradas = count($entradas);
$totalLoginOk = 0;
$totalFalhas = 0;
$totalSaidas = 0;

foreach ($entradas as $e) {
    $acao = strtoupper((string)$e["acao"]);

    if (strpos($acao, "LOGIN_OK") !== false) {
        $totalLoginOk++;
    } elseif (strpos($acao, "FALHA") !== false || strpos($acao, "NEGADO") !== false || strpos($acao, "INVALID") !== false) {
        $totalFalhas++;
    } elseif (strpos($acao, "LOGOUT") !== false || strpos($acao, "EXPIRED") !== false) {
        $totalSaidas++;
    }
}

require_once APP_PATH . "/app/views/partials/topo.php";
?>

<style id="jf-logs-restaurado">
.logs-page-final{display:grid;gap:18px;animation:jfLogsIn .24s ease-out both}
@keyframes jfLogsIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
.jf-log-ico{display:inline-flex;align-items:center;justify-content:center;width:18px;height:18px;min-width:18px;color:var(--primary)}
.jf-log-ico svg{width:100%;height:100%;display:block}
.logs-hero-final{border:1px solid var(--cb);border-radius:24px;padding:22px;background:radial-gradient(circle at top right,rgba(255,184,0,.13),transparent 34%),linear-gradient(180deg,var(--cd),var(--bg2));box-shadow:0 16px 42px var(--sh);display:flex;align-items:flex-start;justify-content:space-between;gap:18px;flex-wrap:wrap}
.logs-title-final{display:flex;align-items:center;gap:12px}
.logs-title-final h1{margin:0;font-size:24px;line-height:1;font-weight:950;color:var(--tx);letter-spacing:-.03em}
.logs-title-final p{margin:8px 0 0;color:var(--tx-soft);font-size:13px;font-weight:650;line-height:1.45}
.logs-chip-final{display:inline-flex;align-items:center;gap:8px;min-height:34px;padding:0 12px;border-radius:999px;border:1px solid rgba(255,184,0,.32);background:rgba(255,184,0,.09);font-size:11px;font-weight:900;color:var(--tx);text-transform:uppercase}
.logs-grid-final{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}
.logs-card-final{border:1px solid var(--cb);border-radius:18px;padding:18px;background:var(--cd);box-shadow:0 10px 28px var(--sh);display:grid;grid-template-columns:42px minmax(0,1fr);gap:14px;align-items:center;transition:.18s ease}
.logs-card-final:hover{transform:translateY(-2px);border-color:rgba(255,184,0,.45)}
.logs-card-icon{width:42px;height:42px;border-radius:14px;display:inline-flex;align-items:center;justify-content:center;background:rgba(255,184,0,.10);border:1px solid rgba(255,184,0,.28)}
.logs-card-icon .jf-log-ico{width:20px;height:20px}
.logs-card-final small{display:block;color:var(--tx-soft);font-size:10px;font-weight:900;text-transform:uppercase;letter-spacing:.05em;margin-bottom:5px}
.logs-card-final strong{display:block;color:var(--tx);font-size:24px;line-height:1;font-weight:950}
.logs-toolbar-final{border:1px solid var(--cb);border-radius:18px;padding:14px;background:var(--cd);box-shadow:0 8px 22px var(--sh);display:grid;grid-template-columns:minmax(260px,1fr) auto;gap:12px;align-items:center}
.logs-search-wrap{position:relative}
.logs-search-wrap .jf-log-ico{position:absolute;left:14px;top:50%;transform:translateY(-50%);width:16px;height:16px}
.logs-search-wrap input{width:100%;height:44px;margin:0;padding:0 14px 0 42px;border-radius:14px;border:1px solid var(--ir);background:var(--ib);color:var(--it);font:inherit;font-size:13px;font-weight:700}
.logs-info-mini{color:var(--tx-soft);font-size:12px;font-weight:750}
.logs-table-panel{border:1px solid var(--cb);border-radius:22px;background:var(--cd);box-shadow:0 14px 38px var(--sh);overflow:hidden}
.logs-table-wrap-final{overflow:auto;max-height:560px}
.logs-table-final{width:100%;border-collapse:separate;border-spacing:0;font-size:12px;border:0!important;box-shadow:none!important}
.logs-table-final th{position:sticky;top:0;z-index:1;background:var(--th);color:var(--tt);padding:13px 14px;text-align:left;font-size:10px;font-weight:950;text-transform:uppercase;letter-spacing:.04em;border-bottom:1px solid var(--tb)}
.logs-table-final td{background:var(--td);color:var(--tv);padding:13px 14px;border-bottom:1px solid var(--tb);vertical-align:top}
.logs-table-final tr:hover td{background:var(--ho)}
.logs-badge{display:inline-flex;align-items:center;justify-content:center;min-height:24px;padding:0 9px;border-radius:999px;font-size:10px;font-weight:950;text-transform:uppercase;border:1px solid}
.logs-badge.ok{color:var(--success);background:rgba(39,174,96,.09);border-color:rgba(39,174,96,.38)}
.logs-badge.warn{color:var(--primary);background:rgba(255,184,0,.09);border-color:rgba(255,184,0,.38)}
.logs-badge.err{color:var(--danger);background:rgba(192,57,43,.09);border-color:rgba(192,57,43,.38)}
.logs-badge.info{color:var(--tx-soft);background:var(--bg2);border-color:var(--cb)}
.logs-ua-final{max-width:260px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:var(--tx-soft)}
.logs-empty-final{text-align:center;color:var(--tx-soft);padding:34px!important;font-weight:700}
body:not(.dark) .logs-hero-final,body:not(.dark) .logs-card-final,body:not(.dark) .logs-toolbar-final,body:not(.dark) .logs-table-panel{border-color:rgba(20,20,20,.13)!important;box-shadow:0 14px 34px rgba(0,0,0,.065)!important}
@media(max-width:900px){.logs-grid-final{grid-template-columns:repeat(2,minmax(0,1fr))}.logs-toolbar-final{grid-template-columns:1fr}.logs-table-wrap-final{max-height:none}}
@media(max-width:620px){.logs-grid-final{grid-template-columns:1fr}.logs-hero-final{border-radius:18px}.logs-card-final{border-radius:16px}}
</style>

<div class="logs-page-final">
    <section class="logs-grid-final">
        <div class="logs-card-final">
            <div class="logs-card-icon"><?php echo jfLogsSvg("logs"); ?></div>
            <div><small>Total de registros</small><strong><?php echo (int)$totalEntradas; ?></strong></div>
        </div>
        <div class="logs-card-final">
            <div class="logs-card-icon"><?php echo jfLogsSvg("check"); ?></div>
            <div><small>Logins com sucesso</small><strong><?php echo (int)$totalLoginOk; ?></strong></div>
        </div>
        <div class="logs-card-final">
            <div class="logs-card-icon"><?php echo jfLogsSvg("alerta"); ?></div>
            <div><small>Falhas / bloqueios</small><strong><?php echo (int)$totalFalhas; ?></strong></div>
        </div>
        <div class="logs-card-final">
            <div class="logs-card-icon"><?php echo jfLogsSvg("sair"); ?></div>
            <div><small>Saídas / expirações</small><strong><?php echo (int)$totalSaidas; ?></strong></div>
        </div>
    </section>

    <section class="logs-toolbar-final">
        <div class="logs-search-wrap">
            <?php echo jfLogsSvg("busca"); ?>
            <input type="search" id="logsBuscaFinal" placeholder="Buscar por usuário, ação, IP ou detalhes...">
        </div>
        <div class="logs-info-mini">Arquivo: <b>/logs/auth_<?php echo date("Y-m"); ?>.log</b></div>
    </section>

    <section class="logs-table-panel">
        <div class="logs-table-wrap-final">
            <table class="logs-table-final" id="logsTabelaFinal">
                <thead>
                    <tr>
                        <th>Data / Hora</th>
                        <th>IP</th>
                        <th>Usuário</th>
                        <th>Ação</th>
                        <th>Detalhes</th>
                        <th>Navegador</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!empty($entradas)): ?>
                    <?php foreach ($entradas as $e): ?>
                        <tr>
                            <td><b><?php echo htmlspecialchars($e["data"], ENT_QUOTES, "UTF-8"); ?></b><br><small><?php echo htmlspecialchars($e["hora"], ENT_QUOTES, "UTF-8"); ?></small></td>
                            <td><?php echo htmlspecialchars($e["ip"], ENT_QUOTES, "UTF-8"); ?></td>
                            <td><?php echo htmlspecialchars($e["email"], ENT_QUOTES, "UTF-8"); ?></td>
                            <td><span class="logs-badge <?php echo htmlspecialchars($e["classe"], ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars($e["acao"], ENT_QUOTES, "UTF-8"); ?></span></td>
                            <td><?php echo htmlspecialchars($e["detalhes"], ENT_QUOTES, "UTF-8"); ?><?php if (!empty($e["nivel"])): ?><br><small>Nível: <?php echo htmlspecialchars($e["nivel"], ENT_QUOTES, "UTF-8"); ?></small><?php endif; ?></td>
                            <td class="logs-ua-final" title="<?php echo htmlspecialchars($e["ua"], ENT_QUOTES, "UTF-8"); ?>"><?php echo htmlspecialchars($e["ua"], ENT_QUOTES, "UTF-8"); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="logs-empty-final">Nenhum log registrado ainda.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var busca = document.getElementById("logsBuscaFinal");
    var tabela = document.getElementById("logsTabelaFinal");
    if (!busca || !tabela) return;

    busca.addEventListener("input", function () {
        var q = this.value.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
        tabela.querySelectorAll("tbody tr").forEach(function (tr) {
            var txt = tr.textContent.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "");
            tr.style.display = txt.indexOf(q) >= 0 ? "" : "none";
        });
    });
});
</script>

<?php require_once APP_PATH . "/app/views/partials/rodape.php"; ?>