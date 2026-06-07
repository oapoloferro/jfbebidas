<?php
$msg = $msg ?? "";
$emailLembrado = $emailLembrado ?? "";
$lembrarMarcado = $lembrarMarcado ?? false;
$dark = isset($_COOKIE["tema_escuro"]) && $_COOKIE["tema_escuro"] === "true";

if (
    stripos($msg, "nao logado") !== false ||
    stripos($msg, "não logado") !== false ||
    stripos($msg, "Sessão inválida") !== false
) {
    $msg = "";
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - <?php echo APP_NAME; ?></title>
<link rel="icon" type="image/svg+xml" href="<?php echo BASE_URL; ?>/assets/img/favicon.svg">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">

<style>
:root {
    --bg: #F6F7FB;
    --bg-2: #FFF8E6;
    --bg-3: #FFFFFF;
    --card: rgba(255,255,255,.88);
    --card-solid: #FFFFFF;
    --text: #171717;
    --muted: #60646F;
    --muted-2: #7A7F8C;
    --border: rgba(20,20,20,.12);
    --border-strong: rgba(20,20,20,.18);
    --input: rgba(255,255,255,.92);
    --input-text: #171717;
    --primary: #FFB800;
    --primary-2: #E0A000;
    --primary-soft: rgba(255,184,0,.13);
    --danger: #C0392B;
    --success: #27AE60;
    --shadow: rgba(18,18,18,.11);
    --shadow-strong: rgba(18,18,18,.18);
    --logo-glow: rgba(255,184,0,.20);
    --gold-grad: linear-gradient(135deg,#FFCA28 0%,#FFB800 45%,#E0A000 100%);
}

body.dark {
    --bg: #080A0F;
    --bg-2: #10141D;
    --bg-3: #171B25;
    --card: rgba(18,21,30,.88);
    --card-solid: #151923;
    --text: #F4F6FA;
    --muted: #A8AFBD;
    --muted-2: #7E8798;
    --border: rgba(255,255,255,.09);
    --border-strong: rgba(255,255,255,.16);
    --input: rgba(8,10,15,.72);
    --input-text: #F4F6FA;
    --primary: #FFB800;
    --primary-2: #FFD15A;
    --primary-soft: rgba(255,184,0,.14);
    --danger: #FF6B5F;
    --success: #2ECC71;
    --shadow: rgba(0,0,0,.48);
    --shadow-strong: rgba(0,0,0,.62);
    --logo-glow: rgba(255,184,0,.25);
    --gold-grad: linear-gradient(135deg,#FFD15A 0%,#FFB800 48%,#D99A00 100%);
}

* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

html {
    min-height: 100%;
}

body {
    min-height: 100vh;
    font-family: "Inter", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
    color: var(--text);
    background:
        radial-gradient(circle at 15% 18%, rgba(255,184,0,.18), transparent 30%),
        radial-gradient(circle at 86% 16%, rgba(255,210,90,.13), transparent 28%),
        radial-gradient(circle at 72% 84%, rgba(255,184,0,.10), transparent 32%),
        linear-gradient(135deg, var(--bg) 0%, var(--bg-2) 52%, var(--bg) 100%);
    overflow-x: hidden;
    transition: background .35s ease, color .35s ease;
    animation: jfPageIn .55s ease-out both;
}

body.dark {
    background:
        radial-gradient(circle at 15% 18%, rgba(255,184,0,.09), transparent 30%),
        radial-gradient(circle at 86% 16%, rgba(255,210,90,.06), transparent 28%),
        radial-gradient(circle at 72% 84%, rgba(255,184,0,.07), transparent 32%),
        linear-gradient(135deg, var(--bg) 0%, var(--bg-2) 52%, #06070B 100%);
}

@keyframes jfPageIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

.login-shell {
    position: relative;
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 36px 18px;
    isolation: isolate;
}

.login-shell::before,
.login-shell::after {
    content: "";
    position: fixed;
    width: 420px;
    height: 420px;
    border-radius: 999px;
    pointer-events: none;
    z-index: -1;
    filter: blur(2px);
    opacity: .75;
    animation: jfOrbFloat 12s ease-in-out infinite;
}

.login-shell::before {
    top: -170px;
    left: -140px;
    background: radial-gradient(circle, rgba(255,184,0,.20), transparent 68%);
}

.login-shell::after {
    right: -150px;
    bottom: -170px;
    background: radial-gradient(circle, rgba(255,184,0,.14), transparent 68%);
    animation-delay: -5s;
}

@keyframes jfOrbFloat {
    0%, 100% { transform: translate3d(0,0,0) scale(1); }
    50% { transform: translate3d(26px,-18px,0) scale(1.06); }
}

.theme-toggle {
    position: fixed;
    top: 22px;
    right: 22px;
    z-index: 10;
    height: 42px;
    padding: 0 15px;
    border-radius: 999px;
    border: 1px solid var(--border);
    background: rgba(255,255,255,.62);
    color: var(--text);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    font: inherit;
    font-size: 12px;
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: .045em;
    cursor: pointer;
    box-shadow: 0 12px 28px var(--shadow);
    transition: transform .18s ease, border-color .18s ease, background .18s ease, color .18s ease;
}

body.dark .theme-toggle {
    background: rgba(15,18,26,.68);
}

.theme-toggle:hover {
    transform: translateY(-2px);
    border-color: rgba(255,184,0,.55);
    color: var(--primary-2);
}

.theme-toggle-icon {
    width: 18px;
    height: 18px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.login-wrap {
    width: min(1040px, 100%);
    display: grid;
    grid-template-columns: minmax(0, .95fr) minmax(390px, 460px);
    gap: 28px;
    align-items: center;
    animation: jfWrapIn .6s cubic-bezier(.2,.9,.2,1) both;
}

@keyframes jfWrapIn {
    from { opacity: 0; transform: translateY(16px) scale(.988); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

.login-brand-panel {
    min-height: 570px;
    border: 1px solid var(--border);
    border-radius: 30px;
    padding: 34px;
    background:
        radial-gradient(circle at top left, rgba(255,184,0,.18), transparent 36%),
        linear-gradient(180deg, rgba(255,255,255,.60), rgba(255,255,255,.28));
    box-shadow: 0 28px 70px var(--shadow);
    backdrop-filter: blur(18px);
    -webkit-backdrop-filter: blur(18px);
    position: relative;
    overflow: hidden;
}

body.dark .login-brand-panel {
    background:
        radial-gradient(circle at top left, rgba(255,184,0,.12), transparent 36%),
        linear-gradient(180deg, rgba(255,255,255,.052), rgba(255,255,255,.018));
}

.login-brand-panel::before {
    content: "";
    position: absolute;
    inset: auto -70px -110px auto;
    width: 310px;
    height: 310px;
    border-radius: 999px;
    background: radial-gradient(circle, rgba(255,184,0,.16), transparent 68%);
    animation: jfPulse 7s ease-in-out infinite;
}

.login-brand-panel::after {
    content: "";
    position: absolute;
    inset: 22px 22px auto auto;
    width: 120px;
    height: 120px;
    border-radius: 32px;
    border: 1px solid rgba(255,184,0,.22);
    background: linear-gradient(135deg, rgba(255,184,0,.16), rgba(255,255,255,.05));
    transform: rotate(10deg);
    opacity: .65;
}

@keyframes jfPulse {
    0%, 100% { transform: scale(1); opacity: .72; }
    50% { transform: scale(1.08); opacity: .95; }
}

.brand-content {
    position: relative;
    z-index: 2;
    min-height: 500px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.brand-kicker {
    display: inline-flex;
    align-items: center;
    width: fit-content;
    gap: 8px;
    min-height: 34px;
    padding: 0 12px;
    border-radius: 999px;
    border: 1px solid rgba(255,184,0,.30);
    background: var(--primary-soft);
    color: var(--text);
    font-size: 11px;
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: .07em;
}

.brand-title {
    margin-top: 30px;
    max-width: 560px;
    font-family: "Playfair Display", Georgia, serif;
    font-size: clamp(38px, 5vw, 62px);
    line-height: .96;
    letter-spacing: -.045em;
    color: var(--text);
}

.brand-title span {
    color: var(--primary-2);
}

.brand-text {
    margin-top: 18px;
    max-width: 480px;
    color: var(--muted);
    font-size: 14px;
    line-height: 1.65;
    font-weight: 650;
}

.brand-mini-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    margin-top: 32px;
}

.brand-mini-card {
    border: 1px solid var(--border);
    border-radius: 18px;
    padding: 15px;
    background: rgba(255,255,255,.38);
    box-shadow: 0 10px 26px rgba(0,0,0,.045);
}

body.dark .brand-mini-card {
    background: rgba(255,255,255,.035);
}

.brand-mini-card strong {
    display: block;
    color: var(--text);
    font-size: 17px;
    font-weight: 950;
    line-height: 1;
}

.brand-mini-card span {
    display: block;
    margin-top: 7px;
    color: var(--muted);
    font-size: 10px;
    line-height: 1.25;
    font-weight: 850;
    text-transform: uppercase;
    letter-spacing: .04em;
}

.login-card {
    border: 1px solid var(--border);
    border-radius: 30px;
    background: var(--card);
    box-shadow: 0 30px 80px var(--shadow-strong);
    backdrop-filter: blur(22px);
    -webkit-backdrop-filter: blur(22px);
    overflow: hidden;
    position: relative;
}

.login-card::before {
    content: "";
    position: absolute;
    inset: 0;
    background:
        linear-gradient(135deg, rgba(255,255,255,.34), transparent 32%),
        radial-gradient(circle at 85% 5%, rgba(255,184,0,.16), transparent 28%);
    pointer-events: none;
}

body.dark .login-card::before {
    background:
        linear-gradient(135deg, rgba(255,255,255,.055), transparent 32%),
        radial-gradient(circle at 85% 5%, rgba(255,184,0,.14), transparent 28%);
}

.login-card-inner {
    position: relative;
    z-index: 2;
    padding: 36px 34px 32px;
}

.logo-box {
    text-align: center;
    margin-bottom: 26px;
}

.logo-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 92px;
    padding: 12px 18px;
    border-radius: 24px;
    background: rgba(255,255,255,.42);
    border: 1px solid var(--border);
    box-shadow: 0 14px 34px rgba(0,0,0,.055), 0 0 38px var(--logo-glow);
    transition: transform .2s ease, border-color .2s ease;
}

body.dark .logo-link {
    background: rgba(255,255,255,.035);
}

.logo-link:hover {
    transform: translateY(-2px);
    border-color: rgba(255,184,0,.45);
}

.login-logo {
    width: min(190px, 70vw);
    height: auto;
    display: block;
}

.login-heading {
    text-align: center;
    margin-bottom: 24px;
}

.login-heading h1 {
    font-size: 25px;
    line-height: 1.05;
    font-weight: 950;
    letter-spacing: -.035em;
    color: var(--text);
}

.login-heading p {
    margin-top: 8px;
    color: var(--muted);
    font-size: 13px;
    line-height: 1.45;
    font-weight: 650;
}

.alert-login {
    margin-bottom: 18px;
    border-radius: 15px;
    border: 1px solid rgba(192,57,43,.24);
    border-left: 4px solid var(--danger);
    background: rgba(192,57,43,.08);
    color: var(--danger);
    padding: 12px 14px;
    font-size: 13px;
    line-height: 1.4;
    font-weight: 800;
}

.login-form {
    display: grid;
    gap: 15px;
}

.field {
    display: grid;
    gap: 7px;
}

.field label {
    color: var(--muted);
    font-size: 10.5px;
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: .08em;
}

.input-wrap {
    position: relative;
}

.input-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    width: 18px;
    height: 18px;
    color: var(--muted-2);
    pointer-events: none;
    transition: color .18s ease, transform .18s ease;
}

.input-wrap input {
    width: 100%;
    height: 50px;
    padding: 0 15px 0 46px;
    border-radius: 15px;
    border: 1px solid var(--border-strong);
    background: var(--input);
    color: var(--input-text);
    font: inherit;
    font-size: 14px;
    font-weight: 650;
    outline: none;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.38);
    transition: border-color .18s ease, box-shadow .18s ease, transform .18s ease, background .18s ease;
}

.input-wrap input::placeholder {
    color: var(--muted-2);
}

.input-wrap input:hover {
    border-color: rgba(255,184,0,.43);
}

.input-wrap input:focus {
    transform: translateY(-1px);
    border-color: rgba(255,184,0,.78);
    box-shadow: 0 0 0 4px rgba(255,184,0,.12), inset 0 1px 0 rgba(255,255,255,.42);
}

.input-wrap:focus-within .input-icon {
    color: var(--primary-2);
    transform: translateY(-50%) scale(1.04);
}

.login-options {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-top: 2px;
}

.remember {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    color: var(--muted);
    font-size: 12.5px;
    font-weight: 750;
    cursor: pointer;
    user-select: none;
}

.remember input {
    width: 17px;
    height: 17px;
    min-width: 17px;
    accent-color: var(--primary);
    cursor: pointer;
}

.login-status {
    color: var(--muted-2);
    font-size: 11px;
    font-weight: 850;
    text-transform: uppercase;
    letter-spacing: .05em;
}

.login-status b {
    color: var(--success);
}

.login-submit {
    margin-top: 6px;
    width: 100%;
    height: 52px;
    border: 0;
    border-radius: 16px;
    background: var(--gold-grad);
    color: #111111;
    font: inherit;
    font-size: 12.5px;
    font-weight: 950;
    letter-spacing: .08em;
    text-transform: uppercase;
    cursor: pointer;
    box-shadow: 0 16px 30px rgba(255,184,0,.25);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;
    position: relative;
    overflow: hidden;
}

.login-submit::before {
    content: "";
    position: absolute;
    inset: 0 auto 0 -35%;
    width: 30%;
    transform: skewX(-18deg);
    background: rgba(255,255,255,.30);
    opacity: 0;
    transition: left .45s ease, opacity .2s ease;
}

.login-submit:hover {
    transform: translateY(-2px);
    filter: brightness(1.03) saturate(1.04);
    box-shadow: 0 20px 38px rgba(255,184,0,.34);
}

.login-submit:hover::before {
    left: 118%;
    opacity: 1;
}

.login-submit:active {
    transform: translateY(0);
}

.security-line {
    margin-top: 18px;
    border-top: 1px solid var(--border);
    padding-top: 16px;
    display: flex;
    justify-content: center;
    gap: 10px;
    color: var(--muted);
    font-size: 11.5px;
    font-weight: 750;
    text-align: center;
}

.security-line svg {
    width: 15px;
    height: 15px;
    color: var(--primary-2);
    flex: 0 0 auto;
}

.login-footer {
    position: fixed;
    left: 18px;
    right: 18px;
    bottom: 16px;
    z-index: 3;
    pointer-events: none;
    display: flex;
    justify-content: center;
}

.login-footer-inner {
    max-width: 760px;
    color: var(--muted);
    font-size: 11.5px;
    font-weight: 700;
    text-align: center;
    padding: 9px 14px;
    border: 1px solid var(--border);
    border-radius: 999px;
    background: rgba(255,255,255,.48);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    box-shadow: 0 10px 24px rgba(0,0,0,.045);
}

body.dark .login-footer-inner {
    background: rgba(12,14,20,.56);
}

.svg-inline {
    display: inline-flex;
    align-items: center;
    justify-content: center;
}

.svg-inline svg {
    width: 16px;
    height: 16px;
    display: block;
}

@media (max-width: 960px) {
    .login-wrap {
        grid-template-columns: 1fr;
        max-width: 470px;
    }

    .login-brand-panel {
        min-height: auto;
        padding: 24px;
        border-radius: 26px;
    }

    .brand-content {
        min-height: auto;
    }

    .brand-title {
        font-size: 38px;
        margin-top: 22px;
    }

    .brand-mini-grid {
        margin-top: 22px;
    }
}

@media (max-width: 620px) {
    .login-shell {
        padding: 82px 14px 70px;
    }

    .theme-toggle {
        top: 16px;
        right: 14px;
        height: 40px;
    }

    .login-card,
    .login-brand-panel {
        border-radius: 22px;
    }

    .login-card-inner {
        padding: 28px 20px 24px;
    }

    .brand-mini-grid {
        grid-template-columns: 1fr;
    }

    .brand-title {
        font-size: 33px;
    }

    .login-options {
        align-items: flex-start;
        flex-direction: column;
    }

    .login-footer-inner {
        border-radius: 16px;
        line-height: 1.35;
    }
}
</style>

<!-- APOLO_CREDITO_DEV_STYLE_START -->
<style id="apolo-credito-dev-style">
.apolo-dev-credit,
.login-footer-inner .apolo-dev-credit{
    display:inline-flex!important;
    align-items:center!important;
    gap:5px!important;
}
.apolo-dev-link{
    position:relative!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    text-decoration:none!important;
    font-weight:950!important;
    letter-spacing:.015em!important;
    background:linear-gradient(90deg,#FFE55C 0%,#FFD700 30%,#E68A00 55%,#FFE55C 80%)!important;
    background-size:220% 100%!important;
    -webkit-background-clip:text!important;
    background-clip:text!important;
    color:transparent!important;
    text-shadow:0 0 14px rgba(255,184,0,.22)!important;
    animation:apoloDevShine 2.4s linear infinite, apoloDevPulse 1.9s ease-in-out infinite!important;
    pointer-events:auto!important;
}
.apolo-dev-link::after{
    content:""!important;
    position:absolute!important;
    left:0!important;
    right:0!important;
    bottom:-2px!important;
    height:1px!important;
    border-radius:999px!important;
    background:linear-gradient(90deg,transparent,#FFD700,transparent)!important;
    opacity:.85!important;
    transform:scaleX(.72)!important;
    transform-origin:center!important;
    animation:apoloDevUnderline 1.9s ease-in-out infinite!important;
}
.apolo-dev-link:hover{
    filter:brightness(1.12) saturate(1.14)!important;
    text-shadow:0 0 20px rgba(255,184,0,.45)!important;
}
.login-footer,
.login-footer-inner{
    pointer-events:auto!important;
}
@keyframes apoloDevShine{
    0%{background-position:0% 50%}
    100%{background-position:220% 50%}
}
@keyframes apoloDevPulse{
    0%,100%{transform:translateY(0) scale(1)}
    50%{transform:translateY(-1px) scale(1.035)}
}
@keyframes apoloDevUnderline{
    0%,100%{opacity:.45;transform:scaleX(.64)}
    50%{opacity:1;transform:scaleX(1)}
}
</style>
<!-- APOLO_CREDITO_DEV_STYLE_END -->

<!-- APOLO_DEV_SHARED_STYLE_START -->
<style id="apolo-dev-shared-style">
.apolo-dev-credit{
    display:inline-flex!important;
    align-items:center!important;
    gap:5px!important;
}
.apolo-dev-link{
    position:relative!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    gap:6px!important;
    text-decoration:none!important;
    font-weight:950!important;
    letter-spacing:.015em!important;
    background:linear-gradient(90deg,#FFE55C 0%,#FFD700 30%,#E68A00 55%,#FFE55C 80%)!important;
    background-size:220% 100%!important;
    -webkit-background-clip:text!important;
    background-clip:text!important;
    color:transparent!important;
    text-shadow:0 0 14px rgba(255,184,0,.22)!important;
    animation:apoloDevShine 2.8s linear infinite, apoloDevPulse 2.2s ease-in-out infinite!important;
    pointer-events:auto!important;
}
.apolo-dev-link svg{
    width:15px!important;
    height:15px!important;
    min-width:15px!important;
    stroke:#FFD700!important;
    color:#FFD700!important;
    filter:drop-shadow(0 0 7px rgba(255,184,0,.28))!important;
}
.apolo-dev-link::after{
    content:""!important;
    position:absolute!important;
    left:19px!important;
    right:0!important;
    bottom:-2px!important;
    height:1px!important;
    border-radius:999px!important;
    background:linear-gradient(90deg,transparent,#FFD700,transparent)!important;
    opacity:.82!important;
    transform:scaleX(.72)!important;
    transform-origin:center!important;
    animation:apoloDevUnderline 2.2s ease-in-out infinite!important;
}
.apolo-dev-link:hover{
    filter:brightness(1.12) saturate(1.14)!important;
    text-shadow:0 0 20px rgba(255,184,0,.45)!important;
}
@keyframes apoloDevShine{
    0%{background-position:0% 50%}
    100%{background-position:220% 50%}
}
@keyframes apoloDevPulse{
    0%,100%{transform:translateY(0) scale(1)}
    50%{transform:translateY(-1px) scale(1.025)}
}
@keyframes apoloDevUnderline{
    0%,100%{opacity:.42;transform:scaleX(.64)}
    50%{opacity:1;transform:scaleX(1)}
}
@media(prefers-reduced-motion:reduce){
    .apolo-dev-link,
    .apolo-dev-link::after,
    .apolo-stability-chip,
    .apolo-system-strip::before{
        animation:none!important;
    }
}
</style>
<!-- APOLO_DEV_SHARED_STYLE_END -->

<!-- APOLO_LOGIN_ENHANCE_V2_STYLE_START -->
<style id="apolo-login-enhance-v2-style">
.login-brand-panel,
.login-card{
    transform:translateZ(0)!important;
}
.login-brand-panel{
    isolation:isolate!important;
}
.login-brand-panel::before{
    will-change:transform, opacity!important;
}
.brand-kicker{
    position:relative!important;
    overflow:hidden!important;
}
.brand-kicker::after{
    content:""!important;
    position:absolute!important;
    inset:0 auto 0 -45%!important;
    width:38%!important;
    background:linear-gradient(90deg,transparent,rgba(255,255,255,.38),transparent)!important;
    transform:skewX(-18deg)!important;
    animation:apoloLightSweep 4.8s ease-in-out infinite!important;
    pointer-events:none!important;
}
.apolo-system-strip{
    position:relative!important;
    display:grid!important;
    grid-template-columns:repeat(3,minmax(0,1fr))!important;
    gap:10px!important;
    margin-top:22px!important;
    padding:12px!important;
    border-radius:20px!important;
    border:1px solid var(--border)!important;
    background:rgba(255,255,255,.30)!important;
    overflow:hidden!important;
}
body.dark .apolo-system-strip{
    background:rgba(255,255,255,.035)!important;
}
.apolo-system-strip::before{
    content:""!important;
    position:absolute!important;
    inset:-1px!important;
    border-radius:20px!important;
    background:linear-gradient(100deg,transparent,rgba(255,184,0,.13),transparent)!important;
    transform:translateX(-100%)!important;
    animation:apoloSystemFlow 5.8s ease-in-out infinite!important;
    pointer-events:none!important;
}
.apolo-stability-chip{
    position:relative!important;
    z-index:1!important;
    display:flex!important;
    align-items:center!important;
    gap:8px!important;
    min-height:42px!important;
    padding:9px 10px!important;
    border-radius:15px!important;
    border:1px solid rgba(255,184,0,.18)!important;
    background:rgba(255,184,0,.065)!important;
    color:var(--text)!important;
    font-size:11px!important;
    line-height:1.15!important;
    font-weight:900!important;
    animation:apoloChipBreath 3.4s ease-in-out infinite!important;
}
.apolo-stability-chip:nth-child(2){animation-delay:.4s!important}
.apolo-stability-chip:nth-child(3){animation-delay:.8s!important}
.apolo-stability-chip svg{
    width:17px!important;
    height:17px!important;
    min-width:17px!important;
    color:var(--primary-2)!important;
    stroke:currentColor!important;
}
.brand-mini-card{
    position:relative!important;
    overflow:hidden!important;
    transition:transform .18s ease, border-color .18s ease, background .18s ease!important;
}
.brand-mini-card:hover{
    transform:translateY(-2px)!important;
    border-color:rgba(255,184,0,.38)!important;
}
.apolo-card-enhanced{
    display:grid!important;
    grid-template-columns:38px minmax(0,1fr)!important;
    grid-template-areas:"icon title" "icon text"!important;
    align-items:center!important;
    column-gap:10px!important;
}
.apolo-card-icon{
    grid-area:icon!important;
    width:38px!important;
    height:38px!important;
    border-radius:14px!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    border:1px solid rgba(255,184,0,.30)!important;
    background:rgba(255,184,0,.10)!important;
    color:var(--primary-2)!important;
}
.apolo-card-icon svg{
    width:20px!important;
    height:20px!important;
    display:block!important;
}
.apolo-card-enhanced strong{
    grid-area:title!important;
}
.apolo-card-enhanced span:not(.apolo-card-icon){
    grid-area:text!important;
}
.login-status{
    display:inline-flex!important;
    align-items:center!important;
    gap:7px!important;
    color:var(--muted-2)!important;
}
.login-status .apolo-secure-icon{
    width:18px!important;
    height:18px!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    color:var(--success)!important;
    filter:drop-shadow(0 0 8px rgba(39,174,96,.20))!important;
}
.login-status .apolo-secure-icon svg{
    width:18px!important;
    height:18px!important;
}
.login-submit{
    isolation:isolate!important;
}
.login-submit::after{
    content:""!important;
    position:absolute!important;
    width:12px!important;
    height:12px!important;
    border-radius:50%!important;
    right:15px!important;
    top:50%!important;
    transform:translateY(-50%)!important;
    background:#111!important;
    opacity:.18!important;
    box-shadow:0 0 0 0 rgba(17,17,17,.24)!important;
    animation:apoloStableDot 2.6s ease-in-out infinite!important;
}
@keyframes apoloLightSweep{
    0%,62%,100%{left:-45%;opacity:0}
    72%{opacity:.8}
    88%{left:115%;opacity:0}
}
@keyframes apoloSystemFlow{
    0%,60%,100%{transform:translateX(-100%);opacity:0}
    70%{opacity:1}
    92%{transform:translateX(100%);opacity:0}
}
@keyframes apoloChipBreath{
    0%,100%{transform:translateY(0);box-shadow:none}
    50%{transform:translateY(-1px);box-shadow:0 10px 18px rgba(255,184,0,.07)}
}
@keyframes apoloStableDot{
    0%,100%{opacity:.16;box-shadow:0 0 0 0 rgba(17,17,17,.14)}
    50%{opacity:.34;box-shadow:0 0 0 6px rgba(17,17,17,.045)}
}
@media(max-width:960px){
    .apolo-system-strip{
        grid-template-columns:1fr!important;
    }
}
@media(max-width:620px){
    .apolo-card-enhanced{
        grid-template-columns:34px minmax(0,1fr)!important;
    }
    .apolo-card-icon{
        width:34px!important;
        height:34px!important;
    }
}
@media(prefers-reduced-motion:reduce){
    .brand-kicker::after,
    .apolo-system-strip::before,
    .apolo-stability-chip,
    .login-submit::after{
        animation:none!important;
    }
}
</style>
<!-- APOLO_LOGIN_ENHANCE_V2_STYLE_END -->
</head>

<body class="<?php echo $dark ? "dark" : ""; ?>">
<div class="login-shell">
    <button id="themeToggle" class="theme-toggle" type="button" aria-label="Alternar tema">
        <span id="themeIcon" class="theme-toggle-icon"></span>
        <span id="themeText">Tema</span>
    </button>

    <main class="login-wrap">
        <section class="login-brand-panel" aria-hidden="true">
            <div class="brand-content">
                <div>
                    <div class="brand-kicker">
                        <span class="svg-inline">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 8 12 3 3 8l9 5 9-5z"></path>
                                <path d="M3 8v8l9 5 9-5V8"></path>
                                <path d="M12 13v8"></path>
                            </svg>
                        </span>
                        Gestão comercial
                    </div>

                    <h2 class="brand-title">
                        Controle seu estoque com <span>clareza.</span>
                    </h2>

                    <p class="brand-text">
                        Um painel direto para acompanhar produtos, caixa, categorias e vendas com uma experiência visual limpa, segura e responsiva.
                    </p>
                </div>

                <div class="brand-mini-grid">
                    <div class="brand-mini-card apolo-card-enhanced" data-apolo-card="estoque">
                        <span class="apolo-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.15" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8 12 3 3 8l9 5 9-5z"></path><path d="M3 8v8l9 5 9-5V8"></path><path d="M12 13v8"></path></svg></span>
                        <strong>Estoque</strong>
                        <span>Produtos e status</span>
                    </div>
                    <div class="brand-mini-card apolo-card-enhanced" data-apolo-card="caixa">
                        <span class="apolo-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.15" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="5" width="16" height="14" rx="2"></rect><path d="M8 5V3h8v2"></path><path d="M4 10h16"></path><path d="M8 15h.01"></path><path d="M12 15h4"></path></svg></span>
                        <strong>Caixa</strong>
                        <span>Operação de venda</span>
                    </div>
                    <div class="brand-mini-card apolo-card-enhanced" data-apolo-card="equipe">
                        <span class="apolo-card-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.15" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg></span>
                        <strong>Equipe</strong>
                        <span>Acesso controlado</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="login-card">
            <div class="login-card-inner">
                <div class="logo-box">
                    <a href="<?php echo BASE_URL; ?>/index.php?url=auth/login" class="logo-link">
                        <img src="<?php echo rtrim((string)BASE_URL, '/'); ?>/assets/img/logo-jf-bebidas.svg?v=<?php echo @filemtime(APP_PATH . '/assets/img/logo-jf-bebidas.svg') ?: time(); ?>" alt="<?php echo htmlspecialchars((string)APP_NAME, ENT_QUOTES, 'UTF-8'); ?>" class="login-logo">
                    </a>
                </div>

                <div class="login-heading">
                    <h1>Acesse o painel</h1>
                    <p>Entre com suas credenciais para acessar o painel administrativo.</p>
                </div>

                <?php if (!empty($msg)): ?>
                    <div class="alert-login">
                        <?php echo htmlspecialchars($msg, ENT_QUOTES, "UTF-8"); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" class="login-form" action="<?php echo linkRota("auth", "login"); ?>">
                    <?php echo campoCsrf(); ?>

                    <div class="field">
                        <label for="email">E-mail</label>
                        <div class="input-wrap">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                    <path d="m3 7 9 6 9-6"></path>
                                </svg>
                            </span>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                placeholder="seu@email.com"
                                required
                                autofocus
                                autocomplete="email"
                                value="<?php echo htmlspecialchars($emailLembrado, ENT_QUOTES, "UTF-8"); ?>"
                            >
                        </div>
                    </div>

                    <div class="field">
                        <label for="senha">Senha</label>
                        <div class="input-wrap">
                            <span class="input-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="4" y="10" width="16" height="10" rx="2"></rect>
                                    <path d="M8 10V7a4 4 0 0 1 8 0v3"></path>
                                </svg>
                            </span>
                            <input
                                type="password"
                                name="senha"
                                id="senha"
                                placeholder="Digite sua senha"
                                required
                                autocomplete="current-password"
                            >
                        </div>
                    </div>

                    <div class="login-options">
                        <label class="remember" for="lembrar">
                            <input
                                type="checkbox"
                                name="lembrar"
                                id="lembrar"
                                value="1"
                                <?php echo $lembrarMarcado ? "checked" : ""; ?>
                            >
                            <span>Lembrar meu e-mail</span>
                        </label>

                        <span class="login-status"><b>Seguro</b> SSL interno</span>
                    </div>

                    <button type="submit" class="login-submit">
                        <span>Entrar no painel</span>
                        <span class="svg-inline">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14"></path>
                                <path d="m13 6 6 6-6 6"></path>
                            </svg>
                        </span>
                    </button>
                </form>

                <div class="security-line">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 2 4 5v6c0 5 3.5 9 8 11 4.5-2 8-6 8-11V5l-8-3z"></path>
                        <path d="m9 12 2 2 4-5"></path>
                    </svg>
                    <span>Sessão protegida com controle de acesso por perfil.</span>
                </div>
            </div>
        </section>
    </main>

    <footer class="login-footer">
        <div class="login-footer-inner">
            JF Bebidas • Painel Administrativo • © <?php echo date("Y"); ?> • <span class="apolo-dev-credit">Desenvolvimento <a class="apolo-dev-link" href="https://www.instagram.com/sf_apolo/" target="_blank" rel="noopener noreferrer"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.15" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><path d="M17.5 6.5h.01"></path></svg><span>Apolo Ferro</span></a></span>
        </div>
    </footer>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const body = document.body;
    const btn = document.getElementById("themeToggle");
    const icon = document.getElementById("themeIcon");
    const text = document.getElementById("themeText");

    const lua = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.8A9 9 0 1 1 11.2 3 7 7 0 0 0 21 12.8z"></path></svg>';
    const sol = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2"></path><path d="M12 20v2"></path><path d="m4.93 4.93 1.41 1.41"></path><path d="m17.66 17.66 1.41 1.41"></path><path d="M2 12h2"></path><path d="M20 12h2"></path><path d="m6.34 17.66-1.41 1.41"></path><path d="m19.07 4.93-1.41 1.41"></path></svg>';

    function applyThemeLabel() {
        const isDark = body.classList.contains("dark");
        if (icon) icon.innerHTML = isDark ? sol : lua;
        if (text) text.textContent = isDark ? "Claro" : "Escuro";
    }

    applyThemeLabel();

    if (btn) {
        btn.addEventListener("click", function () {
            const isDark = body.classList.toggle("dark");
            document.cookie = "tema_escuro=" + (isDark ? "true" : "false") + ";path=/;max-age=" + (86400 * 365);
            applyThemeLabel();
        });
    }
});
</script>
</body>
</html>