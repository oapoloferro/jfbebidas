<?php

/*
|--------------------------------------------------------------------------
| Dados oficiais da empresa
|--------------------------------------------------------------------------
*/
if (file_exists(__DIR__ . "/empresa.php")) {
    require_once __DIR__ . "/empresa.php";
}

date_default_timezone_set("America/Sao_Paulo"); define("APP_NAME", "JF Bebidas");
define("APP_PATH", dirname(__DIR__)); $protocol = (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off") || (isset($_SERVER["SERVER_PORT"]) && $_SERVER["SERVER_PORT"] == 443) ? "https://" : "http://"; $domainName = $_SERVER["HTTP_HOST"] ?? "localhost";
$scriptName = str_replace("\\", "/", dirname($_SERVER["SCRIPT_NAME"] ?? ""));
$scriptName = $scriptName === "/" ? "" : $scriptName; define("BASE_URL", $protocol. $domainName. $scriptName); define("CATEGORIAS", [ "Cervejas", "Destilados", "Vinhos", "Refrigerantes", "Água", "Sucos", "Energéticos", "Petiscos", "Outros",
]); if (defined("APP_PATH") && file_exists(APP_PATH. "/app/core/helpers/produtostatus.php")) { require_once APP_PATH. "/app/core/helpers/produtostatus.php"; } 