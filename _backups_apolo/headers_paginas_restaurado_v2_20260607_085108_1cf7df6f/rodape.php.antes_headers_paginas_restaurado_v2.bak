</main>


<style id="apolo-rodape-corrigir-efeitos-style">
/* =========================================================
   APOLO - Rodapé correção de efeitos
   Mantém hover das caixas e remove fundo amarelo decorativo.
   ========================================================= */

.apolo-admin-footer{
    --apolo-footer-card-bg:
        linear-gradient(180deg, rgba(255,255,255,.040), rgba(255,255,255,.014));
    --apolo-footer-card-border: rgba(255,255,255,.09);
    --apolo-footer-card-shadow:
        inset 0 1px 0 rgba(255,255,255,.045),
        0 14px 32px rgba(0,0,0,.10);

    position:relative;
    margin-top:64px;
    padding:72px 22px 44px;
    border-top:1px solid rgba(255,255,255,.12);
    background:
        linear-gradient(180deg, rgba(255,255,255,.026), rgba(255,255,255,.010)),
        #111;
    color:#f5f5f5;
    font-family:'Inter', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    overflow:hidden;
}

body:not(.dark) .apolo-admin-footer{
    --apolo-footer-card-bg:
        rgba(255,255,255,.84);
    --apolo-footer-card-border: rgba(17,24,39,.10);
    --apolo-footer-card-shadow:
        inset 0 1px 0 rgba(255,255,255,.86),
        0 12px 28px rgba(17,24,39,.045);

    border-top-color:rgba(17,24,39,.12);
    background:linear-gradient(180deg, #fff, #f7f7f7);
    color:#202020;
}

.apolo-admin-footer::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    right:0;
    height:1px;
    background:linear-gradient(90deg, transparent, rgba(255,255,255,.18), transparent);
    pointer-events:none;
}

body:not(.dark) .apolo-admin-footer::before{
    background:linear-gradient(90deg, transparent, rgba(17,24,39,.15), transparent);
}

/* Remove o amarelado de fundo decorativo */
.apolo-admin-footer::after{
    content:none!important;
    display:none!important;
}

.apolo-footer-shell{
    position:relative;
    z-index:2;
    max-width:1180px;
    margin:0 auto;
}

.apolo-footer-grid{
    display:grid;
    grid-template-columns:1fr 1.12fr 1fr;
    gap:18px;
    align-items:stretch;
}

.apolo-footer-card,
.apolo-footer-bottom-panel{
    border-radius:22px;
    border:1px solid var(--apolo-footer-card-border);
    background:var(--apolo-footer-card-bg);
    box-shadow:var(--apolo-footer-card-shadow);
    position:relative;
    overflow:hidden;
}

/* Efeito de hover das caixas restaurado */
.apolo-footer-card::before,
.apolo-footer-bottom-panel::before{
    content:"";
    position:absolute;
    top:-45%;
    left:-70%;
    width:52%;
    height:190%;
    transform:rotate(18deg);
    background:linear-gradient(90deg, transparent, rgba(255,255,255,.070), transparent);
    opacity:0;
    transition:left .55s ease, opacity .25s ease;
    pointer-events:none;
}

.apolo-footer-card:hover::before,
.apolo-footer-bottom-panel:hover::before{
    left:125%;
    opacity:1;
}

.apolo-footer-card:hover,
.apolo-footer-bottom-panel:hover{
    transform:translateY(-2px)!important;
    border-color:rgba(255,184,0,.28)!important;
    box-shadow:
        0 18px 38px rgba(0,0,0,.15),
        inset 0 1px 0 rgba(255,255,255,.05)!important;
}

body:not(.dark) .apolo-footer-card:hover,
body:not(.dark) .apolo-footer-bottom-panel:hover{
    border-color:rgba(255,184,0,.34)!important;
    box-shadow:
        0 18px 38px rgba(17,24,39,.07),
        inset 0 1px 0 rgba(255,255,255,.86)!important;
}

.apolo-footer-card{
    min-height:142px;
    padding:28px 24px 24px;
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    gap:8px;
    text-align:center;
    transition:transform .18s ease, border-color .18s ease, box-shadow .18s ease;
}

