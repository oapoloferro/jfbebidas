<?php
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
</head>
<body class="<?php echo $dark ? 'dark' : ''; ?>">
<?php
$bannerCookies = APP_PATH . "/app/views/partials/banner_cookies.php";
if (file_exists($bannerCookies)) {
    require_once $bannerCookies;
}
?>
<header class="jf-topbar">
    <div class="jf-topbar-logo">
        <a href="<?php echo linkRota('produto', 'index'); ?>">
            <img src="<?php echo BASE_URL; ?>/assets/img/logo-horizontal.svg" alt="<?php echo APP_NAME; ?>">
        </a>
    </div>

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
    </nav>

    <div class="jf-userbar">
        <span>Conectado como <b><?php echo htmlspecialchars(class_exists('Auth') ? Auth::nome() : '', ENT_QUOTES, 'UTF-8'); ?></b></span>
        <?php if (class_exists('Auth') && method_exists('Auth', 'tipoLabel')): ?>
            <span class="jf-user-badge"><?php echo htmlspecialchars(Auth::tipoLabel(), ENT_QUOTES, 'UTF-8'); ?></span>
        <?php endif; ?>
    </div>
</header>

<main class="ct jf-main">
<?php if (isset($_COOKIE['ultimo_vendido'])): ?>
    <div class="jf-alert-last-sale">
        <?php echo function_exists('icone') ? icone('check', 16) : ''; ?> Última venda: <b><?php echo htmlspecialchars($_COOKIE['ultimo_vendido'], ENT_QUOTES, 'UTF-8'); ?></b>
    </div>
<?php endif; ?>