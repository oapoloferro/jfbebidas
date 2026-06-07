<?php
$msg = $msg ?? "";
$erros = $erros ?? [];
$user = $user ?? null;

if (!function_exists("jfContaSvg")) {
    function jfContaSvg($nome) {
        $icons = [
            "usuario" => '<path d="M20 21a8 8 0 0 0-16 0"></path><circle cx="12" cy="7" r="4"></circle>',
            "id" => '<rect x="4" y="4" width="16" height="16" rx="3"></rect><path d="M8 9h8"></path><path d="M8 13h5"></path><path d="M8 17h8"></path>',
            "nome" => '<path d="M20 21a8 8 0 0 0-16 0"></path><circle cx="12" cy="7" r="4"></circle>',
            "email" => '<rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m3 7 9 6 9-6"></path>',
            "nivel" => '<path d="M12 2 4 5v6c0 5 3.5 9 8 11 4.5-2 8-6 8-11V5l-8-3z"></path>',
            "ip" => '<rect x="3" y="4" width="18" height="14" rx="2"></rect><path d="M8 20h8"></path><path d="M12 18v2"></path><path d="M7 9h.01"></path><path d="M11 9h.01"></path><path d="M15 9h.01"></path>',
            "tempo" => '<circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path>',
            "calendario" => '<rect x="3" y="4" width="18" height="17" rx="2"></rect><path d="M16 2v4"></path><path d="M8 2v4"></path><path d="M3 10h18"></path>',
            "chave" => '<circle cx="7.5" cy="14.5" r="3.5"></circle><path d="m10 12 8-8"></path><path d="m15 7 2 2"></path><path d="m13 9 2 2"></path>',
            "senha" => '<rect x="4" y="10" width="16" height="10" rx="2"></rect><path d="M8 10V7a4 4 0 0 1 8 0v3"></path>',
            "check" => '<path d="M20 6 9 17l-5-5"></path>',
        ];
        $path = $icons[$nome] ?? $icons["usuario"];
        return '<span class="jf-conta-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">' . $path . '</svg></span>';
    }
}

require_once APP_PATH . "/app/views/partials/topo.php";
?>