.apolo-footer-title{
    margin:0;
    color:var(--primary, #FFB800);
    font-size:16px;
    line-height:1.12;
    font-weight:900;
    letter-spacing:-.015em;
    text-align:center;
}

.apolo-footer-text{
    margin:0;
    max-width:390px;
    color:rgba(255,255,255,.68);
    font-size:12px;
    line-height:1.46;
    font-weight:600;
    text-align:center;
}

body:not(.dark) .apolo-footer-text{
    color:rgba(32,32,32,.68);
}

.apolo-footer-kicker{
    margin:0 0 1px;
    color:rgba(255,255,255,.46);
    font-size:9.5px;
    line-height:1;
    font-weight:900;
    text-transform:uppercase;
    letter-spacing:.09em;
    text-align:center;
}

body:not(.dark) .apolo-footer-kicker{
    color:rgba(32,32,32,.48);
}

.apolo-footer-cnpj{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    margin:3px 0 0;
    padding:6px 11px;
    border-radius:999px;
    border:1px solid rgba(255,255,255,.08);
    background:rgba(255,255,255,.025);
    color:rgba(255,255,255,.58);
    font-size:10.8px;
    line-height:1.2;
    font-weight:700;
    text-align:center;
}

body:not(.dark) .apolo-footer-cnpj{
    color:rgba(32,32,32,.58);
    border-color:rgba(17,24,39,.10);
    background:rgba(255,255,255,.58);
}

.apolo-footer-cnpj svg{
    width:12px;
    height:12px;
    min-width:12px;
    display:block;
    stroke:currentColor;
}

.apolo-footer-instagram{
    position:relative;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:6px;
    font-size:17px;
    line-height:1.12;
    font-weight:950;
    letter-spacing:-.018em;
    text-decoration:none;
    background:linear-gradient(90deg, #FFB800 0%, #FFE08A 24%, #FFFFFF 42%, #FFB800 62%, #D89200 82%, #FFB800 100%);
    background-size:260% 100%;
    -webkit-background-clip:text;
    background-clip:text;
    -webkit-text-fill-color:transparent;
    color:transparent;
    animation:apoloFooterGradientMove 4.2s ease-in-out infinite;
    filter:drop-shadow(0 0 12px rgba(255,184,0,.12));
}

.apolo-footer-instagram::after{
    content:"↗";
    font-size:11px;
    line-height:1;
    font-weight:950;
    opacity:.88;
    background:linear-gradient(90deg, #FFB800, #FFFFFF, #FFB800);
    background-size:220% 100%;
    -webkit-background-clip:text;
    background-clip:text;
    -webkit-text-fill-color:transparent;
    color:transparent;
    animation:apoloFooterGradientMove 4.2s ease-in-out infinite;
    transform:translateY(-1px);
}

.apolo-footer-bottom-panel{
    margin:18px 0 0;
    padding:18px 20px 16px;
    transition:transform .18s ease, border-color .18s ease, box-shadow .18s ease;
}

.apolo-footer-badges{
    position:relative;
    z-index:2;
    display:flex;
    justify-content:center;
    align-items:center;
    flex-wrap:wrap;
    gap:9px;
    margin:0 auto;
}

.apolo-footer-badge{
    min-height:30px;
    padding:0 12px;
    border-radius:999px;
    border:1px solid rgba(255,184,0,.30);
    background:rgba(255,184,0,.08);
    color:var(--primary, #FFB800);
    display:inline-flex;
    align-items:center;
    justify-content:center;
    gap:7px;
    font-size:9.8px;
    line-height:1;
    font-weight:900;
    text-transform:uppercase;
    letter-spacing:.025em;
}

body:not(.dark) .apolo-footer-badge{
    background:rgba(255,184,0,.11);
    border-color:rgba(255,184,0,.38);
    color:#c28700;
}

.apolo-footer-badge svg{
    width:13px;
    height:13px;
    min-width:13px;
    display:block;
    stroke:currentColor;
}

.apolo-footer-line{
    position:relative;
    z-index:2;
    width:min(100%, 820px);
    height:1px;
    margin:16px auto 0;
    background:linear-gradient(90deg, transparent, rgba(255,255,255,.12), transparent);
}

body:not(.dark) .apolo-footer-line{
    background:linear-gradient(90deg, transparent, rgba(17,24,39,.12), transparent);
}

.apolo-footer-signature,
.apolo-footer-bottom-copy{
    position:relative;
    z-index:2;
    margin:12px 0 0;
    text-align:center;
    color:rgba(255,255,255,.34);
    font-size:9.8px;
    line-height:1.35;
    font-weight:600;
    letter-spacing:.03em;
}

.apolo-footer-bottom-copy{
    margin-top:10px;
    color:rgba(255,255,255,.42);
}

body:not(.dark) .apolo-footer-signature,
body:not(.dark) .apolo-footer-bottom-copy{
    color:rgba(17,24,39,.38);
}

body:not(.dark) .apolo-footer-bottom-copy{
    color:rgba(17,24,39,.46);
}

@keyframes apoloFooterGradientMove{
    0%{ background-position:0% 50%; }
    50%{ background-position:100% 50%; }
    100%{ background-position:0% 50%; }
}

@media(max-width:950px){
    .apolo-admin-footer{
        padding-top:46px;
    }

    .apolo-footer-grid{
        grid-template-columns:1fr;
        gap:14px;
    }

    .apolo-footer-card{
        min-height:auto;
        padding:22px 18px;
    }
}

@media(max-width:560px){
    .apolo-admin-footer{
        margin-top:42px;
        padding:40px 16px 40px;
    }

    .apolo-footer-instagram{
        font-size:16px;
    }

    .apolo-footer-badge{
        width:100%;
        max-width:270px;
    }
}
</style>

<footer class="apolo-admin-footer">
    <div class="apolo-footer-shell">
        <div class="apolo-footer-grid">
            <section class="apolo-footer-card">
                <h3 class="apolo-footer-title">JF Bebidas</h3>
                <p class="apolo-footer-cnpj">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"></rect><path d="M7 9h10"></path><path d="M7 13h6"></path><path d="M16 17h1"></path></svg>
                    CNPJ: 66.948.798/0001-06
                </p>
            </section>

            <section class="apolo-footer-card">
                <h3 class="apolo-footer-title">Painel Administrativo</h3>
                <p class="apolo-footer-text">Controle de estoque, vendas, equipe e operação de caixa.</p>
            </section>

            <section class="apolo-footer-card">
                <span class="apolo-footer-kicker">Desenvolvimento</span>
                <h3 class="apolo-footer-title">
                    JF Bebidas
                </h3>
                <p class="apolo-footer-text">Interface, estrutura e experiência do sistema.</p>
            </section>
        </div>

        <div class="apolo-footer-bottom-panel">
            <div class="apolo-footer-badges">
                <span class="apolo-footer-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 4 5v6c0 5 3.5 9 8 11 4.5-2 8-6 8-11V5l-8-3z"></path><path d="m9 12 2 2 4-5"></path></svg>
                    Ambiente seguro
                </span>
                <span class="apolo-footer-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"></path><path d="M7 15l4-4 3 3 5-6"></path></svg>
                    Gestão inteligente
                </span>
                <span class="apolo-footer-badge">
                    <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>
                    Controle em tempo real
                </span>
            </div>

            <div class="apolo-footer-line"></div>
            <p class="apolo-footer-bottom-copy">© 2026 • Todos os direitos reservados</p>
            <p class="apolo-footer-signature">JF Bebidas • Painel Administrativo • JF Bebidas</p>
        </div>
    </div>
</footer>

<script src="<?php echo rtrim((string)BASE_URL, '/'); ?>/assets/js/jf-admin-correcao-sem-duplicacoes.js?v=<?php echo @filemtime(APP_PATH . '/assets/js/jf-admin-correcao-sem-duplicacoes.js') ?: time(); ?>"></script>

<?php /* JF refino Caixa/PDV + bordas tema claro */ ?>
<link rel="stylesheet" href="<?php echo rtrim((string)BASE_URL, "/"); ?>/assets/css/jf-caixa-refino-leve-global.css?v=<?php echo @filemtime(APP_PATH . "/assets/css/jf-caixa-refino-leve-global.css") ?: time(); ?>">
<script src="<?php echo rtrim((string)BASE_URL, "/"); ?>/assets/js/jf-caixa-refino-leve-global.js?v=<?php echo @filemtime(APP_PATH . "/assets/js/jf-caixa-refino-leve-global.js") ?: time(); ?>"></script>


<?php /* JF sessão robusta + Histórico/MEI final */ ?>
<script src="<?php echo rtrim((string)BASE_URL, "/"); ?>/assets/js/jf-sessao-final.js?v=<?php echo @filemtime(APP_PATH . "/assets/js/jf-sessao-final.js") ?: time(); ?>"></script>
<script src="<?php echo rtrim((string)BASE_URL, "/"); ?>/assets/js/jf-historico-mei-final.js?v=<?php echo @filemtime(APP_PATH . "/assets/js/jf-historico-mei-final.js") ?: time(); ?>"></script>


<!-- JF_SESSAO_FUNCIONAL_START -->
<?php if (class_exists("Auth") && method_exists("Auth", "logado") && Auth::logado()): ?>
<script>
window.JF_SESSION = {
    expiraEm: <?php echo method_exists("Auth", "timestampExpiracao") ? (int)Auth::timestampExpiracao() : 0; ?>,
    restante: <?php echo method_exists("Auth", "segundosRestantes") ? (int)Auth::segundosRestantes() : 0; ?>,
    logoutUrl: "<?php echo htmlspecialchars(function_exists("linkRota") ? linkRota("auth", "logout", ["motivo" => "sessao_expirada"]) : (rtrim((string)BASE_URL, "/") . "/index.php?url=auth/logout&motivo=sessao_expirada"), ENT_QUOTES, "UTF-8"); ?>",
    avisarEm: 300
};
</script>
<script src="<?php echo rtrim((string)BASE_URL, "/"); ?>/assets/js/jf-sessao.js?v=<?php echo @filemtime(APP_PATH . "/assets/js/jf-sessao.js") ?: time(); ?>"></script>
<?php endif; ?>
<!-- JF_SESSAO_FUNCIONAL_END -->













<!-- APOLO_MANTER_SESSAO_JS_START -->
<script id="apolo-manter-sessao-fix">
(function(){
    if (window.__apoloManterSessaoFix) return;
    window.__apoloManterSessaoFix = true;

    function normalizarTexto(s) {
        return String(s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function isBotaoManterSessao(elemento) {
        if (!elemento || !elemento.closest) return false;

        var botao = elemento.closest('button, a, [role="button"], input[type="button"], input[type="submit"]');
        if (!botao) return false;

        var texto = normalizarTexto(botao.textContent || botao.value || botao.getAttribute('aria-label') || '');

        return (
            texto.indexOf('manter sessao') >= 0 ||
            texto.indexOf('renovar sessao') >= 0 ||
            texto.indexOf('continuar sessao') >= 0
        );
    }

    function urlRenovarSessao() {
        var url = new URL(window.location.href);
        url.searchParams.set('_apolo_renovar_sessao', '1');
        url.searchParams.set('_apolo_ts', String(Date.now()));
        return url.toString();
    }

    function renovarSessaoAgora(evento) {
        if (evento) {
            evento.preventDefault();
            evento.stopPropagation();

            if (typeof evento.stopImmediatePropagation === 'function') {
                evento.stopImmediatePropagation();
            }
        }

        window.location.href = urlRenovarSessao();
    }

    document.addEventListener('click', function(evento){
        if (isBotaoManterSessao(evento.target)) {
            renovarSessaoAgora(evento);
        }
    }, true);

    document.addEventListener('keydown', function(evento){
        if ((evento.key === 'Enter' || evento.key === ' ') && isBotaoManterSessao(evento.target)) {
            renovarSessaoAgora(evento);
        }
    }, true);

    window.apoloRenovarSessaoAgora = renovarSessaoAgora;
})();
</script>
<!-- APOLO_MANTER_SESSAO_JS_END -->








<!-- APOLO_HISTORICO_INSIGHTS_UI_START -->
<style id="apolo-historico-insights-style">
/* =========================================================
   APOLO - Histórico Insights + tabela melhorada
   Apenas visual/endpoint. Não altera tabela original nem banco.
   ========================================================= */

.apolo-hist-insights{
    display:grid!important;
    grid-template-columns:1fr 1fr!important;
    gap:16px!important;
    margin:0 0 18px!important;
}

.apolo-hist-rank-card{
    border-radius:22px!important;
    border:1px solid rgba(255,255,255,.09)!important;
    background:
        linear-gradient(180deg, rgba(255,255,255,.035), rgba(255,255,255,.014)),
        var(--cd, #171717)!important;
    box-shadow:0 14px 34px rgba(0,0,0,.16)!important;
    padding:18px!important;
    font-family:'Inter', system-ui, sans-serif!important;
    overflow:hidden!important;
}

body:not(.dark) .apolo-hist-rank-card{
    border-color:rgba(17,24,39,.10)!important;
    background:#fff!important;
    box-shadow:0 12px 28px rgba(17,24,39,.055)!important;
}

.apolo-hist-rank-head{
    display:flex!important;
    align-items:center!important;
    justify-content:space-between!important;
    gap:12px!important;
    margin:0 0 14px!important;
}

.apolo-hist-rank-title{
    display:flex!important;
    align-items:center!important;
    gap:10px!important;
    color:var(--tx, #f4f4f5)!important;
    font-size:13px!important;
    font-weight:950!important;
    text-transform:uppercase!important;
    letter-spacing:.045em!important;
}

body:not(.dark) .apolo-hist-rank-title{
    color:#202020!important;
}

.apolo-hist-rank-title span:first-child{
    width:34px!important;
    height:34px!important;
    border-radius:12px!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    color:var(--primary, #ffb800)!important;
    background:rgba(255,184,0,.085)!important;
    border:1px solid rgba(255,184,0,.30)!important;
}

.apolo-hist-rank-title svg{
    width:17px!important;
    height:17px!important;
    stroke:currentColor!important;
}

.apolo-hist-rank-sub{
    color:var(--tx-soft, rgba(255,255,255,.62))!important;
    font-size:10px!important;
    font-weight:800!important;
    text-transform:uppercase!important;
    letter-spacing:.05em!important;
}

.apolo-hist-rank-list{
    display:grid!important;
    gap:9px!important;
}

.apolo-hist-rank-item{
    display:grid!important;
    grid-template-columns:32px minmax(0,1fr) auto!important;
    align-items:center!important;
    gap:10px!important;
    min-height:48px!important;
    padding:9px 10px!important;
    border-radius:15px!important;
    border:1px solid rgba(255,255,255,.07)!important;
    background:rgba(255,255,255,.025)!important;
}

body:not(.dark) .apolo-hist-rank-item{
    border-color:rgba(17,24,39,.08)!important;
    background:rgba(17,24,39,.025)!important;
}

.apolo-hist-rank-pos{
    width:32px!important;
    height:32px!important;
    border-radius:11px!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    background:rgba(255,184,0,.10)!important;
    color:var(--primary, #ffb800)!important;
    font-size:12px!important;
    font-weight:950!important;
}

.apolo-hist-rank-name{
    min-width:0!important;
    color:var(--tx, #f4f4f5)!important;
    font-size:12px!important;
    font-weight:900!important;
    white-space:nowrap!important;
    overflow:hidden!important;
    text-overflow:ellipsis!important;
}

body:not(.dark) .apolo-hist-rank-name{
    color:#202020!important;
}

.apolo-hist-rank-meta{
    margin-top:3px!important;
    color:var(--tx-soft, rgba(255,255,255,.60))!important;
    font-size:10.5px!important;
    font-weight:650!important;
}

.apolo-hist-rank-value{
    text-align:right!important;
    color:var(--primary, #ffb800)!important;
    font-size:12px!important;
    font-weight:950!important;
    white-space:nowrap!important;
}

.apolo-hist-empty{
    color:var(--tx-soft, rgba(255,255,255,.62))!important;
    font-size:12px!important;
    font-weight:700!important;
    padding:12px!important;
    border-radius:14px!important;
    background:rgba(255,255,255,.025)!important;
}

.apolo-hist-tools{
    width:100%;
    margin:0 0 12px!important;
    padding:12px 14px!important;
    border-radius:18px!important;
    border:1px solid rgba(255,255,255,.09)!important;
    background:
        linear-gradient(180deg, rgba(255,255,255,.035), rgba(255,255,255,.014)),
        var(--cd, #171717)!important;
    box-shadow:0 12px 28px rgba(0,0,0,.14)!important;
    display:flex!important;
    align-items:center!important;
    justify-content:space-between!important;
    gap:12px!important;
    flex-wrap:wrap!important;
    font-family:'Inter', system-ui, sans-serif!important;
}

body:not(.dark) .apolo-hist-tools{
    border-color:rgba(17,24,39,.10)!important;
    background:#fff!important;
    box-shadow:0 10px 24px rgba(17,24,39,.05)!important;
}

.apolo-hist-tools-title{
    display:flex!important;
    align-items:center!important;
    gap:8px!important;
    color:var(--tx, #f4f4f5)!important;
    font-size:11px!important;
    font-weight:950!important;
    text-transform:uppercase!important;
    letter-spacing:.055em!important;
}

.apolo-hist-tools-title svg{
    width:15px!important;
    height:15px!important;
    color:var(--primary, #ffb800)!important;
    stroke:currentColor!important;
}

.apolo-hist-filter-list{
    display:flex!important;
    align-items:center!important;
    justify-content:flex-end!important;
    gap:8px!important;
    flex-wrap:wrap!important;
}

.apolo-hist-filter{
    min-height:32px!important;
    padding:0 12px!important;
    border-radius:999px!important;
    border:1px solid rgba(255,184,0,.24)!important;
    background:rgba(255,184,0,.06)!important;
    color:var(--primary, #ffb800)!important;
    font-family:'Inter', system-ui, sans-serif!important;
    font-size:10px!important;
    font-weight:900!important;
    text-transform:uppercase!important;
    letter-spacing:.035em!important;
    cursor:pointer!important;
}

.apolo-hist-filter:hover,
.apolo-hist-filter.apolo-active{
    background:rgba(255,184,0,.13)!important;
    border-color:rgba(255,184,0,.50)!important;
}

.apolo-hist-table-enhanced th{
    vertical-align:middle!important;
    font-family:'Inter', system-ui, sans-serif!important;
    font-size:10px!important;
    line-height:1.15!important;
    font-weight:950!important;
    letter-spacing:.045em!important;
    text-transform:uppercase!important;
}

.apolo-hist-th-wrap{
    display:inline-flex!important;
    align-items:center!important;
    gap:7px!important;
    white-space:nowrap!important;
}

.apolo-hist-th-icon{
    width:25px!important;
    height:25px!important;
    min-width:25px!important;
    border-radius:9px!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    color:var(--primary, #ffb800)!important;
    background:rgba(255,184,0,.08)!important;
    border:1px solid rgba(255,184,0,.26)!important;
}

.apolo-hist-th-icon svg{
    width:14px!important;
    height:14px!important;
    display:block!important;
    stroke:currentColor!important;
}

.apolo-hist-table-enhanced td{
    font-family:'Inter', system-ui, sans-serif!important;
    font-size:12px!important;
    line-height:1.35!important;
}

.apolo-hist-row-hidden{
    display:none!important;
}

@media(max-width:900px){
    .apolo-hist-insights{
        grid-template-columns:1fr!important;
    }

    .apolo-hist-tools{
        align-items:flex-start!important;
        flex-direction:column!important;
    }

    .apolo-hist-filter-list{
        justify-content:flex-start!important;
    }
}
</style>

<script id="apolo-historico-insights-script">
(function(){
    if (window.__apoloHistoricoInsights) return;
    window.__apoloHistoricoInsights = true;

    var currentFilter = 'todos';

    function normalize(s){
        return String(s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function isHistoricoRoute(){
        var params = new URLSearchParams(window.location.search);
        var r = normalize(params.get('url') || window.location.pathname || '');
        return r.indexOf('compra') >= 0 || r.indexOf('historico') >= 0 || r.indexOf('histórico') >= 0;
    }

    function icon(name){
        var icons = {
            trophy: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M8 21h8"></path><path d="M12 17v4"></path><path d="M7 4h10v4a5 5 0 0 1-10 0V4z"></path><path d="M5 5H3v2a4 4 0 0 0 4 4"></path><path d="M19 5h2v2a4 4 0 0 1-4 4"></path></svg>',
            box: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8 12 3 3 8l9 5 9-5z"></path><path d="M3 8v8l9 5 9-5V8"></path><path d="M12 13v8"></path></svg>',
            calendar: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="17" rx="2"></rect><path d="M16 2v4"></path><path d="M8 2v4"></path><path d="M3 10h18"></path></svg>',
            money: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1v22"></path><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>',
            user: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21a8 8 0 0 0-16 0"></path><circle cx="12" cy="7" r="4"></circle></svg>',
            details: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"></path><path d="M8 8h8"></path><path d="M8 12h8"></path><path d="M8 16h5"></path></svg>',
            tools: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 21v-7"></path><path d="M4 10V3"></path><path d="M12 21v-9"></path><path d="M12 8V3"></path><path d="M20 21v-5"></path><path d="M20 12V3"></path><path d="M1 14h6"></path><path d="M9 8h6"></path><path d="M17 16h6"></path></svg>'
        };
        return icons[name] || icons.details;
    }

    function endpointUrl(){
        var url = new URL(window.location.href);
        url.searchParams.set('apolo_historico_insights', '1');
        url.searchParams.set('_', String(Date.now()));
        return url.toString();
    }

    function renderList(items, type){
        if (!items || !items.length) {
            return '<div class="apolo-hist-empty">Sem dados suficientes para montar este ranking.</div>';
        }

        return '<div class="apolo-hist-rank-list">' + items.map(function(item, index){
            var meta = type === 'vendedores'
                ? (item.qtd + ' venda(s)')
                : (item.qtd + ' unidade(s)');

            return '<div class="apolo-hist-rank-item">' +
                '<div class="apolo-hist-rank-pos">' + (index + 1) + '</div>' +
                '<div>' +
                    '<div class="apolo-hist-rank-name" title="' + escapeHtml(item.nome || '') + '">' + escapeHtml(item.nome || '-') + '</div>' +
                    '<div class="apolo-hist-rank-meta">' + escapeHtml(meta) + '</div>' +
                '</div>' +
                '<div class="apolo-hist-rank-value">' + escapeHtml(item.total || '') + '</div>' +
            '</div>';
        }).join('') + '</div>';
    }

    function escapeHtml(s){
        return String(s || '').replace(/[&<>"']/g, function(m){
            return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'})[m];
        });
    }

    function findMainContainer(){
        return document.querySelector('.ct') || document.querySelector('main') || document.querySelector('.container') || document.querySelector('.content') || document.body;
    }

    function findHistoricoTable(){
        var tables = Array.prototype.slice.call(document.querySelectorAll('table'));
        for (var i = 0; i < tables.length; i++) {
            var text = normalize(Array.prototype.slice.call(tables[i].querySelectorAll('th')).map(function(th){return th.textContent;}).join(' '));
            if (
                text.indexOf('data') >= 0 ||
                text.indexOf('produto') >= 0 ||
                text.indexOf('valor') >= 0 ||
                text.indexOf('venda') >= 0 ||
                text.indexOf('cliente') >= 0
            ) {
                return tables[i];
            }
        }
        return tables[0] || null;
    }

    function insertInsights(data){
        if (document.querySelector('.apolo-hist-insights')) return;

        var root = findMainContainer();
        var table = findHistoricoTable();

        var wrap = document.createElement('section');
        wrap.className = 'apolo-hist-insights';
        wrap.innerHTML =
            '<div class="apolo-hist-rank-card">' +
                '<div class="apolo-hist-rank-head">' +
                    '<div class="apolo-hist-rank-title"><span>' + icon('trophy') + '</span><strong>Top 5 vendedores</strong></div>' +
                    '<span class="apolo-hist-rank-sub">Ranking</span>' +
                '</div>' +
                renderList(data.top_vendedores || [], 'vendedores') +
            '</div>' +
            '<div class="apolo-hist-rank-card">' +
                '<div class="apolo-hist-rank-head">' +
                    '<div class="apolo-hist-rank-title"><span>' + icon('box') + '</span><strong>Top 5 produtos</strong></div>' +
                    '<span class="apolo-hist-rank-sub">Mais vendidos</span>' +
                '</div>' +
                renderList(data.top_produtos || [], 'produtos') +
            '</div>';

        if (table) {
            var container = table.closest('.table-wrap, .card, .box, .panel, section, div') || table;
            container.parentNode.insertBefore(wrap, container);
        } else {
            root.appendChild(wrap);
        }
    }

    function headerType(text){
        var t = normalize(text);
        if (t.indexOf('data') >= 0 || t.indexOf('hora') >= 0 || t.indexOf('periodo') >= 0) return 'calendar';
        if (t.indexOf('valor') >= 0 || t.indexOf('receita') >= 0 || t.indexOf('total') >= 0 || t.indexOf('preco') >= 0) return 'money';
        if (t.indexOf('usuario') >= 0 || t.indexOf('vendedor') >= 0 || t.indexOf('cliente') >= 0 || t.indexOf('operador') >= 0) return 'user';
        if (t.indexOf('produto') >= 0 || t.indexOf('item') >= 0) return 'box';
        if (t.indexOf('detalhe') >= 0 || t.indexOf('observacao') >= 0 || t.indexOf('ação') >= 0 || t.indexOf('acao') >= 0) return 'details';
        return 'details';
    }

    function enhanceTable(){
        var table = findHistoricoTable();
        if (!table) return;

        table.classList.add('apolo-hist-table-enhanced');

        Array.prototype.slice.call(table.querySelectorAll('th')).forEach(function(th){
            if (th.dataset.apoloIconed === '1') return;

            var label = th.textContent.trim();
            var type = headerType(label);

            th.innerHTML =
                '<span class="apolo-hist-th-wrap">' +
                    '<span class="apolo-hist-th-icon" aria-hidden="true">' + icon(type) + '</span>' +
                    '<span>' + escapeHtml(label) + '</span>' +
                '</span>';

            th.dataset.apoloIconed = '1';
        });

        createTools(table);
    }

    function rowType(row){
        var t = normalize(row.textContent || '');
        if (t.indexOf('cancel') >= 0 || t.indexOf('estorno') >= 0) return 'canceladas';
        if (t.indexOf('pix') >= 0) return 'pix';
        if (t.indexOf('dinheiro') >= 0) return 'dinheiro';
        if (t.indexOf('credito') >= 0 || t.indexOf('crédito') >= 0 || t.indexOf('debito') >= 0 || t.indexOf('débito') >= 0 || t.indexOf('cartao') >= 0 || t.indexOf('cartão') >= 0) return 'cartao';
        return 'outras';
    }

    function createTools(table){
        if (document.querySelector('.apolo-hist-tools')) return;

        var tools = document.createElement('div');
        tools.className = 'apolo-hist-tools';
        tools.innerHTML =
            '<div class="apolo-hist-tools-title">' + icon('tools') + '<span>Filtros rápidos do histórico</span></div>' +
            '<div class="apolo-hist-filter-list">' +
                '<button type="button" class="apolo-hist-filter apolo-active" data-filter="todos">Todos</button>' +
                '<button type="button" class="apolo-hist-filter" data-filter="pix">PIX</button>' +
                '<button type="button" class="apolo-hist-filter" data-filter="dinheiro">Dinheiro</button>' +
                '<button type="button" class="apolo-hist-filter" data-filter="cartao">Cartão</button>' +
                '<button type="button" class="apolo-hist-filter" data-filter="canceladas">Canceladas</button>' +
            '</div>';

        var container = table.closest('.table-wrap, .card, .box, .panel, section, div') || table.parentNode;
        container.parentNode.insertBefore(tools, container);

        tools.querySelectorAll('.apolo-hist-filter').forEach(function(btn){
            btn.addEventListener('click', function(){
                tools.querySelectorAll('.apolo-hist-filter').forEach(function(b){ b.classList.remove('apolo-active'); });
                btn.classList.add('apolo-active');

                var filter = btn.getAttribute('data-filter');
                Array.prototype.slice.call(table.querySelectorAll('tbody tr')).forEach(function(row){
                    var type = rowType(row);
                    row.classList.toggle('apolo-hist-row-hidden', filter !== 'todos' && type !== filter);
                });
            });
        });
    }

    function loadInsights(){
        fetch(endpointUrl(), {
            method:'GET',
            credentials:'same-origin',
            cache:'no-store',
            headers:{'Accept':'application/json'}
        })
        .then(function(r){ return r.json(); })
        .then(function(data){
            if (!data || !data.ok) {
                insertInsights({top_vendedores:[], top_produtos:[]});
                return;
            }
            insertInsights(data);
        })
        .catch(function(){
            insertInsights({top_vendedores:[], top_produtos:[]});
        });
    }

    function apply(){
        if (!isHistoricoRoute()) return;
        enhanceTable();
        loadInsights();
    }

    document.addEventListener('DOMContentLoaded', apply);
    setTimeout(apply, 150);
    setTimeout(apply, 700);
})();
</script>
<!-- APOLO_HISTORICO_INSIGHTS_UI_END -->


<!-- APOLO_CORRIGIR_FILTROS_HISTORICO_START -->
<style id="apolo-corrigir-filtros-historico-style">
/* =========================================================
   APOLO - Correção dos filtros do Histórico
   ========================================================= */

.apolo-hist-row-hidden,
tr.apolo-hist-row-hidden{
    display:none!important;
}

.apolo-hist-tools.apolo-filtros-corrigidos{
    width:100%;
    margin:0 0 12px!important;
    padding:12px 14px!important;
    border-radius:18px!important;
    border:1px solid rgba(255,255,255,.09)!important;
    background:
        linear-gradient(180deg, rgba(255,255,255,.035), rgba(255,255,255,.014)),
        var(--cd, #171717)!important;
    box-shadow:0 12px 28px rgba(0,0,0,.14)!important;
    display:flex!important;
    align-items:center!important;
    justify-content:space-between!important;
    gap:12px!important;
    flex-wrap:wrap!important;
    font-family:'Inter', system-ui, sans-serif!important;
}

body:not(.dark) .apolo-hist-tools.apolo-filtros-corrigidos{
    border-color:rgba(17,24,39,.10)!important;
    background:#fff!important;
    box-shadow:0 10px 24px rgba(17,24,39,.05)!important;
}

.apolo-hist-tools-title{
    display:flex!important;
    align-items:center!important;
    gap:8px!important;
    color:var(--tx, #f4f4f5)!important;
    font-size:11px!important;
    font-weight:950!important;
    text-transform:uppercase!important;
    letter-spacing:.055em!important;
}

body:not(.dark) .apolo-hist-tools-title{
    color:#202020!important;
}

.apolo-hist-tools-title svg{
    width:15px!important;
    height:15px!important;
    color:var(--primary, #ffb800)!important;
    stroke:currentColor!important;
}

.apolo-hist-filter-list{
    display:flex!important;
    align-items:center!important;
    justify-content:flex-end!important;
    gap:8px!important;
    flex-wrap:wrap!important;
}

.apolo-hist-filter{
    min-height:32px!important;
    padding:0 12px!important;
    border-radius:999px!important;
    border:1px solid rgba(255,184,0,.24)!important;
    background:rgba(255,184,0,.06)!important;
    color:var(--primary, #ffb800)!important;
    font-family:'Inter', system-ui, sans-serif!important;
    font-size:10px!important;
    font-weight:900!important;
    text-transform:uppercase!important;
    letter-spacing:.035em!important;
    cursor:pointer!important;
    transition:background .16s ease, border-color .16s ease, transform .16s ease!important;
}

.apolo-hist-filter:hover,
.apolo-hist-filter.apolo-active{
    transform:translateY(-1px)!important;
    background:rgba(255,184,0,.13)!important;
    border-color:rgba(255,184,0,.50)!important;
}

.apolo-hist-filter small{
    margin-left:4px!important;
    opacity:.72!important;
    font-size:9px!important;
    font-weight:950!important;
}

@media(max-width:900px){
    .apolo-hist-tools.apolo-filtros-corrigidos{
        align-items:flex-start!important;
        flex-direction:column!important;
    }

    .apolo-hist-filter-list{
        justify-content:flex-start!important;
    }
}
</style>

<script id="apolo-corrigir-filtros-historico-script">
(function(){
    if (window.__apoloCorrigirFiltrosHistorico) return;
    window.__apoloCorrigirFiltrosHistorico = true;

    var filtroAtual = 'todos';
    var observerStarted = false;

    function normalize(s){
        return String(s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function isHistoricoRoute(){
        var params = new URLSearchParams(window.location.search);
        var r = normalize(params.get('url') || window.location.pathname || '');

        return r.indexOf('compra') >= 0 || r.indexOf('historico') >= 0 || r.indexOf('histórico') >= 0;
    }

    function iconTools(){
        return '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 21v-7"></path><path d="M4 10V3"></path><path d="M12 21v-9"></path><path d="M12 8V3"></path><path d="M20 21v-5"></path><path d="M20 12V3"></path><path d="M1 14h6"></path><path d="M9 8h6"></path><path d="M17 16h6"></path></svg>';
    }

    function findSalesTable(){
        var tables = Array.prototype.slice.call(document.querySelectorAll('table'));
        var best = null;
        var bestScore = -1;

        tables.forEach(function(table){
            var headers = Array.prototype.slice.call(table.querySelectorAll('th')).map(function(th){
                return normalize(th.textContent);
            });

            var all = headers.join(' ');
            var score = 0;

            if (all.indexOf('venda') >= 0) score += 4;
            if (all.indexOf('data') >= 0 || all.indexOf('hora') >= 0) score += 3;
            if (all.indexOf('valor') >= 0 || all.indexOf('total') >= 0 || all.indexOf('receita') >= 0) score += 3;
            if (all.indexOf('pagamento') >= 0 || all.indexOf('forma') >= 0 || all.indexOf('metodo') >= 0) score += 5;
            if (all.indexOf('cliente') >= 0 || all.indexOf('usuario') >= 0 || all.indexOf('vendedor') >= 0) score += 2;

            var rowText = normalize(table.textContent);
            if (rowText.indexOf('pix') >= 0) score += 2;
            if (rowText.indexOf('dinheiro') >= 0) score += 2;
            if (rowText.indexOf('cartao') >= 0 || rowText.indexOf('credito') >= 0 || rowText.indexOf('debito') >= 0) score += 2;

            if (table.querySelectorAll('tbody tr').length > 0) score += 2;

            if (score > bestScore) {
                bestScore = score;
                best = table;
            }
        });

        return best;
    }

    function headerMap(table){
        var headers = Array.prototype.slice.call(table.querySelectorAll('th')).map(function(th){
            return normalize(th.textContent);
        });

        var map = {
            pagamento: -1,
            status: -1,
            detalhes: -1,
            valor: -1
        };

        headers.forEach(function(h, i){
            if (map.pagamento === -1 && (h.indexOf('pagamento') >= 0 || h.indexOf('forma') >= 0 || h.indexOf('metodo') >= 0 || h.indexOf('tipo') >= 0)) map.pagamento = i;
            if (map.status === -1 && (h.indexOf('status') >= 0 || h.indexOf('situacao') >= 0 || h.indexOf('estado') >= 0)) map.status = i;
            if (map.detalhes === -1 && (h.indexOf('detalhe') >= 0 || h.indexOf('observacao') >= 0 || h.indexOf('descricao') >= 0)) map.detalhes = i;
            if (map.valor === -1 && (h.indexOf('valor') >= 0 || h.indexOf('total') >= 0 || h.indexOf('receita') >= 0)) map.valor = i;
        });

        return map;
    }

    function cellText(row, index){
        if (index < 0) return '';
        var cells = row.children || [];
        return cells[index] ? normalize(cells[index].textContent) : '';
    }

    function classifyRow(row, map){
        var full = normalize(row.textContent || '');
        var pagamento = cellText(row, map.pagamento);
        var status = cellText(row, map.status);
        var detalhes = cellText(row, map.detalhes);

        var source = [pagamento, status, detalhes, full].join(' ');

        /*
         * Canceladas precisa vir primeiro.
         */
        if (
            /\bcancelad/.test(source) ||
            /\bcancelou\b/.test(source) ||
            /\bestorno\b/.test(source) ||
            /\bestornad/.test(source) ||
            /\banulad/.test(source) ||
            /\bdevolu/.test(source) ||
            /\bexclui/.test(source)
        ) {
            return 'canceladas';
        }

        /*
         * Pagamentos.
         */
        if (/\bpix\b/.test(source) || source.indexOf('qr code') >= 0 || source.indexOf('qrcode') >= 0) {
            return 'pix';
        }

        if (
            source.indexOf('dinheiro') >= 0 ||
            source.indexOf('especie') >= 0 ||
            source.indexOf('espécie') >= 0 ||
            source.indexOf('cash') >= 0
        ) {
            return 'dinheiro';
        }

        if (
            source.indexOf('cartao') >= 0 ||
            source.indexOf('cartão') >= 0 ||
            source.indexOf('credito') >= 0 ||
            source.indexOf('crédito') >= 0 ||
            source.indexOf('debito') >= 0 ||
            source.indexOf('débito') >= 0 ||
            source.indexOf('visa') >= 0 ||
            source.indexOf('master') >= 0 ||
            source.indexOf('elo') >= 0 ||
            source.indexOf('maquininha') >= 0 ||
            source.indexOf('tef') >= 0
        ) {
            return 'cartao';
        }

        return 'outras';
    }

    function rows(table){
        var bodyRows = Array.prototype.slice.call(table.querySelectorAll('tbody tr'));
        if (bodyRows.length) return bodyRows;

        return Array.prototype.slice.call(table.querySelectorAll('tr')).filter(function(tr){
            return tr.querySelectorAll('td').length > 0;
        });
    }

    function buildOrFixTools(table){
        var tools = document.querySelector('.apolo-hist-tools');

        if (!tools) {
            tools = document.createElement('div');
            tools.className = 'apolo-hist-tools apolo-filtros-corrigidos';
            tools.innerHTML =
                '<div class="apolo-hist-tools-title">' + iconTools() + '<span>Vendas registradas</span></div>' +
                '<div class="apolo-hist-filter-list"></div>';

            var container = table.closest('.table-wrap, .card, .box, .panel, section, div') || table.parentNode;
            container.parentNode.insertBefore(tools, container);
        }

        tools.classList.add('apolo-filtros-corrigidos');

        var list = tools.querySelector('.apolo-hist-filter-list');
        if (!list) {
            list = document.createElement('div');
            list.className = 'apolo-hist-filter-list';
            tools.appendChild(list);
        }

        var filters = [
            ['todos', 'Todos'],
            ['pix', 'PIX'],
            ['dinheiro', 'Dinheiro'],
            ['cartao', 'Cartão'],
            ['canceladas', 'Canceladas']
        ];

        list.innerHTML = filters.map(function(item){
            return '<button type="button" class="apolo-hist-filter" data-filter="' + item[0] + '">' + item[1] + ' <small data-count="' + item[0] + '">0</small></button>';
        }).join('');

        tools.querySelectorAll('.apolo-hist-filter').forEach(function(btn){
            btn.classList.toggle('apolo-active', btn.getAttribute('data-filter') === filtroAtual);
        });

        return tools;
    }

    function updateCounts(table, map){
        var counts = {
            todos: 0,
            pix: 0,
            dinheiro: 0,
            cartao: 0,
            canceladas: 0
        };

        rows(table).forEach(function(row){
            var type = classifyRow(row, map);
            counts.todos++;
            if (counts[type] !== undefined) counts[type]++;
        });

        Object.keys(counts).forEach(function(key){
            var el = document.querySelector('[data-count="' + key + '"]');
            if (el) el.textContent = String(counts[key]);
        });
    }

    function applyFilter(table, filter){
        filtroAtual = filter || filtroAtual || 'todos';
        var map = headerMap(table);

        rows(table).forEach(function(row){
            var type = classifyRow(row, map);
            row.dataset.apoloPayType = type;

            var visible = filtroAtual === 'todos' || type === filtroAtual;
            row.classList.toggle('apolo-hist-row-hidden', !visible);
        });

        document.querySelectorAll('.apolo-hist-filter').forEach(function(btn){
            btn.classList.toggle('apolo-active', btn.getAttribute('data-filter') === filtroAtual);
        });

        updateCounts(table, map);
    }

    function bindEvents(table){
        if (document.body.dataset.apoloFiltroHistoricoBind === '1') return;
        document.body.dataset.apoloFiltroHistoricoBind = '1';

        /*
         * Captura antes dos handlers antigos, impedindo conflito com script antigo.
         */
        document.addEventListener('click', function(ev){
            var btn = ev.target.closest && ev.target.closest('.apolo-hist-filter');
            if (!btn) return;

            ev.preventDefault();
            ev.stopPropagation();
            if (typeof ev.stopImmediatePropagation === 'function') ev.stopImmediatePropagation();

            var tableNow = findSalesTable();
            if (!tableNow) return;

            applyFilter(tableNow, btn.getAttribute('data-filter') || 'todos');
        }, true);
    }

    function observeTable(table){
        if (observerStarted) return;
        observerStarted = true;

        var obs = new MutationObserver(function(){
            var t = findSalesTable();
            if (t) applyFilter(t, filtroAtual);
        });

        obs.observe(table, {
            childList: true,
            subtree: true,
            characterData: true
        });
    }

    function apply(){
        if (!isHistoricoRoute()) return;

        var table = findSalesTable();
        if (!table) return;

        buildOrFixTools(table);
        bindEvents(table);
        applyFilter(table, filtroAtual);
        observeTable(table);
    }

    document.addEventListener('DOMContentLoaded', apply);
    setTimeout(apply, 150);
    setTimeout(apply, 600);
    setTimeout(apply, 1200);
})();
</script>
<!-- APOLO_CORRIGIR_FILTROS_HISTORICO_END -->


<!-- APOLO_HISTORICO_PAGAMENTO_COLUNA_START -->
<style id="apolo-historico-pagamento-coluna-style">
/* =========================================================
   APOLO - Histórico: coluna Pagamento + filtros funcionais
   ========================================================= */

.apolo-pay-badge{
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    min-height:24px!important;
    padding:0 10px!important;
    border-radius:999px!important;
    border:1px solid rgba(255,255,255,.10)!important;
    background:rgba(255,255,255,.035)!important;
    color:#f4f4f5!important;
    font-family:'Inter', system-ui, sans-serif!important;
    font-size:10px!important;
    font-weight:950!important;
    text-transform:uppercase!important;
    letter-spacing:.035em!important;
    white-space:nowrap!important;
}

.apolo-pay-badge.pix{
    border-color:rgba(34,197,94,.35)!important;
    background:rgba(34,197,94,.10)!important;
    color:#4ade80!important;
}

.apolo-pay-badge.dinheiro{
    border-color:rgba(255,184,0,.35)!important;
    background:rgba(255,184,0,.10)!important;
    color:var(--primary, #ffb800)!important;
}

.apolo-pay-badge.cartao{
    border-color:rgba(96,165,250,.35)!important;
    background:rgba(96,165,250,.10)!important;
    color:#60a5fa!important;
}

.apolo-pay-badge.cancelada{
    border-color:rgba(239,68,68,.38)!important;
    background:rgba(239,68,68,.10)!important;
    color:#f87171!important;
}

.apolo-hist-row-hidden,
tr.apolo-hist-row-hidden{
    display:none!important;
}

.apolo-hist-tools.apolo-pagamento-tools{
    width:100%;
    margin:0 0 12px!important;
    padding:12px 14px!important;
    border-radius:18px!important;
    border:1px solid rgba(255,255,255,.09)!important;
    background:
        linear-gradient(180deg, rgba(255,255,255,.035), rgba(255,255,255,.014)),
        var(--cd, #171717)!important;
    box-shadow:0 12px 28px rgba(0,0,0,.14)!important;
    display:flex!important;
    align-items:center!important;
    justify-content:space-between!important;
    gap:12px!important;
    flex-wrap:wrap!important;
    font-family:'Inter', system-ui, sans-serif!important;
}

body:not(.dark) .apolo-hist-tools.apolo-pagamento-tools{
    border-color:rgba(17,24,39,.10)!important;
    background:#fff!important;
    box-shadow:0 10px 24px rgba(17,24,39,.05)!important;
}

.apolo-hist-tools-title{
    display:flex!important;
    align-items:center!important;
    gap:8px!important;
    color:var(--tx, #f4f4f5)!important;
    font-size:11px!important;
    font-weight:950!important;
    text-transform:uppercase!important;
    letter-spacing:.055em!important;
}

body:not(.dark) .apolo-hist-tools-title{
    color:#202020!important;
}

.apolo-hist-tools-title svg{
    width:15px!important;
    height:15px!important;
    color:var(--primary, #ffb800)!important;
    stroke:currentColor!important;
}

.apolo-hist-filter-list{
    display:flex!important;
    align-items:center!important;
    justify-content:flex-end!important;
    gap:8px!important;
    flex-wrap:wrap!important;
}

.apolo-hist-filter{
    min-height:32px!important;
    padding:0 12px!important;
    border-radius:999px!important;
    border:1px solid rgba(255,184,0,.24)!important;
    background:rgba(255,184,0,.06)!important;
    color:var(--primary, #ffb800)!important;
    font-family:'Inter', system-ui, sans-serif!important;
    font-size:10px!important;
    font-weight:900!important;
    text-transform:uppercase!important;
    letter-spacing:.035em!important;
    cursor:pointer!important;
}

.apolo-hist-filter:hover,
.apolo-hist-filter.apolo-active{
    background:rgba(255,184,0,.13)!important;
    border-color:rgba(255,184,0,.50)!important;
}

.apolo-hist-filter small{
    margin-left:4px!important;
    opacity:.72!important;
    font-size:9px!important;
    font-weight:950!important;
}

.apolo-payment-warning{
    width:100%;
    margin:0 0 12px!important;
    padding:11px 13px!important;
    border-radius:14px!important;
    border:1px solid rgba(255,184,0,.26)!important;
    background:rgba(255,184,0,.08)!important;
    color:var(--primary, #ffb800)!important;
    font-size:11px!important;
    font-weight:800!important;
    font-family:'Inter', system-ui, sans-serif!important;
}

@media(max-width:900px){
    .apolo-hist-tools.apolo-pagamento-tools{
        align-items:flex-start!important;
        flex-direction:column!important;
    }

    .apolo-hist-filter-list{
        justify-content:flex-start!important;
    }
}
</style>

<script id="apolo-historico-pagamento-coluna-script">
(function(){
    if (window.__apoloHistoricoPagamentoColuna) return;
    window.__apoloHistoricoPagamentoColuna = true;

    var pagamentos = [];
    var pagamentoMap = {};
    var filtroAtual = 'todos';

    function normalize(s){
        return String(s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function isHistoricoRoute(){
        var params = new URLSearchParams(window.location.search);
        var r = normalize(params.get('url') || window.location.pathname || '');
        return r.indexOf('compra') >= 0 || r.indexOf('historico') >= 0 || r.indexOf('histórico') >= 0;
    }

    function iconTools(){
        return '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 21v-7"></path><path d="M4 10V3"></path><path d="M12 21v-9"></path><path d="M12 8V3"></path><path d="M20 21v-5"></path><path d="M20 12V3"></path><path d="M1 14h6"></path><path d="M9 8h6"></path><path d="M17 16h6"></path></svg>';
    }

    function endpointUrl(){
        var url = new URL(window.location.href);
        url.searchParams.set('apolo_historico_pagamentos', '1');
        url.searchParams.set('_', String(Date.now()));
        return url.toString();
    }

    function findSalesTable(){
        var tables = Array.prototype.slice.call(document.querySelectorAll('table'));
        var best = null;
        var bestScore = -1;

        tables.forEach(function(table){
            var headers = Array.prototype.slice.call(table.querySelectorAll('th')).map(function(th){ return normalize(th.textContent); });
            var text = headers.join(' ');
            var rowText = normalize(table.textContent || '');
            var score = 0;

            if (text.indexOf('venda') >= 0) score += 5;
            if (text.indexOf('data') >= 0 || text.indexOf('hora') >= 0) score += 3;
            if (text.indexOf('valor') >= 0 || text.indexOf('total') >= 0 || text.indexOf('receita') >= 0) score += 4;
            if (text.indexOf('cliente') >= 0 || text.indexOf('usuario') >= 0 || text.indexOf('vendedor') >= 0) score += 2;
            if (table.querySelectorAll('tbody tr').length > 0) score += 3;
            if (rowText.indexOf('r$') >= 0) score += 2;

            if (score > bestScore) {
                bestScore = score;
                best = table;
            }
        });

        return best;
    }

    function tableHeaders(table){
        return Array.prototype.slice.call(table.querySelectorAll('th')).map(function(th){ return normalize(th.textContent); });
    }

    function columnIndex(table, names){
        var headers = tableHeaders(table);

        for (var i = 0; i < headers.length; i++) {
            for (var j = 0; j < names.length; j++) {
                if (headers[i].indexOf(names[j]) >= 0) return i;
            }
        }

        return -1;
    }

    function rowCells(row){
        return Array.prototype.slice.call(row.children || []);
    }

    function rows(table){
        var bodyRows = Array.prototype.slice.call(table.querySelectorAll('tbody tr'));
        if (bodyRows.length) return bodyRows;

        return Array.prototype.slice.call(table.querySelectorAll('tr')).filter(function(tr){
            return tr.querySelectorAll('td').length > 0;
        });
    }

    function extractId(row, table){
        var idIndex = columnIndex(table, ['id', 'codigo', 'código', 'cod', 'venda', 'nº', 'numero', 'número']);
        var cells = rowCells(row);

        if (idIndex >= 0 && cells[idIndex]) {
            var id = (cells[idIndex].textContent || '').match(/\d+/);
            if (id) return id[0];
        }

        var first = cells[0] ? (cells[0].textContent || '').match(/\d+/) : null;
        if (first) return first[0];

        var all = (row.textContent || '').match(/#?\b\d+\b/);
        return all ? all[0].replace('#', '') : '';
    }

    function paymentKey(value){
        var v = normalize(value);

        if (v.indexOf('cancel') >= 0 || v.indexOf('estorno') >= 0 || v.indexOf('anulad') >= 0) return 'canceladas';
        if (v.indexOf('pix') >= 0 || v.indexOf('qr') >= 0) return 'pix';
        if (v.indexOf('dinheiro') >= 0 || v.indexOf('especie') >= 0 || v.indexOf('cash') >= 0) return 'dinheiro';
        if (v.indexOf('cartao') >= 0 || v.indexOf('credito') >= 0 || v.indexOf('debito') >= 0 || v.indexOf('visa') >= 0 || v.indexOf('master') >= 0 || v.indexOf('elo') >= 0 || v.indexOf('tef') >= 0) return 'cartao';

        return 'outros';
    }

    function paymentLabel(key, raw){
        if (key === 'pix') return 'PIX';
        if (key === 'dinheiro') return 'Dinheiro';
        if (key === 'cartao') return 'Cartão';
        if (key === 'canceladas') return 'Cancelada';
        return raw || 'Não informado';
    }

    function badge(key, label){
        var cls = key === 'cartao' ? 'cartao' : key === 'canceladas' ? 'cancelada' : key;
        return '<span class="apolo-pay-badge ' + cls + '">' + label + '</span>';
    }

    function ensurePaymentColumn(table){
        if (table.dataset.apoloPaymentColumn === '1') return;

        var headRows = Array.prototype.slice.call(table.querySelectorAll('thead tr'));
        if (!headRows.length && table.querySelector('tr')) {
            headRows = [table.querySelector('tr')];
        }

        headRows.forEach(function(tr){
            var th = document.createElement('th');
            th.setAttribute('data-apolo-pagamento-th', '1');
            th.textContent = 'Pagamento';
            tr.appendChild(th);
        });

        rows(table).forEach(function(row){
            var td = document.createElement('td');
            td.setAttribute('data-apolo-pagamento-td', '1');
            td.innerHTML = badge('outros', 'Carregando');
            row.appendChild(td);
        });

        table.dataset.apoloPaymentColumn = '1';
    }

    function mapPayments(data){
        pagamentos = Array.isArray(data.vendas) ? data.vendas : [];
        pagamentoMap = {};

        pagamentos.forEach(function(venda, index){
            if (venda && venda.id !== undefined && venda.id !== null) {
                pagamentoMap[String(venda.id)] = venda;
            }
            venda.__index = index;
        });
    }

    function applyPaymentsToTable(table){
        ensurePaymentColumn(table);

        var tableRows = rows(table);

        tableRows.forEach(function(row, index){
            var id = extractId(row, table);
            var venda = id && pagamentoMap[id] ? pagamentoMap[id] : pagamentos[index] || null;
            var raw = venda ? (venda.pagamento || '') : '';
            var status = venda ? (venda.status || '') : '';

            var key = paymentKey(status === 'Cancelada' ? status : raw);
            var label = paymentLabel(key, raw);

            row.dataset.apoloPayType = key;
            row.dataset.apoloVendaId = id || '';

            var td = row.querySelector('[data-apolo-pagamento-td="1"]');
            if (td) {
                td.innerHTML = badge(key, label);
            }
        });
    }

    function buildTools(table){
        var oldTools = document.querySelectorAll('.apolo-hist-tools');
        oldTools.forEach(function(el){
            if (!el.classList.contains('apolo-pagamento-tools')) {
                el.remove();
            }
        });

        var tools = document.querySelector('.apolo-hist-tools.apolo-pagamento-tools');

        if (!tools) {
            tools = document.createElement('div');
            tools.className = 'apolo-hist-tools apolo-pagamento-tools';
            tools.innerHTML =
                '<div class="apolo-hist-tools-title">' + iconTools() + '<span>Vendas registradas</span></div>' +
                '<div class="apolo-hist-filter-list"></div>';

            var container = table.closest('.table-wrap, .card, .box, .panel, section, div') || table.parentNode;
            container.parentNode.insertBefore(tools, container);
        }

        var list = tools.querySelector('.apolo-hist-filter-list');
        var filters = [
            ['todos', 'Todos'],
            ['pix', 'PIX'],
            ['dinheiro', 'Dinheiro'],
            ['cartao', 'Cartão'],
            ['canceladas', 'Canceladas']
        ];

        list.innerHTML = filters.map(function(item){
            return '<button type="button" class="apolo-hist-filter" data-filter="' + item[0] + '">' + item[1] + ' <small data-count="' + item[0] + '">0</small></button>';
        }).join('');

        tools.querySelectorAll('.apolo-hist-filter').forEach(function(btn){
            btn.addEventListener('click', function(ev){
                ev.preventDefault();
                ev.stopPropagation();
                filtroAtual = btn.getAttribute('data-filter') || 'todos';
                applyFilter(table);
            }, true);
        });
    }

    function updateCounts(table){
        var counts = {todos:0, pix:0, dinheiro:0, cartao:0, canceladas:0};
        rows(table).forEach(function(row){
            var key = row.dataset.apoloPayType || 'outros';
            counts.todos++;
            if (counts[key] !== undefined) counts[key]++;
        });

        Object.keys(counts).forEach(function(key){
            var el = document.querySelector('[data-count="' + key + '"]');
            if (el) el.textContent = String(counts[key]);
        });
    }

    function applyFilter(table){
        rows(table).forEach(function(row){
            var key = row.dataset.apoloPayType || 'outros';
            var visible = filtroAtual === 'todos' || key === filtroAtual;
            row.classList.toggle('apolo-hist-row-hidden', !visible);
        });

        document.querySelectorAll('.apolo-hist-filter').forEach(function(btn){
            btn.classList.toggle('apolo-active', btn.getAttribute('data-filter') === filtroAtual);
        });

        updateCounts(table);
    }

    function showWarning(message){
        if (document.querySelector('.apolo-payment-warning')) return;

        var table = findSalesTable();
        if (!table) return;

        var warning = document.createElement('div');
        warning.className = 'apolo-payment-warning';
        warning.textContent = message;

        var container = table.closest('.table-wrap, .card, .box, .panel, section, div') || table.parentNode;
        container.parentNode.insertBefore(warning, container);
    }

    function load(){
        if (!isHistoricoRoute()) return;

        var table = findSalesTable();
        if (!table) return;

        buildTools(table);
        ensurePaymentColumn(table);

        fetch(endpointUrl(), {
            method:'GET',
            credentials:'same-origin',
            cache:'no-store',
            headers:{'Accept':'application/json'}
        })
        .then(function(r){ return r.json(); })
        .then(function(data){
            if (!data || !data.ok) {
                showWarning('Não foi possível carregar a forma de pagamento das vendas. Verifique se a tabela vendas possui uma coluna de pagamento.');
                applyFilter(table);
                return;
            }

            if (!data.payment_column_found) {
                showWarning('A coluna de forma de pagamento não foi encontrada na tabela vendas. A coluna Pagamento foi adicionada, mas os valores podem aparecer como “Não informado”.');
            }

            mapPayments(data);
            applyPaymentsToTable(table);
            applyFilter(table);
        })
        .catch(function(){
            showWarning('Falha ao consultar os pagamentos das vendas.');
            applyFilter(table);
        });
    }

    document.addEventListener('DOMContentLoaded', load);
    setTimeout(load, 250);
    setTimeout(load, 900);
})();
</script>
<!-- APOLO_HISTORICO_PAGAMENTO_COLUNA_END -->














































<!-- APOLO_QUANTIDADE_DIGITACAO_SEM_REFRESH_START -->
<style id="apolo-quantidade-digitacao-sem-refresh-style">
/* =========================================================
   APOLO - Quantidade: digitação sem refresh
   ========================================================= */

/* Remove setas internas dos campos numéricos */
input[type="number"]::-webkit-outer-spin-button,
input[type="number"]::-webkit-inner-spin-button{
    -webkit-appearance:none!important;
    appearance:none!important;
    margin:0!important;
    display:none!important;
}

input[type="number"]{
    -moz-appearance:textfield!important;
    appearance:textfield!important;
}

input[type="number"],
input[name*="qtd"],
input[name*="quantidade"],
input[id*="qtd"],
input[id*="quantidade"]{
    padding-right:8px!important;
    text-align:center!important;
    font-variant-numeric:tabular-nums!important;
}
</style>

<script id="apolo-quantidade-digitacao-sem-refresh-script">
(function(){
    if (window.__apoloQuantidadeDigitacaoSemRefresh) return;
    window.__apoloQuantidadeDigitacaoSemRefresh = true;

    function normalize(s){
        return String(s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function isPdvRoute(){
        var params = new URLSearchParams(window.location.search);
        var r = normalize(params.get('url') || window.location.pathname || '');
        return r.indexOf('pdv') >= 0 || r.indexOf('caixa') >= 0 || r.indexOf('venda') >= 0;
    }

    function isQtyInput(input){
        if (!input || !input.matches) return false;

        if (!input.matches('input')) return false;

        var nameId = normalize((input.name || '') + ' ' + (input.id || '') + ' ' + (input.className || ''));
        var near = normalize(input.closest('tr, .item, .produto, .cart-item, .linha, .pdv-item, .venda-item, .quantity, .quantidade, .qtd')?.textContent || '');

        if (input.type === 'number') return true;
        if (nameId.indexOf('qtd') >= 0 || nameId.indexOf('quantidade') >= 0) return true;
        if (near.indexOf('qtd') >= 0 || near.indexOf('quantidade') >= 0 || near.indexOf('produto') >= 0) return true;

        return false;
    }

    function isQtyButton(btn){
        if (!btn || !btn.matches) return false;

        var txt = normalize(btn.textContent || btn.value || btn.getAttribute('aria-label') || btn.getAttribute('title') || '');
        var cls = normalize(btn.className || '');
        var id = normalize(btn.id || '');

        var looksQty =
            txt === '+' ||
            txt === '-' ||
            txt === '−' ||
            txt === '–' ||
            txt.indexOf('adicionar') >= 0 ||
            txt.indexOf('aumentar') >= 0 ||
            txt.indexOf('mais') >= 0 ||
            txt.indexOf('remover') >= 0 ||
            txt.indexOf('diminuir') >= 0 ||
            txt.indexOf('menos') >= 0 ||
            cls.indexOf('plus') >= 0 ||
            cls.indexOf('minus') >= 0 ||
            cls.indexOf('qtd') >= 0 ||
            cls.indexOf('quantidade') >= 0 ||
            id.indexOf('plus') >= 0 ||
            id.indexOf('minus') >= 0 ||
            id.indexOf('qtd') >= 0 ||
            id.indexOf('quantidade') >= 0;

        if (!looksQty) return false;

        var container = btn.closest('tr, .item, .produto, .cart-item, .linha, .pdv-item, .venda-item, .quantity, .quantidade, .qtd');
        if (container && container.querySelector('input[type="number"], input[name*="qtd"], input[name*="quantidade"], input[id*="qtd"], input[id*="quantidade"]')) {
            return true;
        }

        /*
         * No PDV, aceita botões curtos + e -, mas só para forçar type=button.
         */
        if ((txt === '+' || txt === '-' || txt === '−') && isPdvRoute()) return true;

        return false;
    }

    function apply(){
        if (!isPdvRoute()) return;

        document.querySelectorAll('input').forEach(function(input){
            if (isQtyInput(input)) {
                input.classList.add('apolo-qtd-clean');
                input.setAttribute('inputmode', 'numeric');
                input.setAttribute('autocomplete', 'off');
            }
        });

        /*
         * Evita submit acidental em botões + e -.
         */
        document.querySelectorAll('button').forEach(function(btn){
            if (isQtyButton(btn)) {
                btn.setAttribute('type', 'button');
            }
        });

        /*
         * Links fake de + e - não devem navegar.
         */
        document.querySelectorAll('a').forEach(function(a){
            if (isQtyButton(a)) {
                var href = a.getAttribute('href');
                if (!href || href === '#') {
                    a.setAttribute('href', 'javascript:void(0)');
                }
            }
        });
    }

    function bind(){
        /*
         * Pressionar Enter dentro do campo de quantidade não submete o formulário.
         * Isso permite digitar a unidade sem refresh/recarregamento.
         */
        document.addEventListener('keydown', function(ev){
            var input = ev.target;

            if (!isQtyInput(input)) return;

            if (ev.key === 'Enter') {
                ev.preventDefault();
                ev.stopPropagation();
                if (typeof ev.stopImmediatePropagation === 'function') ev.stopImmediatePropagation();

                input.blur();
                input.dispatchEvent(new Event('input', {bubbles:true}));
                input.dispatchEvent(new Event('change', {bubbles:true}));

                return false;
            }
        }, true);

        /*
         * Se algum form tentar submeter enquanto o foco está no campo de quantidade,
         * cancela o submit para evitar refresh.
         */
        document.addEventListener('submit', function(ev){
            var active = document.activeElement;

            if (isQtyInput(active)) {
                ev.preventDefault();
                ev.stopPropagation();
                if (typeof ev.stopImmediatePropagation === 'function') ev.stopImmediatePropagation();

                active.blur();
                active.dispatchEvent(new Event('input', {bubbles:true}));
                active.dispatchEvent(new Event('change', {bubbles:true}));

                return false;
            }
        }, true);

        /*
         * Evita alterar valor com scroll do mouse em cima do input number.
         */
        document.addEventListener('wheel', function(ev){
            var input = ev.target;

            if (isQtyInput(input)) {
                input.blur();
            }
        }, {passive:true, capture:true});

        document.addEventListener('click', function(ev){
            var t = normalize(ev.target && ev.target.textContent || '');

            if (
                t.indexOf('produto') >= 0 ||
                t.indexOf('adicionar') >= 0 ||
                t.indexOf('remover') >= 0 ||
                t.indexOf('excluir') >= 0 ||
                t === '+' ||
                t === '-' ||
                t === '−'
            ) {
                setTimeout(apply, 80);
                setTimeout(apply, 350);
            }
        }, false);
    }

    document.addEventListener('DOMContentLoaded', function(){
        apply();
        bind();
    });

    [100, 300, 700, 1200, 2000, 3500, 5000].forEach(function(ms){
        setTimeout(apply, ms);
    });

    window.apoloAtualizarQuantidadeDigitacaoSemRefresh = apply;
})();
</script>
<!-- APOLO_QUANTIDADE_DIGITACAO_SEM_REFRESH_END -->











<!-- APOLO_FORMA_PAGAMENTO_ESTILO_NOVO_V4_START -->
<style id="apolo-forma-pagamento-estilo-novo-v4-style">
/* =========================================================
   APOLO - Forma de pagamento estilo novo V4
   Estiliza os elementos antigos, sem duplicar.
   ========================================================= */

.apolo-pay-v4-grid{
    width:100%!important;
    max-width:100%!important;
    display:grid!important;
    grid-template-columns:repeat(auto-fit, minmax(150px, 1fr))!important;
    gap:10px!important;
    align-items:stretch!important;
    box-sizing:border-box!important;
}

#modalFinalizar .apolo-pay-v4-grid{
    grid-template-columns:repeat(2, minmax(0, 1fr))!important;
}

.apolo-pay-v4{
    position:relative!important;
    overflow:hidden!important;
    width:100%!important;
    max-width:100%!important;
    min-width:0!important;
    min-height:68px!important;
    box-sizing:border-box!important;
    border-radius:18px!important;
    padding:12px 13px!important;
    border:1px solid rgba(255,255,255,.10)!important;
    background:
        linear-gradient(180deg, rgba(255,255,255,.045), rgba(255,255,255,.018)),
        rgba(255,255,255,.025)!important;
    color:var(--tx, #f4f4f5)!important;
    display:flex!important;
    align-items:center!important;
    justify-content:flex-start!important;
    gap:10px!important;
    cursor:pointer!important;
    text-align:left!important;
    transition:
        transform .16s ease,
        box-shadow .16s ease,
        border-color .16s ease,
        background .16s ease,
        filter .16s ease,
        opacity .16s ease!important;
    text-decoration:none!important;
}

body:not(.dark) .apolo-pay-v4{
    background:#fff!important;
    color:#202020!important;
    border-color:rgba(17,24,39,.10)!important;
}

.apolo-pay-v4:hover{
    transform:translateY(-1px)!important;
    filter:brightness(1.04)!important;
    border-color:rgba(255,184,0,.38)!important;
}

.apolo-pay-v4:active{
    transform:translateY(0) scale(.985)!important;
}

.apolo-pay-v4.apolo-pay-v4-selected{
    opacity:1!important;
    filter:none!important;
    border-color:rgba(255,184,0,.82)!important;
    background:
        linear-gradient(180deg, rgba(255,184,0,.98), rgba(230,155,0,.95))!important;
    color:#141414!important;
    box-shadow:
        0 12px 30px rgba(255,184,0,.26),
        inset 0 1px 0 rgba(255,255,255,.30)!important;
}

.apolo-pay-v4-icon{
    width:40px!important;
    height:40px!important;
    min-width:40px!important;
    border-radius:14px!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    color:var(--primary, #ffb800)!important;
    background:rgba(255,184,0,.09)!important;
    border:1px solid rgba(255,184,0,.28)!important;
    box-shadow:inset 0 1px 0 rgba(255,255,255,.06)!important;
}

.apolo-pay-v4-icon svg{
    width:20px!important;
    height:20px!important;
    display:block!important;
    stroke:currentColor!important;
}

.apolo-pay-v4-text{
    min-width:0!important;
    max-width:100%!important;
    display:flex!important;
    flex-direction:column!important;
    align-items:flex-start!important;
    justify-content:center!important;
    gap:4px!important;
}

.apolo-pay-v4-label{
    font-family:'Inter', system-ui, sans-serif!important;
    font-size:12px!important;
    line-height:1.1!important;
    font-weight:950!important;
    letter-spacing:.025em!important;
    text-transform:uppercase!important;
    white-space:normal!important;
}

.apolo-pay-v4-hint{
    font-family:'Inter', system-ui, sans-serif!important;
    font-size:9.5px!important;
    line-height:1.15!important;
    font-weight:750!important;
    opacity:.68!important;
    white-space:normal!important;
}

.apolo-pay-v4.apolo-pay-v4-selected .apolo-pay-v4-icon{
    color:#171717!important;
    background:rgba(0,0,0,.08)!important;
    border-color:rgba(0,0,0,.16)!important;
}

.apolo-pay-v4.apolo-pay-dinheiro .apolo-pay-v4-icon{
    color:#4ade80!important;
    border-color:rgba(74,222,128,.30)!important;
    background:rgba(74,222,128,.08)!important;
}

.apolo-pay-v4.apolo-pay-pix .apolo-pay-v4-icon{
    color:#22c55e!important;
    border-color:rgba(34,197,94,.30)!important;
    background:rgba(34,197,94,.08)!important;
}

.apolo-pay-v4.apolo-pay-debito .apolo-pay-v4-icon,
.apolo-pay-v4.apolo-pay-credito .apolo-pay-v4-icon{
    color:#60a5fa!important;
    border-color:rgba(96,165,250,.30)!important;
    background:rgba(96,165,250,.08)!important;
}

.apolo-pay-v4-hidden-input{
    position:absolute!important;
    width:1px!important;
    height:1px!important;
    opacity:0!important;
    pointer-events:none!important;
    overflow:hidden!important;
}
</style>

<script id="apolo-forma-pagamento-estilo-novo-v4-script">
(function(){
    if (window.__apoloFormaPagamentoEstiloNovoV4) return;
    window.__apoloFormaPagamentoEstiloNovoV4 = true;

    function normalize(s){
        return String(s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function isPdvRoute(){
        var params = new URLSearchParams(window.location.search);
        var r = normalize(params.get('url') || window.location.pathname || '');
        return r.indexOf('pdv') >= 0 || r.indexOf('caixa') >= 0 || r.indexOf('venda') >= 0;
    }

    function methodFromText(text){
        var t = normalize(text);
        if (t.indexOf('dinheiro') >= 0 || t.indexOf('especie') >= 0) return 'dinheiro';
        if (t.indexOf('pix') >= 0) return 'pix';
        if (t.indexOf('debito') >= 0) return 'debito';
        if (t.indexOf('credito') >= 0) return 'credito';
        return null;
    }

    function labelFor(method){
        return {
            dinheiro: 'Dinheiro',
            pix: 'PIX',
            debito: 'Débito',
            credito: 'Crédito'
        }[method] || 'Pagamento';
    }

    function hintFor(method){
        return {
            dinheiro: 'Recebimento à vista',
            pix: 'Transferência instantânea',
            debito: 'Cartão de débito',
            credito: 'Cartão de crédito'
        }[method] || 'Forma de pagamento';
    }

    function svg(method){
        var icons = {
            dinheiro: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="12" rx="2"></rect><circle cx="12" cy="12" r="3"></circle><path d="M6 9h.01"></path><path d="M18 15h.01"></path></svg>',
            pix: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 3 12l9 9 9-9-9-9z"></path><path d="M8 12h8"></path><path d="M12 8v8"></path></svg>',
            debito: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 10h18"></path><path d="M7 15h4"></path></svg>',
            credito: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 10h18"></path><path d="M7 15h2"></path><path d="M12 15h5"></path></svg>'
        };
        return icons[method] || icons.dinheiro;
    }

    function associatedInput(el){
        if (!el) return null;

        var inputInside = el.querySelector && el.querySelector('input[type="radio"], input[type="checkbox"]');
        if (inputInside) return inputInside;

        if (el.tagName && el.tagName.toLowerCase() === 'label') {
            var forId = el.getAttribute('for');
            if (forId) {
                var byId = document.getElementById(forId);
                if (byId && byId.matches('input[type="radio"], input[type="checkbox"]')) return byId;
            }
        }

        var prev = el.previousElementSibling;
        if (prev && prev.matches && prev.matches('input[type="radio"], input[type="checkbox"]')) return prev;

        return null;
    }

    function originalText(el){
        if (el.dataset.apoloPayV4Original) return el.dataset.apoloPayV4Original;

        var input = associatedInput(el);
        var text = [
            el.textContent || '',
            el.value || '',
            input ? input.value || '' : '',
            input ? input.name || '' : '',
            input ? input.id || '' : '',
            el.getAttribute('for') || '',
            el.getAttribute('data-value') || '',
            el.getAttribute('data-pagamento') || '',
            el.getAttribute('aria-label') || '',
            el.getAttribute('title') || ''
        ].join(' ');

        el.dataset.apoloPayV4Original = text;
        return text;
    }

    function candidateElements(){
        var list = [];

        var containers = [];
        document.querySelectorAll('#modalFinalizar, .pdv-pay-grid, .formas-pagamento, .forma-pagamento, .pagamento-grid, .payment-grid, .pay-grid').forEach(function(el){
            containers.push(el);
        });

        if (isPdvRoute()) {
            document.querySelectorAll('main, .ct, .container, .content, .card, .box, .panel, section, div, form').forEach(function(el){
                var t = normalize(el.textContent || '');
                var score = 0;
                if (t.indexOf('forma de pagamento') >= 0 || t.indexOf('pagamento') >= 0) score++;
                if (t.indexOf('dinheiro') >= 0) score++;
                if (t.indexOf('pix') >= 0) score++;
                if (t.indexOf('debito') >= 0) score++;
                if (t.indexOf('credito') >= 0) score++;

                if (score >= 3) containers.push(el);
            });
        }

        containers.forEach(function(container){
            container.querySelectorAll('label, button, .btn, [role="button"], a').forEach(function(el){
                if (list.indexOf(el) === -1) list.push(el);
            });
        });

        return list;
    }

    function transform(el, method){
        if (el.dataset.apoloPayV4 === '1') return;

        var input = associatedInput(el);
        var hadInputInside = input && input.parentNode === el;

        el.dataset.apoloPayV4 = '1';
        el.dataset.apoloPayMethod = method;

        el.classList.add('apolo-pay-v4', 'apolo-pay-' + method);
        if (el.tagName && el.tagName.toLowerCase() === 'button') {
            el.setAttribute('type', 'button');
        }

        if (hadInputInside) {
            input.classList.add('apolo-pay-v4-hidden-input');
            el.innerHTML = '';
            el.appendChild(input);
        } else {
            el.innerHTML = '';
        }

        if (input && !hadInputInside) {
            input.classList.add('apolo-pay-v4-hidden-input');
        }

        el.insertAdjacentHTML('beforeend',
            '<span class="apolo-pay-v4-icon" aria-hidden="true">' + svg(method) + '</span>' +
            '<span class="apolo-pay-v4-text">' +
                '<span class="apolo-pay-v4-label">' + labelFor(method) + '</span>' +
                '<span class="apolo-pay-v4-hint">' + hintFor(method) + '</span>' +
            '</span>'
        );
    }

    function applyGridClass(){
        var parents = new Set();

        document.querySelectorAll('.apolo-pay-v4').forEach(function(el){
            if (el.parentElement) parents.add(el.parentElement);
        });

        parents.forEach(function(parent){
            var items = parent.querySelectorAll(':scope > .apolo-pay-v4');
            if (items.length >= 2 && items.length <= 4) {
                parent.classList.add('apolo-pay-v4-grid');
            }
        });
    }

    function syncSelected(){
        document.querySelectorAll('.apolo-pay-v4').forEach(function(el){
            el.classList.remove('apolo-pay-v4-selected');

            var input = associatedInput(el);
            if (input && input.checked) {
                el.classList.add('apolo-pay-v4-selected');
                return;
            }

            var cls = normalize(el.className || '');
            var aria = normalize(el.getAttribute('aria-pressed') || '');
            if (cls.indexOf('active') >= 0 || aria === 'true') {
                el.classList.add('apolo-pay-v4-selected');
            }
        });
    }

    function apply(){
        if (!isPdvRoute() && !document.querySelector('#modalFinalizar, .pdv-pay-grid')) return;

        var seen = {};
        candidateElements().forEach(function(el){
            var method = methodFromText(originalText(el));
            if (!method) return;

            /*
             * Evita pegar mais de 1 elemento do mesmo método no mesmo bloco imediato.
             * Mantém a primeira ocorrência funcional.
             */
            var parent = el.parentElement;
            var key = method + '::' + (parent ? (parent.dataset.apoloPayV4Scope || (parent.dataset.apoloPayV4Scope = Math.random().toString(36).slice(2))) : 'global');

            if (seen[key]) return;
            seen[key] = true;

            transform(el, method);
        });

        applyGridClass();
        syncSelected();
    }

    document.addEventListener('change', function(ev){
        var input = ev.target;
        if (input && input.matches && input.matches('input[type="radio"], input[type="checkbox"]')) {
            setTimeout(syncSelected, 30);
        }
    }, false);

    document.addEventListener('click', function(ev){
        var t = normalize(ev.target && ev.target.textContent || '');
        if (t.indexOf('pagamento') >= 0 || t.indexOf('finalizar') >= 0 || t.indexOf('venda') >= 0) {
            setTimeout(apply, 100);
            setTimeout(syncSelected, 220);
        }
    }, false);

    document.addEventListener('DOMContentLoaded', function(){
        apply();
    });

    [120, 350, 900, 1600, 2600, 4000].forEach(function(ms){
        setTimeout(apply, ms);
    });

    window.apoloFormaPagamentoEstiloNovoV4 = apply;
})();
</script>
<!-- APOLO_FORMA_PAGAMENTO_ESTILO_NOVO_V4_END -->


<!-- APOLO_PAGAMENTO_V4_BLOQUEIO_SEM_PRODUTO_START -->
<style id="apolo-pagamento-v4-bloqueio-sem-produto-style">
/* =========================================================
   APOLO - Pagamento V4 bloqueado sem produto
   ========================================================= */

.apolo-pay-v4.apolo-pay-v4-disabled{
    opacity:.28!important;
    filter:grayscale(.65) saturate(.55)!important;
    cursor:not-allowed!important;
    box-shadow:none!important;
    transform:none!important;
}

.apolo-pay-v4.apolo-pay-v4-disabled:hover{
    opacity:.28!important;
    filter:grayscale(.65) saturate(.55)!important;
    transform:none!important;
    border-color:rgba(255,255,255,.10)!important;
}

.apolo-pay-v4.apolo-pay-v4-disabled.apolo-pay-v4-selected{
    background:
        linear-gradient(180deg, rgba(255,255,255,.045), rgba(255,255,255,.018)),
        rgba(255,255,255,.025)!important;
    color:var(--tx, #f4f4f5)!important;
    border-color:rgba(255,255,255,.10)!important;
}
</style>

<script id="apolo-pagamento-v4-bloqueio-sem-produto-script">
(function(){
    if (window.__apoloPagamentoV4BloqueioSemProduto) return;
    window.__apoloPagamentoV4BloqueioSemProduto = true;

    var lastHasProduct = false;

    function normalize(s){
        return String(s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function isPdvRoute(){
        var params = new URLSearchParams(window.location.search);
        var r = normalize(params.get('url') || window.location.pathname || '');
        return r.indexOf('pdv') >= 0 || r.indexOf('caixa') >= 0 || r.indexOf('venda') >= 0;
    }

    function parseMoney(text){
        var raw = String(text || '')
            .replace(/[^0-9,.-]/g, '')
            .replace(/\./g, '')
            .replace(',', '.');

        var n = parseFloat(raw);
        return isNaN(n) ? 0 : n;
    }

    function hasProductSelected(){
        /*
         * 1. Total maior que zero.
         */
        var totalSelectors = [
            '#totalVenda',
            '#valorTotal',
            '#total',
            '#subtotal',
            '.total-venda',
            '.valor-total',
            '.pdv-total',
            '.cart-total',
            '[data-total-venda]',
            '[data-total]',
            '[data-cart-total]'
        ];

        for (var i = 0; i < totalSelectors.length; i++) {
            var el = document.querySelector(totalSelectors[i]);
            if (el && parseMoney(el.textContent || el.value || '') > 0) {
                return true;
            }
        }

        /*
         * 2. Linhas reais no carrinho.
         */
        var rowSelectors = [
            '#itensVenda tbody tr',
            '#listaItens tbody tr',
            '#listaProdutosVenda tbody tr',
            '#carrinho tbody tr',
            '#cart tbody tr',
            '.carrinho tbody tr',
            '.pdv-cart tbody tr',
            '.cart tbody tr',
            '.venda-itens tbody tr',
            '.itens-venda tbody tr',
            '[data-cart] tbody tr'
        ];

        for (var r = 0; r < rowSelectors.length; r++) {
            var rows = Array.prototype.slice.call(document.querySelectorAll(rowSelectors[r]));
            var valid = rows.some(function(row){
                var txt = normalize(row.textContent || '');
                if (!txt) return false;
                if (txt.indexOf('nenhum') >= 0 || txt.indexOf('vazio') >= 0 || txt.indexOf('sem produto') >= 0) return false;
                return txt.length > 3;
            });

            if (valid) return true;
        }

        /*
         * 3. Campo de quantidade com valor positivo em bloco de item.
         */
        var qtyInputs = Array.prototype.slice.call(document.querySelectorAll('input[type="number"], input[name*="qtd"], input[name*="quantidade"], input[id*="qtd"], input[id*="quantidade"]'));

        var qtyValid = qtyInputs.some(function(input){
            var near = normalize(input.closest('tr, .item, .produto, .cart-item, .linha, .pdv-item, .venda-item')?.textContent || '');
            if (
                near.indexOf('produto') < 0 &&
                near.indexOf('subtotal') < 0 &&
                near.indexOf('r$') < 0 &&
                near.indexOf('qtd') < 0 &&
                near.indexOf('quantidade') < 0
            ) {
                return false;
            }

            var n = parseFloat(String(input.value || '0').replace(',', '.'));
            return !isNaN(n) && n > 0;
        });

        if (qtyValid) return true;

        /*
         * 4. Botão finalizar venda habilitado.
         */
        var finalizarHabilitado = Array.prototype.slice.call(document.querySelectorAll('button, a.btn, [role="button"]')).some(function(btn){
            var t = normalize(btn.textContent || btn.value || '');
            if (t.indexOf('finalizar') < 0 || t.indexOf('venda') < 0) return false;

            return !btn.disabled &&
                !btn.classList.contains('disabled') &&
                btn.getAttribute('aria-disabled') !== 'true';
        });

        return finalizarHabilitado;
    }

    function clearSelected(){
        document.querySelectorAll('.apolo-pay-v4').forEach(function(btn){
            btn.classList.remove('apolo-pay-v4-selected');
            btn.setAttribute('aria-pressed', 'false');
        });
    }

    function updateState(){
        if (!isPdvRoute()) return;

        var hasProduct = hasProductSelected();
        lastHasProduct = hasProduct;

        document.querySelectorAll('.apolo-pay-v4').forEach(function(btn){
            btn.classList.toggle('apolo-pay-v4-disabled', !hasProduct);
            btn.setAttribute('aria-disabled', hasProduct ? 'false' : 'true');
        });

        if (!hasProduct) {
            clearSelected();
        }
    }

    function bind(){
        /*
         * Captura antes da seleção visual da V4.
         * Se não tiver produto, impede a seleção.
         */
        document.addEventListener('click', function(ev){
            var btn = ev.target.closest && ev.target.closest('.apolo-pay-v4');
            if (!btn) return;

            updateState();

            if (!lastHasProduct || btn.classList.contains('apolo-pay-v4-disabled')) {
                ev.preventDefault();
                ev.stopPropagation();
                if (typeof ev.stopImmediatePropagation === 'function') {
                    ev.stopImmediatePropagation();
                }
                return false;
            }
        }, true);

        document.addEventListener('input', function(){
            setTimeout(updateState, 80);
        }, true);

        document.addEventListener('change', function(){
            setTimeout(updateState, 80);
        }, true);

        document.addEventListener('click', function(ev){
            var t = normalize(ev.target && ev.target.textContent || '');

            if (
                t.indexOf('produto') >= 0 ||
                t.indexOf('adicionar') >= 0 ||
                t.indexOf('remover') >= 0 ||
                t.indexOf('excluir') >= 0 ||
                t.indexOf('finalizar') >= 0 ||
                t.indexOf('venda') >= 0 ||
                t.indexOf('pagamento') >= 0
            ) {
                setTimeout(updateState, 100);
                setTimeout(updateState, 400);
                setTimeout(updateState, 900);
            }
        }, false);
    }

    document.addEventListener('DOMContentLoaded', function(){
        updateState();
        bind();
    });

    /*
     * Verificação leve para liberar assim que o produto entrar no carrinho,
     * sem MutationObserver.
     */
    setInterval(function(){
        if (isPdvRoute()) updateState();
    }, 700);

    [150, 400, 900, 1500, 2500, 4000].forEach(function(ms){
        setTimeout(updateState, ms);
    });

    window.apoloPagamentoV4BloqueioSemProduto = updateState;
})();
</script>
<!-- APOLO_PAGAMENTO_V4_BLOQUEIO_SEM_PRODUTO_END -->


<!-- APOLO_MODAL_PAGAMENTO_ALINHAMENTO_START -->
<style id="apolo-modal-pagamento-alinhamento-style">
/* =========================================================
   APOLO - Modal Finalizar Venda: pagamento alinhado
   Atua apenas dentro de #modalFinalizar
   ========================================================= */

#modalFinalizar .pdv-pay-grid,
#modalFinalizar .apolo-modal-pay-grid{
    width:100%!important;
    max-width:100%!important;
    display:grid!important;
    grid-template-columns:repeat(2, minmax(0, 1fr))!important;
    gap:10px!important;
    align-items:stretch!important;
    box-sizing:border-box!important;
}

#modalFinalizar .apolo-modal-pay-option,
#modalFinalizar .pdv-pay-grid label.apolo-modal-pay-option,
#modalFinalizar .pdv-pay-grid button.apolo-modal-pay-option{
    width:100%!important;
    min-width:0!important;
    max-width:100%!important;
    min-height:66px!important;
    height:auto!important;
    box-sizing:border-box!important;
    padding:12px 13px!important;
    border-radius:16px!important;
    display:flex!important;
    align-items:center!important;
    justify-content:flex-start!important;
    gap:10px!important;
    text-align:left!important;
    line-height:1.1!important;
    overflow:hidden!important;
    white-space:normal!important;
    position:relative!important;
}

#modalFinalizar .apolo-modal-pay-option input[type="radio"],
#modalFinalizar .apolo-modal-pay-option input[type="checkbox"]{
    position:absolute!important;
    opacity:0!important;
    pointer-events:none!important;
    width:1px!important;
    height:1px!important;
}

#modalFinalizar .apolo-modal-pay-icon{
    width:38px!important;
    height:38px!important;
    min-width:38px!important;
    border-radius:13px!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    align-self:center!important;
    color:var(--primary, #ffb800)!important;
    background:rgba(255,184,0,.09)!important;
    border:1px solid rgba(255,184,0,.28)!important;
    box-shadow:inset 0 1px 0 rgba(255,255,255,.06)!important;
    flex:0 0 38px!important;
}

#modalFinalizar .apolo-modal-pay-icon svg{
    width:19px!important;
    height:19px!important;
    display:block!important;
    stroke:currentColor!important;
    flex:none!important;
}

#modalFinalizar .apolo-modal-pay-text{
    min-width:0!important;
    max-width:100%!important;
    flex:1 1 auto!important;
    display:flex!important;
    flex-direction:column!important;
    align-items:flex-start!important;
    justify-content:center!important;
    gap:4px!important;
    overflow:visible!important;
}

#modalFinalizar .apolo-modal-pay-label{
    font-family:'Inter', system-ui, sans-serif!important;
    font-size:12px!important;
    line-height:1.12!important;
    font-weight:950!important;
    letter-spacing:.025em!important;
    text-transform:uppercase!important;
    white-space:normal!important;
    overflow:visible!important;
    text-overflow:clip!important;
}

#modalFinalizar .apolo-modal-pay-hint{
    font-family:'Inter', system-ui, sans-serif!important;
    font-size:9.5px!important;
    line-height:1.15!important;
    font-weight:750!important;
    opacity:.68!important;
    white-space:normal!important;
    overflow:visible!important;
    text-overflow:clip!important;
}

#modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected{
    opacity:1!important;
    filter:none!important;
    border-color:rgba(255,184,0,.82)!important;
    background:
        linear-gradient(180deg, rgba(255,184,0,.98), rgba(230,155,0,.95))!important;
    color:#141414!important;
    box-shadow:
        0 12px 30px rgba(255,184,0,.20),
        inset 0 1px 0 rgba(255,255,255,.30)!important;
}

#modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected .apolo-modal-pay-icon{
    color:#171717!important;
    background:rgba(0,0,0,.08)!important;
    border-color:rgba(0,0,0,.16)!important;
}

#modalFinalizar .apolo-modal-pay-dinheiro .apolo-modal-pay-icon{
    color:#4ade80!important;
    border-color:rgba(74,222,128,.30)!important;
    background:rgba(74,222,128,.08)!important;
}

#modalFinalizar .apolo-modal-pay-pix .apolo-modal-pay-icon{
    color:#22c55e!important;
    border-color:rgba(34,197,94,.30)!important;
    background:rgba(34,197,94,.08)!important;
}

#modalFinalizar .apolo-modal-pay-debito .apolo-modal-pay-icon,
#modalFinalizar .apolo-modal-pay-credito .apolo-modal-pay-icon{
    color:#60a5fa!important;
    border-color:rgba(96,165,250,.30)!important;
    background:rgba(96,165,250,.08)!important;
}

/* Corrige V4 se já estiver aplicada dentro do modal */
#modalFinalizar .apolo-pay-v4{
    min-height:66px!important;
    align-items:center!important;
}

#modalFinalizar .apolo-pay-v4-icon{
    flex:0 0 38px!important;
    align-self:center!important;
}

@media(max-width:480px){
    #modalFinalizar .pdv-pay-grid,
    #modalFinalizar .apolo-modal-pay-grid{
        grid-template-columns:1fr!important;
    }
}
</style>

<script id="apolo-modal-pagamento-alinhamento-script">
(function(){
    if (window.__apoloModalPagamentoAlinhamento) return;
    window.__apoloModalPagamentoAlinhamento = true;

    function normalize(s){
        return String(s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function methodFromText(text){
        var t = normalize(text);
        if (t.indexOf('dinheiro') >= 0 || t.indexOf('especie') >= 0) return 'dinheiro';
        if (t.indexOf('pix') >= 0) return 'pix';
        if (t.indexOf('debito') >= 0) return 'debito';
        if (t.indexOf('credito') >= 0) return 'credito';
        return null;
    }

    function labelFor(method){
        return {
            dinheiro: 'Dinheiro',
            pix: 'PIX',
            debito: 'Débito',
            credito: 'Crédito'
        }[method] || 'Pagamento';
    }

    function hintFor(method){
        return {
            dinheiro: 'Recebimento à vista',
            pix: 'Transferência instantânea',
            debito: 'Cartão de débito',
            credito: 'Cartão de crédito'
        }[method] || 'Forma de pagamento';
    }

    function svg(method){
        var icons = {
            dinheiro: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="12" rx="2"></rect><circle cx="12" cy="12" r="3"></circle><path d="M6 9h.01"></path><path d="M18 15h.01"></path></svg>',
            pix: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 3 12l9 9 9-9-9-9z"></path><path d="M8 12h8"></path><path d="M12 8v8"></path></svg>',
            debito: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 10h18"></path><path d="M7 15h4"></path></svg>',
            credito: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 10h18"></path><path d="M7 15h2"></path><path d="M12 15h5"></path></svg>'
        };
        return icons[method] || icons.dinheiro;
    }

    function associatedInput(el){
        if (!el) return null;

        var inside = el.querySelector && el.querySelector('input[type="radio"], input[type="checkbox"]');
        if (inside) return inside;

        if (el.tagName && el.tagName.toLowerCase() === 'label') {
            var forId = el.getAttribute('for');
            if (forId) {
                var byId = document.getElementById(forId);
                if (byId && byId.matches('input[type="radio"], input[type="checkbox"]')) return byId;
            }
        }

        var prev = el.previousElementSibling;
        if (prev && prev.matches && prev.matches('input[type="radio"], input[type="checkbox"]')) return prev;

        return null;
    }

    function originalText(el){
        if (el.dataset.apoloModalPayOriginal) return el.dataset.apoloModalPayOriginal;

        var input = associatedInput(el);
        var text = [
            el.textContent || '',
            el.value || '',
            input ? input.value || '' : '',
            input ? input.name || '' : '',
            input ? input.id || '' : '',
            el.getAttribute('for') || '',
            el.getAttribute('data-value') || '',
            el.getAttribute('data-pagamento') || '',
            el.getAttribute('aria-label') || '',
            el.getAttribute('title') || ''
        ].join(' ');

        el.dataset.apoloModalPayOriginal = text;
        return text;
    }

    function transform(el, method){
        if (el.dataset.apoloModalPayReady === '1') return;

        var input = associatedInput(el);
        var inputInside = input && input.parentNode === el;

        el.dataset.apoloModalPayReady = '1';
        el.dataset.apoloModalPayMethod = method;

        el.classList.add('apolo-modal-pay-option', 'apolo-modal-pay-' + method);

        if (inputInside) {
            el.innerHTML = '';
            el.appendChild(input);
        } else {
            el.innerHTML = '';
        }

        el.insertAdjacentHTML('beforeend',
            '<span class="apolo-modal-pay-icon" aria-hidden="true">' + svg(method) + '</span>' +
            '<span class="apolo-modal-pay-text">' +
                '<span class="apolo-modal-pay-label">' + labelFor(method) + '</span>' +
                '<span class="apolo-modal-pay-hint">' + hintFor(method) + '</span>' +
            '</span>'
        );
    }

    function syncSelected(modal){
        modal.querySelectorAll('.apolo-modal-pay-option').forEach(function(el){
            el.classList.remove('apolo-modal-pay-selected');
            var input = associatedInput(el);

            if (input && input.checked) {
                el.classList.add('apolo-modal-pay-selected');
                return;
            }

            if (el.getAttribute('aria-pressed') === 'true' || el.classList.contains('active') || el.classList.contains('ativo')) {
                el.classList.add('apolo-modal-pay-selected');
            }
        });
    }

    function apply(){
        var modal = document.querySelector('#modalFinalizar');
        if (!modal) return;

        modal.querySelectorAll('.pdv-pay-grid').forEach(function(grid){
            grid.classList.add('apolo-modal-pay-grid');
        });

        modal.querySelectorAll('.pdv-pay-grid label, .pdv-pay-grid button, label, button').forEach(function(el){
            if (!el.closest('#modalFinalizar')) return;

            var method = methodFromText(originalText(el));
            if (!method) return;

            transform(el, method);
        });

        syncSelected(modal);
    }

    document.addEventListener('DOMContentLoaded', apply);

    [120, 350, 900, 1500, 2500, 4000].forEach(function(ms){
        setTimeout(apply, ms);
    });

    document.addEventListener('click', function(ev){
        var t = normalize(ev.target && ev.target.textContent || '');
        if (t.indexOf('finalizar') >= 0 || t.indexOf('pagamento') >= 0 || t.indexOf('venda') >= 0) {
            setTimeout(apply, 100);
            setTimeout(apply, 350);
        }

        var opt = ev.target.closest && ev.target.closest('#modalFinalizar .apolo-modal-pay-option');
        if (opt) {
            setTimeout(function(){
                var modal = document.querySelector('#modalFinalizar');
                if (modal) syncSelected(modal);
            }, 40);
        }
    }, false);

    document.addEventListener('change', function(ev){
        if (ev.target && ev.target.matches && ev.target.matches('#modalFinalizar input')) {
            setTimeout(function(){
                var modal = document.querySelector('#modalFinalizar');
                if (modal) syncSelected(modal);
            }, 40);
        }
    }, false);

    window.apoloModalPagamentoAlinhamento = apply;
})();
</script>
<!-- APOLO_MODAL_PAGAMENTO_ALINHAMENTO_END -->




<!-- APOLO_CAIXA_FINALIZAR_VENDA_V1_START -->
<style id="apolo-caixa-finalizar-venda-v1-style">
/* =========================================================
   APOLO - Caixa / Pedido atual: Finalizar venda V1
   ========================================================= */

.apolo-finalizar-venda-v1{
    position:relative!important;
    overflow:hidden!important;
    min-height:54px!important;
    width:100%!important;
    border-radius:16px!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    gap:10px!important;
    padding:13px 16px!important;
    border:1px solid rgba(255,184,0,.42)!important;
    background:
        radial-gradient(circle at top left, rgba(255,255,255,.22), transparent 34%),
        linear-gradient(180deg, rgba(255,196,37,.98), rgba(232,161,0,.96))!important;
    color:#151515!important;
    font-family:'Inter', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif!important;
    font-size:13px!important;
    font-weight:950!important;
    letter-spacing:.035em!important;
    text-transform:uppercase!important;
    text-decoration:none!important;
    box-shadow:
        0 14px 30px rgba(255,184,0,.22),
        inset 0 1px 0 rgba(255,255,255,.32)!important;
    cursor:pointer!important;
    transition:
        transform .16s ease,
        box-shadow .16s ease,
        filter .16s ease,
        opacity .16s ease,
        border-color .16s ease!important;
}

.apolo-finalizar-venda-v1::after{
    content:""!important;
    position:absolute!important;
    top:-70%!important;
    left:-85%!important;
    width:52%!important;
    height:240%!important;
    transform:rotate(18deg)!important;
    background:linear-gradient(90deg, transparent, rgba(255,255,255,.26), transparent)!important;
    opacity:0!important;
    pointer-events:none!important;
    transition:left .55s ease, opacity .22s ease!important;
}

.apolo-finalizar-venda-v1:not(.apolo-finalizar-disabled-v1):hover{
    transform:translateY(-1px)!important;
    filter:brightness(1.04)!important;
    border-color:rgba(255,213,92,.70)!important;
    box-shadow:
        0 18px 38px rgba(255,184,0,.28),
        inset 0 1px 0 rgba(255,255,255,.38)!important;
}

.apolo-finalizar-venda-v1:not(.apolo-finalizar-disabled-v1):hover::after{
    left:130%!important;
    opacity:1!important;
}

.apolo-finalizar-venda-v1:not(.apolo-finalizar-disabled-v1):active{
    transform:translateY(0) scale(.985)!important;
}

.apolo-finalizar-check-v1{
    width:28px!important;
    height:28px!important;
    min-width:28px!important;
    border-radius:999px!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    color:#151515!important;
    background:rgba(0,0,0,.08)!important;
    border:1px solid rgba(0,0,0,.16)!important;
    position:relative!important;
    z-index:1!important;
}

.apolo-finalizar-check-v1 svg{
    width:16px!important;
    height:16px!important;
    stroke:currentColor!important;
    display:block!important;
}

.apolo-finalizar-label-v1{
    position:relative!important;
    z-index:1!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    line-height:1.1!important;
    white-space:normal!important;
    text-align:center!important;
}

/* Estado invisível/inativo quando não há produto */
.apolo-finalizar-venda-v1.apolo-finalizar-disabled-v1{
    opacity:.34!important;
    filter:grayscale(.75) saturate(.55)!important;
    cursor:not-allowed!important;
    transform:none!important;
    box-shadow:none!important;
    border-color:rgba(255,255,255,.10)!important;
    background:
        linear-gradient(180deg, rgba(255,255,255,.045), rgba(255,255,255,.018)),
        rgba(255,255,255,.025)!important;
    color:rgba(255,255,255,.70)!important;
}

body:not(.dark) .apolo-finalizar-venda-v1.apolo-finalizar-disabled-v1{
    color:rgba(32,32,32,.55)!important;
    background:#fff!important;
    border-color:rgba(17,24,39,.10)!important;
}

.apolo-finalizar-venda-v1.apolo-finalizar-disabled-v1 .apolo-finalizar-check-v1{
    color:currentColor!important;
    background:rgba(255,255,255,.04)!important;
    border-color:rgba(255,255,255,.10)!important;
}

/* Esconde setas/chevrons extras caso o CSS antigo ainda injete algo */
.apolo-finalizar-venda-v1 .fa-arrow-right,
.apolo-finalizar-venda-v1 .fa-angle-right,
.apolo-finalizar-venda-v1 .fa-chevron-right,
.apolo-finalizar-venda-v1 .bi-arrow-right,
.apolo-finalizar-venda-v1 .bi-chevron-right,
.apolo-finalizar-venda-v1 .icon-arrow-right,
.apolo-finalizar-venda-v1 .icon-chevron-right{
    display:none!important;
}
</style>

<script id="apolo-caixa-finalizar-venda-v1-script">
(function(){
    if (window.__apoloCaixaFinalizarVendaV1) return;
    window.__apoloCaixaFinalizarVendaV1 = true;

    var lastHasProduct = false;

    function normalize(s){
        return String(s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function isPdvRoute(){
        var params = new URLSearchParams(window.location.search);
        var r = normalize(params.get('url') || window.location.pathname || '');
        return r.indexOf('pdv') >= 0 || r.indexOf('caixa') >= 0 || r.indexOf('venda') >= 0;
    }

    function isFinalizarVenda(el){
        if (!el || el.nodeType !== 1) return false;
        if (el.closest && el.closest('#modalFinalizar')) return false;

        var txt = normalize(el.textContent || el.value || el.getAttribute('aria-label') || el.getAttribute('title') || '');
        return txt.indexOf('finalizar') >= 0 && txt.indexOf('venda') >= 0;
    }

    function findFinalizarButtons(){
        if (!isPdvRoute()) return [];

        return Array.prototype.slice.call(document.querySelectorAll('button, a.btn, a.button, [role="button"], .btn, .button'))
            .filter(function(btn){
                if (!isFinalizarVenda(btn)) return false;

                /*
                 * Prioriza a janela Pedido atual, mas não falha se o texto variar.
                 */
                var card = btn.closest('.card, .box, .panel, section, aside, div');
                var cardText = normalize(card ? card.textContent : '');

                if (cardText.indexOf('pedido atual') >= 0) return true;

                /*
                 * fallback: qualquer finalizar venda fora do modal, na rota caixa.
                 */
                return true;
            });
    }

    function parseMoney(text){
        var raw = String(text || '')
            .replace(/[^0-9,.-]/g, '')
            .replace(/\./g, '')
            .replace(',', '.');

        var n = parseFloat(raw);
        return isNaN(n) ? 0 : n;
    }

    function pedidoContainer(){
        var buttons = findFinalizarButtons();
        if (!buttons.length) return null;

        for (var i = 0; i < buttons.length; i++) {
            var btn = buttons[i];
            var candidates = [
                btn.closest('.card'),
                btn.closest('.box'),
                btn.closest('.panel'),
                btn.closest('section'),
                btn.closest('aside'),
                btn.closest('div')
            ];

            for (var c = 0; c < candidates.length; c++) {
                var el = candidates[c];
                if (!el) continue;
                var txt = normalize(el.textContent || '');
                if (txt.indexOf('pedido atual') >= 0 || txt.indexOf('total') >= 0 || txt.indexOf('produto') >= 0) return el;
            }
        }

        return buttons[0].closest('.card, .box, .panel, section, aside, div') || document;
    }

    function hasProductSelected(){
        /*
         * 1. Total maior que zero.
         */
        var totalSelectors = [
            '#totalVenda',
            '#valorTotal',
            '#total',
            '#subtotal',
            '.total-venda',
            '.valor-total',
            '.pdv-total',
            '.cart-total',
            '[data-total-venda]',
            '[data-total]',
            '[data-cart-total]'
        ];

        for (var i = 0; i < totalSelectors.length; i++) {
            var el = document.querySelector(totalSelectors[i]);
            if (el && parseMoney(el.textContent || el.value || '') > 0) return true;
        }

        /*
         * 2. Linhas reais no carrinho.
         */
        var rowSelectors = [
            '#itensVenda tbody tr',
            '#listaItens tbody tr',
            '#listaProdutosVenda tbody tr',
            '#carrinho tbody tr',
            '#cart tbody tr',
            '.carrinho tbody tr',
            '.pdv-cart tbody tr',
            '.cart tbody tr',
            '.venda-itens tbody tr',
            '.itens-venda tbody tr',
            '[data-cart] tbody tr'
        ];

        for (var r = 0; r < rowSelectors.length; r++) {
            var rows = Array.prototype.slice.call(document.querySelectorAll(rowSelectors[r]));
            var valid = rows.some(function(row){
                var txt = normalize(row.textContent || '');
                if (!txt) return false;
                if (txt.indexOf('nenhum') >= 0 || txt.indexOf('vazio') >= 0 || txt.indexOf('sem produto') >= 0) return false;
                return txt.length > 3;
            });

            if (valid) return true;
        }

        /*
         * 3. Pedido atual: procura valores R$ positivos.
         */
        var container = pedidoContainer();
        if (container) {
            var txt = container.textContent || '';

            if (
                normalize(txt).indexOf('nenhum') >= 0 ||
                normalize(txt).indexOf('vazio') >= 0 ||
                normalize(txt).indexOf('adicione produto') >= 0
            ) {
                return false;
            }

            var matches = txt.match(/R\$\s*[0-9\.]*,?[0-9]+/g) || [];
            for (var m = 0; m < matches.length; m++) {
                if (parseMoney(matches[m]) > 0) return true;
            }

            var qtyInputs = Array.prototype.slice.call(container.querySelectorAll('input[type="number"], input[name*="qtd"], input[name*="quantidade"], input[id*="qtd"], input[id*="quantidade"]'));
            var qtyValid = qtyInputs.some(function(input){
                var n = parseFloat(String(input.value || '0').replace(',', '.'));
                return !isNaN(n) && n > 0;
            });
            if (qtyValid) return true;
        }

        return false;
    }

    function cleanArrowsText(text){
        return String(text || '')
            .replace(/(>>|»|›|→|➜|➝|➡|⟶|⇢|↠)+/g, '')
            .replace(/\s{2,}/g, ' ')
            .trim();
    }

    function renderButton(btn){
        if (btn.dataset.apoloFinalizarVendaV1 === '1') return;

        btn.dataset.apoloFinalizarVendaV1 = '1';
        btn.dataset.apoloOriginalFinalizarHtml = btn.innerHTML;

        btn.classList.add('apolo-finalizar-venda-v1');

        if (btn.tagName && btn.tagName.toLowerCase() === 'button') {
            btn.setAttribute('type', 'button');
        }

        var label = cleanArrowsText(btn.textContent || btn.value || 'Finalizar venda');
        if (!label || normalize(label).indexOf('finalizar') < 0) {
            label = 'Finalizar venda';
        }

        btn.innerHTML =
            '<span class="apolo-finalizar-check-v1" aria-hidden="true">' +
                '<svg viewBox="0 0 24 24" fill="none" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>' +
            '</span>' +
            '<span class="apolo-finalizar-label-v1">' + label + '</span>';
    }

    function updateState(){
        var hasProduct = hasProductSelected();
        lastHasProduct = hasProduct;

        findFinalizarButtons().forEach(function(btn){
            renderButton(btn);

            btn.classList.toggle('apolo-finalizar-disabled-v1', !hasProduct);
            btn.setAttribute('aria-disabled', hasProduct ? 'false' : 'true');
        });
    }

    function bind(){
        /*
         * Bloqueia a ação do botão apenas quando não há produto.
         * Quando há produto, a função original permanece.
         */
        document.addEventListener('click', function(ev){
            var btn = ev.target.closest && ev.target.closest('.apolo-finalizar-venda-v1');
            if (!btn) return;

            updateState();

            if (!lastHasProduct || btn.classList.contains('apolo-finalizar-disabled-v1')) {
                ev.preventDefault();
                ev.stopPropagation();
                if (typeof ev.stopImmediatePropagation === 'function') ev.stopImmediatePropagation();
                return false;
            }
        }, true);

        document.addEventListener('input', function(){
            setTimeout(updateState, 80);
        }, true);

        document.addEventListener('change', function(){
            setTimeout(updateState, 80);
        }, true);

        document.addEventListener('click', function(ev){
            var t = normalize(ev.target && ev.target.textContent || '');

            if (
                t.indexOf('produto') >= 0 ||
                t.indexOf('adicionar') >= 0 ||
                t.indexOf('remover') >= 0 ||
                t.indexOf('excluir') >= 0 ||
                t.indexOf('pedido') >= 0 ||
                t.indexOf('venda') >= 0 ||
                t.indexOf('finalizar') >= 0
            ) {
                setTimeout(updateState, 100);
                setTimeout(updateState, 400);
                setTimeout(updateState, 900);
            }
        }, false);
    }

    document.addEventListener('DOMContentLoaded', function(){
        updateState();
        bind();
    });

    /*
     * Verificação leve, sem MutationObserver.
     */
    setInterval(function(){
        if (isPdvRoute()) updateState();
    }, 900);

    [150, 400, 900, 1500, 2500, 4000].forEach(function(ms){
        setTimeout(updateState, ms);
    });

    window.apoloFinalizarVendaPedidoAtualV1 = updateState;
})();
</script>
<!-- APOLO_CAIXA_FINALIZAR_VENDA_V1_END -->


<!-- APOLO_REMOVER_SETA_DIREITA_FINALIZAR_VENDA_V2_START -->
<style id="apolo-remover-seta-direita-finalizar-venda-v2-style">
/* =========================================================
   APOLO - Remove seta direita do Finalizar venda
   Atua apenas no botão já estilizado do Pedido atual.
   ========================================================= */

/* Se a seta vier de pseudo-elemento antigo, remove com segurança.
   O check real da esquerda é um span interno e NÃO é afetado. */
.apolo-finalizar-venda-v1.apolo-finalizar-sem-seta-direita-v2::after{
    content:none!important;
    display:none!important;
}

/* Remove famílias comuns de ícones de seta direita dentro do botão. */
.apolo-finalizar-venda-v1.apolo-finalizar-sem-seta-direita-v2 .fa-arrow-right,
.apolo-finalizar-venda-v1.apolo-finalizar-sem-seta-direita-v2 .fa-angle-right,
.apolo-finalizar-venda-v1.apolo-finalizar-sem-seta-direita-v2 .fa-chevron-right,
.apolo-finalizar-venda-v1.apolo-finalizar-sem-seta-direita-v2 .bi-arrow-right,
.apolo-finalizar-venda-v1.apolo-finalizar-sem-seta-direita-v2 .bi-chevron-right,
.apolo-finalizar-venda-v1.apolo-finalizar-sem-seta-direita-v2 .icon-arrow-right,
.apolo-finalizar-venda-v1.apolo-finalizar-sem-seta-direita-v2 .icon-chevron-right,
.apolo-finalizar-venda-v1.apolo-finalizar-sem-seta-direita-v2 .arrow-right,
.apolo-finalizar-venda-v1.apolo-finalizar-sem-seta-direita-v2 .chevron-right,
.apolo-finalizar-venda-v1.apolo-finalizar-sem-seta-direita-v2 .seta-direita{
    display:none!important;
    visibility:hidden!important;
    width:0!important;
    height:0!important;
    margin:0!important;
    padding:0!important;
    overflow:hidden!important;
}

/* Mantém somente check + texto centralizados. */
.apolo-finalizar-venda-v1.apolo-finalizar-sem-seta-direita-v2{
    gap:10px!important;
    padding-right:16px!important;
}

.apolo-finalizar-venda-v1.apolo-finalizar-sem-seta-direita-v2 .apolo-finalizar-check-v1{
    display:inline-flex!important;
}
</style>

<script id="apolo-remover-seta-direita-finalizar-venda-v2-script">
(function(){
    if (window.__apoloRemoverSetaDireitaFinalizarVendaV2) return;
    window.__apoloRemoverSetaDireitaFinalizarVendaV2 = true;

    function normalize(s){
        return String(s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function isPdvRoute(){
        var params = new URLSearchParams(window.location.search);
        var r = normalize(params.get('url') || window.location.pathname || '');
        return r.indexOf('pdv') >= 0 || r.indexOf('caixa') >= 0 || r.indexOf('venda') >= 0;
    }

    function isFinalizarVenda(btn){
        if (!btn || btn.nodeType !== 1) return false;
        if (btn.closest && btn.closest('#modalFinalizar')) return false;

        var txt = normalize(btn.textContent || btn.value || btn.getAttribute('aria-label') || btn.getAttribute('title') || '');
        return txt.indexOf('finalizar') >= 0 && txt.indexOf('venda') >= 0;
    }

    function isArrowText(text){
        var t = String(text || '').trim();
        return /^(>|>>|»|›|→|➜|➝|➡|⟶|⇢|↠)+$/.test(t);
    }

    function removeArrowFromTextNode(node){
        if (!node || node.nodeType !== Node.TEXT_NODE) return;

        var original = node.nodeValue || '';
        var cleaned = original
            .replace(/(>>|»|›|→|➜|➝|➡|⟶|⇢|↠)+/g, '')
            .replace(/\s{2,}/g, ' ');

        if (cleaned !== original) {
            node.nodeValue = cleaned;
        }
    }

    function looksRightArrowElement(el){
        if (!el || el.nodeType !== 1) return false;

        var txt = String(el.textContent || '').trim();
        var cls = normalize(el.className || '');
        var aria = normalize(el.getAttribute('aria-label') || '');
        var title = normalize(el.getAttribute('title') || '');

        if (isArrowText(txt)) return true;

        return (
            cls.indexOf('arrow-right') >= 0 ||
            cls.indexOf('chevron-right') >= 0 ||
            cls.indexOf('angle-right') >= 0 ||
            cls.indexOf('seta-direita') >= 0 ||
            cls.indexOf('fa-arrow-right') >= 0 ||
            cls.indexOf('fa-chevron-right') >= 0 ||
            cls.indexOf('fa-angle-right') >= 0 ||
            cls.indexOf('bi-arrow-right') >= 0 ||
            cls.indexOf('bi-chevron-right') >= 0 ||
            aria.indexOf('direita') >= 0 ||
            aria.indexOf('right') >= 0 ||
            title.indexOf('direita') >= 0 ||
            title.indexOf('right') >= 0
        );
    }

    function cleanButton(btn){
        if (!btn) return;

        btn.classList.add('apolo-finalizar-sem-seta-direita-v2');

        /*
         * 1. Remove caracteres de seta em texto.
         */
        Array.prototype.slice.call(btn.childNodes || []).forEach(function(node){
            removeArrowFromTextNode(node);
        });

        /*
         * 2. Remove elementos claramente identificados como seta para direita.
         * Não remove o check: ele tem classe .apolo-finalizar-check-v1.
         */
        Array.prototype.slice.call(btn.querySelectorAll('*')).forEach(function(el){
            if (el.classList && el.classList.contains('apolo-finalizar-check-v1')) return;
            if (el.closest && el.closest('.apolo-finalizar-check-v1')) return;
            if (el.classList && el.classList.contains('apolo-finalizar-label-v1')) return;
            if (el.closest && el.closest('.apolo-finalizar-label-v1')) return;

            if (looksRightArrowElement(el)) {
                el.remove();
            }
        });

        /*
         * 3. Caso a seta seja um SVG solto à direita depois do texto,
         * mantém só o SVG dentro do check.
         */
        Array.prototype.slice.call(btn.children || []).forEach(function(child){
            if (child.classList && child.classList.contains('apolo-finalizar-check-v1')) return;
            if (child.classList && child.classList.contains('apolo-finalizar-label-v1')) return;

            var txt = normalize(child.textContent || '');
            var hasSvg = !!(child.querySelector && child.querySelector('svg'));

            if (hasSvg && txt === '') {
                child.remove();
            }
        });
    }

    function apply(){
        if (!isPdvRoute()) return;

        /*
         * Preferência: botão já refeito pela V1.
         */
        document.querySelectorAll('.apolo-finalizar-venda-v1').forEach(function(btn){
            if (isFinalizarVenda(btn)) cleanButton(btn);
        });

        /*
         * Fallback: se a classe V1 ainda não entrou na primeira passada,
         * limpa apenas botões Finalizar venda fora do modal.
         */
        document.querySelectorAll('button, a.btn, a.button, [role="button"], .btn, .button').forEach(function(btn){
            if (btn.classList && btn.classList.contains('apolo-finalizar-venda-v1')) return;
            if (isFinalizarVenda(btn)) cleanButton(btn);
        });
    }

    document.addEventListener('DOMContentLoaded', apply);

    [120, 350, 900, 1500, 2500, 4000].forEach(function(ms){
        setTimeout(apply, ms);
    });

    document.addEventListener('click', function(ev){
        var t = normalize(ev.target && ev.target.textContent || '');
        if (t.indexOf('pedido') >= 0 || t.indexOf('venda') >= 0 || t.indexOf('finalizar') >= 0 || t.indexOf('produto') >= 0) {
            setTimeout(apply, 100);
            setTimeout(apply, 350);
        }
    }, false);

    window.apoloRemoverSetaDireitaFinalizarVendaV2 = apply;
})();
</script>
<!-- APOLO_REMOVER_SETA_DIREITA_FINALIZAR_VENDA_V2_END -->




















<!-- APOLO_MODAL_FINALIZAR_MODO_CLARO_START -->
<style id="apolo-modal-finalizar-modo-claro-style">
/* =========================================================
   APOLO - Modal Finalizar Venda em modo claro
   Atua somente quando o painel estiver em tema claro.
   Mantém o tema escuro atual sem alterações.
   ========================================================= */

/* Fundo externo do modal em modo claro */
body:not(.dark) #modalFinalizar,
body.light #modalFinalizar,
body.light-mode #modalFinalizar,
body.tema-claro #modalFinalizar,
html[data-theme="light"] body #modalFinalizar,
html.light body #modalFinalizar{
    background:rgba(15,23,42,.34)!important;
    backdrop-filter:blur(6px)!important;
}

/* Card principal */
body:not(.dark) #modalFinalizar .pdv-modal-card,
body.light #modalFinalizar .pdv-modal-card,
body.light-mode #modalFinalizar .pdv-modal-card,
body.tema-claro #modalFinalizar .pdv-modal-card,
html[data-theme="light"] body #modalFinalizar .pdv-modal-card,
html.light body #modalFinalizar .pdv-modal-card{
    background:
        radial-gradient(circle at top right, rgba(255,184,0,.13), transparent 34%),
        linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.96))!important;
    color:#1f2937!important;
    border:1px solid rgba(17,24,39,.10)!important;
    box-shadow:
        0 24px 70px rgba(15,23,42,.18),
        inset 0 1px 0 rgba(255,255,255,.85)!important;
}

/* Títulos e textos */
body:not(.dark) #modalFinalizar .pdv-modal-card h1,
body:not(.dark) #modalFinalizar .pdv-modal-card h2,
body:not(.dark) #modalFinalizar .pdv-modal-card h3,
body:not(.dark) #modalFinalizar .pdv-modal-card h4,
body:not(.dark) #modalFinalizar .pdv-modal-card p,
body:not(.dark) #modalFinalizar .pdv-modal-card span,
body:not(.dark) #modalFinalizar .pdv-modal-card strong,
body:not(.dark) #modalFinalizar .pdv-modal-card small,
body.light #modalFinalizar .pdv-modal-card h1,
body.light #modalFinalizar .pdv-modal-card h2,
body.light #modalFinalizar .pdv-modal-card h3,
body.light #modalFinalizar .pdv-modal-card h4,
body.light #modalFinalizar .pdv-modal-card p,
body.light #modalFinalizar .pdv-modal-card span,
body.light #modalFinalizar .pdv-modal-card strong,
body.light #modalFinalizar .pdv-modal-card small,
html[data-theme="light"] body #modalFinalizar .pdv-modal-card h1,
html[data-theme="light"] body #modalFinalizar .pdv-modal-card h2,
html[data-theme="light"] body #modalFinalizar .pdv-modal-card h3,
html[data-theme="light"] body #modalFinalizar .pdv-modal-card h4,
html[data-theme="light"] body #modalFinalizar .pdv-modal-card p,
html[data-theme="light"] body #modalFinalizar .pdv-modal-card span,
html[data-theme="light"] body #modalFinalizar .pdv-modal-card strong,
html[data-theme="light"] body #modalFinalizar .pdv-modal-card small{
    color:inherit!important;
}

/* Labels */
body:not(.dark) #modalFinalizar .pdv-modal-card label,
body.light #modalFinalizar .pdv-modal-card label,
body.light-mode #modalFinalizar .pdv-modal-card label,
body.tema-claro #modalFinalizar .pdv-modal-card label,
html[data-theme="light"] body #modalFinalizar .pdv-modal-card label,
html.light body #modalFinalizar .pdv-modal-card label{
    color:#374151!important;
}

/* Campos */
body:not(.dark) #modalFinalizar input,
body:not(.dark) #modalFinalizar select,
body:not(.dark) #modalFinalizar textarea,
body.light #modalFinalizar input,
body.light #modalFinalizar select,
body.light #modalFinalizar textarea,
html[data-theme="light"] body #modalFinalizar input,
html[data-theme="light"] body #modalFinalizar select,
html[data-theme="light"] body #modalFinalizar textarea{
    background:#ffffff!important;
    color:#111827!important;
    border-color:rgba(17,24,39,.14)!important;
    box-shadow:inset 0 1px 0 rgba(17,24,39,.03)!important;
}

body:not(.dark) #modalFinalizar input::placeholder,
body:not(.dark) #modalFinalizar textarea::placeholder,
body.light #modalFinalizar input::placeholder,
body.light #modalFinalizar textarea::placeholder,
html[data-theme="light"] body #modalFinalizar input::placeholder,
html[data-theme="light"] body #modalFinalizar textarea::placeholder{
    color:rgba(55,65,81,.52)!important;
}

/* Botões/formas de pagamento no modo claro, estado normal */
body:not(.dark) #modalFinalizar .pdv-pay-grid label,
body:not(.dark) #modalFinalizar .pdv-pay-grid button,
body:not(.dark) #modalFinalizar .apolo-modal-pay-option,
body:not(.dark) #modalFinalizar .apolo-pay-v4,
body.light #modalFinalizar .pdv-pay-grid label,
body.light #modalFinalizar .pdv-pay-grid button,
body.light #modalFinalizar .apolo-modal-pay-option,
body.light #modalFinalizar .apolo-pay-v4,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid label,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid button,
html[data-theme="light"] body #modalFinalizar .apolo-modal-pay-option,
html[data-theme="light"] body #modalFinalizar .apolo-pay-v4{
    background:#ffffff!important;
    color:#1f2937!important;
    border-color:rgba(17,24,39,.10)!important;
    box-shadow:0 8px 22px rgba(15,23,42,.06)!important;
}

/* Botões/formas de pagamento no modo claro, selecionado */
body:not(.dark) #modalFinalizar .pdv-pay-grid input:checked + label,
body:not(.dark) #modalFinalizar .pdv-pay-grid input:checked + button,
body:not(.dark) #modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected,
body:not(.dark) #modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected,
body.light #modalFinalizar .pdv-pay-grid input:checked + label,
body.light #modalFinalizar .pdv-pay-grid input:checked + button,
body.light #modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected,
body.light #modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid input:checked + label,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid input:checked + button,
html[data-theme="light"] body #modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected,
html[data-theme="light"] body #modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected{
    background:linear-gradient(180deg, rgba(255,184,0,.98), rgba(230,155,0,.95))!important;
    color:#141414!important;
    border-color:rgba(255,184,0,.72)!important;
    box-shadow:
        0 12px 30px rgba(255,184,0,.22),
        inset 0 1px 0 rgba(255,255,255,.40)!important;
}

/* Ícones em modo claro */
body:not(.dark) #modalFinalizar .apolo-modal-pay-icon,
body:not(.dark) #modalFinalizar .apolo-pay-v4-icon,
body.light #modalFinalizar .apolo-modal-pay-icon,
body.light #modalFinalizar .apolo-pay-v4-icon,
html[data-theme="light"] body #modalFinalizar .apolo-modal-pay-icon,
html[data-theme="light"] body #modalFinalizar .apolo-pay-v4-icon{
    background:rgba(255,184,0,.10)!important;
    border-color:rgba(255,184,0,.28)!important;
}

/* Rodapé/área de ações do modal */
body:not(.dark) #modalFinalizar .pdv-modal-actions,
body.light #modalFinalizar .pdv-modal-actions,
html[data-theme="light"] body #modalFinalizar .pdv-modal-actions{
    border-color:rgba(17,24,39,.08)!important;
}

/* Botão secundário/cancelar */
body:not(.dark) #modalFinalizar .pdv-secondary-btn,
body:not(.dark) #modalFinalizar button[type="button"],
body.light #modalFinalizar .pdv-secondary-btn,
body.light #modalFinalizar button[type="button"],
html[data-theme="light"] body #modalFinalizar .pdv-secondary-btn,
html[data-theme="light"] body #modalFinalizar button[type="button"]{
    color:#374151!important;
}

/* Botão confirmar venda preserva destaque */
body:not(.dark) #modalFinalizar .pdv-modal-actions button,
body.light #modalFinalizar .pdv-modal-actions button,
html[data-theme="light"] body #modalFinalizar .pdv-modal-actions button{
    border-color:rgba(17,24,39,.08)!important;
}
</style>
<!-- APOLO_MODAL_FINALIZAR_MODO_CLARO_END -->


<!-- APOLO_MODAL_CLARO_BORDAS_EFEITOS_START -->
<style id="apolo-modal-claro-bordas-efeitos-style">
/* =========================================================
   APOLO - Modal Finalizar Venda: bordas e efeitos no modo claro
   ========================================================= */

/* Card principal com borda e profundidade no modo claro */
body:not(.dark) #modalFinalizar .pdv-modal-card,
body.light #modalFinalizar .pdv-modal-card,
body.light-mode #modalFinalizar .pdv-modal-card,
body.tema-claro #modalFinalizar .pdv-modal-card,
html[data-theme="light"] body #modalFinalizar .pdv-modal-card,
html.light body #modalFinalizar .pdv-modal-card{
    border:1px solid rgba(17,24,39,.16)!important;
    outline:1px solid rgba(255,255,255,.78)!important;
    box-shadow:
        0 26px 80px rgba(15,23,42,.22),
        0 0 0 1px rgba(255,184,0,.06),
        inset 0 1px 0 rgba(255,255,255,.95)!important;
}

/* Separadores internos discretos */
body:not(.dark) #modalFinalizar .pdv-modal-card hr,
body.light #modalFinalizar .pdv-modal-card hr,
html[data-theme="light"] body #modalFinalizar .pdv-modal-card hr{
    border-color:rgba(17,24,39,.10)!important;
}

/* Campos com borda clara e efeito focus */
body:not(.dark) #modalFinalizar input,
body:not(.dark) #modalFinalizar select,
body:not(.dark) #modalFinalizar textarea,
body.light #modalFinalizar input,
body.light #modalFinalizar select,
body.light #modalFinalizar textarea,
html[data-theme="light"] body #modalFinalizar input,
html[data-theme="light"] body #modalFinalizar select,
html[data-theme="light"] body #modalFinalizar textarea{
    border:1px solid rgba(17,24,39,.16)!important;
    background:#ffffff!important;
    color:#111827!important;
    transition:border-color .16s ease, box-shadow .16s ease, transform .16s ease!important;
}

body:not(.dark) #modalFinalizar input:focus,
body:not(.dark) #modalFinalizar select:focus,
body:not(.dark) #modalFinalizar textarea:focus,
body.light #modalFinalizar input:focus,
body.light #modalFinalizar select:focus,
body.light #modalFinalizar textarea:focus,
html[data-theme="light"] body #modalFinalizar input:focus,
html[data-theme="light"] body #modalFinalizar select:focus,
html[data-theme="light"] body #modalFinalizar textarea:focus{
    border-color:rgba(255,184,0,.72)!important;
    box-shadow:
        0 0 0 3px rgba(255,184,0,.16),
        inset 0 1px 0 rgba(17,24,39,.02)!important;
    outline:none!important;
}

/* Formas de pagamento: borda normal */
body:not(.dark) #modalFinalizar .pdv-pay-grid label,
body:not(.dark) #modalFinalizar .pdv-pay-grid button,
body:not(.dark) #modalFinalizar .apolo-modal-pay-option,
body:not(.dark) #modalFinalizar .apolo-pay-v4,
body.light #modalFinalizar .pdv-pay-grid label,
body.light #modalFinalizar .pdv-pay-grid button,
body.light #modalFinalizar .apolo-modal-pay-option,
body.light #modalFinalizar .apolo-pay-v4,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid label,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid button,
html[data-theme="light"] body #modalFinalizar .apolo-modal-pay-option,
html[data-theme="light"] body #modalFinalizar .apolo-pay-v4{
    border:1px solid rgba(17,24,39,.14)!important;
    background:#ffffff!important;
    color:#1f2937!important;
    box-shadow:
        0 8px 20px rgba(15,23,42,.06),
        inset 0 1px 0 rgba(255,255,255,.85)!important;
    transition:
        transform .16s ease,
        box-shadow .16s ease,
        border-color .16s ease,
        background .16s ease,
        filter .16s ease!important;
}

/* Formas de pagamento: hover */
body:not(.dark) #modalFinalizar .pdv-pay-grid label:hover,
body:not(.dark) #modalFinalizar .pdv-pay-grid button:hover,
body:not(.dark) #modalFinalizar .apolo-modal-pay-option:hover,
body:not(.dark) #modalFinalizar .apolo-pay-v4:hover,
body.light #modalFinalizar .pdv-pay-grid label:hover,
body.light #modalFinalizar .pdv-pay-grid button:hover,
body.light #modalFinalizar .apolo-modal-pay-option:hover,
body.light #modalFinalizar .apolo-pay-v4:hover,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid label:hover,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid button:hover,
html[data-theme="light"] body #modalFinalizar .apolo-modal-pay-option:hover,
html[data-theme="light"] body #modalFinalizar .apolo-pay-v4:hover{
    transform:translateY(-1px)!important;
    border-color:rgba(255,184,0,.50)!important;
    box-shadow:
        0 12px 26px rgba(15,23,42,.10),
        0 0 0 3px rgba(255,184,0,.08),
        inset 0 1px 0 rgba(255,255,255,.90)!important;
}

/* Formas de pagamento: selecionado */
body:not(.dark) #modalFinalizar .pdv-pay-grid input:checked + label,
body:not(.dark) #modalFinalizar .pdv-pay-grid input:checked + button,
body:not(.dark) #modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected,
body:not(.dark) #modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected,
body.light #modalFinalizar .pdv-pay-grid input:checked + label,
body.light #modalFinalizar .pdv-pay-grid input:checked + button,
body.light #modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected,
body.light #modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid input:checked + label,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid input:checked + button,
html[data-theme="light"] body #modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected,
html[data-theme="light"] body #modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected{
    border-color:rgba(255,184,0,.86)!important;
    background:linear-gradient(180deg, rgba(255,184,0,.98), rgba(230,155,0,.95))!important;
    color:#141414!important;
    box-shadow:
        0 14px 32px rgba(255,184,0,.24),
        0 0 0 3px rgba(255,184,0,.10),
        inset 0 1px 0 rgba(255,255,255,.42)!important;
}

/* Ícones dentro das formas de pagamento */
body:not(.dark) #modalFinalizar .apolo-modal-pay-icon,
body:not(.dark) #modalFinalizar .apolo-pay-v4-icon,
body.light #modalFinalizar .apolo-modal-pay-icon,
body.light #modalFinalizar .apolo-pay-v4-icon,
html[data-theme="light"] body #modalFinalizar .apolo-modal-pay-icon,
html[data-theme="light"] body #modalFinalizar .apolo-pay-v4-icon{
    border:1px solid rgba(255,184,0,.34)!important;
    background:rgba(255,184,0,.10)!important;
    box-shadow:inset 0 1px 0 rgba(255,255,255,.72)!important;
}

/* Ícones em opção selecionada */
body:not(.dark) #modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected .apolo-modal-pay-icon,
body:not(.dark) #modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected .apolo-pay-v4-icon,
body.light #modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected .apolo-modal-pay-icon,
body.light #modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected .apolo-pay-v4-icon,
html[data-theme="light"] body #modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected .apolo-modal-pay-icon,
html[data-theme="light"] body #modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected .apolo-pay-v4-icon{
    color:#171717!important;
    background:rgba(0,0,0,.08)!important;
    border-color:rgba(0,0,0,.16)!important;
}

/* Botões de ação do modal */
body:not(.dark) #modalFinalizar .pdv-modal-actions button,
body:not(.dark) #modalFinalizar .pdv-modal-actions .pdv-secondary-btn,
body.light #modalFinalizar .pdv-modal-actions button,
body.light #modalFinalizar .pdv-modal-actions .pdv-secondary-btn,
html[data-theme="light"] body #modalFinalizar .pdv-modal-actions button,
html[data-theme="light"] body #modalFinalizar .pdv-modal-actions .pdv-secondary-btn{
    border:1px solid rgba(17,24,39,.12)!important;
    transition:transform .16s ease, box-shadow .16s ease, border-color .16s ease, filter .16s ease!important;
}

body:not(.dark) #modalFinalizar .pdv-modal-actions button:hover,
body:not(.dark) #modalFinalizar .pdv-modal-actions .pdv-secondary-btn:hover,
body.light #modalFinalizar .pdv-modal-actions button:hover,
body.light #modalFinalizar .pdv-modal-actions .pdv-secondary-btn:hover,
html[data-theme="light"] body #modalFinalizar .pdv-modal-actions button:hover,
html[data-theme="light"] body #modalFinalizar .pdv-modal-actions .pdv-secondary-btn:hover{
    transform:translateY(-1px)!important;
    border-color:rgba(255,184,0,.42)!important;
    box-shadow:
        0 10px 24px rgba(15,23,42,.10),
        0 0 0 3px rgba(255,184,0,.08)!important;
    filter:brightness(1.03)!important;
}

/* Botão cancelar/secundário no claro */
body:not(.dark) #modalFinalizar .pdv-secondary-btn,
body.light #modalFinalizar .pdv-secondary-btn,
html[data-theme="light"] body #modalFinalizar .pdv-secondary-btn{
    background:#ffffff!important;
    color:#374151!important;
}

/* Textos auxiliares/linhas de resumo */
body:not(.dark) #modalFinalizar .pdv-modal-card .resumo,
body:not(.dark) #modalFinalizar .pdv-modal-card .summary,
body:not(.dark) #modalFinalizar .pdv-modal-card .total,
body.light #modalFinalizar .pdv-modal-card .resumo,
body.light #modalFinalizar .pdv-modal-card .summary,
body.light #modalFinalizar .pdv-modal-card .total,
html[data-theme="light"] body #modalFinalizar .pdv-modal-card .resumo,
html[data-theme="light"] body #modalFinalizar .pdv-modal-card .summary,
html[data-theme="light"] body #modalFinalizar .pdv-modal-card .total{
    border-color:rgba(17,24,39,.10)!important;
}
</style>
<!-- APOLO_MODAL_CLARO_BORDAS_EFEITOS_END -->




















<!-- APOLO_MODAL_TOTAL_TROCO_BORDAS_START -->
<style id="apolo-modal-total-troco-bordas-style">
/* =========================================================
   APOLO - Bordas nas caixas Total final e Troco
   Atua somente dentro de #modalFinalizar.
   ========================================================= */

#modalFinalizar .apolo-total-troco-box{
    position:relative!important;
    border:1px solid rgba(255,184,0,.32)!important;
    border-radius:14px!important;
    padding:12px 14px!important;
    background:
        linear-gradient(180deg, rgba(255,255,255,.045), rgba(255,255,255,.018)),
        rgba(255,184,0,.035)!important;
    box-shadow:
        0 8px 22px rgba(0,0,0,.14),
        inset 0 1px 0 rgba(255,255,255,.06)!important;
    transition:border-color .16s ease, box-shadow .16s ease, transform .16s ease, background .16s ease!important;
}

#modalFinalizar .apolo-total-troco-box:hover{
    border-color:rgba(255,184,0,.58)!important;
    box-shadow:
        0 12px 28px rgba(0,0,0,.18),
        0 0 0 3px rgba(255,184,0,.08),
        inset 0 1px 0 rgba(255,255,255,.08)!important;
    transform:translateY(-1px)!important;
}

#modalFinalizar .apolo-total-final-box{
    border-color:rgba(255,184,0,.46)!important;
}

#modalFinalizar .apolo-troco-box{
    border-color:rgba(34,197,94,.38)!important;
}

#modalFinalizar .apolo-troco-box:hover{
    border-color:rgba(34,197,94,.56)!important;
    box-shadow:
        0 12px 28px rgba(0,0,0,.18),
        0 0 0 3px rgba(34,197,94,.08),
        inset 0 1px 0 rgba(255,255,255,.08)!important;
}

/* Realça discretamente label e valor */
#modalFinalizar .apolo-total-troco-box label,
#modalFinalizar .apolo-total-troco-box span,
#modalFinalizar .apolo-total-troco-box strong,
#modalFinalizar .apolo-total-troco-box b{
    position:relative!important;
    z-index:1!important;
}

