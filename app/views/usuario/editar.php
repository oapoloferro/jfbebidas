<?php
$user = isset($user) && is_array($user) ? $user : []; $user = array_merge([ "id" => 0, "nome" => "", "email" => "", "tipo" => "vendedor",
], $user); $erros = isset($erros) && is_array($erros) ? $erros : [];
$msg = $msg ?? ""; $tipoAtual = $user["tipo"] ?? "vendedor";
if ($tipoAtual === "usuario") { $tipoAtual = "vendedor";
} require_once APP_PATH. "/app/views/partials/topo.php";
?>
<style>







</style>
 <div class="bx jf-form-card"> <h2 class="jf-page-title"> <?php echo function_exists("icone") ? icone("usuarios", 18) : ""; ?> Editar Usuário <small>Atualize os dados do usuário e mantenha o controle correto de permissões.</small> </h2> <?php echo exibirMensagem($msg); ?> <?php echo exibirErros($erros); ?> <form method="POST" action="<?php echo linkRota("usuario", "editar", ["id" => (int)$user["id"]]); ?>"> <?php echo campoCsrf(); ?> <div class="jf-form-grid"> <div> <label class="jf-field-icon"> <?php echo function_exists("icone") ? icone("usuarios", 14) : ""; ?> Nome </label> <input type="text" name="nome" value="<?php echo htmlspecialchars((string)$user["nome"], ENT_QUOTES, "UTF-8"); ?>" required > </div> <div> <label class="jf-field-icon"> <?php echo function_exists("icone") ? icone("info", 14) : ""; ?> Email </label> <input type="email" name="email" value="<?php echo htmlspecialchars((string)$user["email"], ENT_QUOTES, "UTF-8"); ?>" required > </div> <div> <label class="jf-field-icon"> <?php echo function_exists("icone") ? icone("chave", 14) : ""; ?> Nova Senha </label> <input type="password" name="senha" minlength="6" placeholder="Deixe em branco para manter"> <span class="jf-help">Preencha apenas se quiser alterar a senha deste usuário.</span> </div> <div> <label class="jf-field-icon"> <?php echo function_exists("icone") ? icone("escudo", 14) : ""; ?> Tipo de Usuário </label> <select name="tipo" required> <option value="admin" <?php echo $tipoAtual === "admin" ? "selected" : ""; ?>> Administrador </option> <option value="gerente" <?php echo $tipoAtual === "gerente" ? "selected" : ""; ?>> Gerente </option> <option value="vendedor" <?php echo $tipoAtual === "vendedor" ? "selected" : ""; ?>> Vendedor </option> </select> <span class="jf-help"> Administrador controla tudo. Gerente gerencia produtos e categorias. Vendedor usa o caixa. </span> </div> </div> <div class="jf-actions"> <a href="<?php echo linkRota("usuario", "index"); ?>" class="btn-voltar"> <?php echo function_exists("icone") ? icone("voltar", 14) : ""; ?> Voltar </a> <button type="submit" class="btn-salvar"> <?php echo function_exists("icone") ? icone("salvar", 14) : ""; ?> Salvar </button> </div> </form>
</div> 
<!-- APOLO_USUARIO_EDITAR_DESIGN_START -->
<style id="apolo-usuario-editar-design">
/* =========================================================
   APOLO - Editar Usuário / Equipe: layout corrigido
   Escopo: app/views/usuario/editar.php
   ========================================================= */

.jf-form-card{
    max-width: 980px !important;
    margin: 0 auto 34px !important;
    padding: 28px 30px 30px !important;
    border-radius: 24px !important;
    border: 1px solid rgba(255,255,255,.09) !important;
    border-left: 1px solid rgba(255,184,0,.32) !important;
    background:
        radial-gradient(circle at top right, rgba(255,184,0,.105), transparent 34%),
        linear-gradient(180deg, rgba(255,255,255,.035), rgba(255,255,255,.014)),
        var(--cd) !important;
    box-shadow: 0 24px 70px rgba(0,0,0,.24) !important;
    overflow: hidden !important;
}

