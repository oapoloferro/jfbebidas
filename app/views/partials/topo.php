<?php
/* APOLO_HISTORICO_PAGAMENTOS_ENDPOINT_START */
$apoloHistoricoPagamentosHelper = (defined("APP_PATH") ? APP_PATH : dirname(__DIR__, 3)) . "/app/core/helpers/ApoloHistoricoPagamentos.php";
if (file_exists($apoloHistoricoPagamentosHelper)) {
    require_once $apoloHistoricoPagamentosHelper;
    if (class_exists("ApoloHistoricoPagamentos")) {
        ApoloHistoricoPagamentos::handleEndpoint();
    }
}
/* APOLO_HISTORICO_PAGAMENTOS_ENDPOINT_END */

/* APOLO_HISTORICO_INSIGHTS_ENDPOINT_START */
$apoloHistoricoHelper = (defined("APP_PATH") ? APP_PATH : dirname(__DIR__, 3)) . "/app/core/helpers/ApoloHistoricoInsights.php";
if (file_exists($apoloHistoricoHelper)) {
    require_once $apoloHistoricoHelper;
    if (class_exists("ApoloHistoricoInsights")) {
        ApoloHistoricoInsights::handleEndpoint();
    }
}
/* APOLO_HISTORICO_INSIGHTS_ENDPOINT_END */

/* APOLO_NOTIFICACOES_ENDPOINT_START */
$apoloNotifHelper = (defined("APP_PATH") ? APP_PATH : dirname(__DIR__, 3)) . "/app/core/helpers/ApoloNotificacoes.php";
if (file_exists($apoloNotifHelper)) {
    require_once $apoloNotifHelper;
    if (class_exists("ApoloNotificacoes")) {
        ApoloNotificacoes::handleEndpoint();
    }
}
/* APOLO_NOTIFICACOES_ENDPOINT_END */

/* APOLO_MANTER_SESSAO_TOPO_START */
if (isset($_GET["_apolo_renovar_sessao"]) && (string)$_GET["_apolo_renovar_sessao"] === "1") {
    if (class_exists("Auth")) {
        if (method_exists("Auth", "renovarAgora")) {
            Auth::renovarAgora();
        } else {
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }

            if (isset($_SESSION["login"])) {
                $agora = time();
                $_SESSION["auth_inicio_em"] = $agora;
                $_SESSION["auth_ultimo_uso"] = $agora;
                $_SESSION["auth_expira_em"] = $agora + 3600;
            }
        }
    }

    $params = $_GET;
    unset($params["_apolo_renovar_sessao"], $params["_apolo_ts"]);

    $path = strtok($_SERVER["REQUEST_URI"] ?? "", "?");
    if ($path === false || $path === "") {
        $path = "/index.php";
    }

    $redirect = $path . (!empty($params) ? "?" . http_build_query($params) : "");

    if (!headers_sent()) {
        header("Location: " . $redirect);
        exit;
    }

    echo '<script>window.location.href=' . json_encode($redirect) . ';</script>';
    exit;
}
/* APOLO_MANTER_SESSAO_TOPO_END */

$dark = isset($_COOKIE["tema_escuro"]) && $_COOKIE["tema_escuro"] === "true";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<title><?php echo APP_NAME; ?> - Painel</title>
<link rel="icon" type="image/svg+xml" href="<?php echo BASE_URL; ?>/assets/img/favicon.svg">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo rtrim((string)BASE_URL, '/'); ?>/assets/css/jf-admin-correcao-sem-duplicacoes.css?v=<?php echo @filemtime(APP_PATH . '/assets/css/jf-admin-correcao-sem-duplicacoes.css') ?: time(); ?>">

<link rel="stylesheet" href="<?php echo rtrim((string)BASE_URL, "/"); ?>/assets/css/jf-admin-minimal-performance.css?v=<?php echo @filemtime(APP_PATH . "/assets/css/jf-admin-minimal-performance.css") ?: time(); ?>">

<link rel="stylesheet" href="<?php echo rtrim((string)BASE_URL, "/"); ?>/assets/css/jf-sessao.css?v=<?php echo @filemtime(APP_PATH . "/assets/css/jf-sessao.css") ?: time(); ?>">

<!-- APOLO_SESSAO_FIXA_V3_START -->
<style id="apolo-sessao-fixa-v3-style">
.user-connected-line-apolo{
    display:inline-flex!important;
    align-items:center!important;
    gap:8px!important;
    flex-wrap:wrap!important;
    justify-content:center!important;
}
.user-connected-line-apolo .user-session-chip{
    margin-left:4px!important;
}
.user-session-chip.jf-session-warn,
.user-session-chip.sessao-aviso{
    border-color:rgba(255,184,0,.62)!important;
    color:var(--primary-dark)!important;
}
body.dark .user-session-chip.jf-session-warn,
body.dark .user-session-chip.sessao-aviso{
    color:var(--primary)!important;
}
.user-session-chip.jf-session-danger,
.user-session-chip.sessao-critica{
    border-color:rgba(231,76,60,.72)!important;
    color:var(--danger)!important;
}
</style>