/* Modo claro */
body:not(.dark) #modalFinalizar .apolo-total-troco-box,
body.light #modalFinalizar .apolo-total-troco-box,
body.light-mode #modalFinalizar .apolo-total-troco-box,
body.tema-claro #modalFinalizar .apolo-total-troco-box,
html[data-theme="light"] body #modalFinalizar .apolo-total-troco-box,
html.light body #modalFinalizar .apolo-total-troco-box{
    background:
        linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,250,252,.96))!important;
    border-color:rgba(17,24,39,.14)!important;
    box-shadow:
        0 8px 22px rgba(15,23,42,.06),
        inset 0 1px 0 rgba(255,255,255,.92)!important;
}

body:not(.dark) #modalFinalizar .apolo-total-final-box,
body.light #modalFinalizar .apolo-total-final-box,
body.light-mode #modalFinalizar .apolo-total-final-box,
body.tema-claro #modalFinalizar .apolo-total-final-box,
html[data-theme="light"] body #modalFinalizar .apolo-total-final-box,
html.light body #modalFinalizar .apolo-total-final-box{
    border-color:rgba(255,184,0,.42)!important;
    box-shadow:
        0 8px 22px rgba(15,23,42,.07),
        0 0 0 1px rgba(255,184,0,.06),
        inset 0 1px 0 rgba(255,255,255,.92)!important;
}

