<?php
$cat = $cat ?? [];
$erros = $erros ?? [];
$dark = isset($_COOKIE["tema_escuro"]) && $_COOKIE["tema_escuro"] === "true";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Categoria - <?php echo APP_NAME; ?></title>
<link rel="icon" type="image/svg+xml" href="<?php echo BASE_URL; ?>/assets/img/favicon.svg">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Inter',system-ui,sans-serif;background:#FAFAFA;color:#2C2C2C;padding:40px 20px;display:flex;align-items:center;justify-content:center;min-height:100vh}
body.dark{background:#1A1A1A;color:#E8E8E8}.tema-fixo{position:fixed;top:20px;right:20px;z-index:100}.tema-btn{background:#FFFFFF;color:#2C2C2C;border:1px solid #E8E8E8;padding:9px 14px;border-radius:6px;cursor:pointer;font-family:inherit;font-size:13px;font-weight:600;display:flex;align-items:center;gap:8px;box-shadow:0 2px 8px rgba(0,0,0,.08);transition:all.2s}
body.dark.tema-btn{background:#242424;color:#E8E8E8;border-color:#333333}.tema-btn:hover{border-color:#E8A317;color:#E8A317}
body.dark.tema-btn:hover{border-color:#D4A017;color:#D4A017}.cd{background:#FFFFFF;border:1px solid #E8E8E8;border-radius:10px;padding:32px;width:100%;max-width:480px;box-shadow:0 4px 20px rgba(0,0,0,.06)}
body.dark.cd{background:#242424;border-color:#333333}.logo-wrap{text-align:center;margin-bottom:22px}.logo-wrap img{max-height:55px}
h2{margin:0 0 20px;font-size:14px;border-bottom:1px solid #E8E8E8;padding-bottom:12px;text-transform:uppercase;letter-spacing:.5px;font-weight:700;text-align:center}
body.dark h2{border-bottom-color:#333333}
label{display:block;margin-top:14px;font-size:11px;font-weight:600;color:#666;text-transform:uppercase;letter-spacing:.5px}
body.dark label{color:#A0A0A0}
input{width:100%;padding:11px 13px;margin-top:5px;border:1px solid #D4D4D4;border-radius:6px;font-size:14px;font-family:inherit;background:#FFF;color:#2C2C2C}
body.dark input{background:#1A1A1A;color:#E8E8E8;border-color:#3A3A3A}
input:focus{outline:0;border-color:#E8A317;box-shadow:0 0 0 3px rgba(232,163,23,.12)}.checkbox-wrap{display:flex;align-items:center;gap:8px;margin-top:14px;font-size:13px;color:#666}
body.dark.checkbox-wrap{color:#A0A0A0}.checkbox-wrap input{width:18px;height:18px;accent-color:#E8A317;margin:0;padding:0}.bt{display:flex;gap:12px;margin-top:24px}
button,.bv{flex:1;padding:12px;font-size:13px;text-align:center;border-radius:6px;text-decoration:none;border:none;cursor:pointer;font-weight:600;text-transform:uppercase;letter-spacing:.5px;font-family:inherit}
button{background:#E8A317;color:#FFF}
button:hover{background:#C68910}.bv{background:transparent;color:#666;border:1px solid #D4D4D4;display:flex;align-items:center;justify-content:center}
body.dark.bv{color:#A0A0A0;border-color:#3A3A3A}.al{background:rgba(192,57,43,.08);color:#C0392B;padding:11px 14px;border-radius:6px;font-size:13px;margin-bottom:16px;border-left:3px solid #C0392B}.al ul{margin:5px 0 0 20px}






</style>

<!-- APOLO_CATEGORIA_EDITAR_DESIGN_START -->
<style id="apolo-categoria-editar-design">
/* =========================================================
   APOLO - Editar Categoria: tema claro/escuro corrigido
   Escopo: somente app/views/categoria/editar.php
   ========================================================= */

:root{
    --ap-cat-gold:#FFB800;
    --ap-cat-gold-2:#E0A000;
    --ap-cat-dark:#151515;
    --ap-cat-panel:#FFFFFF;
    --ap-cat-text:#202020;
    --ap-cat-soft:#737373;
    --ap-cat-border:rgba(20,20,20,.12);
    --ap-cat-input:#151515;
    --ap-cat-input-text:#FFFFFF;
    --ap-cat-shadow:0 28px 80px rgba(0,0,0,.16);
}

body.dark{
    --ap-cat-panel:#191919;
    --ap-cat-text:#F4F4F5;
    --ap-cat-soft:#A3A3A3;
    --ap-cat-border:rgba(255,255,255,.10);
    --ap-cat-input:#0F0F0F;
    --ap-cat-input-text:#F8FAFC;
    --ap-cat-shadow:0 32px 90px rgba(0,0,0,.50);
}

/* Fundo geral */
body{
    min-height:100vh!important;
    padding:42px 20px!important;
    background:
        radial-gradient(circle at 50% -10%, rgba(255,184,0,.13), transparent 34%),
        linear-gradient(180deg, #FAFAFA 0%, #F1F1F1 100%)!important;
    color:var(--ap-cat-text)!important;
}

body.dark{
    background:
        radial-gradient(circle at 50% -10%, rgba(255,184,0,.10), transparent 34%),
        linear-gradient(180deg, #101010 0%, #181818 100%)!important;
    color:var(--ap-cat-text)!important;
}

/* Botão de tema */
.tema-fixo{
    top:22px!important;
    right:24px!important;
}

.tema-btn{
    min-width:118px!important;
    min-height:40px!important;
    border-radius:999px!important;
    border:1px solid var(--ap-cat-border)!important;
    background:rgba(255,255,255,.88)!important;
    color:#171717!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    gap:8px!important;
    font-size:12px!important;
    font-weight:850!important;
    box-shadow:0 14px 28px rgba(0,0,0,.08)!important;
}

body.dark .tema-btn{
    background:rgba(25,25,25,.92)!important;
    color:#F4F4F5!important;
    border-color:rgba(255,255,255,.12)!important;
    box-shadow:0 18px 40px rgba(0,0,0,.32)!important;
}

/* Card principal */
.cd{
    width:min(540px, 94vw)!important;
    padding:34px 34px 32px!important;
    border-radius:22px!important;
    border:1px solid var(--ap-cat-border)!important;
    background:
        radial-gradient(circle at 50% 0%, rgba(255,184,0,.085), transparent 34%),
        var(--ap-cat-panel)!important;
    color:var(--ap-cat-text)!important;
    box-shadow:var(--ap-cat-shadow)!important;
    overflow:hidden!important;
}

body.dark .cd{
    background:
        radial-gradient(circle at 50% 0%, rgba(255,184,0,.105), transparent 36%),
        linear-gradient(180deg, rgba(255,255,255,.035), rgba(255,255,255,.015)),
        var(--ap-cat-panel)!important;
}

/* Logo */
.logo-wrap{
    margin-bottom:22px!important;
    display:flex!important;
    justify-content:center!important;
}

.logo-wrap img{
    width:auto!important;
    max-width:104px!important;
    height:auto!important;
    filter:drop-shadow(0 10px 18px rgba(255,184,0,.18))!important;
}

/* Título */
.cd h2{
    margin:0 0 22px!important;
    padding:0 0 16px!important;
    border-bottom:1px solid var(--ap-cat-border)!important;
    color:var(--ap-cat-text)!important;
    font-size:17px!important;
    line-height:1.15!important;
    font-weight:950!important;
    text-align:center!important;
    text-transform:uppercase!important;
    letter-spacing:.035em!important;
}

body.dark .cd h2{
    color:#FFFFFF!important;
}

/* Labels e campos */
.cd label{
    display:block!important;
    margin:0 0 8px!important;
    color:var(--ap-cat-soft)!important;
    font-size:11px!important;
    line-height:1!important;
    font-weight:900!important;
    text-transform:uppercase!important;
    letter-spacing:.055em!important;
}

.cd input[type="text"]{
    width:100%!important;
    min-height:50px!important;
    height:50px!important;
    margin:0!important;
    padding:0 16px!important;
    border-radius:12px!important;
    border:1px solid rgba(255,255,255,.08)!important;
    background:var(--ap-cat-input)!important;
    color:var(--ap-cat-input-text)!important;
    font-size:15px!important;
    font-weight:750!important;
    box-shadow:inset 0 1px 0 rgba(255,255,255,.03)!important;
}

body:not(.dark) .cd input[type="text"]{
    border-color:rgba(20,20,20,.10)!important;
}

.cd input[type="text"]:focus{
    outline:none!important;
    border-color:rgba(255,184,0,.76)!important;
    box-shadow:0 0 0 4px rgba(255,184,0,.12), inset 0 1px 0 rgba(255,255,255,.04)!important;
}

/* Checkbox */
.checkbox-wrap{
    display:flex!important;
    align-items:center!important;
    gap:10px!important;
    margin-top:16px!important;
    color:var(--ap-cat-soft)!important;
}

body.dark .checkbox-wrap{
    color:var(--ap-cat-soft)!important;
}

.checkbox-wrap input[type="checkbox"]{
    width:19px!important;
    height:19px!important;
    min-width:19px!important;
    margin:0!important;
    padding:0!important;
    accent-color:var(--ap-cat-gold)!important;
}

.checkbox-wrap label{
    margin:0!important;
    color:var(--ap-cat-soft)!important;
    font-size:13px!important;
    font-weight:700!important;
    text-transform:none!important;
    letter-spacing:0!important;
    cursor:pointer!important;
}

body.dark .checkbox-wrap label{
    color:#D4D4D8!important;
}

/* Botões */
.bt{
    display:grid!important;
    grid-template-columns:1fr 1fr!important;
    gap:14px!important;
    margin-top:26px!important;
}

.bt button,
.bt .bv{
    min-height:48px!important;
    height:48px!important;
    margin:0!important;
    padding:0 18px!important;
    border-radius:13px!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    font-size:13px!important;
    font-weight:950!important;
    text-transform:uppercase!important;
    letter-spacing:.025em!important;
    text-decoration:none!important;
    cursor:pointer!important;
    transition:transform .16s ease, box-shadow .16s ease, border-color .16s ease, background .16s ease!important;
}

.bt button{
    border:0!important;
    background:linear-gradient(180deg, #FFC928, #E8A317)!important;
    color:#111!important;
    box-shadow:0 14px 28px rgba(255,184,0,.22)!important;
}

.bt button:hover{
    transform:translateY(-2px)!important;
    box-shadow:0 18px 34px rgba(255,184,0,.28)!important;
}

.bv{
    border:1px solid var(--ap-cat-border)!important;
    background:rgba(255,255,255,.04)!important;
    color:var(--ap-cat-text)!important;
}

body.dark .bv{
    color:#F4F4F5!important;
    border-color:rgba(255,255,255,.12)!important;
    background:rgba(255,255,255,.035)!important;
}

.bv:hover{
    transform:translateY(-2px)!important;
    border-color:rgba(255,184,0,.42)!important;
}

/* Alertas */
.al{
    border-radius:13px!important;
    border-left:4px solid #C0392B!important;
    background:rgba(192,57,43,.10)!important;
    color:#C0392B!important;
    padding:13px 15px!important;
}

body.dark .al{
    background:rgba(231,76,60,.12)!important;
    color:#FCA5A5!important;
}

/* Responsivo */
@media(max-width:620px){
    body{padding:70px 14px 24px!important;}
    .cd{padding:28px 22px 24px!important;border-radius:19px!important;}
    .bt{grid-template-columns:1fr!important;}
    .tema-fixo{top:14px!important;right:14px!important;}
}
</style>
<!-- APOLO_CATEGORIA_EDITAR_DESIGN_END -->

</head>
<body class="<?php echo $dark ? "dark" : ""; ?>">
<div class="tema-fixo"> <button id="tg" class="tema-btn" type="button"> <span id="tg-icon">🌙</span><span id="tg-text">Escuro</span> </button>
</div>
<div class="cd"> <div class="logo-wrap"><a href="<?php echo linkRota("categoria", "index"); ?>"><img src="<?php echo BASE_URL; ?>/assets/img/logo-jf-bebidas.svg"></a></div> <h2>Editar Categoria</h2> <?php if (!empty($erros)): ?><div class="al"><ul><?php foreach ($erros as $e) echo "<li>". htmlspecialchars($e). "</li>"; ?></ul></div><?php endif; ?> <form method="POST" action="<?php echo linkRota("categoria", "editar", ["id" => $cat["id"]]); ?>"> <?php echo campoCsrf(); ?> <label>Nome</label> <input type="text" name="nome" value="<?php echo htmlspecialchars($cat["nome"]); ?>" required> <div class="checkbox-wrap"> <input type="checkbox" name="ativo" id="ativo" value="1" <?php echo $cat["ativo"] ? "checked" : ""; ?>> <label for="ativo" style="margin:0;text-transform:none;letter-spacing:0;font-size:13px;font-weight:500;cursor:pointer">Categoria ativa</label> </div> <div class="bt"> <button type="submit">Salvar</button> <a href="<?php echo linkRota("categoria", "index"); ?>" class="bv">Voltar</a> </div> </form>
</div>
<script>
document.addEventListener("DOMContentLoaded",function(){ var b=document.getElementById("tg"),i=document.getElementById("tg-icon"),t=document.getElementById("tg-text"); function u(){var d=document.body.classList.contains("dark");if(i)i.textContent=d?"☀️":"🌙";if(t)t.textContent=d?"Claro":"Escuro";} u();if(b)b.addEventListener("click",function(){var d=document.body.classList.toggle("dark");document.cookie="tema_escuro="+d+";path=/;max-age="+(86400*365);u();});
});
</script>
</body>
</html>