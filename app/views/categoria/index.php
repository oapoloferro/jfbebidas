<?php
$msg = $msg ?? "";
$erros = $erros ?? [];
$res = $res ?? null;

if (!function_exists("jfCatSvg")) {
    function jfCatSvg($nome) {
        $icons = [
            "tag" => '<path d="M20.59 13.41 11 3.83A2 2 0 0 0 9.59 3H4a2 2 0 0 0-2 2v5.59A2 2 0 0 0 2.59 12l9.59 9.59a2 2 0 0 0 2.82 0l5.59-5.59a2 2 0 0 0 0-2.59z"></path><path d="M7 7h.01"></path>',
            "categorias" => '<rect x="3" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="3" width="7" height="7" rx="1"></rect><rect x="14" y="14" width="7" height="7" rx="1"></rect><rect x="3" y="14" width="7" height="7" rx="1"></rect>',
            "check" => '<path d="M20 6 9 17l-5-5"></path>',
            "x" => '<path d="M18 6 6 18"></path><path d="m6 6 12 12"></path>',
            "plus" => '<path d="M12 5v14"></path><path d="M5 12h14"></path>',
            "edit" => '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.1 2.1 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>',
            "trash" => '<path d="M3 6h18"></path><path d="M8 6V4h8v2"></path><path d="M19 6l-1 14H6L5 6"></path>',
            "calendar" => '<rect x="3" y="4" width="18" height="17" rx="2"></rect><path d="M16 2v4"></path><path d="M8 2v4"></path><path d="M3 10h18"></path>',
            "id" => '<rect x="4" y="4" width="16" height="16" rx="3"></rect><path d="M8 9h8"></path><path d="M8 13h5"></path><path d="M8 17h8"></path>',
            "status" => '<path d="M12 2 4 5v6c0 5 3.5 9 8 11 4.5-2 8-6 8-11V5l-8-3z"></path><path d="m9 12 2 2 4-5"></path>',
            "busca" => '<circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path>',
        ];
        $path = $icons[$nome] ?? $icons["tag"];
        return '<span class="jf-cat-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">' . $path . '</svg></span>';
    }
}

require_once APP_PATH . "/app/views/partials/topo.php";

$totalCategorias = 0;
$totalAtivas = 0;
$totalInativas = 0;
$categoriasArray = [];

if ($res && mysqli_num_rows($res) > 0) {
    while ($r = mysqli_fetch_assoc($res)) {
        $categoriasArray[] = $r;
        $totalCategorias++;
        if ((int)($r["ativo"] ?? 0) === 1) {
            $totalAtivas++;
        } else {
            $totalInativas++;
        }
    }
}
?>