body:not(.dark) #modalFinalizar .apolo-troco-box,
body.light #modalFinalizar .apolo-troco-box,
body.light-mode #modalFinalizar .apolo-troco-box,
body.tema-claro #modalFinalizar .apolo-troco-box,
html[data-theme="light"] body #modalFinalizar .apolo-troco-box,
html.light body #modalFinalizar .apolo-troco-box{
    border-color:rgba(34,197,94,.34)!important;
    box-shadow:
        0 8px 22px rgba(15,23,42,.07),
        0 0 0 1px rgba(34,197,94,.05),
        inset 0 1px 0 rgba(255,255,255,.92)!important;
}

body:not(.dark) #modalFinalizar .apolo-total-troco-box:hover,
body.light #modalFinalizar .apolo-total-troco-box:hover,
html[data-theme="light"] body #modalFinalizar .apolo-total-troco-box:hover{
    box-shadow:
        0 12px 28px rgba(15,23,42,.10),
        0 0 0 3px rgba(255,184,0,.08),
        inset 0 1px 0 rgba(255,255,255,.95)!important;
}
</style>

<script id="apolo-modal-total-troco-bordas-script">
(function(){
    if (window.__apoloModalTotalTrocoBordas) return;
    window.__apoloModalTotalTrocoBordas = true;

    function normalize(s){
        return String(s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function isModalChild(el){
        return !!(el && el.closest && el.closest('#modalFinalizar') && !el.closest('script, style'));
    }

    function targetType(el){
        var text = normalize(el.textContent || '');

        if (text.indexOf('total final') >= 0) return 'total';
        if (text === 'troco' || text.indexOf('troco') >= 0) return 'troco';

        return null;
    }

    function chooseBox(el){
        /*
         * Pega um wrapper pequeno, não o modal inteiro.
         */
        var current = el;

        for (var i = 0; i < 4; i++) {
            if (!current || !current.parentElement) break;

            var parent = current.parentElement;
            var txt = normalize(parent.textContent || '');

            if (
                parent.closest('#modalFinalizar') &&
                txt.length > 0 &&
                txt.length <= 180 &&
                !parent.classList.contains('pdv-modal-card') &&
                parent.id !== 'modalFinalizar'
            ) {
                current = parent;
                continue;
            }

            break;
        }

        return current;
    }

    function apply(){
        var modal = document.getElementById('modalFinalizar');
        if (!modal) return;

        var candidates = modal.querySelectorAll('label, span, strong, b, p, div');

        candidates.forEach(function(el){
            if (!isModalChild(el)) return;

            var type = targetType(el);
            if (!type) return;

            /*
             * Evita marcar containers grandes.
             */
            var raw = normalize(el.textContent || '');
            if (raw.length > 220) return;

            var box = chooseBox(el);
            if (!box || box.dataset.apoloTotalTrocoBox === '1') return;

            box.dataset.apoloTotalTrocoBox = '1';
            box.classList.add('apolo-total-troco-box');

            if (type === 'total') {
                box.classList.add('apolo-total-final-box');
            }

            if (type === 'troco') {
                box.classList.add('apolo-troco-box');
            }
        });
    }

    document.addEventListener('DOMContentLoaded', apply);

    [120, 400, 900, 1600, 2600, 4200].forEach(function(ms){
        setTimeout(apply, ms);
    });

    document.addEventListener('click', function(ev){
        var t = normalize(ev.target && ev.target.textContent || '');
        if (t.indexOf('finalizar') >= 0 || t.indexOf('venda') >= 0 || t.indexOf('pagamento') >= 0 || t.indexOf('valor') >= 0 || t.indexOf('troco') >= 0) {
            setTimeout(apply, 120);
            setTimeout(apply, 420);
        }
    }, false);

    window.apoloModalTotalTrocoBordas = apply;
})();
</script>
<!-- APOLO_MODAL_TOTAL_TROCO_BORDAS_END -->


<!-- APOLO_MODAL_SEM_ICONE_BORDAS_PAGAMENTO_START -->
<style id="apolo-modal-sem-icone-bordas-pagamento-style">
/* =========================================================
   APOLO - Modal Finalizar Venda
   Remove ícone do título + bordas nas formas de pagamento
   ========================================================= */

/* 1) Remove o ícone ao lado do título Finalizar venda */
#modalFinalizar .apolo-finalizar-title-icon,
#modalFinalizar .apolo-finalizar-title-icon-v2,
#modalFinalizar .apolo-finalizar-title-icon-silver-v3,
#modalFinalizar .apolo-finalizar-title .apolo-finalizar-title-icon,
#modalFinalizar .apolo-finalizar-title-v2 .apolo-finalizar-title-icon-v2,
#modalFinalizar .apolo-finalizar-title-silver-v3 .apolo-finalizar-title-icon-silver-v3{
    display:none!important;
    visibility:hidden!important;
    width:0!important;
    min-width:0!important;
    height:0!important;
    margin:0!important;
    padding:0!important;
    border:0!important;
    opacity:0!important;
    overflow:hidden!important;
}

/* Ajusta espaçamento do título depois de remover o ícone */
#modalFinalizar .apolo-finalizar-title,
#modalFinalizar .apolo-finalizar-title-v2,
#modalFinalizar .apolo-finalizar-title-silver-v3{
    gap:0!important;
}