<script id="apolo-sessao-fixa-v3-script">
(function () {
    if (window.__apoloSessaoFixaV3) return;
    window.__apoloSessaoFixaV3 = true;

    function normalizarTexto(s) {
        return String(s || '')
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/\s+/g, ' ')
            .trim();
    }

    function moverChipSessao() {
        var greeting = document.querySelector('.user-greeting');
        if (!greeting) return;

        var chip = greeting.querySelector('.user-session-chip');
        if (!chip) return;

        var spans = Array.prototype.slice.call(greeting.querySelectorAll('span'));
        var conectado = null;

        for (var i = 0; i < spans.length; i++) {
            var t = normalizarTexto(spans[i].textContent);
            if (t.indexOf('conectado como') >= 0) {
                conectado = spans[i];
                break;
            }
        }

        if (!conectado) return;

        conectado.classList.add('user-connected-line-apolo');

        if (!conectado.contains(chip)) {
            conectado.appendChild(chip);
        }
    }

    document.addEventListener('DOMContentLoaded', moverChipSessao);
    setTimeout(moverChipSessao, 100);
    setTimeout(moverChipSessao, 500);
})();
</script>
<!-- APOLO_SESSAO_FIXA_V3_END -->

<!-- JF_MINHA_LOGO_INLINE_V4_CSS_START -->
<style id="jf-minha-logo-inline-v4-style">
header.jf-topbar{
    display:flex!important;
    align-items:center!important;
    gap:14px!important;
}
header.jf-topbar > .jf-minha-logo-inline-v4,
header.jf-topbar .jf-minha-logo-inline-v4{
    display:flex!important;
    align-items:center!important;
    justify-content:flex-start!important;
    flex:0 0 auto!important;
    min-width:76px!important;
    width:auto!important;
    height:auto!important;
    opacity:1!important;
    visibility:visible!important;
    overflow:visible!important;
    position:relative!important;
    z-index:80!important;
}
header.jf-topbar .jf-minha-logo-link{
    display:flex!important;
    align-items:center!important;
    gap:10px!important;
    justify-content:center!important;
    min-height:62px!important;
    padding:6px 8px!important;
    border-radius:18px!important;
    text-decoration:none!important;
    background:transparent!important;
    border:none!important;
    box-shadow:none!important;
    opacity:1!important;
    visibility:visible!important;
}
header.jf-topbar .jf-minha-logo-svg{
    display:flex!important;
    width:56px!important;
    min-width:56px!important;
    height:56px!important;
    align-items:center!important;
    justify-content:center!important;
    opacity:1!important;
    visibility:visible!important;
}
header.jf-topbar .jf-minha-logo-svg svg{
    display:block!important;
    width:56px!important;
    height:56px!important;
    max-width:none!important;
    max-height:none!important;
    overflow:visible!important;
}
header.jf-topbar .jf-minha-logo-text{
    display:none!important;
}
header.jf-topbar .jf-nav{
    min-width:0!important;
    flex:1 1 auto!important;
}
@media(max-width:820px){
    header.jf-topbar{
        flex-wrap:wrap!important;
    }
    header.jf-topbar > .jf-minha-logo-inline-v4,
    header.jf-topbar .jf-minha-logo-inline-v4{
        width:100%!important;
        justify-content:center!important;
    }
    header.jf-topbar .jf-minha-logo-link{
        min-height:56px!important;
    }
    header.jf-topbar .jf-nav{
        width:100%!important;
        overflow-x:auto!important;
        white-space:nowrap!important;
    }
}
</style>
<!-- JF_MINHA_LOGO_INLINE_V4_CSS_END -->


</head>
<body class="<?php echo $dark ? 'dark' : ''; ?>">
<?php
$bannerCookies = APP_PATH . "/app/views/partials/banner_cookies.php";
if (file_exists($bannerCookies)) {
    require_once $bannerCookies;
}
?>
<header class="jf-topbar">
    <!-- JF_MINHA_LOGO_INLINE_V4_START -->
    <div class="jf-topbar-logo jf-minha-logo-inline-v4" data-jf-inline-logo="1">
    <a class="jf-minha-logo-link" href="<?php echo linkRota('produto', 'index'); ?>" aria-label="<?php echo htmlspecialchars((string)APP_NAME, ENT_QUOTES, 'UTF-8'); ?>">
        <span class="jf-minha-logo-svg" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 256 256" width="100%" height="100%">
  <defs>
    <linearGradient id="gold-grad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#FFE55C" />
      <stop offset="40%" stop-color="#FFD700" />
      <stop offset="100%" stop-color="#E68A00" />
    </linearGradient>

    <filter id="glow" x="-20%" y="-20%" width="140%" height="140%">
      <feGaussianBlur stdDeviation="6" result="blur" />
      <feComponentTransfer in="blur" result="glow">
        <feFuncA type="linear" slope="0.5" />
      </feComponentTransfer>
      <feComposite in="SourceGraphic" in2="glow" operator="over" />
    </filter>
  </defs>

  <rect
    x="24" y="24"
    width="208" height="208"
    rx="48"
    fill="none"
    stroke="url(#gold-grad)"
    stroke-width="14"
    filter="url(#glow)" />

  <text
    x="128"
    y="168"
    font-family="'Playfair Display', 'Didot', 'Georgia', 'Times New Roman', serif"
    font-size="120"
    font-weight="bold"
    fill="url(#gold-grad)"
    text-anchor="middle"
    filter="url(#glow)">
    JF
  </text>
