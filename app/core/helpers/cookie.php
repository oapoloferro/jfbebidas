<?php
if (!class_exists("Cookie")) { class Cookie { public static function set($n, $v, $e) { $secure = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off"; setcookie($n, $v, [ "expires" => time() + $e, "path" => "/", "secure" => $secure, "httponly" => true, "samesite" => "Lax", ]); $_COOKIE[$n] = $v; } public static function get($n) { return $_COOKIE[$n] ?? null; } public static function delete($n)
        {
            $secure = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";

            setcookie($n, "", [
                "expires" => time() - 3600,
                "path" => "/",
                "secure" => $secure,
                "httponly" => true,
                "samesite" => "Lax",
            ]);

            if (isset($_COOKIE[$n])) {
                unset($_COOKIE[$n]);
            }
        } public static function existe($n) { return isset($_COOKIE[$n]); } public static function processarAceite() { if (isset($_GET["aceitar_cookies"])) { self::set("cookie_consent", "aceito", 86400 * 365); header("Location: ". strtok($_SERVER["REQUEST_URI"], "?")); exit(); } } public static function registrarVisita() { $v = (int) (self::get("total_visitas") ?? 0); self::set("total_visitas", (string) ($v + 1), 86400 * 30); } }
}