body:not(.dark) .jf-form-card{
    border: 1px solid rgba(17,24,39,.12) !important;
    border-left: 4px solid var(--primary) !important;
    background:
        radial-gradient(circle at top right, rgba(255,184,0,.13), transparent 34%),
        linear-gradient(180deg, rgba(255,255,255,.99), rgba(248,248,248,.96)) !important;
    box-shadow: 0 18px 45px rgba(17,24,39,.08) !important;
}

/* Título */
.jf-form-card .jf-page-title{
    display: flex !important;
    align-items: center !important;
    gap: 11px !important;
    margin: 0 0 24px !important;
    padding: 0 0 18px !important;
    border-bottom: 1px solid rgba(255,255,255,.08) !important;
    color: var(--tx) !important;
    font-size: 25px !important;
    line-height: 1.15 !important;
    font-weight: 950 !important;
    text-transform: none !important;
    letter-spacing: -.035em !important;
}

body:not(.dark) .jf-form-card .jf-page-title{
    border-bottom-color: rgba(17,24,39,.11) !important;
}

.jf-form-card .jf-page-title svg{
    width: 24px !important;
    height: 24px !important;
    min-width: 24px !important;
    color: var(--primary) !important;
    stroke: var(--primary) !important;
}

.jf-form-card .jf-page-title small{
    display: block !important;
    margin-left: 2px !important;
    color: var(--tx-soft) !important;
    font-size: 13px !important;
    line-height: 1.35 !important;
    font-weight: 700 !important;
    letter-spacing: 0 !important;
    text-transform: none !important;
}

/* Formulário */
.jf-form-card form{
    display: grid !important;
    gap: 18px !important;
}

.jf-form-card .jf-form-grid{
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 18px !important;
    margin: 0 !important;
}

.jf-form-card .jf-form-grid > div,
.jf-form-card form > div:not(.jf-actions){
    min-width: 0 !important;
}

/* Labels */
.jf-form-card label,
.jf-form-card .jf-field-icon,
.jf-form-card .jf-icon-label{
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    margin: 0 0 8px !important;
    color: var(--tx-soft) !important;
    font-size: 11px !important;
    line-height: 1.1 !important;
    font-weight: 900 !important;
    text-transform: uppercase !important;
    letter-spacing: .045em !important;
}

.jf-form-card label svg,
.jf-form-card .jf-field-icon svg,
.jf-form-card .jf-icon-label svg{
    width: 15px !important;
    height: 15px !important;
    min-width: 15px !important;
    color: var(--primary) !important;
    stroke: currentColor !important;
}

/* Inputs e select */
.jf-form-card input[type="text"],
.jf-form-card input[type="email"],
.jf-form-card input[type="password"],
.jf-form-card select{
    width: 100% !important;
    min-height: 48px !important;
    height: 48px !important;
    margin: 0 !important;
    padding: 0 15px !important;
    border-radius: 15px !important;
    border: 1px solid rgba(255,255,255,.10) !important;
    background: rgba(0,0,0,.26) !important;
    color: var(--tx) !important;
    font-size: 14px !important;
    font-weight: 750 !important;
    outline: none !important;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.035) !important;
    transition: border-color .18s ease, box-shadow .18s ease, background .18s ease !important;
}

body:not(.dark) .jf-form-card input[type="text"],
body:not(.dark) .jf-form-card input[type="email"],
body:not(.dark) .jf-form-card input[type="password"],
body:not(.dark) .jf-form-card select{
    border-color: rgba(17,24,39,.12) !important;
    background: #FFFFFF !important;
    color: #202020 !important;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.80) !important;
}

body.dark .jf-form-card input[type="text"],
body.dark .jf-form-card input[type="email"],
body.dark .jf-form-card input[type="password"],
body.dark .jf-form-card select{
    background: #101010 !important;
    color: #F8FAFC !important;
}