<style id="jf-conta-restaurada">
.conta-page-final{display:grid;gap:18px;animation:jfContaIn .24s ease-out both}
@keyframes jfContaIn{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
.jf-conta-ico{display:inline-flex;align-items:center;justify-content:center;width:18px;height:18px;min-width:18px;color:var(--primary)}
.jf-conta-ico svg{width:100%;height:100%;display:block}
.conta-hero-final{border:1px solid var(--cb);border-radius:24px;padding:22px;background:radial-gradient(circle at top right,rgba(255,184,0,.13),transparent 34%),linear-gradient(180deg,var(--cd),var(--bg2));box-shadow:0 16px 42px var(--sh);display:grid;grid-template-columns:58px minmax(0,1fr) auto;gap:16px;align-items:center}
.conta-hero-icon{width:58px;height:58px;border-radius:18px;background:var(--gold-grad);color:#111;display:inline-flex;align-items:center;justify-content:center;box-shadow:0 14px 30px rgba(255,184,0,.20)}
.conta-hero-icon .jf-conta-ico{color:#111;width:28px;height:28px}
.conta-hero-final h1{margin:0;font-size:25px;line-height:1;font-weight:950;color:var(--tx);letter-spacing:-.03em}
.conta-hero-final p{margin:8px 0 0;color:var(--tx-soft);font-size:13px;font-weight:650;line-height:1.45}
.conta-badge-final{display:inline-flex;align-items:center;gap:8px;min-height:34px;padding:0 12px;border-radius:999px;border:1px solid rgba(255,184,0,.32);background:rgba(255,184,0,.09);font-size:11px;font-weight:900;color:var(--tx);text-transform:uppercase}
.conta-grid-final{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:14px}
.conta-card-final{border:1px solid var(--cb);border-radius:18px;padding:18px;background:var(--cd);box-shadow:0 10px 28px var(--sh);display:grid;grid-template-columns:42px minmax(0,1fr);gap:14px;align-items:center;min-width:0;transition:.18s ease}
.conta-card-final:hover{transform:translateY(-2px);border-color:rgba(255,184,0,.45)}
.conta-card-icon{width:42px;height:42px;border-radius:14px;display:inline-flex;align-items:center;justify-content:center;background:rgba(255,184,0,.10);border:1px solid rgba(255,184,0,.28)}
.conta-card-icon .jf-conta-ico{width:20px;height:20px}
.conta-card-final small{display:block;color:var(--tx-soft);font-size:10px;font-weight:900;text-transform:uppercase;letter-spacing:.05em;margin-bottom:5px}
.conta-card-final strong{display:block;color:var(--tx);font-size:18px;line-height:1.18;font-weight:900;word-break:break-word}
.conta-form-panel{border:1px solid var(--cb);border-radius:22px;background:var(--cd);box-shadow:0 14px 38px var(--sh);padding:22px}
.conta-form-title{display:flex;align-items:center;gap:10px;padding-bottom:16px;margin-bottom:18px;border-bottom:1px solid var(--cb)}
.conta-form-title h2{margin:0;font-size:16px;color:var(--tx);font-weight:950;text-transform:uppercase;letter-spacing:.03em}
.conta-form-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}
.conta-field.full{grid-column:1/-1}
.conta-field label{display:flex!important;align-items:center!important;gap:8px!important;margin:0 0 8px!important;color:var(--tx-soft)!important;font-size:10px!important;font-weight:900!important;text-transform:uppercase!important;letter-spacing:.06em!important}
.conta-field input{width:100%!important;height:46px!important;margin:0!important;border-radius:14px!important;border:1px solid var(--ir)!important;background:var(--ib)!important;color:var(--it)!important;font:inherit!important;font-size:13px!important;font-weight:700!important;padding:0 14px!important}
.conta-actions-final{display:flex;justify-content:flex-end;margin-top:18px}
.conta-save-btn{width:auto!important;min-width:190px!important;height:46px!important;margin:0!important;border-radius:14px!important;border:0!important;background:var(--gold-grad)!important;color:#111!important;font-size:12px!important;font-weight:950!important;text-transform:uppercase!important;letter-spacing:.04em!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:8px!important}
.conta-save-btn .jf-conta-ico{color:#111!important;width:15px!important;height:15px!important}
body:not(.dark) .conta-hero-final,body:not(.dark) .conta-card-final,body:not(.dark) .conta-form-panel{border-color:rgba(20,20,20,.13)!important;box-shadow:0 14px 34px rgba(0,0,0,.065)!important}
@media(max-width:860px){.conta-hero-final{grid-template-columns:52px minmax(0,1fr)}.conta-badge-final{grid-column:1/-1;width:fit-content}.conta-form-grid{grid-template-columns:1fr}}
@media(max-width:620px){.conta-hero-final{border-radius:18px}.conta-card-final{border-radius:16px}.conta-actions-final{justify-content:stretch}.conta-save-btn{width:100%!important}}
</style>

<div class="conta-page-final">
    <?php echo exibirMensagem($msg); ?>
    <?php echo exibirErros($erros); ?>

    <section class="apolo-page-hero apolo-page-hero-conta">
    <div class="apolo-page-hero-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21a8 8 0 0 0-16 0"></path><circle cx="12" cy="7" r="4"></circle></svg>
    </div>
    <div class="apolo-page-hero-content">
        <span class="apolo-page-hero-kicker">Painel administrativo</span>
        <h1>Minha Conta</h1>
        <p>Dados do usuário conectado, sessão atual e informações de acesso.</p>
    </div>
</section>
<div class="apolo-header-substituido"><section class="conta-hero-final">
        <div class="conta-hero-icon"><?php echo jfContaSvg("usuario"); ?></div>
        <div>
            <h1>Minha Conta</h1>
            <p>Dados da sessão, perfil de acesso e alteração de senha.</p>
        </div>
        <div class="conta-badge-final"><?php echo jfContaSvg("nivel"); ?> <?php echo htmlspecialchars(Auth::tipoLabel(), ENT_QUOTES, "UTF-8"); ?></div>
    </section></div>

    <section class="conta-grid-final">
        <div class="conta-card-final"><div class="conta-card-icon"><?php echo jfContaSvg("id"); ?></div><div><small>ID</small><strong><?php echo (int)Auth::id(); ?></strong></div></div>
        <div class="conta-card-final"><div class="conta-card-icon"><?php echo jfContaSvg("nome"); ?></div><div><small>Nome</small><strong><?php echo htmlspecialchars(Auth::nome(), ENT_QUOTES, "UTF-8"); ?></strong></div></div>
        <div class="conta-card-final"><div class="conta-card-icon"><?php echo jfContaSvg("email"); ?></div><div><small>Email</small><strong><?php echo htmlspecialchars(Auth::email(), ENT_QUOTES, "UTF-8"); ?></strong></div></div>
        <div class="conta-card-final"><div class="conta-card-icon"><?php echo jfContaSvg("nivel"); ?></div><div><small>Nível</small><strong><?php echo htmlspecialchars(Auth::tipoLabel(), ENT_QUOTES, "UTF-8"); ?></strong></div></div>
        <div class="conta-card-final"><div class="conta-card-icon"><?php echo jfContaSvg("ip"); ?></div><div><small>IP da sessão</small><strong><?php echo htmlspecialchars(Auth::ip(), ENT_QUOTES, "UTF-8"); ?></strong></div></div>
        <div class="conta-card-final"><div class="conta-card-icon"><?php echo jfContaSvg("tempo"); ?></div><div><small>Tempo conectado</small><strong><?php echo Auth::tempoSessao(); ?> min</strong></div></div>
        <?php if ($user): ?>
            <div class="conta-card-final"><div class="conta-card-icon"><?php echo jfContaSvg("calendario"); ?></div><div><small>Membro desde</small><strong><?php echo date("d/m/Y", strtotime($user["created_at"])); ?></strong></div></div>
        <?php endif; ?>
    </section>

    <section class="conta-form-panel">
        <div class="conta-form-title">
            <?php echo jfContaSvg("chave"); ?>
            <h2>Trocar senha</h2>
        </div>

        <form method="POST" action="<?php echo linkRota("usuario", "minhaConta"); ?>">
            <?php echo campoCsrf(); ?>

            <div class="conta-form-grid">
                <div class="conta-field full">
                    <label><?php echo jfContaSvg("senha"); ?> Senha atual</label>
                    <input type="password" name="senha_atual" required autocomplete="current-password">
                </div>

                <div class="conta-field">
                    <label><?php echo jfContaSvg("chave"); ?> Nova senha</label>
                    <input type="password" name="nova_senha" required minlength="6" autocomplete="new-password">
                </div>

                <div class="conta-field">
                    <label><?php echo jfContaSvg("check"); ?> Confirmar senha</label>
                    <input type="password" name="confirmar_senha" required minlength="6" autocomplete="new-password">
                </div>
            </div>

            <div class="conta-actions-final">
                <button type="submit" class="conta-save-btn"><?php echo jfContaSvg("check"); ?> Salvar nova senha</button>
            </div>
        </form>
    </section>
</div>


<!-- APOLO_MINHA_CONTA_CARDS_START -->
<style id="apolo-minha-conta-cards-style">
/* =========================================================
   APOLO - Minha Conta: cards organizados + ícones
   Apenas visual. Não altera lógica.
   ========================================================= */

/* Página/hero da conta */
.conta-page-final{
    display:grid!important;
    gap:18px!important;
}

.conta-hero-final{
    padding:22px 24px!important;
    border-radius:24px!important;
}

.conta-hero-final h1{
    font-size:24px!important;
    line-height:1.08!important;
    letter-spacing:-.03em!important;
}

.conta-hero-final p{
    font-size:12px!important;
    line-height:1.42!important;
    font-weight:650!important;
    max-width:760px!important;
}

/* Grade dos cards da conta */
.conta-grid-final,
.cds.jf-metric-grid{
    display:grid!important;
    grid-template-columns:repeat(auto-fit, minmax(260px, 1fr))!important;
    gap:14px!important;
    align-items:stretch!important;
}

/* Cards novos e fallback dos cards antigos */
.conta-card-final,
.cds.jf-metric-grid .jf-metric-card,
.cds.jf-metric-grid .cd{
    position:relative!important;
    display:grid!important;
    grid-template-columns:42px minmax(0,1fr)!important;
    grid-template-rows:auto auto!important;
    column-gap:13px!important;
    row-gap:2px!important;
    align-items:center!important;
    min-height:88px!important;
    padding:17px 18px!important;
    border-radius:18px!important;
    border:1px solid rgba(255,255,255,.09)!important;
    background:
        radial-gradient(circle at top right, rgba(255,184,0,.07), transparent 35%),
        linear-gradient(180deg, rgba(255,255,255,.035), rgba(255,255,255,.014)),
        var(--cd)!important;
    box-shadow:0 12px 32px rgba(0,0,0,.17)!important;
    overflow:hidden!important;
}

body:not(.dark) .conta-card-final,
body:not(.dark) .cds.jf-metric-grid .jf-metric-card,
body:not(.dark) .cds.jf-metric-grid .cd{
    border-color:rgba(17,24,39,.12)!important;
    background:
        radial-gradient(circle at top right, rgba(255,184,0,.11), transparent 35%),
        linear-gradient(180deg, rgba(255,255,255,.99), rgba(248,248,248,.96))!important;
    box-shadow:0 14px 34px rgba(17,24,39,.07)!important;
}

/* Ícones */
.conta-card-icon,
.cds.jf-metric-grid .jf-card-icon,
.apolo-conta-card-icon{
    grid-column:1!important;
    grid-row:1 / span 2!important;
    align-self:center!important;
    justify-self:center!important;
    width:42px!important;
    height:42px!important;
    min-width:42px!important;
    min-height:42px!important;
    border-radius:14px!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    color:var(--primary)!important;
    background:rgba(255,184,0,.085)!important;
    border:1px solid rgba(255,184,0,.34)!important;
    box-shadow:inset 0 1px 0 rgba(255,255,255,.05)!important;
}

body:not(.dark) .conta-card-icon,
body:not(.dark) .cds.jf-metric-grid .jf-card-icon,
body:not(.dark) .apolo-conta-card-icon{
    background:rgba(255,184,0,.105)!important;
    border-color:rgba(255,184,0,.40)!important;
    color:#d49400!important;
}

.conta-card-icon svg,
.cds.jf-metric-grid .jf-card-icon svg,
.apolo-conta-card-icon svg{
    width:20px!important;
    height:20px!important;
    display:block!important;
    stroke:currentColor!important;
}

/* Organização título/dado */
.conta-card-final > div:last-child,
.cds.jf-metric-grid .jf-metric-card > div:last-child,
.cds.jf-metric-grid .cd > div:last-child{
    grid-column:2!important;
    grid-row:1 / span 2!important;
    min-width:0!important;
    align-self:center!important;
    display:grid!important;
    gap:4px!important;
}

/* Labels */
.conta-card-final small,
.conta-card-final .cd-l,
.cds.jf-metric-grid .cd-l,
.cds.jf-metric-grid small{
    display:block!important;
    margin:0!important;
    padding:0!important;
    color:var(--tx-soft)!important;
    font-size:10px!important;
    line-height:1.05!important;
    font-weight:950!important;
    letter-spacing:.055em!important;
    text-transform:uppercase!important;
}

/* Dados: fonte um pouco maior */
.conta-card-final strong,
.conta-card-final .cd-v,
.cds.jf-metric-grid .cd-v,
.cds.jf-metric-grid strong{
    display:block!important;
    margin:0!important;
    padding:0!important;
    color:var(--tx)!important;
    font-size:17px!important;
    line-height:1.18!important;
    font-weight:950!important;
    letter-spacing:-.012em!important;
    word-break:break-word!important;
}

body.dark .conta-card-final strong,
body.dark .conta-card-final .cd-v,
body.dark .cds.jf-metric-grid .cd-v,
body.dark .cds.jf-metric-grid strong{
    color:#F4F4F5!important;
}

/* Ajustes específicos para valores longos */
.apolo-conta-box-email strong,
.apolo-conta-box-email .cd-v,
.apolo-conta-box-ip strong,
.apolo-conta-box-ip .cd-v{
    font-size:15.5px!important;
    line-height:1.2!important;
}

.apolo-conta-box-membro strong,
.apolo-conta-box-membro .cd-v,
.apolo-conta-box-tempo strong,
.apolo-conta-box-tempo .cd-v{
    font-size:16.5px!important;
}

/* Painel trocar senha fica mais consistente com os cards */
.conta-form-panel,
.bx{
    border-radius:22px!important;
}

.conta-form-title h2,
.bx h2{
    font-size:14px!important;
    line-height:1.2!important;
}

/* Responsivo */
@media(max-width:700px){
    .conta-grid-final,
    .cds.jf-metric-grid{
        grid-template-columns:1fr!important;
        gap:12px!important;
    }

    .conta-card-final,
    .cds.jf-metric-grid .jf-metric-card,
    .cds.jf-metric-grid .cd{
        min-height:82px!important;
        padding:15px 16px!important;
        grid-template-columns:40px minmax(0,1fr)!important;
    }

    .conta-card-icon,
    .cds.jf-metric-grid .jf-card-icon,
    .apolo-conta-card-icon{
        width:40px!important;
        height:40px!important;
        min-width:40px!important;
        min-height:40px!important;
    }

    .conta-card-final strong,
    .conta-card-final .cd-v,
    .cds.jf-metric-grid .cd-v,
    .cds.jf-metric-grid strong{
        font-size:16px!important;
    }
}
</style>

<script id="apolo-minha-conta-cards-script">
(function(){
    if (window.__apoloMinhaContaCards) return;
    window.__apoloMinhaContaCards = true;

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
            id: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"></rect><path d="M7 9h10"></path><path d="M7 13h6"></path><path d="M16 17h1"></path></svg>',
            nome: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21a8 8 0 0 0-16 0"></path><circle cx="12" cy="7" r="4"></circle></svg>',
            email: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m3 7 9 6 9-6"></path></svg>',
            nivel: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 4 5v6c0 5 3.5 9 8 11 4.5-2 8-6 8-11V5l-8-3z"></path><path d="m9 12 2 2 4-5"></path></svg>',
            ip: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="5" width="16" height="14" rx="2"></rect><path d="M8 9h8"></path><path d="M8 13h5"></path><path d="M9 19v3"></path><path d="M15 19v3"></path></svg>',
            tempo: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="M12 7v5l3 2"></path></svg>',
            calendario: '<svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="17" rx="2"></rect><path d="M16 2v4"></path><path d="M8 2v4"></path><path d="M3 10h18"></path></svg>'
        };

        return icons[name] || icons.id;
    }

    function iconFor(label){
        label = norm(label);

        if (label === 'id') return 'id';
        if (label === 'nome') return 'nome';
        if (label === 'email') return 'email';
        if (label === 'nivel' || label === 'nível') return 'nivel';
        if (label === 'ip da sessao' || label === 'ip da sessão') return 'ip';
        if (label === 'tempo conectado') return 'tempo';
        if (label === 'membro desde') return 'calendario';

        return null;
    }

    function classFor(label){
        label = norm(label);

        if (label === 'id') return 'apolo-conta-box-id';
        if (label === 'nome') return 'apolo-conta-box-nome';
        if (label === 'email') return 'apolo-conta-box-email';
        if (label === 'nivel' || label === 'nível') return 'apolo-conta-box-nivel';
        if (label === 'ip da sessao' || label === 'ip da sessão') return 'apolo-conta-box-ip';
        if (label === 'tempo conectado') return 'apolo-conta-box-tempo';
        if (label === 'membro desde') return 'apolo-conta-box-membro';

        return '';
    }

    function cardLabel(card){
        var label = card.querySelector('small, .cd-l');
        return label ? label.textContent : '';
    }

    function aplicar(){
        var cards = Array.prototype.slice.call(document.querySelectorAll('.conta-card-final, .cds.jf-metric-grid .jf-metric-card, .cds.jf-metric-grid .cd'));

        cards.forEach(function(card){
            var label = cardLabel(card);
            var iconName = iconFor(label);
            var cls = classFor(label);

            if (cls) {
                card.classList.add(cls);
            }

            if (!iconName) return;

            var existingIcon = card.querySelector('.conta-card-icon, .jf-card-icon, .apolo-conta-card-icon');

            if (!existingIcon) {
                var icon = document.createElement('div');
                icon.className = 'apolo-conta-card-icon';
                icon.setAttribute('aria-hidden', 'true');
                icon.innerHTML = svg(iconName);
                card.insertBefore(icon, card.firstChild);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', aplicar);
    setTimeout(aplicar, 100);
    setTimeout(aplicar, 500);
})();
</script>
<!-- APOLO_MINHA_CONTA_CARDS_END -->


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