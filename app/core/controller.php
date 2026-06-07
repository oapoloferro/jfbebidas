<?php
if (!class_exists("Controller")) {
    class Controller
    {
        protected function view($viewName, $data = [])
        {
            extract($data, EXTR_SKIP);

            $viewNameOriginal = (string)$viewName;
            $viewName = str_replace(["\\", "\0"], "/", $viewNameOriginal);
            $viewName = trim($viewName, "/ \t\n\r\0\x0B");

            if ($viewName === "" || strpos($viewName, "..") !== false) {
                $this->registrarErroView("Nome de view inválido", $viewNameOriginal, []);
                http_response_code(500);
                die("Erro interno ao carregar a página.");
            }

            $caminhosPossiveis = [
                APP_PATH . "/app/views/{$viewName}.php",
                APP_PATH . "/app/Views/{$viewName}.php",
                APP_PATH . "/views/{$viewName}.php",
                APP_PATH . "/Views/{$viewName}.php",
            ];

            foreach ($caminhosPossiveis as $viewFile) {
                if (file_exists($viewFile)) {
                    require_once $viewFile;
                    return;
                }
            }

            $this->registrarErroView("View não encontrada", $viewName, $caminhosPossiveis);

            http_response_code(500);
            die("Erro interno ao carregar a página.");
        }
        private function registrarErroView($motivo, $viewName, $caminhos)
        {
            $dir = defined("APP_PATH") ? APP_PATH . "/logs" : dirname(__DIR__, 2) . "/logs";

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

            $linha = "[" . date("Y-m-d H:i:s") . "] VIEW_ERROR | " .
                str_replace(["\r", "\n", "|"], [" ", " ", "/"], (string)$motivo) .
                " | VIEW: " .
                str_replace(["\r", "\n", "|"], [" ", " ", "/"], (string)$viewName) .
                " | CAMINHOS: " .
                str_replace(["\r", "\n", "|"], [" ", " ", "/"], implode(" ; ", (array)$caminhos)) .
                PHP_EOL;

            @file_put_contents($dir . "/view_errors_" . date("Y-m") . ".log", $linha, FILE_APPEND | LOCK_EX);
        }
        protected function validarCsrf()
        {
            $token = $_POST["csrf_token"] ?? "";
            if (!csrfValido($token)) {
                die(
                    "Token de segurança inválido. Recarregue a página e tente novamente."
                );
            }
        }
    }
}