.jf-form-card input:focus,
.jf-form-card select:focus{
    border-color: rgba(255,184,0,.70) !important;
    box-shadow: 0 0 0 4px rgba(255,184,0,.105), inset 0 1px 0 rgba(255,255,255,.035) !important;
}

/* Ajuda da senha */
.jf-form-card small,
.jf-form-card .help,
.jf-form-card .form-help{
    color: var(--tx-soft) !important;
    font-size: 12px !important;
    line-height: 1.4 !important;
    font-weight: 650 !important;
}

.jf-form-card p{
    margin: -4px 0 0 !important;
    color: var(--tx-soft) !important;
    font-size: 13px !important;
    line-height: 1.45 !important;
    font-weight: 700 !important;
}

/* Tipo de usuário */
.jf-form-card select[name="tipo"]{
    cursor: pointer !important;
}

.jf-form-card .jf-user-type-help,
.jf-form-card .jf-role-help{
    padding: 12px 14px !important;
    border-radius: 14px !important;
    border: 1px solid rgba(255,184,0,.22) !important;
    background: rgba(255,184,0,.055) !important;
    color: var(--tx-soft) !important;
}

/* Botões */
.jf-form-card .jf-actions,
.jf-form-card .bt,
.jf-form-card form > div:last-child{
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    gap: 12px !important;
    margin-top: 8px !important;
    flex-wrap: wrap !important;
}

.jf-form-card a,
.jf-form-card .bv{
    min-height: 46px !important;
    padding: 0 18px !important;
    border-radius: 14px !important;
    border: 1px solid rgba(255,255,255,.11) !important;
    background: rgba(255,255,255,.025) !important;
    color: var(--tx) !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 8px !important;
    text-decoration: none !important;
    font-size: 12px !important;
    font-weight: 900 !important;
    text-transform: uppercase !important;
    letter-spacing: .015em !important;
    transition: transform .16s ease, border-color .16s ease, box-shadow .16s ease, background .16s ease !important;
}

body:not(.dark) .jf-form-card a,
body:not(.dark) .jf-form-card .bv{
    border-color: rgba(17,24,39,.13) !important;
    background: #FFFFFF !important;
    color: #202020 !important;
}

