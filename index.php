<?php
$raiz = __DIR__; require_once $raiz. "/config/config.php";
require_once $raiz. "/config/database.php";
require_once $raiz. "/app/core/helpers/cookie.php";
require_once $raiz. "/app/core/helpers/auth.php";
require_once $raiz. "/app/core/helpers/helpers.php";
require_once $raiz. "/app/core/helpers/icones.php";
require_once $raiz. "/app/core/controller.php";
require_once $raiz. "/app/core/model.php";
require_once $raiz. "/app/models/usuario.php";
require_once $raiz. "/app/models/produto.php";
require_once $raiz. "/app/models/compra.php";
require_once $raiz. "/app/models/venda.php";
require_once $raiz. "/app/models/categoria.php";
require_once $raiz. "/app/models/estatistica.php"; require_once $raiz. "/app/core/app.php"; Auth::iniciar(); $app = new App();
