<?php
function linkRota($c, $a = "index", $p = [])
{ $l = BASE_URL. "/index.php?url=". $c. "/". $a; foreach ($p as $k => $v) { $l.= "&". $k. "=". urlencode($v); } return $l;
} function formatarPrecoBR($v)
{ return "R$ ". number_format((float) $v, 2, ",", ".");
} function limparPrecoForm($p)
{ $p = str_replace(".", "", $p); $p = str_replace(",", ".", $p); return (float) $p;
} function statusEstoque($q)
{ $q = (int) $q; if ($q === 0) { return '<span class="st-off">Esgotado</span>'; } if ($q <= 5) { return '<span class="st-baixo">Baixo Estoque</span>'; } return '<span class="st-on">Disponível</span>';
} function exibirMensagem($m)
{ if (empty($m)) { return ""; } $c = strpos(strtolower($m), "erro") !== false ? "al-err" : "al-ok"; return '<div class="al '. $c. '">'. htmlspecialchars($m). "</div>";
} // Alias para compatibilidade (algumas views usam exibirMsg)
function exibirMsg($m)
{ return exibirMensagem($m);
} function exibirErros($e)
{ if (empty($e)) { return ""; } $h = '<div class="al al-err"><ul>'; foreach ($e as $i) { $h.= "<li>". htmlspecialchars($i). "</li>"; } return $h. "</ul></div>";
} // Proteção CSRF
function csrfToken()
{ if (session_status() === PHP_SESSION_NONE) { session_start(); } if (!isset($_SESSION["csrf_token"])) { $_SESSION["csrf_token"] = bin2hex(random_bytes(32)); } return $_SESSION["csrf_token"];
} function csrfValido($token)
{ if (session_status() === PHP_SESSION_NONE) { session_start(); } return isset($_SESSION["csrf_token"]) && hash_equals($_SESSION["csrf_token"], $token);
} function campoCsrf()
{ return '<input type="hidden" name="csrf_token" value="'. csrfToken(). '">';
}