.jf-form-card button[type="submit"],
.jf-form-card .bs,
.jf-form-card button{
    width: auto !important;
    min-width: 160px !important;
    min-height: 46px !important;
    height: 46px !important;
    margin: 0 !important;
    padding: 0 22px !important;
    border: 0 !important;
    border-radius: 14px !important;
    background: linear-gradient(180deg, #FFC928 0%, #FFB800 58%, #E0A000 100%) !important;
    color: #111 !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 9px !important;
    font-size: 12px !important;
    font-weight: 950 !important;
    text-transform: uppercase !important;
    letter-spacing: .015em !important;
    box-shadow: 0 14px 28px rgba(255,184,0,.20), inset 0 1px 0 rgba(255,255,255,.24) !important;
    cursor: pointer !important;
    transition: transform .16s ease, box-shadow .16s ease, filter .16s ease !important;
}

.jf-form-card button[type="submit"]:hover,
.jf-form-card .bs:hover,
.jf-form-card a:hover{
    transform: translateY(-2px) !important;
}

.jf-form-card button[type="submit"]:hover{
    filter: brightness(1.03) !important;
    box-shadow: 0 18px 34px rgba(255,184,0,.28), inset 0 1px 0 rgba(255,255,255,.24) !important;
}

.jf-form-card a:hover{
    border-color: rgba(255,184,0,.46) !important;
    box-shadow: 0 10px 24px rgba(0,0,0,.12) !important;
}

/* Corrige botões crus com ícone de disquete/voltar */
.jf-form-card form > a,
.jf-form-card form > button{
    margin-top: 0 !important;
}

/* Alertas */
.jf-form-card .al,
.jf-form-card .al-err,
.jf-form-card .al-ok{
    border-radius: 14px !important;
    padding: 13px 15px !important;
    font-size: 13px !important;
}

/* Responsivo */
@media(max-width: 820px){
    .jf-form-card{
        padding: 24px 20px 22px !important;
        border-radius: 20px !important;
    }

    .jf-form-card .jf-page-title{
        align-items: flex-start !important;
        flex-wrap: wrap !important;
        font-size: 22px !important;
    }

    .jf-form-card .jf-page-title small{
        width: 100% !important;
        margin-left: 0 !important;
    }

    .jf-form-card .jf-form-grid{
        grid-template-columns: 1fr !important;
    }

    .jf-form-card .jf-actions,
    .jf-form-card .bt,
    .jf-form-card form > div:last-child{
        flex-direction: column !important;
        align-items: stretch !important;
    }

    .jf-form-card a,
    .jf-form-card button[type="submit"],
    .jf-form-card .bs,
    .jf-form-card .bv{
        width: 100% !important;
    }
}
</style>
<!-- APOLO_USUARIO_EDITAR_DESIGN_END -->


<!-- APOLO_FONTES_EDITAR_USUARIO_START -->
<style id="apolo-fontes-editar-usuario">
/* =========================================================
   APOLO - Ajuste fino de fontes: Editar Usuário
   Somente tipografia; não altera estrutura/lógica.
   ========================================================= */

/* Título mais proporcional */
.jf-form-card .jf-page-title{
    font-size:22px!important;
    line-height:1.15!important;
    letter-spacing:-.025em!important;
}

.jf-form-card .jf-page-title small{
    font-size:12px!important;
    line-height:1.35!important;
    font-weight:700!important;
}

/* Labels menores e mais limpas */
.jf-form-card label,
.jf-form-card .jf-field-icon,
.jf-form-card .jf-icon-label{
    font-size:10px!important;
    line-height:1.1!important;
    font-weight:900!important;
    letter-spacing:.055em!important;
}

/* Campos menos pesados */
.jf-form-card input[type="text"],
.jf-form-card input[type="email"],
.jf-form-card input[type="password"],
.jf-form-card select{
    font-size:13px!important;
    font-weight:750!important;
    line-height:1.2!important;
}

/* Texto de ajuda da senha e explicação do tipo */
.jf-form-card small,
.jf-form-card .help,
.jf-form-card .form-help,
.jf-form-card p{
    font-size:12px!important;
    line-height:1.35!important;
    font-weight:650!important;
}

/* Texto explicativo do tipo de usuário */
.jf-form-card select + p,
.jf-form-card .jf-user-type-help,
.jf-form-card .jf-role-help{
    font-size:12px!important;
    line-height:1.35!important;
    font-weight:650!important;
    max-width:560px!important;
}

/* Botões proporcionais */
.jf-form-card button[type="submit"],
.jf-form-card .bs,
.jf-form-card button,
.jf-form-card a,
.jf-form-card .bv{
    font-size:11px!important;
    line-height:1!important;
    font-weight:950!important;
}

/* Ícones não brigarem com texto */
.jf-form-card label svg,
.jf-form-card .jf-field-icon svg,
.jf-form-card .jf-icon-label svg{
    width:14px!important;
    height:14px!important;
    min-width:14px!important;
}

/* Responsivo */
@media(max-width:820px){
    .jf-form-card .jf-page-title{
        font-size:20px!important;
    }

    .jf-form-card .jf-page-title small{
        font-size:11.5px!important;
    }

    .jf-form-card input[type="text"],
    .jf-form-card input[type="email"],
    .jf-form-card input[type="password"],
    .jf-form-card select{
        font-size:13px!important;
    }
}
</style>
<!-- APOLO_FONTES_EDITAR_USUARIO_END -->


<!-- APOLO_TEXTO_TIPO_USUARIO_MENOR_START -->
<style id="apolo-texto-tipo-usuario-menor-style">
/* =========================================================
   APOLO - Texto explicativo menor no tipo de usuário
   Frase: Administrador/Gerente/Vendedor
   ========================================================= */

.apolo-texto-tipo-usuario-menor{
    display:block!important;
    margin-top:6px!important;
    max-width:520px!important;
    color:var(--tx-soft)!important;
    font-size:10.5px!important;
    line-height:1.28!important;
    font-weight:650!important;
    letter-spacing:.005em!important;
}

/* Fallback direto para parágrafo após o select de tipo */
.jf-form-card select[name="tipo"] + p,
.jf-form-card select[name="tipo"] + small,
.jf-form-card select[name="tipo"] + div{
    font-size:10.5px!important;
    line-height:1.28!important;
    font-weight:650!important;
    max-width:520px!important;
    color:var(--tx-soft)!important;
}

/* Evita que a frase fique grande por herança de CSS antigo */
body.dark .apolo-texto-tipo-usuario-menor{
    color:rgba(255,255,255,.70)!important;
}

@media(max-width:820px){
    .apolo-texto-tipo-usuario-menor,
    .jf-form-card select[name="tipo"] + p,
    .jf-form-card select[name="tipo"] + small,
    .jf-form-card select[name="tipo"] + div{
        font-size:10px!important;
        line-height:1.25!important;
        max-width:100%!important;
    }
}
</style>

<script id="apolo-texto-tipo-usuario-menor-script">
(function(){
    if (window.__apoloTextoTipoUsuarioMenor) return;
    window.__apoloTextoTipoUsuarioMenor = true;

    function normalizar(s){
        return String(s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function aplicar(){
        var alvo = 'administrador controla tudo. gerente gerencia produtos e categorias. vendedor usa o caixa.';
        var elementos = Array.prototype.slice.call(document.querySelectorAll('.jf-form-card p, .jf-form-card small, .jf-form-card div, .jf-form-card span'));

        elementos.forEach(function(el){
            var texto = normalizar(el.textContent);
            if (texto === alvo || texto.indexOf(alvo) >= 0) {
                el.classList.add('apolo-texto-tipo-usuario-menor');
            }
        });
    }

    document.addEventListener('DOMContentLoaded', aplicar);
    setTimeout(aplicar, 100);
    setTimeout(aplicar, 500);
})();
</script>
<!-- APOLO_TEXTO_TIPO_USUARIO_MENOR_END -->


<!-- APOLO_USUARIO_EDITAR_LAYOUT_FINAL_START -->
<style id="apolo-usuario-editar-layout-final">
/* =========================================================
   APOLO - Layout final: Editar Usuário
   Reorganização visual sem alterar lógica.
   ========================================================= */

/* Card mais proporcional */
.jf-form-card{
    width:min(920px, calc(100vw - 48px))!important;
    max-width:920px!important;
    margin:34px auto 42px!important;
    padding:28px 32px 30px!important;
    border-radius:24px!important;
}

/* Título: separa título e subtítulo sem embolar */
.jf-form-card .jf-page-title{
    display:grid!important;
    grid-template-columns:auto 1fr!important;
    align-items:center!important;
    column-gap:10px!important;
    row-gap:4px!important;
    margin:0 0 24px!important;
    padding:0 0 18px!important;
    font-size:23px!important;
    line-height:1.08!important;
    letter-spacing:-.025em!important;
}

.jf-form-card .jf-page-title > svg,
.jf-form-card .jf-page-title > span:first-child svg{
    grid-row:1 / span 2!important;
}

.jf-form-card .jf-page-title small{
    grid-column:2!important;
    display:block!important;
    margin:0!important;
    max-width:680px!important;
    font-size:11.5px!important;
    line-height:1.35!important;
    font-weight:700!important;
    color:var(--tx-soft)!important;
    letter-spacing:0!important;
}

/* Grade do formulário */
.jf-form-card .jf-form-grid{
    display:grid!important;
    grid-template-columns:repeat(2, minmax(260px, 1fr))!important;
    gap:18px 22px!important;
    align-items:start!important;
    margin:0!important;
}

.jf-form-card .jf-form-grid > div{
    min-width:0!important;
    width:100%!important;
}

/* Campos ocupam a largura certa */
.jf-form-card input[type="text"],
.jf-form-card input[type="email"],
.jf-form-card input[type="password"],
.jf-form-card select{
    width:100%!important;
    max-width:none!important;
    min-height:47px!important;
    height:47px!important;
    padding:0 15px!important;
    font-size:13px!important;
    line-height:1.2!important;
    font-weight:760!important;
}

/* Labels mais discretas */
.jf-form-card label,
.jf-form-card .jf-field-icon,
.jf-form-card .jf-icon-label{
    margin:0 0 8px!important;
    font-size:10px!important;
    line-height:1.1!important;
    font-weight:900!important;
    letter-spacing:.055em!important;
}

/* Textos auxiliares: ficam próximos do respectivo campo, menores e com largura controlada */
.jf-form-card p,
.jf-form-card small,
.jf-form-card .help,
.jf-form-card .form-help,
.apolo-user-edit-help{
    display:block!important;
    margin:7px 0 0!important;
    max-width:100%!important;
    color:var(--tx-soft)!important;
    font-size:10.5px!important;
    line-height:1.32!important;
    font-weight:650!important;
    letter-spacing:.005em!important;
}

/* Ajuda de senha e tipo mais “cartão informativo” */
.apolo-user-edit-help{
    padding:0!important;
    opacity:.92!important;
}

/* Texto do tipo de usuário fica menor e quebra melhor */
.apolo-texto-tipo-usuario-menor,
.jf-form-card select[name="tipo"] + p,
.jf-form-card select[name="tipo"] + small,
.jf-form-card select[name="tipo"] + div{
    font-size:10.5px!important;
    line-height:1.32!important;
    font-weight:650!important;
    max-width:420px!important;
    color:var(--tx-soft)!important;
}

/* Evita que o texto auxiliar vire "negrão" */
.jf-form-card p strong,
.jf-form-card small strong,
.apolo-user-edit-help strong{
    font-weight:750!important;
}

/* Botões em linha limpa, alinhados à esquerda */
.jf-form-card .jf-actions,
.jf-form-card .bt,
.jf-form-card form > div:last-child{
    margin-top:26px!important;
    display:flex!important;
    gap:12px!important;
    align-items:center!important;
    justify-content:flex-start!important;
    flex-wrap:wrap!important;
}

/* Botões menores e mais elegantes */
.jf-form-card button[type="submit"],
.jf-form-card .bs,
.jf-form-card button,
.jf-form-card a,
.jf-form-card .bv{
    min-height:46px!important;
    height:46px!important;
    min-width:150px!important;
    padding:0 20px!important;
    font-size:11px!important;
    line-height:1!important;
    font-weight:950!important;
}

/* Corrige excesso de largura dos botões */
.jf-form-card button[type="submit"],
.jf-form-card .bs{
    width:auto!important;
}

.jf-form-card a,
.jf-form-card .bv{
    width:auto!important;
}

/* Tema escuro: ajuda visual mais suave */
body.dark .jf-form-card p,
body.dark .jf-form-card small,
body.dark .jf-form-card .help,
body.dark .jf-form-card .form-help,
body.dark .apolo-user-edit-help,
body.dark .apolo-texto-tipo-usuario-menor{
    color:rgba(255,255,255,.62)!important;
}

/* Responsivo */
@media(max-width:820px){
    .jf-form-card{
        width:calc(100vw - 28px)!important;
        margin:20px auto 30px!important;
        padding:24px 20px 24px!important;
    }

    .jf-form-card .jf-page-title{
        font-size:21px!important;
        grid-template-columns:auto 1fr!important;
    }

    .jf-form-card .jf-page-title small{
        font-size:11px!important;
    }

    .jf-form-card .jf-form-grid{
        grid-template-columns:1fr!important;
        gap:16px!important;
    }

    .jf-form-card .jf-actions,
    .jf-form-card .bt,
    .jf-form-card form > div:last-child{
        align-items:stretch!important;
    }

    .jf-form-card button[type="submit"],
    .jf-form-card .bs,
    .jf-form-card a,
    .jf-form-card .bv{
        width:100%!important;
    }
}
</style>

<script id="apolo-usuario-editar-layout-final-script">
(function(){
    if (window.__apoloUsuarioEditarLayoutFinal) return;
    window.__apoloUsuarioEditarLayoutFinal = true;

    function norm(s){
        return String(s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function aplicar(){
        var card = document.querySelector('.jf-form-card');
        if (!card) return;

        var ajudaSenha = 'preencha apenas se quiser alterar a senha deste usuario.';
        var ajudaTipo = 'administrador controla tudo. gerente gerencia produtos e categorias. vendedor usa o caixa.';

        var elementos = Array.prototype.slice.call(card.querySelectorAll('p, small, div, span'));

        elementos.forEach(function(el){
            var texto = norm(el.textContent);

            if (texto === ajudaSenha || texto.indexOf(ajudaSenha) >= 0) {
                el.classList.add('apolo-user-edit-help');
            }

            if (texto === ajudaTipo || texto.indexOf(ajudaTipo) >= 0) {
                el.classList.add('apolo-user-edit-help');
                el.classList.add('apolo-texto-tipo-usuario-menor');
            }
        });
    }

    document.addEventListener('DOMContentLoaded', aplicar);
    setTimeout(aplicar, 100);
    setTimeout(aplicar, 500);
})();
</script>
<!-- APOLO_USUARIO_EDITAR_LAYOUT_FINAL_END -->


<!-- APOLO_EDITAR_USUARIO_CAMPOS_LARGOS_START -->
<style id="apolo-editar-usuario-campos-largos">
/* =========================================================
   APOLO - Editar Usuário: campos largos e informações organizadas
   Força os campos a preencherem a largura útil do painel.
   ========================================================= */

/* Card com largura útil melhor aproveitada */
.jf-form-card{
    width:min(1040px, calc(100vw - 64px))!important;
    max-width:1040px!important;
    margin:34px auto 42px!important;
    padding:30px 34px 32px!important;
}

/* Cabeçalho mais limpo */
.jf-form-card .jf-page-title{
    display:grid!important;
    grid-template-columns:auto 1fr!important;
    column-gap:12px!important;
    row-gap:3px!important;
    align-items:center!important;
    margin-bottom:26px!important;
    padding-bottom:18px!important;
    font-size:23px!important;
    line-height:1.08!important;
}

.jf-form-card .jf-page-title small{
    grid-column:2!important;
    display:block!important;
    max-width:780px!important;
    margin:0!important;
    font-size:11.5px!important;
    line-height:1.35!important;
    font-weight:700!important;
    color:var(--tx-soft)!important;
}

/* ESSENCIAL: todos os campos em uma coluna, pegando a largura toda */
.jf-form-card .jf-form-grid{
    display:grid!important;
    grid-template-columns:1fr!important;
    gap:18px!important;
    width:100%!important;
    max-width:none!important;
    margin:0!important;
}

/* Cada grupo de campo ocupa toda a largura interna */
.jf-form-card .jf-form-grid > div,
.jf-form-card form > div:not(.jf-actions):not(.bt){
    width:100%!important;
    max-width:none!important;
    min-width:0!important;
}

/* Inputs/select de uma ponta a outra da área útil */
.jf-form-card input[type="text"],
.jf-form-card input[type="email"],
.jf-form-card input[type="password"],
.jf-form-card select{
    display:block!important;
    width:100%!important;
    max-width:none!important;
    min-width:0!important;
    min-height:50px!important;
    height:50px!important;
    margin:0!important;
    padding:0 17px!important;
    border-radius:16px!important;
    font-size:13.5px!important;
    line-height:1.2!important;
    font-weight:760!important;
}

/* Deixa label proporcional */
.jf-form-card label,
.jf-form-card .jf-field-icon,
.jf-form-card .jf-icon-label{
    margin:0 0 8px!important;
    font-size:10px!important;
    line-height:1.1!important;
    font-weight:900!important;
    letter-spacing:.055em!important;
}

/* Textos auxiliares abaixo dos campos, pequenos e alinhados */
.jf-form-card p,
.jf-form-card small,
.jf-form-card .help,
.jf-form-card .form-help,
.apolo-user-edit-help,
.apolo-texto-tipo-usuario-menor{
    display:block!important;
    width:100%!important;
    max-width:720px!important;
    margin:7px 0 0!important;
    color:var(--tx-soft)!important;
    font-size:10.5px!important;
    line-height:1.32!important;
    font-weight:650!important;
    letter-spacing:.005em!important;
}

/* Texto do tipo de usuário com largura melhor, sem ficar apertado */
.apolo-texto-tipo-usuario-menor,
.jf-form-card select[name="tipo"] + p,
.jf-form-card select[name="tipo"] + small,
.jf-form-card select[name="tipo"] + div{
    max-width:720px!important;
    font-size:10.5px!important;
    line-height:1.32!important;
    font-weight:650!important;
}

/* Botões embaixo, sem parecerem perdidos */
.jf-form-card .jf-actions,
.jf-form-card .bt,
.jf-form-card form > div:last-child{
    width:100%!important;
    margin-top:28px!important;
    display:flex!important;
    justify-content:flex-start!important;
    align-items:center!important;
    gap:12px!important;
    flex-wrap:wrap!important;
}

.jf-form-card button[type="submit"],
.jf-form-card .bs,
.jf-form-card button,
.jf-form-card a,
.jf-form-card .bv{
    min-width:160px!important;
    width:auto!important;
    height:46px!important;
    min-height:46px!important;
    padding:0 22px!important;
    font-size:11px!important;
    line-height:1!important;
    font-weight:950!important;
}

/* Tema escuro: textos auxiliares menos fortes */
body.dark .jf-form-card p,
body.dark .jf-form-card small,
body.dark .jf-form-card .help,
body.dark .jf-form-card .form-help,
body.dark .apolo-user-edit-help,
body.dark .apolo-texto-tipo-usuario-menor{
    color:rgba(255,255,255,.62)!important;
}

/* Responsivo */
@media(max-width:820px){
    .jf-form-card{
        width:calc(100vw - 28px)!important;
        margin:20px auto 30px!important;
        padding:24px 20px 24px!important;
    }

    .jf-form-card .jf-page-title{
        font-size:21px!important;
    }

    .jf-form-card .jf-page-title small{
        font-size:11px!important;
    }

    .jf-form-card button[type="submit"],
    .jf-form-card .bs,
    .jf-form-card a,
    .jf-form-card .bv{
        width:100%!important;
        min-width:0!important;
    }
}
</style>

<script id="apolo-editar-usuario-campos-largos-script">
(function(){
    if (window.__apoloEditarUsuarioCamposLargos) return;
    window.__apoloEditarUsuarioCamposLargos = true;

    function norm(s){
        return String(s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function aplicar(){
        var card = document.querySelector('.jf-form-card');
        if (!card) return;

        var ajudaSenha = 'preencha apenas se quiser alterar a senha deste usuario.';
        var ajudaTipo = 'administrador controla tudo. gerente gerencia produtos e categorias. vendedor usa o caixa.';

        var elementos = Array.prototype.slice.call(card.querySelectorAll('p, small, div, span'));

        elementos.forEach(function(el){
            var texto = norm(el.textContent);

            if (texto === ajudaSenha || texto.indexOf(ajudaSenha) >= 0) {
                el.classList.add('apolo-user-edit-help');
            }

            if (texto === ajudaTipo || texto.indexOf(ajudaTipo) >= 0) {
                el.classList.add('apolo-user-edit-help');
                el.classList.add('apolo-texto-tipo-usuario-menor');
            }
        });
    }

    document.addEventListener('DOMContentLoaded', aplicar);
    setTimeout(aplicar, 100);
    setTimeout(aplicar, 500);
})();
</script>
<!-- APOLO_EDITAR_USUARIO_CAMPOS_LARGOS_END -->

<?php require_once APP_PATH. "/app/views/partials/rodape.php"; ?>