/* 2) Borda forte e consistente nas formas de pagamento — tema escuro */
#modalFinalizar .pdv-pay-grid label,
#modalFinalizar .pdv-pay-grid button,
#modalFinalizar .apolo-modal-pay-option,
#modalFinalizar .apolo-pay-v4{
    border:1px solid rgba(255,255,255,.16)!important;
    box-shadow:
        0 8px 20px rgba(0,0,0,.22),
        inset 0 1px 0 rgba(255,255,255,.06)!important;
    transition:
        border-color .16s ease,
        box-shadow .16s ease,
        transform .16s ease,
        background .16s ease,
        filter .16s ease!important;
}

/* Hover escuro */
#modalFinalizar .pdv-pay-grid label:hover,
#modalFinalizar .pdv-pay-grid button:hover,
#modalFinalizar .apolo-modal-pay-option:hover,
#modalFinalizar .apolo-pay-v4:hover{
    border-color:rgba(255,184,0,.62)!important;
    box-shadow:
        0 12px 28px rgba(0,0,0,.28),
        0 0 0 3px rgba(255,184,0,.10),
        inset 0 1px 0 rgba(255,255,255,.10)!important;
    transform:translateY(-1px)!important;
}

/* Selecionado escuro */
#modalFinalizar .pdv-pay-grid input:checked + label,
#modalFinalizar .pdv-pay-grid input:checked + button,
#modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected,
#modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected{
    border-color:rgba(255,184,0,.86)!important;
    box-shadow:
        0 14px 32px rgba(255,184,0,.22),
        0 0 0 3px rgba(255,184,0,.12),
        inset 0 1px 0 rgba(255,255,255,.30)!important;
}