<style id="jf-categoria-organizada">
.cat-page-final{display:grid;gap:18px;animation:jfCatIn .24s ease-out both}
@keyframes jfCatIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
.jf-cat-ico{display:inline-flex;align-items:center;justify-content:center;width:18px;height:18px;min-width:18px;color:var(--primary)}
.jf-cat-ico svg{width:100%;height:100%;display:block}
.cat-hero-final{border:1px solid var(--cb);border-radius:24px;padding:22px;background:radial-gradient(circle at top right,rgba(255,184,0,.13),transparent 34%),linear-gradient(180deg,var(--cd),var(--bg2));box-shadow:0 16px 42px var(--sh);display:flex;align-items:flex-start;justify-content:space-between;gap:18px;flex-wrap:wrap}
.cat-title-final{display:flex;align-items:center;gap:12px}
.cat-title-final h1{margin:0;font-size:25px;line-height:1;font-weight:950;color:var(--tx);letter-spacing:-.03em}
.cat-title-final p{margin:8px 0 0;color:var(--tx-soft);font-size:13px;font-weight:650;line-height:1.45}
.cat-chip-final{display:inline-flex;align-items:center;gap:8px;min-height:34px;padding:0 12px;border-radius:999px;border:1px solid rgba(255,184,0,.32);background:rgba(255,184,0,.09);font-size:11px;font-weight:900;color:var(--tx);text-transform:uppercase}
.cat-stats-final{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
.cat-stat-final{border:1px solid var(--cb);border-radius:18px;padding:18px;background:var(--cd);box-shadow:0 10px 28px var(--sh);display:grid;grid-template-columns:42px minmax(0,1fr);gap:14px;align-items:center;transition:.18s ease}
.cat-stat-final:hover{transform:translateY(-2px);border-color:rgba(255,184,0,.45)}
.cat-stat-icon{width:42px;height:42px;border-radius:14px;display:inline-flex;align-items:center;justify-content:center;background:rgba(255,184,0,.10);border:1px solid rgba(255,184,0,.28)}
.cat-stat-icon .jf-cat-ico{width:20px;height:20px}
.cat-stat-final small{display:block;color:var(--tx-soft);font-size:10px;font-weight:900;text-transform:uppercase;letter-spacing:.05em;margin-bottom:5px}
.cat-stat-final strong{display:block;color:var(--tx);font-size:24px;line-height:1;font-weight:950}
.cat-form-panel,.cat-table-panel{border:1px solid var(--cb);border-radius:22px;background:var(--cd);box-shadow:0 14px 38px var(--sh);overflow:hidden}
.cat-section-head{min-height:58px;padding:0 20px;border-bottom:1px solid var(--cb);display:flex;align-items:center;justify-content:space-between;gap:12px}
.cat-section-head h2{margin:0!important;border:0!important;padding:0!important;display:flex!important;align-items:center!important;gap:10px!important;font-size:15px!important;color:var(--tx)!important;font-weight:950!important;text-transform:uppercase!important;letter-spacing:.035em!important}
.cat-section-head small{color:var(--tx-soft);font-size:11px;font-weight:800}
.cat-form-body{padding:20px}
.cat-form-grid{display:grid;grid-template-columns:minmax(0,1fr) 180px;gap:14px;align-items:end}
.cat-field label{display:flex!important;align-items:center!important;gap:8px!important;margin:0 0 8px!important;color:var(--tx-soft)!important;font-size:10px!important;font-weight:900!important;text-transform:uppercase!important;letter-spacing:.06em!important}
.cat-field input{width:100%!important;height:46px!important;margin:0!important;border-radius:14px!important;border:1px solid var(--ir)!important;background:var(--ib)!important;color:var(--it)!important;font:inherit!important;font-size:13px!important;font-weight:750!important;padding:0 14px!important}
.cat-add-btn{width:100%!important;height:46px!important;margin:0!important;border:0!important;border-radius:14px!important;background:var(--gold-grad)!important;color:#111!important;font-size:12px!important;font-weight:950!important;text-transform:uppercase!important;letter-spacing:.035em!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:8px!important;box-shadow:0 12px 24px rgba(255,184,0,.18)!important}
.cat-add-btn .jf-cat-ico{color:#111!important;width:15px!important;height:15px!important}
.cat-toolbar-final{padding:14px 20px;border-bottom:1px solid var(--cb);display:grid;grid-template-columns:minmax(220px,360px) auto;gap:12px;align-items:center}
.cat-search-wrap{position:relative}
.cat-search-wrap .jf-cat-ico{position:absolute;left:14px;top:50%;transform:translateY(-50%);width:16px;height:16px}
.cat-search-wrap input{width:100%!important;height:42px!important;margin:0!important;padding:0 14px 0 42px!important;border-radius:14px!important;border:1px solid var(--ir)!important;background:var(--ib)!important;color:var(--it)!important;font:inherit!important;font-size:13px!important;font-weight:700!important}
.cat-count-mini{color:var(--tx-soft);font-size:12px;font-weight:800;text-align:right}
.cat-table-wrap{overflow:auto;max-height:560px}
.cat-table-final{width:100%;border-collapse:separate!important;border-spacing:0!important;border:0!important;box-shadow:none!important;font-size:12px!important}
.cat-table-final th{position:sticky;top:0;z-index:1;background:var(--th)!important;color:var(--tt)!important;padding:13px 16px!important;text-align:left!important;font-size:10px!important;font-weight:950!important;text-transform:uppercase!important;letter-spacing:.04em!important;border-bottom:1px solid var(--tb)!important}
.cat-table-final th span{display:flex;align-items:center;gap:7px}
.cat-table-final td{background:var(--td)!important;color:var(--tv)!important;padding:14px 16px!important;border-bottom:1px solid var(--tb)!important;vertical-align:middle!important}
.cat-table-final tr:hover td{background:var(--ho)!important}
.cat-name-cell{display:flex;align-items:center;gap:9px;font-weight:900;color:var(--tx)}
.cat-status{display:inline-flex;align-items:center;gap:7px;min-height:26px;padding:0 10px;border-radius:999px;font-size:10px;font-weight:950;text-transform:uppercase;border:1px solid}
.cat-status.ativo{color:var(--success);background:rgba(39,174,96,.09);border-color:rgba(39,174,96,.38)}
.cat-status.inativo{color:var(--danger);background:rgba(192,57,43,.09);border-color:rgba(192,57,43,.38)}
.cat-actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.cat-action{min-width:86px;height:34px;border-radius:12px;text-decoration:none!important;display:inline-flex;align-items:center;justify-content:center;gap:7px;font-size:11px;font-weight:950;text-transform:uppercase;transition:.18s ease;border:1px solid}
.cat-action .jf-cat-ico{width:13px;height:13px}
.cat-action.edit{background:rgba(255,184,0,.10);border-color:rgba(255,184,0,.38);color:var(--primary)}
.cat-action.delete{background:rgba(192,57,43,.08);border-color:rgba(192,57,43,.30);color:var(--danger)}
.cat-action:hover{transform:translateY(-1px);box-shadow:0 8px 18px var(--sh)}
.cat-empty{text-align:center;color:var(--tx-soft);padding:34px!important;font-weight:750}
body:not(.dark) .cat-hero-final,body:not(.dark) .cat-stat-final,body:not(.dark) .cat-form-panel,body:not(.dark) .cat-table-panel{border-color:rgba(20,20,20,.13)!important;box-shadow:0 14px 34px rgba(0,0,0,.065)!important}
@media(max-width:900px){.cat-stats-final{grid-template-columns:1fr}.cat-form-grid,.cat-toolbar-final{grid-template-columns:1fr}.cat-count-mini{text-align:left}.cat-table-wrap{max-height:none}}
@media(max-width:620px){.cat-hero-final,.cat-form-panel,.cat-table-panel{border-radius:18px}.cat-actions{flex-direction:column;align-items:stretch}.cat-action{width:100%}}
</style>

<div class="cat-page-final">
    <?php echo exibirMensagem($msg); ?>
    <?php echo exibirErros($erros); ?>

    <section class="apolo-page-hero apolo-page-hero-categorias">
    <div class="apolo-page-hero-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h7v7H4z"></path><path d="M13 4h7v7h-7z"></path><path d="M4 13h7v7H4z"></path><path d="M13 13h7v7h-7z"></path></svg>
    </div>
    <div class="apolo-page-hero-content">
        
        <p>Organização de produtos por grupos, setores e classificações comerciais.</p>
    </div>
</section>
<div class="apolo-header-substituido"><section class="cat-hero-final">
        <div class="cat-title-final">
            <?php echo jfCatSvg("categorias"); ?>
            <div>
                <p>Gerencie as categorias usadas nos produtos do estoque.</p>
            </div>
        </div>
        <div class="cat-chip-final"><?php echo jfCatSvg("tag"); ?> Cadastro gerencial</div>
    </section></div>

    <section class="cat-stats-final">
        <div class="cat-stat-final">
            <div class="cat-stat-icon"><?php echo jfCatSvg("categorias"); ?></div>
            <div><small>Total de categorias</small><strong><?php echo (int)$totalCategorias; ?></strong></div>
        </div>
        <div class="cat-stat-final">
            <div class="cat-stat-icon"><?php echo jfCatSvg("check"); ?></div>
            <div><small>Ativas</small><strong><?php echo (int)$totalAtivas; ?></strong></div>
        </div>
        <div class="cat-stat-final">
            <div class="cat-stat-icon"><?php echo jfCatSvg("x"); ?></div>
            <div><small>Inativas</small><strong><?php echo (int)$totalInativas; ?></strong></div>
        </div>
    </section>

    <section class="cat-form-panel">
        <div class="cat-section-head">
            <h2><?php echo jfCatSvg("plus"); ?> Nova Categoria</h2>
            <small>Crie uma categoria para uso no estoque.</small>
        </div>
        <div class="cat-form-body">
            <form method="POST" action="<?php echo linkRota("categoria", "index"); ?>">
                <?php echo campoCsrf(); ?>
                <input type="hidden" name="cadastrar" value="1">

                <div class="cat-form-grid">
                    <div class="cat-field">
                        <label><?php echo jfCatSvg("tag"); ?> Nome da Categoria</label>
                        <input type="text" name="nome" required maxlength="80" placeholder="Ex: Cervejas, Refrigerantes, Petiscos...">
                    </div>
                    <button type="submit" class="cat-add-btn"><?php echo jfCatSvg("plus"); ?> Adicionar</button>
                </div>
            </form>
        </div>
    </section>

    <section class="cat-table-panel">
        <div class="cat-section-head">
            <h2><?php echo jfCatSvg("categorias"); ?> Categorias Cadastradas</h2>
            <small>Editar, ativar/desativar ou excluir categorias.</small>
        </div>

        <div class="cat-toolbar-final">
            <div class="cat-search-wrap">
                <?php echo jfCatSvg("busca"); ?>
                <input type="search" id="catBuscaFinal" placeholder="Buscar categoria...">
            </div>
            <div class="cat-count-mini"><?php echo (int)$totalCategorias; ?> categoria(s) cadastrada(s)</div>
        </div>

        <div class="cat-table-wrap">
            <table class="cat-table-final" id="catTabelaFinal">
                <thead>
                    <tr>
                        <th><span><?php echo jfCatSvg("id"); ?> ID</span></th>
                        <th><span><?php echo jfCatSvg("tag"); ?> Categoria</span></th>
                        <th><span><?php echo jfCatSvg("status"); ?> Status</span></th>
                        <th><span><?php echo jfCatSvg("calendar"); ?> Criada em</span></th>
                        <th><span><?php echo jfCatSvg("edit"); ?> Ações</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($categoriasArray)): ?>
                        <?php foreach ($categoriasArray as $r): ?>
                            <tr>
                                <td><?php echo (int)$r["id"]; ?></td>
                                <td>
                                    <div class="cat-name-cell">
                                        <?php echo jfCatSvg("tag"); ?>
                                        <span><?php echo htmlspecialchars($r["nome"], ENT_QUOTES, "UTF-8"); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <?php if ((int)($r["ativo"] ?? 0) === 1): ?>
                                        <span class="cat-status ativo"><?php echo jfCatSvg("check"); ?> Ativa</span>
                                    <?php else: ?>
                                        <span class="cat-status inativo"><?php echo jfCatSvg("x"); ?> Inativa</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo !empty($r["created_at"]) ? date("d/m/Y", strtotime($r["created_at"])) : "-"; ?></td>
                                <td>
                                    <div class="cat-actions">
                                        <a href="<?php echo linkRota("categoria", "editar", ["id" => $r["id"]]); ?>" class="cat-action edit"><?php echo jfCatSvg("edit"); ?> Editar</a>
                                        <?php if (class_exists("Auth") && Auth::admin()): ?>
                                            <a href="<?php echo linkRota("categoria", "excluir", ["id" => $r["id"]]); ?>" class="cat-action delete" onclick="return confirm('Excluir categoria?')"><?php echo jfCatSvg("trash"); ?> Excluir</a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="cat-empty">Nenhuma categoria cadastrada.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    var busca = document.getElementById("catBuscaFinal");
    var tabela = document.getElementById("catTabelaFinal");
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