</svg></span>
        <span class="jf-minha-logo-text"><?php echo htmlspecialchars((string)APP_NAME, ENT_QUOTES, 'UTF-8'); ?></span>
    </a>
</div>
    <!-- JF_MINHA_LOGO_INLINE_V4_END -->


<nav class="jf-nav">
        <a href="<?php echo linkRota('venda', 'pdv'); ?>"><?php echo function_exists('icone') ? icone('caixa', 16) : ''; ?> Caixa</a>
        <a href="<?php echo linkRota('produto', 'index'); ?>"><?php echo function_exists('icone') ? icone('estoque', 16) : ''; ?> Estoque</a>
        <a href="<?php echo linkRota('compra', 'index'); ?>"><?php echo function_exists('icone') ? icone('historico', 16) : ''; ?> Histórico</a>

        <?php if (class_exists('Auth') && Auth::podeGerenciar()): ?>
            <a href="<?php echo linkRota('categoria', 'index'); ?>"><?php echo function_exists('icone') ? icone('tag', 16) : ''; ?> Categorias</a>
        <?php endif; ?>

        <?php if (class_exists('Auth') && Auth::admin()): ?>
            <a href="<?php echo linkRota('usuario', 'index'); ?>"><?php echo function_exists('icone') ? icone('usuarios', 16) : ''; ?> Equipe</a>
            <a href="<?php echo linkRota('auth', 'logs'); ?>"><?php echo function_exists('icone') ? icone('escudo', 16) : ''; ?> Logs</a>
        <?php endif; ?>

        <a href="<?php echo linkRota('usuario', 'minhaConta'); ?>"><?php echo function_exists('icone') ? icone('usuario', 16) : ''; ?> Conta</a>
        <button id="tg" type="button" class="jf-theme-btn"><span id="tg-icon"><?php echo function_exists('icone') ? icone('lua', 16) : ''; ?></span><span>Tema</span></button>
        <a href="<?php echo linkRota('auth', 'logout'); ?>" class="jf-sair"><?php echo function_exists('icone') ? icone('sair', 16) : ''; ?> Sair</a>
    
        <!-- JF_NOTIFICACOES_SINO_V2_START -->
        <button id="jfNotifBellBtn" type="button" class="jf-notif-bell-btn" title="Notificações" aria-label="Notificações">
            <span class="jf-notif-bell-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path>
                    <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                </svg>
            </span>
            <span id="jfNotifBellBadge" class="jf-notif-bell-badge" hidden>0</span>
        </button>
        <!-- JF_NOTIFICACOES_SINO_V2_END -->
    </nav>

    


    
    <div class="jf-userbar">
        <span>Conectado como <b><?php echo htmlspecialchars(class_exists('Auth') ? Auth::nome() : '', ENT_QUOTES, 'UTF-8'); ?></b></span>
        <?php if (class_exists('Auth') && method_exists('Auth', 'tipoLabel')): ?>
            <span class="jf-user-badge"><?php echo htmlspecialchars(Auth::tipoLabel(), ENT_QUOTES, 'UTF-8'); ?></span>
        <?php endif; ?>
    </div>

    <!-- JF_SESSAO_PAINEL_START -->
    <div class="user-bar">
        <div class="user-greeting">
            <?php if (class_exists("Auth") && method_exists("Auth", "timestampExpiracao")): ?>
                <span class="user-session-chip" id="userSessionChip" title="Tempo restante da sessão administrativa">
                    <span class="jf-session-dot" aria-hidden="true"></span>
                    Sessão expira em: <strong id="sessionTimerText">--:--</strong>
                </span>
                <span id="sessionTimer" data-expira="<?php echo (int)Auth::timestampExpiracao(); ?>" style="display:none"></span>
            <?php endif; ?>
        </div>
    </div>
    <!-- JF_SESSAO_PAINEL_END -->
</header>

<main class="ct jf-main">
<?php if (isset($_COOKIE['ultimo_vendido'])): ?>
    <div class="jf-alert-last-sale">
        <?php echo function_exists('icone') ? icone('check', 16) : ''; ?> Última venda: <b><?php echo htmlspecialchars($_COOKIE['ultimo_vendido'], ENT_QUOTES, 'UTF-8'); ?></b>
    </div>
<?php endif; ?>