/* 3) Bordas no tema claro */
body:not(.dark) #modalFinalizar .pdv-pay-grid label,
body:not(.dark) #modalFinalizar .pdv-pay-grid button,
body:not(.dark) #modalFinalizar .apolo-modal-pay-option,
body:not(.dark) #modalFinalizar .apolo-pay-v4,
body.light #modalFinalizar .pdv-pay-grid label,
body.light #modalFinalizar .pdv-pay-grid button,
body.light #modalFinalizar .apolo-modal-pay-option,
body.light #modalFinalizar .apolo-pay-v4,
body.light-mode #modalFinalizar .pdv-pay-grid label,
body.light-mode #modalFinalizar .pdv-pay-grid button,
body.light-mode #modalFinalizar .apolo-modal-pay-option,
body.light-mode #modalFinalizar .apolo-pay-v4,
body.tema-claro #modalFinalizar .pdv-pay-grid label,
body.tema-claro #modalFinalizar .pdv-pay-grid button,
body.tema-claro #modalFinalizar .apolo-modal-pay-option,
body.tema-claro #modalFinalizar .apolo-pay-v4,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid label,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid button,
html[data-theme="light"] body #modalFinalizar .apolo-modal-pay-option,
html[data-theme="light"] body #modalFinalizar .apolo-pay-v4,
html.light body #modalFinalizar .pdv-pay-grid label,
html.light body #modalFinalizar .pdv-pay-grid button,
html.light body #modalFinalizar .apolo-modal-pay-option,
html.light body #modalFinalizar .apolo-pay-v4{
    border:1px solid rgba(17,24,39,.18)!important;
    background:#ffffff!important;
    color:#1f2937!important;
    box-shadow:
        0 8px 20px rgba(15,23,42,.07),
        inset 0 1px 0 rgba(255,255,255,.92)!important;
}

/* Hover claro */
body:not(.dark) #modalFinalizar .pdv-pay-grid label:hover,
body:not(.dark) #modalFinalizar .pdv-pay-grid button:hover,
body:not(.dark) #modalFinalizar .apolo-modal-pay-option:hover,
body:not(.dark) #modalFinalizar .apolo-pay-v4:hover,
body.light #modalFinalizar .pdv-pay-grid label:hover,
body.light #modalFinalizar .pdv-pay-grid button:hover,
body.light #modalFinalizar .apolo-modal-pay-option:hover,
body.light #modalFinalizar .apolo-pay-v4:hover,
body.light-mode #modalFinalizar .pdv-pay-grid label:hover,
body.light-mode #modalFinalizar .pdv-pay-grid button:hover,
body.light-mode #modalFinalizar .apolo-modal-pay-option:hover,
body.light-mode #modalFinalizar .apolo-pay-v4:hover,
body.tema-claro #modalFinalizar .pdv-pay-grid label:hover,
body.tema-claro #modalFinalizar .pdv-pay-grid button:hover,
body.tema-claro #modalFinalizar .apolo-modal-pay-option:hover,
body.tema-claro #modalFinalizar .apolo-pay-v4:hover,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid label:hover,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid button:hover,
html[data-theme="light"] body #modalFinalizar .apolo-modal-pay-option:hover,
html[data-theme="light"] body #modalFinalizar .apolo-pay-v4:hover,
html.light body #modalFinalizar .pdv-pay-grid label:hover,
html.light body #modalFinalizar .pdv-pay-grid button:hover,
html.light body #modalFinalizar .apolo-modal-pay-option:hover,
html.light body #modalFinalizar .apolo-pay-v4:hover{
    border-color:rgba(255,184,0,.58)!important;
    box-shadow:
        0 12px 28px rgba(15,23,42,.10),
        0 0 0 3px rgba(255,184,0,.10),
        inset 0 1px 0 rgba(255,255,255,.96)!important;
    transform:translateY(-1px)!important;
}

/* Selecionado claro */
body:not(.dark) #modalFinalizar .pdv-pay-grid input:checked + label,
body:not(.dark) #modalFinalizar .pdv-pay-grid input:checked + button,
body:not(.dark) #modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected,
body:not(.dark) #modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected,
body.light #modalFinalizar .pdv-pay-grid input:checked + label,
body.light #modalFinalizar .pdv-pay-grid input:checked + button,
body.light #modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected,
body.light #modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected,
body.light-mode #modalFinalizar .pdv-pay-grid input:checked + label,
body.light-mode #modalFinalizar .pdv-pay-grid input:checked + button,
body.light-mode #modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected,
body.light-mode #modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected,
body.tema-claro #modalFinalizar .pdv-pay-grid input:checked + label,
body.tema-claro #modalFinalizar .pdv-pay-grid input:checked + button,
body.tema-claro #modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected,
body.tema-claro #modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid input:checked + label,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid input:checked + button,
html[data-theme="light"] body #modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected,
html[data-theme="light"] body #modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected,
html.light body #modalFinalizar .pdv-pay-grid input:checked + label,
html.light body #modalFinalizar .pdv-pay-grid input:checked + button,
html.light body #modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected,
html.light body #modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected{
    border-color:rgba(255,184,0,.88)!important;
    box-shadow:
        0 14px 32px rgba(255,184,0,.24),
        0 0 0 3px rgba(255,184,0,.12),
        inset 0 1px 0 rgba(255,255,255,.42)!important;
}
</style>

<script id="apolo-modal-sem-icone-bordas-pagamento-script">
(function(){
    if (window.__apoloModalSemIconeBordasPagamento) return;
    window.__apoloModalSemIconeBordasPagamento = true;

    function apply(){
        var modal = document.getElementById('modalFinalizar');
        if (!modal) return;

        modal.querySelectorAll(
            '.apolo-finalizar-title-icon, .apolo-finalizar-title-icon-v2, .apolo-finalizar-title-icon-silver-v3'
        ).forEach(function(el){
            el.style.setProperty('display', 'none', 'important');
            el.style.setProperty('visibility', 'hidden', 'important');
            el.style.setProperty('width', '0', 'important');
            el.style.setProperty('min-width', '0', 'important');
            el.style.setProperty('height', '0', 'important');
            el.style.setProperty('opacity', '0', 'important');
        });
    }

    document.addEventListener('DOMContentLoaded', apply);
    [100, 300, 800, 1500, 3000].forEach(function(ms){ setTimeout(apply, ms); });

    document.addEventListener('click', function(){
        setTimeout(apply, 100);
        setTimeout(apply, 400);
    }, false);

    window.apoloModalSemIconeBordasPagamento = apply;
})();
</script>
<!-- APOLO_MODAL_SEM_ICONE_BORDAS_PAGAMENTO_END -->







<!-- APOLO_MODAL_TITULO_ESCURO_BORDAS_PAGAMENTO_START -->
<style id="apolo-modal-titulo-escuro-bordas-pagamento-style">
/* =========================================================
   APOLO - Modal Finalizar Venda
   Título mais escuro + bordas fortes nas formas de pagamento
   ========================================================= */

/* Título com fundo mais escuro: âmbar queimado + laranja escuro */
#modalFinalizar .apolo-finalizar-title,
#modalFinalizar .apolo-finalizar-title-v2,
#modalFinalizar .apolo-finalizar-title-silver-v3{
    background:
        radial-gradient(circle at top left, rgba(255,255,255,.12), transparent 36%),
        linear-gradient(135deg, #4f2a00 0%, #7a3900 34%, #a94b00 68%, #5f3000 100%)!important;
    border:1px solid rgba(255,151,31,.48)!important;
    border-radius:16px!important;
    padding:14px 16px!important;
    margin:0 0 16px!important;
    box-shadow:
        0 16px 34px rgba(79,42,0,.34),
        0 0 0 1px rgba(255,184,0,.08),
        inset 0 1px 0 rgba(255,255,255,.18)!important;
}

#modalFinalizar .apolo-finalizar-title::after,
#modalFinalizar .apolo-finalizar-title-v2::after,
#modalFinalizar .apolo-finalizar-title-silver-v3::after{
    background:linear-gradient(90deg, rgba(255,255,255,0), rgba(255,233,184,.48), rgba(255,255,255,0))!important;
    opacity:.65!important;
}

#modalFinalizar .apolo-finalizar-title-text,
#modalFinalizar .apolo-finalizar-title-text-v2,
#modalFinalizar .apolo-finalizar-title-text-silver-v3{
    background:none!important;
    background-image:none!important;
    animation:none!important;
    color:#ffffff!important;
    -webkit-text-fill-color:#ffffff!important;
    text-shadow:none!important;
}

#modalFinalizar .apolo-finalizar-title-sub,
#modalFinalizar .apolo-finalizar-title-sub-v2,
#modalFinalizar .apolo-finalizar-title-sub-silver-v3{
    color:rgba(255,255,255,.80)!important;
    -webkit-text-fill-color:rgba(255,255,255,.80)!important;
}

/* Alvos marcados por JS: formas de pagamento do modal */
#modalFinalizar .apolo-modal-payment-border-force{
    border:1px solid rgba(255,184,0,.40)!important;
    border-radius:16px!important;
    box-shadow:
        0 8px 20px rgba(0,0,0,.18),
        0 0 0 1px rgba(255,184,0,.06),
        inset 0 1px 0 rgba(255,255,255,.08)!important;
    transition:
        border-color .16s ease,
        box-shadow .16s ease,
        transform .16s ease,
        background .16s ease,
        filter .16s ease!important;
}

/* Também cobre os seletores nativos já conhecidos */
#modalFinalizar .pdv-pay-grid label,
#modalFinalizar .pdv-pay-grid button,
#modalFinalizar .apolo-modal-pay-option,
#modalFinalizar .apolo-pay-v4{
    border:1px solid rgba(255,184,0,.40)!important;
    border-radius:16px!important;
    box-shadow:
        0 8px 20px rgba(0,0,0,.18),
        0 0 0 1px rgba(255,184,0,.06),
        inset 0 1px 0 rgba(255,255,255,.08)!important;
}

/* Hover: escuro */
#modalFinalizar .apolo-modal-payment-border-force:hover,
#modalFinalizar .pdv-pay-grid label:hover,
#modalFinalizar .pdv-pay-grid button:hover,
#modalFinalizar .apolo-modal-pay-option:hover,
#modalFinalizar .apolo-pay-v4:hover{
    border-color:rgba(255,184,0,.76)!important;
    box-shadow:
        0 12px 28px rgba(0,0,0,.24),
        0 0 0 3px rgba(255,184,0,.12),
        inset 0 1px 0 rgba(255,255,255,.12)!important;
    transform:translateY(-1px)!important;
}

/* Selecionado: escuro */
#modalFinalizar .pdv-pay-grid input:checked + label,
#modalFinalizar .pdv-pay-grid input:checked + button,
#modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected,
#modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected,
#modalFinalizar .apolo-modal-payment-border-force.apolo-modal-pay-selected,
#modalFinalizar .apolo-modal-payment-border-force.apolo-pay-v4-selected{
    border-color:rgba(255,184,0,.95)!important;
    box-shadow:
        0 14px 32px rgba(255,184,0,.25),
        0 0 0 3px rgba(255,184,0,.14),
        inset 0 1px 0 rgba(255,255,255,.34)!important;
}

/* Tema claro: força borda visível de verdade */
body:not(.dark) #modalFinalizar .apolo-modal-payment-border-force,
body:not(.dark) #modalFinalizar .pdv-pay-grid label,
body:not(.dark) #modalFinalizar .pdv-pay-grid button,
body:not(.dark) #modalFinalizar .apolo-modal-pay-option,
body:not(.dark) #modalFinalizar .apolo-pay-v4,
body.light #modalFinalizar .apolo-modal-payment-border-force,
body.light #modalFinalizar .pdv-pay-grid label,
body.light #modalFinalizar .pdv-pay-grid button,
body.light #modalFinalizar .apolo-modal-pay-option,
body.light #modalFinalizar .apolo-pay-v4,
body.light-mode #modalFinalizar .apolo-modal-payment-border-force,
body.light-mode #modalFinalizar .pdv-pay-grid label,
body.light-mode #modalFinalizar .pdv-pay-grid button,
body.light-mode #modalFinalizar .apolo-modal-pay-option,
body.light-mode #modalFinalizar .apolo-pay-v4,
body.tema-claro #modalFinalizar .apolo-modal-payment-border-force,
body.tema-claro #modalFinalizar .pdv-pay-grid label,
body.tema-claro #modalFinalizar .pdv-pay-grid button,
body.tema-claro #modalFinalizar .apolo-modal-pay-option,
body.tema-claro #modalFinalizar .apolo-pay-v4,
html[data-theme="light"] body #modalFinalizar .apolo-modal-payment-border-force,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid label,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid button,
html[data-theme="light"] body #modalFinalizar .apolo-modal-pay-option,
html[data-theme="light"] body #modalFinalizar .apolo-pay-v4,
html.light body #modalFinalizar .apolo-modal-payment-border-force,
html.light body #modalFinalizar .pdv-pay-grid label,
html.light body #modalFinalizar .pdv-pay-grid button,
html.light body #modalFinalizar .apolo-modal-pay-option,
html.light body #modalFinalizar .apolo-pay-v4{
    border:1px solid rgba(17,24,39,.28)!important;
    border-radius:16px!important;
    background:#ffffff!important;
    color:#1f2937!important;
    box-shadow:
        0 8px 20px rgba(15,23,42,.08),
        0 0 0 1px rgba(255,184,0,.06),
        inset 0 1px 0 rgba(255,255,255,.96)!important;
}

/* Hover: claro */
body:not(.dark) #modalFinalizar .apolo-modal-payment-border-force:hover,
body:not(.dark) #modalFinalizar .pdv-pay-grid label:hover,
body:not(.dark) #modalFinalizar .pdv-pay-grid button:hover,
body:not(.dark) #modalFinalizar .apolo-modal-pay-option:hover,
body:not(.dark) #modalFinalizar .apolo-pay-v4:hover,
body.light #modalFinalizar .apolo-modal-payment-border-force:hover,
body.light #modalFinalizar .pdv-pay-grid label:hover,
body.light #modalFinalizar .pdv-pay-grid button:hover,
body.light #modalFinalizar .apolo-modal-pay-option:hover,
body.light #modalFinalizar .apolo-pay-v4:hover,
html[data-theme="light"] body #modalFinalizar .apolo-modal-payment-border-force:hover,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid label:hover,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid button:hover,
html[data-theme="light"] body #modalFinalizar .apolo-modal-pay-option:hover,
html[data-theme="light"] body #modalFinalizar .apolo-pay-v4:hover{
    border-color:rgba(255,128,0,.72)!important;
    box-shadow:
        0 12px 28px rgba(15,23,42,.12),
        0 0 0 3px rgba(255,184,0,.14),
        inset 0 1px 0 rgba(255,255,255,.98)!important;
    transform:translateY(-1px)!important;
}

/* Selecionado: claro */
body:not(.dark) #modalFinalizar .pdv-pay-grid input:checked + label,
body:not(.dark) #modalFinalizar .pdv-pay-grid input:checked + button,
body:not(.dark) #modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected,
body:not(.dark) #modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected,
body:not(.dark) #modalFinalizar .apolo-modal-payment-border-force.apolo-modal-pay-selected,
body:not(.dark) #modalFinalizar .apolo-modal-payment-border-force.apolo-pay-v4-selected,
body.light #modalFinalizar .pdv-pay-grid input:checked + label,
body.light #modalFinalizar .pdv-pay-grid input:checked + button,
body.light #modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected,
body.light #modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected,
body.light #modalFinalizar .apolo-modal-payment-border-force.apolo-modal-pay-selected,
body.light #modalFinalizar .apolo-modal-payment-border-force.apolo-pay-v4-selected,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid input:checked + label,
html[data-theme="light"] body #modalFinalizar .pdv-pay-grid input:checked + button,
html[data-theme="light"] body #modalFinalizar .apolo-modal-pay-option.apolo-modal-pay-selected,
html[data-theme="light"] body #modalFinalizar .apolo-pay-v4.apolo-pay-v4-selected,
html[data-theme="light"] body #modalFinalizar .apolo-modal-payment-border-force.apolo-modal-pay-selected,
html[data-theme="light"] body #modalFinalizar .apolo-modal-payment-border-force.apolo-pay-v4-selected{
    border-color:rgba(255,128,0,.92)!important;
    box-shadow:
        0 14px 32px rgba(255,128,0,.22),
        0 0 0 3px rgba(255,184,0,.16),
        inset 0 1px 0 rgba(255,255,255,.44)!important;
}
</style>

