<?php

if (!class_exists("Auth")) {
    class Auth
    {
        const NIVEL_ADMIN = "admin";
        const NIVEL_GERENTE = "gerente";
        const NIVEL_VENDEDOR = "vendedor";
        const TIMEOUT_SESSAO = 3600; // 60 minutos

        public static function iniciar()
        {
            if (session_status() === PHP_SESSION_NONE) {
                $secure = !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off";

                session_set_cookie_params([
                    "lifetime" => 0,
                    "path" => "/",
                    "domain" => "",
                    "secure" => $secure,
                    "httponly" => true,
                    "samesite" => "Lax"
                ]);

                ini_set("session.use_only_cookies", "1");
                ini_set("session.use_strict_mode", "1");

                session_start();
            }

            self::normalizarSessaoAntiga();
        }

        private static function normalizarSessaoAntiga()
        {
            if (!isset($_SESSION["login"])) {
                return;
            }

            $agora = time();

            if (empty($_SESSION["auth_inicio_em"])) {
                $_SESSION["auth_inicio_em"] = $agora;
            }

            if (empty($_SESSION["auth_ultimo_uso"])) {
                $_SESSION["auth_ultimo_uso"] = $agora;
            }

            if (empty($_SESSION["auth_ip"])) {
                $_SESSION["auth_ip"] = self::getIpReal();
            }

            if (empty($_SESSION["auth_user_agent"])) {
                $_SESSION["auth_user_agent"] = $_SERVER["HTTP_USER_AGENT"] ?? "";
            }

            /*
             * Importante:
             * Se a sessão veio de uma versão antiga sem auth_expira_em,
             * damos 60 minutos a partir de agora, em vez de quebrar o usuário.
             */
            if (empty($_SESSION["auth_expira_em"])) {
                /* APOLO_SESSAO_FIXA_V3_AUTH_START */
                if (empty($_SESSION["auth_expira_em"])) {
                    $_SESSION["auth_expira_em"] = $agora + self::TIMEOUT_SESSAO;
                }
/* APOLO_SESSAO_FIXA_V3_AUTH_END */
            }
        }

        public static function login($u)
        {
            self::iniciar();
            session_regenerate_id(true);

            $agora = time();

            $_SESSION["login"] = $u["email"];
            $_SESSION["nome"] = $u["nome"];
            $_SESSION["usuario_id"] = (int)$u["id"];
            $_SESSION["usuario_nome"] = $u["nome"];
            $_SESSION["usuario_nivel"] = $u["tipo"];
            $_SESSION["auth_ip"] = self::getIpReal();
            $_SESSION["auth_user_agent"] = $_SERVER["HTTP_USER_AGENT"] ?? "";
            $_SESSION["auth_inicio_em"] = $agora;
            $_SESSION["auth_ultimo_uso"] = $agora;
            $_SESSION["auth_expira_em"] = $agora + self::TIMEOUT_SESSAO;

            self::registrarLog("LOGIN_OK", (string)$u["email"], "Login realizado com sucesso para {$u["nome"]}.");
        }

        public static function logout($motivo = "LOGOUT")
        {
            self::iniciar();

            $email = self::email();
            $nome = self::nome();

            if (!empty($email)) {
                self::registrarLog($motivo, $email, "Sessão encerrada para {$nome}.");
            }

            self::limparSessao();
        }

        private static function limparSessao()
        {
            self::iniciar();

            $_SESSION = [];

            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();

                setcookie(
                    session_name(),
                    "",
                    time() - 42000,
                    $params["path"],
                    $params["domain"],
                    $params["secure"],
                    $params["httponly"]
                );
            }

            session_unset();
            session_destroy();
        }

        public static function logado()
        {
            self::iniciar();

            if (!isset($_SESSION["login"])) {
                return false;
            }

            if (self::sessionExpirou(false)) {
                return false;
            }

            return true;
        }

        public static function exigirLogin()
        {
            self::iniciar();

            if (!isset($_SESSION["login"])) {
                header("Location: " . BASE_URL . "/index.php?url=auth/login");
                exit();
            }

            if (self::sessionExpirou(false)) {
                $email = self::email();

                self::registrarLog(
                    "SESSION_EXPIRED",
                    $email,
                    "Sessão expirada automaticamente após 60 minutos."
                );

                self::limparSessao();

                header("Location: " . BASE_URL . "/index.php?url=auth/login&erro=Sessão+expirada");
                exit();
            }

            if (self::sessaoSuspeita()) {
                $email = self::email();

                self::registrarLog(
                    "SESSION_INVALID",
                    $email,
                    "Sessão encerrada por alteração de navegador/dispositivo."
                );

                self::limparSessao();

                header("Location: " . BASE_URL . "/index.php?url=auth/login&erro=Sessão+inválida");
                exit();
            }

            self::renovar();
        }

        private static function sessaoSuspeita()
        {
            $uaAtual = $_SERVER["HTTP_USER_AGENT"] ?? "";
            $uaSessao = $_SESSION["auth_user_agent"] ?? "";

            if (!empty($uaSessao) && !hash_equals((string)$uaSessao, (string)$uaAtual)) {
                return true;
            }

            return false;
        }

        public static function exigirAdmin()
        {
            self::exigirLogin();

            if (($_SESSION["usuario_nivel"] ?? "") !== self::NIVEL_ADMIN) {
                header("Location: " . BASE_URL . "/index.php?erro=Acesso+restrito+ao+administrador.");
                exit();
            }
        }

        public static function exigirGerente()
        {
            self::exigirLogin();

            $nivel = $_SESSION["usuario_nivel"] ?? "";

            if ($nivel !== self::NIVEL_ADMIN && $nivel !== self::NIVEL_GERENTE) {
                header("Location: " . BASE_URL . "/index.php?erro=Acesso+restrito+a+gerentes+e+administradores.");
                exit();
            }
        }

        public static function exigirGerenteOuAdmin()
        {
            self::exigirGerente();
        }

        public static function exigirVendedor()
        {
            self::exigirLogin();
        }

        public static function renovar()
        {
            self::iniciar();

            if (isset($_SESSION["login"])) {
                $agora = time();

                /*
                 * APOLO_SESSAO_NAO_RESETAR_START
                 * Atualiza somente o último uso.
                 * NÃO renova auth_expira_em a cada navegação.
                 * Assim o contador não volta para 60:00 ao mudar de Caixa para Estoque.
                 */
                $_SESSION["auth_ultimo_uso"] = $agora;

                if (empty($_SESSION["auth_inicio_em"])) {
                    $_SESSION["auth_inicio_em"] = $agora;
                }

                if (empty($_SESSION["auth_expira_em"])) {
                    $_SESSION["auth_expira_em"] = ((int)$_SESSION["auth_inicio_em"]) + self::TIMEOUT_SESSAO;
                }
                /* APOLO_SESSAO_NAO_RESETAR_END */
            }
        }
        /* APOLO_MANTER_SESSAO_AUTH_START */
        public static function renovarAgora()
        {
            self::iniciar();

            if (isset($_SESSION["login"])) {
                $agora = time();

                $_SESSION["auth_inicio_em"] = $agora;
                $_SESSION["auth_ultimo_uso"] = $agora;
                $_SESSION["auth_expira_em"] = $agora + self::TIMEOUT_SESSAO;
            }
        }
        /* APOLO_MANTER_SESSAO_AUTH_END */

        public static function id()
        {
            self::iniciar();
            return $_SESSION["usuario_id"] ?? null;
        }

        public static function nome()
        {
            self::iniciar();
            return $_SESSION["usuario_nome"] ?? $_SESSION["nome"] ?? "";
        }

        public static function email()
        {
            self::iniciar();
            return $_SESSION["login"] ?? "";
        }

        public static function tipo()
        {
            self::iniciar();
            return $_SESSION["usuario_nivel"] ?? "";
        }

        public static function admin()
        {
            return self::tipo() === self::NIVEL_ADMIN;
        }

        public static function gerente()
        {
            return self::tipo() === self::NIVEL_GERENTE;
        }

        public static function vendedor()
        {
            $tipo = self::tipo();
            return $tipo === self::NIVEL_VENDEDOR || $tipo === "usuario";
        }

        public static function adminOuGerente()
        {
            return self::admin() || self::gerente();
        }

        public static function podeGerenciar()
        {
            return self::admin() || self::gerente();
        }

        public static function podeVerEstatisticas()
        {
            return self::podeGerenciar();
        }

        public static function podeAdministrar()
        {
            return self::admin();
        }

        public static function ip()
        {
            self::iniciar();
            return $_SESSION["auth_ip"] ?? "";
        }

        public static function tempoSessao()
        {
            self::iniciar();

            if (!isset($_SESSION["auth_inicio_em"])) {
                return 0;
            }

            return round((time() - (int)$_SESSION["auth_inicio_em"]) / 60, 1);
        }

        public static function tempoRestante()
        {
            self::iniciar();

            if (!isset($_SESSION["auth_expira_em"])) {
                return 0;
            }

            $restante = (int)$_SESSION["auth_expira_em"] - time();

            return $restante > 0 ? round($restante / 60, 1) : 0;
        }

        public static function segundosRestantes()
        {
            self::iniciar();

            if (!isset($_SESSION["auth_expira_em"])) {
                return 0;
            }

            $restante = (int)$_SESSION["auth_expira_em"] - time();

            return max(0, $restante);
        }

        public static function timestampExpiracao()
        {
            self::iniciar();
            return $_SESSION["auth_expira_em"] ?? null;
        }

        public static function sessionExpirou($iniciar = true)
        {
            if ($iniciar) {
                self::iniciar();
            }

            if (!isset($_SESSION["auth_expira_em"])) {
                return true;
            }

            return time() >= (int)$_SESSION["auth_expira_em"];
        }

        public static function tipoLabel($tipo = null)
        {
            $tipo = $tipo ?? self::tipo();

            $labels = [
                "admin" => "Administrador",
                "gerente" => "Gerente",
                "vendedor" => "Vendedor",
                "usuario" => "Vendedor"
            ];

            return $labels[$tipo] ?? "Vendedor";
        }

        public static function tipoIcone($tipo = null)
        {
            $tipo = $tipo ?? self::tipo();

            $icones = [
                "admin" => "👑",
                "gerente" => "👔",
                "vendedor" => "🛒",
                "usuario" => "🛒"
            ];

            return $icones[$tipo] ?? "🛒";
        }

        public static function nivelBadge()
        {
            return self::tipoIcone() . " " . self::tipoLabel();
        }

        public static function nivelLabel($tipo = null)
        {
            return self::tipoLabel($tipo);
        }

        public static function nivelIcone($tipo = null)
        {
            return self::tipoIcone($tipo);
        }
        public static function getIpReal()
        {
            $remote = $_SERVER["REMOTE_ADDR"] ?? "";

            if (!filter_var($remote, FILTER_VALIDATE_IP)) {
                return "desconhecido";
            }

            /*
             * Segurança:
             * HTTP_CLIENT_IP e HTTP_X_FORWARDED_FOR são headers controláveis pelo cliente.
             * Só devem ser aceitos quando a requisição veio de um proxy conhecido.
             *
             * Para usar proxy real, defina em config:
             * const TRUSTED_PROXY_IPS = ["127.0.0.1"];
             * ou
             * define("TRUSTED_PROXY_IPS", ["127.0.0.1"]);
             */
            $trustedProxies = [];
            if (defined("TRUSTED_PROXY_IPS") && is_array(TRUSTED_PROXY_IPS)) {
                $trustedProxies = TRUSTED_PROXY_IPS;
            }

            if (in_array($remote, $trustedProxies, true)) {
                $forwarded = $_SERVER["HTTP_X_FORWARDED_FOR"] ?? "";
                if ($forwarded !== "") {
                    $ips = explode(",", $forwarded);
                    $candidate = trim((string)$ips[0]);

                    if (filter_var($candidate, FILTER_VALIDATE_IP)) {
                        return $candidate;
                    }
                }
            }

            return $remote;
        }

        public static function registrarLog($acao, $email = "", $detalhes = "", $nivel = "INFO")
        {
            $dir = defined("APP_PATH")
                ? APP_PATH . "/logs"
                : dirname(__DIR__, 3) . "/logs";

            if (!is_dir($dir)) {
                @mkdir($dir, 0777, true);
            }

            if (is_dir($dir)) {
                $index = $dir . "/index.php";
                if (!file_exists($index)) {
                    @file_put_contents($index, "<?php\nhttp_response_code(403);\necho 'Acesso negado.';\n");
                }

                $htaccess = $dir . "/.htaccess";
                if (!file_exists($htaccess)) {
                    @file_put_contents($htaccess, "Deny from all\n");
                }
            }

            $email = trim((string)$email);
            if ($email === "") {
                $email = self::email();
            }

            $acao = strtoupper(trim((string)$acao));
            $nivel = strtoupper(trim((string)$nivel));
            $detalhes = str_replace(["\r", "\n", "|"], [" ", " ", "/"], (string)$detalhes);

            $ip = self::getIpReal();
            $ua = str_replace(["\r", "\n", "|"], [" ", " ", "/"], $_SERVER["HTTP_USER_AGENT"] ?? "desconhecido");

            $linha =
                "[" . date("Y-m-d H:i:s") . "]" .
                " | IP: " . $ip .
                " | EMAIL: " . ($email !== "" ? $email : "não informado") .
                " | ACAO: " . $acao .
                " | " . $nivel . " - " . $detalhes .
                " | UA: " . $ua .
                PHP_EOL;

            $arquivo = $dir . "/auth_" . date("Y-m") . ".log";

            return @file_put_contents($arquivo, $linha, FILE_APPEND | LOCK_EX) !== false;
        }

        public static function lerLogs($limite = 100)
        {
            $dir = defined("APP_PATH")
                ? APP_PATH . "/logs"
                : dirname(__DIR__, 3) . "/logs";

            if (!is_dir($dir)) {
                return [];
            }

            $arquivos = glob($dir . "/auth_*.log");

            if (!$arquivos) {
                return [];
            }

            rsort($arquivos);

            $linhas = [];

            foreach ($arquivos as $arquivo) {
                $conteudo = @file($arquivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

                if (!$conteudo) {
                    continue;
                }

                $conteudo = array_reverse($conteudo);

                foreach ($conteudo as $linha) {
                    $linhas[] = $linha;

                    if (count($linhas) >= $limite) {
                        return $linhas;
                    }
                }
            }

            return $linhas;
        }
    }
}