<script id="apolo-modal-titulo-escuro-bordas-pagamento-script">
(function(){
    if (window.__apoloModalTituloEscuroBordasPagamento) return;
    window.__apoloModalTituloEscuroBordasPagamento = true;

    function normalize(s){
        return String(s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function methodFromText(text){
        var t = normalize(text);
        if (t.indexOf('dinheiro') >= 0 || t.indexOf('especie') >= 0) return true;
        if (t.indexOf('pix') >= 0) return true;
        if (t.indexOf('debito') >= 0) return true;
        if (t.indexOf('credito') >= 0) return true;
        return false;
    }

    function markPaymentOptions(){
        var modal = document.getElementById('modalFinalizar');
        if (!modal) return;

        var candidates = modal.querySelectorAll(
            '.pdv-pay-grid label, .pdv-pay-grid button, .apolo-modal-pay-option, .apolo-pay-v4, label, button, [role="button"]'
        );

        candidates.forEach(function(el){
            if (!el.closest('#modalFinalizar')) return;
            if (el.closest('.pdv-modal-actions')) return;

            var text = [
                el.textContent || '',
                el.value || '',
                el.getAttribute('aria-label') || '',
                el.getAttribute('title') || '',
                el.getAttribute('data-pagamento') || '',
                el.getAttribute('data-value') || ''
            ].join(' ');

            if (!methodFromText(text)) return;

            el.classList.add('apolo-modal-payment-border-force');
        });
    }

    document.addEventListener('DOMContentLoaded', markPaymentOptions);

    [100, 300, 800, 1500, 2600, 4200].forEach(function(ms){
        setTimeout(markPaymentOptions, ms);
    });

    document.addEventListener('click', function(ev){
        var t = normalize(ev.target && ev.target.textContent || '');
        if (
            t.indexOf('finalizar') >= 0 ||
            t.indexOf('venda') >= 0 ||
            t.indexOf('pagamento') >= 0 ||
            t.indexOf('dinheiro') >= 0 ||
            t.indexOf('pix') >= 0 ||
            t.indexOf('debito') >= 0 ||
            t.indexOf('credito') >= 0
        ) {
            setTimeout(markPaymentOptions, 100);
            setTimeout(markPaymentOptions, 400);
        }
    }, false);

    window.apoloModalTituloEscuroBordasPagamento = markPaymentOptions;
})();
</script>
<!-- APOLO_MODAL_TITULO_ESCURO_BORDAS_PAGAMENTO_END -->

















<!-- APOLO_PRODUTOS_LAYOUT_ZERO_V4_START -->
<style id="apolo-produtos-layout-zero-v4-style">
/* =========================================================
   APOLO - PRODUTOS / LAYOUT ÚNICO DO ZERO V4
   ========================================================= */

.apolo-products-v4-grid{
    display:grid!important;
    grid-template-columns:repeat(auto-fill, minmax(172px, 1fr))!important;
    gap:14px!important;
    align-items:stretch!important;
    width:100%!important;
    max-width:100%!important;
}

/* Um único modelo de card */
.apolo-product-v4-card{
    position:relative!important;
    width:100%!important;
    min-width:0!important;
    max-width:100%!important;
    min-height:262px!important;
    padding:12px!important;
    display:flex!important;
    flex-direction:column!important;
    align-items:stretch!important;
    justify-content:flex-start!important;
    gap:10px!important;
    box-sizing:border-box!important;
    overflow:hidden!important;
    border-radius:20px!important;
    border:1px solid rgba(255,255,255,.12)!important;
    background:
        radial-gradient(circle at top right, rgba(255,184,0,.075), transparent 36%),
        linear-gradient(180deg, rgba(255,255,255,.050), rgba(255,255,255,.018)),
        rgba(255,255,255,.026)!important;
    box-shadow:
        0 12px 30px rgba(0,0,0,.20),
        inset 0 1px 0 rgba(255,255,255,.07)!important;
    transition:
        transform .16s ease,
        border-color .16s ease,
        box-shadow .16s ease,
        filter .16s ease!important;
}

.apolo-product-v4-card:hover{
    transform:translateY(-2px)!important;
    border-color:rgba(255,184,0,.38)!important;
    box-shadow:
        0 18px 40px rgba(0,0,0,.25),
        0 0 0 3px rgba(255,184,0,.06),
        inset 0 1px 0 rgba(255,255,255,.09)!important;
}

/* Limpa qualquer "cara horizontal" antiga */
.apolo-product-v4-card > *{
    max-width:100%!important;
    min-width:0!important;
}

.apolo-product-v4-card{
    flex-wrap:nowrap!important;
}

/* Área visual da imagem */
.apolo-product-v4-card img{
    width:100%!important;
    height:102px!important;
    min-height:102px!important;
    max-height:102px!important;
    object-fit:contain!important;
    object-position:center!important;
    display:block!important;
    border-radius:16px!important;
    padding:9px!important;
    margin:0!important;
    background:
        radial-gradient(circle at center, rgba(255,255,255,.070), transparent 58%),
        rgba(0,0,0,.12)!important;
    box-sizing:border-box!important;
    border:1px solid rgba(255,255,255,.065)!important;
}

/* Textos */
.apolo-product-v4-card h1,
.apolo-product-v4-card h2,
.apolo-product-v4-card h3,
.apolo-product-v4-card h4,
.apolo-product-v4-card h5,
.apolo-product-v4-card strong,
.apolo-product-v4-card b{
    font-size:13px!important;
    line-height:1.16!important;
    font-weight:950!important;
    letter-spacing:.005em!important;
    margin:0 0 4px!important;
    display:-webkit-box!important;
    -webkit-line-clamp:2!important;
    -webkit-box-orient:vertical!important;
    overflow:hidden!important;
}

.apolo-product-v4-card p,
.apolo-product-v4-card span,
.apolo-product-v4-card small,
.apolo-product-v4-card div{
    font-size:11px!important;
    line-height:1.24!important;
}

.apolo-product-v4-card [class*="preco"],
.apolo-product-v4-card [class*="price"],
.apolo-product-v4-card .valor{
    font-size:14px!important;
    font-weight:1000!important;
}

/* Botão */
.apolo-product-v4-card button,
.apolo-product-v4-card a.btn,
.apolo-product-v4-card .btn,
.apolo-product-v4-card [role="button"]{
    min-height:38px!important;
    width:100%!important;
    max-width:100%!important;
    margin-top:auto!important;
    padding:9px 11px!important;
    border-radius:14px!important;
    font-size:11.5px!important;
    line-height:1.1!important;
    font-weight:950!important;
    text-align:center!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    gap:7px!important;
}

/* Selo único de status */
.apolo-product-v4-badge{
    position:absolute!important;
    top:12px!important;
    right:12px!important;
    z-index:25!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    gap:6px!important;
    width:max-content!important;
    max-width:calc(100% - 24px)!important;
    min-height:23px!important;
    padding:5px 8px!important;
    border-radius:999px!important;
    font-family:'Inter', system-ui, sans-serif!important;
    font-size:9px!important;
    line-height:1!important;
    font-weight:950!important;
    letter-spacing:.035em!important;
    text-transform:uppercase!important;
    white-space:nowrap!important;
    box-shadow:
        0 8px 20px rgba(0,0,0,.24),
        inset 0 1px 0 rgba(255,255,255,.16)!important;
    backdrop-filter:blur(6px)!important;
}

.apolo-product-v4-badge::before{
    content:""!important;
    width:7px!important;
    height:7px!important;
    min-width:7px!important;
    border-radius:999px!important;
    background:currentColor!important;
    box-shadow:0 0 0 3px color-mix(in srgb, currentColor 16%, transparent)!important;
}

.apolo-product-v4-card.apolo-stock-ok-v4 .apolo-product-v4-badge{
    color:#22c55e!important;
    background:rgba(17,24,39,.78)!important;
    border:1px solid rgba(34,197,94,.44)!important;
}

.apolo-product-v4-card.apolo-stock-low-v4 .apolo-product-v4-badge{
    color:#fbbf24!important;
    background:rgba(17,24,39,.78)!important;
    border:1px solid rgba(245,158,11,.50)!important;
}

.apolo-product-v4-card.apolo-stock-out-v4 .apolo-product-v4-badge{
    color:#f87171!important;
    background:rgba(17,24,39,.82)!important;
    border:1px solid rgba(239,68,68,.52)!important;
}

.apolo-product-v4-card.apolo-stock-out-v4{
    opacity:.72!important;
    filter:grayscale(.18) saturate(.82)!important;
    border-color:rgba(239,68,68,.34)!important;
}

.apolo-product-v4-card.apolo-stock-out-v4 button,
.apolo-product-v4-card.apolo-stock-out-v4 a.btn,
.apolo-product-v4-card.apolo-stock-out-v4 .btn,
.apolo-product-v4-card.apolo-stock-out-v4 [role="button"]{
    opacity:.42!important;
    filter:grayscale(.80)!important;
    cursor:not-allowed!important;
}

/* Remove vestígios visuais de modelos antigos se ainda existirem no DOM */
.apolo-product-v4-card .apolo-prod-stock-badge{
    display:none!important;
}

/* Tema claro */
body:not(.dark) .apolo-product-v4-card,
body.light .apolo-product-v4-card,
body.light-mode .apolo-product-v4-card,
body.tema-claro .apolo-product-v4-card,
html[data-theme="light"] body .apolo-product-v4-card,
html.light body .apolo-product-v4-card{
    background:
        radial-gradient(circle at top right, rgba(255,184,0,.10), transparent 36%),
        #ffffff!important;
    color:#1f2937!important;
    border-color:rgba(17,24,39,.12)!important;
    box-shadow:
        0 12px 30px rgba(15,23,42,.08),
        inset 0 1px 0 rgba(255,255,255,.94)!important;
}

body:not(.dark) .apolo-product-v4-card img,
body.light .apolo-product-v4-card img,
body.light-mode .apolo-product-v4-card img,
body.tema-claro .apolo-product-v4-card img,
html[data-theme="light"] body .apolo-product-v4-card img,
html.light body .apolo-product-v4-card img{
    background:
        radial-gradient(circle at center, rgba(255,184,0,.10), transparent 58%),
        rgba(15,23,42,.035)!important;
    border-color:rgba(17,24,39,.06)!important;
}

/* Toast de bloqueio */
.apolo-product-v4-toast{
    position:fixed!important;
    right:22px!important;
    bottom:22px!important;
    z-index:99999!important;
    padding:13px 16px!important;
    border-radius:16px!important;
    background:#151515!important;
    color:#fff!important;
    border:1px solid rgba(239,68,68,.38)!important;
    box-shadow:0 18px 50px rgba(0,0,0,.38)!important;
    font-family:'Inter', system-ui, sans-serif!important;
    font-size:13px!important;
    font-weight:800!important;
    opacity:0!important;
    transform:translateY(10px)!important;
    transition:opacity .18s ease, transform .18s ease!important;
    pointer-events:none!important;
}

.apolo-product-v4-toast.apolo-show{
    opacity:1!important;
    transform:translateY(0)!important;
}

/* Responsivo */
@media(max-width:1100px){
    .apolo-products-v4-grid{
        grid-template-columns:repeat(auto-fill, minmax(160px, 1fr))!important;
    }
}

@media(max-width:520px){
    .apolo-products-v4-grid{
        grid-template-columns:repeat(2, minmax(0, 1fr))!important;
        gap:11px!important;
    }

    .apolo-product-v4-card{
        min-height:246px!important;
        padding:10px!important;
    }

    .apolo-product-v4-card img{
        height:88px!important;
        min-height:88px!important;
        max-height:88px!important;
    }
}
</style>

<script id="apolo-produtos-layout-zero-v4-script">
(function(){
    if (window.__apoloProdutosLayoutZeroV4) return;
    window.__apoloProdutosLayoutZeroV4 = true;

    var LOW_STOCK_LIMIT = 5;
    var applyTimer = null;
    var observer = null;

    function normalize(s){
        return String(s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function isPdvRoute(){
        var params = new URLSearchParams(window.location.search);
        var r = normalize(params.get('url') || window.location.pathname || '');
        return r.indexOf('pdv') >= 0 || r.indexOf('caixa') >= 0 || r.indexOf('venda') >= 0;
    }

    function forbidden(el){
        if (!el || !el.closest) return true;
        if (el.closest('#modalFinalizar')) return true;

        var text = normalize(el.textContent || '');
        if (text.indexOf('pedido atual') >= 0) return true;
        if (text.indexOf('forma de pagamento') >= 0) return true;
        if (text.indexOf('finalizar venda') >= 0) return true;
        if (text.indexOf('total final') >= 0) return true;
        if (text.indexOf('troco') >= 0) return true;

        return false;
    }

    function buttonLooksAdd(btn){
        var t = normalize([
            btn.textContent || '',
            btn.value || '',
            btn.getAttribute('aria-label') || '',
            btn.getAttribute('title') || '',
            btn.className || '',
            btn.id || ''
        ].join(' '));

        return (
            t.indexOf('adicionar') >= 0 ||
            t.indexOf('add') >= 0 ||
            t.indexOf('+ produto') >= 0 ||
            t === '+' ||
            t.indexOf('carrinho') >= 0
        );
    }

    function getNumericAttr(el){
        var names = ['data-estoque', 'data-stock', 'data-quantidade', 'data-qtd', 'data-disponivel', 'data-disponível'];

        for (var i = 0; i < names.length; i++) {
            var raw = el.getAttribute && el.getAttribute(names[i]);
            if (raw !== null && raw !== '') {
                var n = parseFloat(String(raw).replace(',', '.'));
                if (!isNaN(n)) return n;
            }
        }

        return null;
    }

    function parseStockFromText(text){
        var t = normalize(text);

        if (
            t.indexOf('esgotado') >= 0 ||
            t.indexOf('sem estoque') >= 0 ||
            t.indexOf('indisponivel') >= 0 ||
            t.indexOf('indisponível') >= 0
        ) {
            return {known:true, qty:0, explicit:'out'};
        }

        var patterns = [
            /estoque\s*[:\-]?\s*(\d+)/i,
            /qtd\.?\s*[:\-]?\s*(\d+)/i,
            /quantidade\s*[:\-]?\s*(\d+)/i,
            /dispon[ií]vel\s*[:\-]?\s*(\d+)/i,
            /(\d+)\s*(un|und|unid|unidade|unidades)\s*(em estoque|dispon[ií]veis|disponivel|disponíveis)/i
        ];

        for (var i = 0; i < patterns.length; i++) {
            var m = text.match(patterns[i]);
            if (m && m[1] !== undefined) {
                var n = parseInt(m[1], 10);
                if (!isNaN(n)) return {known:true, qty:n, explicit:null};
            }
        }

        if (t.indexOf('baixo estoque') >= 0) return {known:true, qty:LOW_STOCK_LIMIT, explicit:'low'};
        if (t.indexOf('em estoque') >= 0 || t.indexOf('disponivel') >= 0 || t.indexOf('disponível') >= 0) return {known:true, qty:LOW_STOCK_LIMIT + 1, explicit:'ok'};

        return {known:false, qty:null, explicit:null};
    }

    function detectStock(card){
        var attr = getNumericAttr(card);
        if (attr !== null) return {known:true, qty:attr, explicit:null};

        var attrChildren = card.querySelectorAll('[data-estoque], [data-stock], [data-quantidade], [data-qtd], [data-disponivel]');
        for (var i = 0; i < attrChildren.length; i++) {
            var n = getNumericAttr(attrChildren[i]);
            if (n !== null) return {known:true, qty:n, explicit:null};
        }

        return parseStockFromText(card.textContent || '');
    }

    function stockStatus(info){
        if (!info.known) return null;
        if (info.explicit === 'out' || Number(info.qty) <= 0) return 'out';
        if (info.explicit === 'low' || Number(info.qty) <= LOW_STOCK_LIMIT) return 'low';
        return 'ok';
    }

    function stockLabel(status, info){
        if (status === 'out') return 'Esgotado';
        if (status === 'low') {
            if (info && info.qty !== null && !isNaN(info.qty)) return 'Baixo estoque · ' + info.qty;
            return 'Baixo estoque';
        }
        if (status === 'ok') {
            if (info && info.qty !== null && !isNaN(info.qty) && info.explicit !== 'ok') return 'Em estoque · ' + info.qty;
            return 'Em estoque';
        }
        return '';
    }

    function looksLikeProductCard(el){
        if (!el || el.nodeType !== 1) return false;
        if (forbidden(el)) return false;

        if (
            el.classList.contains('produto-card') ||
            el.classList.contains('produto-item') ||
            el.classList.contains('product-card') ||
            el.classList.contains('product-item') ||
            el.classList.contains('apolo-prod-card-refino') ||
            el.classList.contains('apolo-product-v4-card')
        ) {
            return true;
        }

        var text = normalize(el.textContent || '');
        if (text.length < 6 || text.length > 1400) return false;

        var hasProductSignal =
            text.indexOf('estoque') >= 0 ||
            text.indexOf('esgotado') >= 0 ||
            text.indexOf('baixo estoque') >= 0 ||
            text.indexOf('em estoque') >= 0 ||
            text.indexOf('r$') >= 0;

        var hasAddButton = Array.prototype.slice.call(el.querySelectorAll('button, a.btn, .btn, [role="button"]')).some(buttonLooksAdd);

        return hasProductSignal && hasAddButton;
    }

    function findProductCards(){
        var cards = [];

        document.querySelectorAll('.produto-card, .produto-item, .product-card, .product-item, .apolo-product-v4-card, .apolo-prod-card-refino').forEach(function(el){
            if (looksLikeProductCard(el) && cards.indexOf(el) === -1) cards.push(el);
        });

        document.querySelectorAll('.card, .item, article, li, .produto, tr').forEach(function(el){
            if (looksLikeProductCard(el) && cards.indexOf(el) === -1) cards.push(el);
        });

        return cards;
    }

    function bestParent(cards){
        if (!cards.length) return null;

        var map = new Map();

        cards.forEach(function(card){
            var p = card.parentElement;
            if (!p || forbidden(p)) return;
            map.set(p, (map.get(p) || 0) + 1);
        });

        var best = null;
        var count = 0;

        map.forEach(function(v, p){
            if (v > count) {
                best = p;
                count = v;
            }
        });

        return count >= 2 ? best : null;
    }

    function cleanOldModelClasses(card){
        card.classList.remove(
            'apolo-prod-card-refino',
            'apolo-prod-card-vertical',
            'apolo-prod-card-vertical-v2',
            'apolo-prod-card-v3',
            'apolo-prod-stock-ok',
            'apolo-prod-stock-low',
            'apolo-prod-stock-out'
        );

        card.querySelectorAll('.apolo-prod-stock-badge').forEach(function(el){
            el.remove();
        });
    }

    function addBadge(card, status, info){
        var badge = card.querySelector(':scope > .apolo-product-v4-badge');
        if (!badge) {
            badge = document.createElement('span');
            badge.className = 'apolo-product-v4-badge';
            card.appendChild(badge);
        }
        badge.textContent = stockLabel(status, info);
    }

    function blockAddButtons(card, block){
        card.querySelectorAll('button, a.btn, .btn, [role="button"], a').forEach(function(btn){
            if (!buttonLooksAdd(btn)) return;

            btn.classList.toggle('apolo-product-v4-blocked', block);
            btn.setAttribute('aria-disabled', block ? 'true' : 'false');

            if (btn.tagName && btn.tagName.toLowerCase() === 'button') {
                if (block) {
                    btn.dataset.apoloWasDisabledV4 = btn.disabled ? '1' : '0';
                    btn.disabled = true;
                } else if (btn.dataset.apoloWasDisabledV4 !== '1') {
                    btn.disabled = false;
                }
            }

            if (btn.tagName && btn.tagName.toLowerCase() === 'a' && block) {
                btn.dataset.apoloHrefOriginalV4 = btn.dataset.apoloHrefOriginalV4 || btn.getAttribute('href') || '';
                btn.setAttribute('href', 'javascript:void(0)');
            }

            if (btn.tagName && btn.tagName.toLowerCase() === 'a' && !block && btn.dataset.apoloHrefOriginalV4 !== undefined) {
                btn.setAttribute('href', btn.dataset.apoloHrefOriginalV4);
            }
        });
    }

    function applyOneCard(card){
        if (!card || forbidden(card)) return;

        var info = detectStock(card);
        var status = stockStatus(info);

        cleanOldModelClasses(card);

        card.classList.add('apolo-product-v4-card');

        if (status) {
            card.classList.add('apolo-stock-' + status + '-v4');
            addBadge(card, status, info);
            blockAddButtons(card, status === 'out');
        }

        card.style.setProperty('display', 'flex', 'important');
        card.style.setProperty('flex-direction', 'column', 'important');
        card.style.setProperty('min-height', '262px', 'important');
        card.style.setProperty('padding', '12px', 'important');
        card.style.setProperty('overflow', 'hidden', 'important');
        card.style.setProperty('border-radius', '20px', 'important');
    }

    function showToast(message){
        var toast = document.querySelector('.apolo-product-v4-toast');
        if (!toast) {
            toast = document.createElement('div');
            toast.className = 'apolo-product-v4-toast';
            document.body.appendChild(toast);
        }

        toast.textContent = message;
        toast.classList.add('apolo-show');

        clearTimeout(window.__apoloProductV4ToastTimer);
        window.__apoloProductV4ToastTimer = setTimeout(function(){
            toast.classList.remove('apolo-show');
        }, 2400);
    }

    function apply(){
        if (!isPdvRoute()) return;

        var cards = findProductCards();
        cards.forEach(applyOneCard);

        var parent = bestParent(cards);
        if (parent) {
            parent.classList.remove(
                'apolo-produtos-grid-compacta',
                'apolo-produtos-grid-persistente-v2',
                'apolo-produtos-grid-sofisticada-v3'
            );

            parent.classList.add('apolo-products-v4-grid');
            parent.style.setProperty('display', 'grid', 'important');
            parent.style.setProperty('grid-template-columns', 'repeat(auto-fill, minmax(172px, 1fr))', 'important');
            parent.style.setProperty('gap', '14px', 'important');
            parent.style.setProperty('align-items', 'stretch', 'important');
        }
    }

    function scheduleApply(){
        clearTimeout(applyTimer);
        applyTimer = setTimeout(apply, 90);
    }

    function startObserver(){
        if (observer || !document.body) return;

        observer = new MutationObserver(function(mutations){
            var shouldApply = false;

            for (var i = 0; i < mutations.length; i++) {
                var m = mutations[i];

                if (m.type === 'childList' && (m.addedNodes.length || m.removedNodes.length)) {
                    shouldApply = true;
                    break;
                }

                if (m.type === 'attributes') {
                    var target = m.target;
                    if (target && target.closest && target.closest('#modalFinalizar')) continue;

                    var text = normalize(target && target.textContent || '');
                    if (text.indexOf('produto') >= 0 || text.indexOf('estoque') >= 0 || text.indexOf('r$') >= 0) {
                        shouldApply = true;
                        break;
                    }
                }
            }

            if (shouldApply) scheduleApply();
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true,
            attributes: true,
            attributeFilter: ['class', 'style']
        });
    }

    document.addEventListener('click', function(ev){
        var target = ev.target.closest && ev.target.closest('button, a.btn, .btn, [role="button"], a');
        if (!target) return;

        var card = target.closest && target.closest('.apolo-stock-out-v4');

        if (card && buttonLooksAdd(target)) {
            ev.preventDefault();
            ev.stopPropagation();
            if (typeof ev.stopImmediatePropagation === 'function') ev.stopImmediatePropagation();
            showToast('Produto esgotado. Não é possível adicionar ao pedido.');
            return false;
        }
    }, true);

    document.addEventListener('DOMContentLoaded', function(){
        apply();
        startObserver();
    });

    [80, 200, 500, 900, 1500, 2600, 4200].forEach(function(ms){
        setTimeout(apply, ms);
    });

    setInterval(function(){
        if (isPdvRoute()) apply();
    }, 800);

    document.addEventListener('click', function(ev){
        var t = normalize(ev.target && (ev.target.textContent || ev.target.value || '') || '');
        if (t.indexOf('produto') >= 0 || t.indexOf('estoque') >= 0 || t.indexOf('buscar') >= 0 || t.indexOf('adicionar') >= 0 || t === '+') {
            setTimeout(apply, 60);
            setTimeout(apply, 250);
            setTimeout(apply, 600);
        }
    }, false);

    document.addEventListener('input', function(){
        setTimeout(apply, 140);
        setTimeout(apply, 380);
    }, true);

    window.apoloProdutosLayoutZeroV4 = apply;
})();
</script>
<!-- APOLO_PRODUTOS_LAYOUT_ZERO_V4_END -->


<!-- APOLO_OTIMIZACAO_MOBILE_PERFORMANCE_V1_START -->
<script id="apolo-otimizacao-mobile-performance-v1-script">
(function(){
    'use strict';

    if (window.__apoloMobilePerformanceV1) return;
    window.__apoloMobilePerformanceV1 = true;

    var scheduled = false;
    var lastRun = 0;

    function isSmall(){
        return window.matchMedia && window.matchMedia('(max-width: 1180px)').matches;
    }

    function isPdvRoute(){
        var url = String(window.location.href || '').toLowerCase();
        return url.indexOf('url=venda/pdv') >= 0 || url.indexOf('/venda/pdv') >= 0 || url.indexOf('pdv') >= 0;
    }

    function applyBodyClass(){
        if (document.body) {
            document.body.classList.add('apolo-mobile-performance-v1');
            if (isPdvRoute()) {
                document.body.classList.add('apolo-pdv-mobile-lite-v1');
            }
        }
    }

    function optimizeImages(){
        var imgs = document.querySelectorAll('img');
        for (var i = 0; i < imgs.length; i++) {
            var img = imgs[i];
            if (!img.hasAttribute('loading')) img.setAttribute('loading', 'lazy');
            if (!img.hasAttribute('decoding')) img.setAttribute('decoding', 'async');
            img.style.maxWidth = '100%';
        }
    }

    function ensureTableScroll(){
        var tables = document.querySelectorAll('table');
        for (var i = 0; i < tables.length; i++) {
            var table = tables[i];
            if (table.closest('.apolo-scroll-table-v1')) continue;
            if (table.closest('.hist-table-wrap, .logs-table-wrap-final, .cat-table-wrap, .table-wrap, [class*="table-wrap"]')) continue;

            var parent = table.parentNode;
            if (!parent || parent.nodeType !== 1) continue;

            var wrap = document.createElement('div');
            wrap.className = 'apolo-scroll-table-v1';
            parent.insertBefore(wrap, table);
            wrap.appendChild(table);

            var hint = document.createElement('div');
            hint.className = 'apolo-scroll-hint-v1';
            hint.textContent = 'Deslize para o lado para ver todas as colunas.';
            wrap.parentNode.insertBefore(hint, wrap.nextSibling);
        }
    }

    function markProductCards(){
        if (!isPdvRoute()) return;

        var cards = document.querySelectorAll('.apolo-product-v4-card');
        for (var i = 0; i < cards.length; i++) {
            var card = cards[i];
            card.classList.add('apolo-product-lite-v1');

            var textTargets = card.querySelectorAll('strong, b, [class*="title"], [class*="nome"], [class*="name"]');
            for (var j = 0; j < textTargets.length; j++) {
                var el = textTargets[j];
                var txt = (el.textContent || '').replace(/\s+/g, ' ').trim();
                if (txt && !el.getAttribute('title')) {
                    el.setAttribute('title', txt);
                }
            }
        }
    }

    function markWideBlocks(){
        var selectors = [
            '.est-wrap', '.hist-page-mei', '.cat-page-final', '.logs-page-final',
            '.est-kpis', '.hist-metrics-mei', '.cat-stats-final', '.logs-grid-final',
            '.apolo-products-v4-grid', '.pdv-pay-grid', '.apolo-modal-pay-grid'
        ];

        for (var i = 0; i < selectors.length; i++) {
            var nodes = document.querySelectorAll(selectors[i]);
            for (var j = 0; j < nodes.length; j++) {
                nodes[j].classList.add('apolo-responsive-lite-v1');
            }
        }
    }

    function apply(){
        scheduled = false;
        lastRun = Date.now();
        applyBodyClass();
        optimizeImages();
        markWideBlocks();
        if (isSmall()) {
            ensureTableScroll();
            markProductCards();
        } else if (isPdvRoute()) {
            markProductCards();
        }
    }

    function schedule(){
        if (scheduled) return;
        var now = Date.now();
        if (now - lastRun < 80) return;
        scheduled = true;
        window.requestAnimationFrame ? window.requestAnimationFrame(apply) : setTimeout(apply, 30);
    }

    function boot(){
        schedule();
        setTimeout(schedule, 180);
        setTimeout(schedule, 700);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot, { once:true });
    } else {
        boot();
    }

    var resizeTimer = null;
    window.addEventListener('resize', function(){
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(schedule, 160);
    }, { passive:true });

    document.addEventListener('click', function(ev){
        var t = ev.target && (ev.target.textContent || '');
        t = String(t).toLowerCase();
        if (
            t.indexOf('produto') >= 0 ||
            t.indexOf('adicionar') >= 0 ||
            t.indexOf('remover') >= 0 ||
            t.indexOf('finalizar') >= 0 ||
            t.indexOf('pagamento') >= 0 ||
            t.indexOf('buscar') >= 0 ||
            t.indexOf('filtrar') >= 0
        ) {
            setTimeout(schedule, 120);
            setTimeout(schedule, 420);
        }
    }, { passive:true, capture:false });

    if (window.MutationObserver && document.body) {
        var observer = new MutationObserver(function(){
            schedule();
        });
        observer.observe(document.body, { childList:true, subtree:true });
    }

    window.apoloMobilePerformanceV1 = schedule;
})();
</script>
<!-- APOLO_OTIMIZACAO_MOBILE_PERFORMANCE_V1_END -->

<!-- JF_MINHA_LOGO_INLINE_V4_JS_START -->
<script id="jf-minha-logo-inline-v4-js">
(function(){
    if (window.__jfMinhaLogoInlineV4) return;
    window.__jfMinhaLogoInlineV4 = true;
    var logoHtml = "<div class=\"jf-topbar-logo jf-minha-logo-inline-v4\" data-jf-inline-logo=\"1\">\n    <a class=\"jf-minha-logo-link\" href=\"<?php echo linkRota('produto', 'index'); ?>\" aria-label=\"<?php echo htmlspecialchars((string)APP_NAME, ENT_QUOTES, 'UTF-8'); ?>\">\n        <span class=\"jf-minha-logo-svg\" aria-hidden=\"true\"><svg xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 256 256\" width=\"100%\" height=\"100%\">\n  <defs>\n    <linearGradient id=\"gold-grad\" x1=\"0%\" y1=\"0%\" x2=\"100%\" y2=\"100%\">\n      <stop offset=\"0%\" stop-color=\"#FFE55C\" />\n      <stop offset=\"40%\" stop-color=\"#FFD700\" />\n      <stop offset=\"100%\" stop-color=\"#E68A00\" />\n    </linearGradient>\n\n    <filter id=\"glow\" x=\"-20%\" y=\"-20%\" width=\"140%\" height=\"140%\">\n      <feGaussianBlur stdDeviation=\"6\" result=\"blur\" />\n      <feComponentTransfer in=\"blur\" result=\"glow\">\n        <feFuncA type=\"linear\" slope=\"0.5\" />\n      </feComponentTransfer>\n      <feComposite in=\"SourceGraphic\" in2=\"glow\" operator=\"over\" />\n    </filter>\n  </defs>\n\n  <rect\n    x=\"24\" y=\"24\"\n    width=\"208\" height=\"208\"\n    rx=\"48\"\n    fill=\"none\"\n    stroke=\"url(#gold-grad)\"\n    stroke-width=\"14\"\n    filter=\"url(#glow)\" />\n\n  <text\n    x=\"128\"\n    y=\"168\"\n    font-family=\"'Playfair Display', 'Didot', 'Georgia', 'Times New Roman', serif\"\n    font-size=\"120\"\n    font-weight=\"bold\"\n    fill=\"url(#gold-grad)\"\n    text-anchor=\"middle\"\n    filter=\"url(#glow)\">\n    JF\n  </text>\n</svg></span>\n        <span class=\"jf-minha-logo-text\"><?php echo htmlspecialchars((string)APP_NAME, ENT_QUOTES, 'UTF-8'); ?></span>\n    </a>\n</div>";
    function garantirLogo(){
        var header = document.querySelector('header.jf-topbar');
        if (!header) return;
        var existente = header.querySelector('.jf-minha-logo-inline-v4[data-jf-inline-logo="1"]');
        if (!existente) {
            var nav = header.querySelector('.jf-nav');
            var wrap = document.createElement('div');
            wrap.innerHTML = logoHtml;
            var novo = wrap.firstElementChild;
            if (novo) {
                if (nav && nav.parentNode === header) {
                    header.insertBefore(novo, nav);
                } else {
                    header.insertBefore(novo, header.firstChild);
                }
            }
        }
        var logo = header.querySelector('.jf-minha-logo-inline-v4[data-jf-inline-logo="1"]');
        if (logo) {
            logo.style.display = 'flex';
            logo.style.visibility = 'visible';
            logo.style.opacity = '1';
        }
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', garantirLogo);
    } else {
        garantirLogo();
    }
    setTimeout(garantirLogo, 120);
    setTimeout(garantirLogo, 800);
    setTimeout(garantirLogo, 1800);
})();
</script>
<!-- JF_MINHA_LOGO_INLINE_V4_JS_END -->

<!-- APOLO_NOTIFICACOES_SINO_V2_START -->
<style id="apolo-notificacoes-sino-v2-style">
.jf-notif-bell-btn{
    position:relative!important;
    width:42px!important;
    height:38px!important;
    min-width:42px!important;
    padding:0!important;
    margin:0!important;
    border-radius:14px!important;
    border:1px solid rgba(255,184,0,.30)!important;
    background:rgba(255,184,0,.08)!important;
    color:var(--tx, #f8fafc)!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    cursor:pointer!important;
    vertical-align:middle!important;
    box-shadow:none!important;
    transition:transform .16s ease, border-color .16s ease, background .16s ease!important;
}
.jf-notif-bell-btn:hover,
.jf-notif-bell-btn.jf-notif-bell-active{
    transform:translateY(-1px)!important;
    border-color:rgba(255,184,0,.68)!important;
    background:rgba(255,184,0,.15)!important;
    color:var(--primary, #ffb800)!important;
}
.jf-notif-bell-icon,
.jf-notif-bell-icon svg{
    width:19px!important;
    height:19px!important;
    display:block!important;
}
.jf-notif-bell-badge{
    position:absolute!important;
    top:-6px!important;
    right:-6px!important;
    min-width:18px!important;
    height:18px!important;
    padding:0 5px!important;
    border-radius:999px!important;
    background:#ef4444!important;
    color:#fff!important;
    border:2px solid var(--cd, #171717)!important;
    font-size:10px!important;
    line-height:14px!important;
    font-weight:950!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
}
.jf-notif-bell-badge[hidden]{display:none!important;}
body:not(.dark) .jf-notif-bell-btn{color:#202020!important;background:rgba(255,184,0,.10)!important;}
body:not(.dark) .jf-notif-bell-badge{border-color:#fff!important;}
.jf-notif-panel{
    position:fixed;
    top:74px;
    right:22px;
    z-index:999998;
    width:min(430px, calc(100vw - 32px));
    max-height:min(620px, calc(100vh - 96px));
    border-radius:22px;
    border:1px solid rgba(255,255,255,.12);
    background:linear-gradient(180deg, rgba(24,24,24,.98), rgba(12,12,12,.98));
    box-shadow:0 30px 90px rgba(0,0,0,.48);
    color:#fff;
    overflow:hidden;
    transform:translateY(-8px) scale(.98);
    opacity:0;
    pointer-events:none;
    transition:opacity .18s ease, transform .18s ease;
}
.jf-notif-panel.jf-notif-panel-open{
    opacity:1;
    transform:translateY(0) scale(1);
    pointer-events:auto;
}
.jf-notif-panel-head{
    min-height:62px;
    padding:14px 16px;
    border-bottom:1px solid rgba(255,255,255,.10);
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    background:radial-gradient(circle at top left, rgba(255,184,0,.16), transparent 42%);
}
.jf-notif-panel-title{display:flex;align-items:center;gap:10px;min-width:0;}
.jf-notif-panel-title svg{width:20px;height:20px;color:#ffb800;min-width:20px;}
.jf-notif-panel-title strong{display:block;font-size:15px;font-weight:950;line-height:1.1;}
.jf-notif-panel-title small{display:block;margin-top:3px;color:rgba(255,255,255,.62);font-size:11px;font-weight:700;}
.jf-notif-panel-close{
    width:34px;
    height:34px;
    min-width:34px;
    border:0;
    border-radius:12px;
    background:rgba(255,255,255,.08);
    color:rgba(255,255,255,.72);
    cursor:pointer;
    font-size:21px;
    line-height:1;
}
.jf-notif-panel-body{max-height:510px;overflow:auto;padding:10px;}
.jf-notif-list-item{
    display:grid;
    grid-template-columns:38px minmax(0,1fr);
    gap:10px;
    padding:11px;
    border-radius:16px;
    border:1px solid rgba(255,255,255,.08);
    background:rgba(255,255,255,.035);
    margin-bottom:8px;
}
.jf-notif-list-icon{
    width:38px;
    height:38px;
    border-radius:14px;
    display:grid;
    place-items:center;
    background:linear-gradient(180deg, #ffca2c, #e0a000);
    color:#111;
}
.jf-notif-list-icon svg{width:19px;height:19px;fill:none;stroke:currentColor;stroke-width:2.4;stroke-linecap:round;stroke-linejoin:round;}
.jf-notif-list-item.is-danger .jf-notif-list-icon{background:linear-gradient(180deg,#f87171,#dc2626);color:#fff;}
.jf-notif-list-item.is-info .jf-notif-list-icon{background:linear-gradient(180deg,#60a5fa,#2563eb);color:#fff;}
.jf-notif-list-content{min-width:0;}
.jf-notif-list-top{display:flex;justify-content:space-between;gap:10px;align-items:flex-start;}
.jf-notif-list-title{font-size:13px;font-weight:950;line-height:1.2;color:#fff;}
.jf-notif-list-time{font-size:10px;font-weight:850;color:rgba(255,255,255,.45);white-space:nowrap;}
.jf-notif-list-msg{margin-top:4px;font-size:12px;line-height:1.34;color:rgba(255,255,255,.72);font-weight:650;overflow-wrap:anywhere;}
.jf-notif-empty,
.jf-notif-loading{
    padding:24px 14px;
    text-align:center;
    color:rgba(255,255,255,.62);
    font-size:13px;
    font-weight:750;
}
body:not(.dark) .jf-notif-panel{
    background:linear-gradient(180deg, rgba(255,255,255,.98), rgba(248,248,248,.98));
    color:#171717;
    border-color:rgba(17,24,39,.12);
    box-shadow:0 28px 74px rgba(17,24,39,.18);
}
body:not(.dark) .jf-notif-panel-head{border-bottom-color:rgba(17,24,39,.10);}
body:not(.dark) .jf-notif-panel-title strong{color:#171717;}
body:not(.dark) .jf-notif-panel-title small,
body:not(.dark) .jf-notif-list-time,
body:not(.dark) .jf-notif-list-msg,
body:not(.dark) .jf-notif-empty,
body:not(.dark) .jf-notif-loading{color:rgba(23,23,23,.62);}
body:not(.dark) .jf-notif-panel-close{background:rgba(17,24,39,.07);color:#171717;}
body:not(.dark) .jf-notif-list-item{background:#fff;border-color:rgba(17,24,39,.10);}
body:not(.dark) .jf-notif-list-title{color:#171717;}
.apolo-notif-wrap{
    position:fixed;
    right:22px;
    top:22px;
    z-index:999999;
    display:grid;
    gap:10px;
    width:min(390px, calc(100vw - 32px));
    pointer-events:none;
}
.apolo-notif-card{
    pointer-events:auto;
    border-radius:20px;
    border:1px solid rgba(255,255,255,.10);
    background:radial-gradient(circle at top left, rgba(34,197,94,.16), transparent 36%),linear-gradient(180deg, rgba(24,24,24,.98), rgba(12,12,12,.97));
    box-shadow:0 26px 74px rgba(0,0,0,.40);
    color:#fff;
    padding:15px 16px;
    display:grid;
    grid-template-columns:48px minmax(0,1fr);
    gap:12px;
    align-items:center;
    transform:translateX(18px);
    opacity:0;
    animation:apoloNotifInSinoV2 .30s ease forwards;
    overflow:hidden;
    position:relative;
}
.apolo-notif-icon{position:relative;z-index:1;width:48px;height:48px;border-radius:999px;display:grid;place-items:center;background:linear-gradient(180deg, #28d76b, #16a34a);box-shadow:0 12px 28px rgba(34,197,94,.28), inset 0 1px 0 rgba(255,255,255,.22);}
.apolo-notif-icon svg{width:24px;height:24px;fill:none;stroke:#fff;stroke-width:2.7;stroke-linecap:round;stroke-linejoin:round;}
.apolo-notif-body{position:relative;z-index:1;min-width:0;padding-right:14px;}
.apolo-notif-title{margin:0 0 4px;font-family:'Inter', system-ui, sans-serif;font-size:14px;line-height:1.15;font-weight:950;}
.apolo-notif-message{margin:0;color:rgba(255,255,255,.78);font-family:'Inter', system-ui, sans-serif;font-size:12px;line-height:1.38;font-weight:650;}
.apolo-notif-card.apolo-notif-login_failed,.apolo-notif-card.apolo-notif-estoque_zero,.apolo-notif-card.apolo-notif-produto_sem_preco{background:radial-gradient(circle at top left, rgba(239,68,68,.17), transparent 36%),linear-gradient(180deg, rgba(24,24,24,.98), rgba(12,12,12,.97));}
.apolo-notif-card.apolo-notif-login_failed .apolo-notif-icon,.apolo-notif-card.apolo-notif-estoque_zero .apolo-notif-icon,.apolo-notif-card.apolo-notif-produto_sem_preco .apolo-notif-icon{background:linear-gradient(180deg, #f87171, #dc2626);box-shadow:0 12px 28px rgba(239,68,68,.28), inset 0 1px 0 rgba(255,255,255,.22);}
.apolo-notif-card.apolo-notif-produto .apolo-notif-icon,.apolo-notif-card.apolo-notif-categoria .apolo-notif-icon,.apolo-notif-card.apolo-notif-estoque_baixo .apolo-notif-icon,.apolo-notif-card.apolo-notif-meta_vendas .apolo-notif-icon,.apolo-notif-card.apolo-notif-desconto .apolo-notif-icon{background:linear-gradient(180deg, #ffca2c, #e0a000);box-shadow:0 12px 28px rgba(255,184,0,.26), inset 0 1px 0 rgba(255,255,255,.22);}
.apolo-notif-card.apolo-notif-usuario_online .apolo-notif-icon,.apolo-notif-card.apolo-notif-usuario_offline .apolo-notif-icon,.apolo-notif-card.apolo-notif-resumo_dia .apolo-notif-icon{background:linear-gradient(180deg, #60a5fa, #2563eb);box-shadow:0 12px 28px rgba(37,99,235,.25), inset 0 1px 0 rgba(255,255,255,.22);}
.apolo-notif-close{position:absolute;top:8px;right:10px;z-index:2;border:0;background:transparent;color:rgba(255,255,255,.58);font-size:18px;line-height:1;cursor:pointer;}
@keyframes apoloNotifInSinoV2{to{transform:translateX(0);opacity:1;}}
@keyframes apoloNotifOutSinoV2{to{transform:translateX(18px);opacity:0;}}
@media(max-width:600px){.apolo-notif-wrap{right:16px;left:16px;width:auto;}.jf-notif-panel{right:16px;left:16px;width:auto;top:82px;}}
</style>

<script id="apolo-notificacoes-sino-v2-script">
(function(){
    if (window.__apoloNotificacoesSinoV2) return;
    window.__apoloNotificacoesSinoV2 = true;

    var MAX_POPUPS = 5;
    var MAX_LISTA = 10;
    var pollingAtivo = false;
    var painelAberto = false;
    var storageKey = 'jf_notificacoes_vistas_v2_' + location.host;
    var vistos = carregarVistos();

    function carregarVistos(){
        try {
            var raw = localStorage.getItem(storageKey);
            var data = raw ? JSON.parse(raw) : {};
            return data && typeof data === 'object' ? data : {};
        } catch(e) {
            return {};
        }
    }

    function salvarVistos(){
        try {
            var ids = Object.keys(vistos);
            if (ids.length > 240) {
                ids.sort(function(a,b){ return (vistos[b] || 0) - (vistos[a] || 0); });
                var novo = {};
                ids.slice(0,190).forEach(function(id){ novo[id] = vistos[id]; });
                vistos = novo;
            }
            localStorage.setItem(storageKey, JSON.stringify(vistos));
        } catch(e) {}
    }

    function hashTexto(txt){
        txt = String(txt || '');
        var h = 0;
        for (var i = 0; i < txt.length; i++) {
            h = ((h << 5) - h) + txt.charCodeAt(i);
            h |= 0;
        }
        return 'h' + Math.abs(h);
    }

    function notifId(n){
        if (!n) return '';
        if (n.id) return String(n.id);
        return hashTexto([n.ts || '', n.type || '', n.title || '', n.message || ''].join('|'));
    }

    function jaVisto(n){
        var id = notifId(n);
        return id !== '' && Object.prototype.hasOwnProperty.call(vistos, id);
    }

    function marcarVisto(n){
        var id = notifId(n);
        if (id === '') return;
        vistos[id] = Date.now();
        salvarVistos();
    }

    function iconSvg(type){
        if (type === 'login_failed' || type === 'estoque_zero' || type === 'produto_sem_preco') {
            return '<svg viewBox="0 0 24 24"><path d="M12 9v4"></path><path d="M12 17h.01"></path><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path></svg>';
        }
        if (type === 'usuario_online' || type === 'usuario_offline') {
            return '<svg viewBox="0 0 24 24"><path d="M20 21a8 8 0 0 0-16 0"></path><circle cx="12" cy="7" r="4"></circle></svg>';
        }
        if (type === 'resumo_dia') {
            return '<svg viewBox="0 0 24 24"><path d="M3 3v18h18"></path><path d="M7 15l4-4 3 3 5-6"></path></svg>';
        }
        return '<svg viewBox="0 0 24 24"><path d="M20 6 9 17l-5-5"></path></svg>';
    }

    function tipoClasse(type){
        if (type === 'login_failed' || type === 'estoque_zero' || type === 'produto_sem_preco') return 'is-danger';
        if (type === 'usuario_online' || type === 'usuario_offline' || type === 'resumo_dia') return 'is-info';
        return 'is-ok';
    }

    function safeType(type){
        return String(type || 'info').replace(/[^a-zA-Z0-9_\-]/g, '');
    }

    function wrap(){
        var el = document.getElementById('apoloNotifWrap');
        if (el) return el;

        el = document.createElement('div');
        el.id = 'apoloNotifWrap';
        el.className = 'apolo-notif-wrap';
        document.body.appendChild(el);
        return el;
    }

    function limitarCards(){
        var el = wrap();
        while (el.children.length > MAX_POPUPS) {
            el.removeChild(el.lastElementChild);
        }
    }

    function remover(card){
        if (!card || card.dataset.saindo === '1') return;
        card.dataset.saindo = '1';
        card.style.animation = 'apoloNotifOutSinoV2 .22s ease forwards';
        setTimeout(function(){
            if (card.parentNode) card.parentNode.removeChild(card);
        }, 240);
    }

    function mostrarPopup(n){
        if (!n || !n.title) return;
        if (jaVisto(n)) return;

        marcarVisto(n);

        var card = document.createElement('div');
        var type = safeType(n.type);

        card.className = 'apolo-notif-card apolo-notif-' + type;
        card.innerHTML =
            '<button type="button" class="apolo-notif-close" aria-label="Fechar">×</button>' +
            '<div class="apolo-notif-icon">' + iconSvg(type) + '</div>' +
            '<div class="apolo-notif-body">' +
                '<h3 class="apolo-notif-title"></h3>' +
                '<p class="apolo-notif-message"></p>' +
            '</div>';

        card.querySelector('.apolo-notif-title').textContent = n.title || '';
        card.querySelector('.apolo-notif-message').textContent = n.message || '';
        card.querySelector('.apolo-notif-close').addEventListener('click', function(){ remover(card); });

        wrap().prepend(card);
        limitarCards();

        setTimeout(function(){
            remover(card);
        }, type === 'login_failed' ? 8000 : 5600);
    }

    function garantirBotaoSino(){
        var btn = document.getElementById('jfNotifBellBtn');
        if (btn) return btn;

        var sair = document.querySelector('a.jf-sair') || document.querySelector('a[href*="auth/logout"]');
        var nav = sair ? sair.parentNode : (document.querySelector('nav.jf-nav') || document.querySelector('header.jf-topbar'));
        if (!nav) return null;

        btn = document.createElement('button');
        btn.id = 'jfNotifBellBtn';
        btn.type = 'button';
        btn.className = 'jf-notif-bell-btn';
        btn.title = 'Notificações';
        btn.setAttribute('aria-label', 'Notificações');
        btn.innerHTML = '<span class="jf-notif-bell-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg></span><span id="jfNotifBellBadge" class="jf-notif-bell-badge" hidden>0</span>';

        if (sair && sair.parentNode) {
            sair.parentNode.insertBefore(btn, sair);
        } else {
            nav.appendChild(btn);
        }

        return btn;
    }

    function painel(){
        var el = document.getElementById('jfNotifPanel');
        if (el) return el;

        el = document.createElement('section');
        el.id = 'jfNotifPanel';
        el.className = 'jf-notif-panel';
        el.setAttribute('aria-label', 'Lista de notificações');
        el.innerHTML =
            '<div class="jf-notif-panel-head">' +
                '<div class="jf-notif-panel-title">' +
                    '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg>' +
                    '<div><strong>Notificações</strong><small>10 mais recentes</small></div>' +
                '</div>' +
                '<button type="button" class="jf-notif-panel-close" aria-label="Fechar">×</button>' +
            '</div>' +
            '<div class="jf-notif-panel-body"><div class="jf-notif-loading">Carregando notificações...</div></div>';

        document.body.appendChild(el);
        el.querySelector('.jf-notif-panel-close').addEventListener('click', fecharPainel);
        return el;
    }

    function abrirPainel(){
        var p = painel();
        var btn = garantirBotaoSino();
        painelAberto = true;
        p.classList.add('jf-notif-panel-open');
        if (btn) btn.classList.add('jf-notif-bell-active');
        carregarLista();
    }

    function fecharPainel(){
        var p = document.getElementById('jfNotifPanel');
        var btn = document.getElementById('jfNotifBellBtn');
        painelAberto = false;
        if (p) p.classList.remove('jf-notif-panel-open');
        if (btn) btn.classList.remove('jf-notif-bell-active');
    }

    function alternarPainel(){
        if (painelAberto) fecharPainel();
        else abrirPainel();
    }

    function endpointPopupUrl(){
        var url = new URL(window.location.href);
        url.searchParams.set('apolo_notificacoes', '1');
        url.searchParams.delete('apolo_notificacoes_lista');
        url.searchParams.set('_', String(Date.now()));
        return url.toString();
    }

    function endpointListaUrl(){
        var url = new URL(window.location.href);
        url.searchParams.set('apolo_notificacoes_lista', '1');
        url.searchParams.delete('apolo_notificacoes');
        url.searchParams.set('_', String(Date.now()));
        return url.toString();
    }

    function formatarTempo(ts){
        ts = parseInt(ts, 10) || 0;
        if (ts <= 0) return '';
        var d = new Date(ts * 1000);
        return d.toLocaleString('pt-BR', {day:'2-digit', month:'2-digit', hour:'2-digit', minute:'2-digit'});
    }

    function renderLista(items){
        var p = painel();
        var body = p.querySelector('.jf-notif-panel-body');
        if (!body) return;

        if (!Array.isArray(items) || items.length === 0) {
            body.innerHTML = '<div class="jf-notif-empty">Nenhuma notificação encontrada.</div>';
            return;
        }

        body.innerHTML = '';
        items.slice(0, MAX_LISTA).forEach(function(n){
            var type = safeType(n.type);
            var item = document.createElement('article');
            item.className = 'jf-notif-list-item ' + tipoClasse(type);
            item.innerHTML =
                '<div class="jf-notif-list-icon">' + iconSvg(type) + '</div>' +
                '<div class="jf-notif-list-content">' +
                    '<div class="jf-notif-list-top">' +
                        '<div class="jf-notif-list-title"></div>' +
                        '<div class="jf-notif-list-time"></div>' +
                    '</div>' +
                    '<div class="jf-notif-list-msg"></div>' +
                '</div>';
            item.querySelector('.jf-notif-list-title').textContent = n.title || 'Notificação';
            item.querySelector('.jf-notif-list-time').textContent = formatarTempo(n.ts);
            item.querySelector('.jf-notif-list-msg').textContent = n.message || '';
            body.appendChild(item);
        });
    }

    function carregarLista(){
        var p = painel();
        var body = p.querySelector('.jf-notif-panel-body');
        if (body) body.innerHTML = '<div class="jf-notif-loading">Carregando notificações...</div>';

        fetch(endpointListaUrl(), {
            method:'GET',
            credentials:'same-origin',
            cache:'no-store',
            headers:{'Accept':'application/json'}
        })
        .then(function(r){ return r.json(); })
        .then(function(data){
            if (!data || !data.ok || !Array.isArray(data.notifications)) {
                renderLista([]);
                return;
            }
            renderLista(data.notifications.slice(0, MAX_LISTA));
        })
        .catch(function(){
            if (body) body.innerHTML = '<div class="jf-notif-empty">Não foi possível carregar as notificações.</div>';
        });
    }

    function poll(){
        if (pollingAtivo) return;
        pollingAtivo = true;

        fetch(endpointPopupUrl(), {
            method:'GET',
            credentials:'same-origin',
            cache:'no-store',
            headers:{'Accept':'application/json'}
        })
        .then(function(r){ return r.json(); })
        .then(function(data){
            if (!data || !data.ok || !Array.isArray(data.notifications)) return;

            var lista = data.notifications
                .filter(function(n){ return !jaVisto(n); })
                .slice(-MAX_POPUPS);

            lista.forEach(mostrarPopup);
        })
        .catch(function(){})
        .finally(function(){ pollingAtivo = false; });
    }

    document.addEventListener('DOMContentLoaded', function(){
        var btn = garantirBotaoSino();
        if (btn) btn.addEventListener('click', function(ev){ ev.preventDefault(); ev.stopPropagation(); alternarPainel(); });

        document.addEventListener('click', function(ev){
            if (!painelAberto) return;
            var p = document.getElementById('jfNotifPanel');
            var b = document.getElementById('jfNotifBellBtn');
            if (p && p.contains(ev.target)) return;
            if (b && b.contains(ev.target)) return;
            fecharPainel();
        });

        poll();
        setInterval(poll, 12000);
    });
})();
</script>
<!-- APOLO_NOTIFICACOES_SINO_V2_END -->

</body>
</html>