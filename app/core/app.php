<?php

if (!class_exists("App")) {
    class App
    {
        protected $controller = "ProdutoController";
        protected $action = "index";
        protected $params = [];

        private $allowedControllers = [
            "produto" => "ProdutoController",
            "venda" => "VendaController",
            "compra" => "CompraController",
            "categoria" => "CategoriaController",
            "usuario" => "UsuarioController",
            "auth" => "AuthController",
        ];

        public function __construct()
        {
            $url = $this->parseUrl();

            $controllerKey = $url[0] ?? "produto";
            if ($controllerKey === "") {
                $controllerKey = "produto";
            }

            if (!isset($this->allowedControllers[$controllerKey])) {
                $this->notFound("Rota inválida.");
            }

            $controllerName = $this->allowedControllers[$controllerKey];
            $controllerFile = APP_PATH . "/app/core/controllers/" . strtolower($controllerName) . ".php";

            $baseControllersDir = realpath(APP_PATH . "/app/core/controllers");
            $resolvedControllerFile = realpath($controllerFile);

            if (
                !$baseControllersDir ||
                !$resolvedControllerFile ||
                strpos($resolvedControllerFile, $baseControllersDir . DIRECTORY_SEPARATOR) !== 0 ||
                !is_file($resolvedControllerFile)
            ) {
                $this->notFound("Controller não encontrado.");
            }

            require_once $resolvedControllerFile;

            if (!class_exists($controllerName)) {
                $this->serverError("Classe do controller não encontrada.");
            }

            $this->controller = new $controllerName();

            $action = $url[1] ?? "index";
            if ($action === "") {
                $action = "index";
            }

            if (
                !preg_match('/^[a-zA-Z][a-zA-Z0-9_]*$/', $action) ||
                strpos($action, "_") === 0 ||
                strpos($action, "__") === 0 ||
                !method_exists($this->controller, $action)
            ) {
                $this->notFound("Ação inválida.");
            }

            $method = new ReflectionMethod($this->controller, $action);
            if (!$method->isPublic()) {
                $this->notFound("Ação indisponível.");
            }

            $this->action = $action;
            unset($url[0], $url[1]);

            $this->params = $url ? array_values(array_slice($url, 0, 10)) : [];

            call_user_func_array([$this->controller, $this->action], $this->params);
        }

        public function parseUrl()
        {
            if (!isset($_GET["url"])) {
                return [];
            }

            $raw = (string)$_GET["url"];
            $raw = str_replace(["\\", "\0"], "/", $raw);
            $raw = trim($raw, "/ \t\n\r\0\x0B");

            if ($raw === "") {
                return [];
            }

            $parts = explode("/", $raw);
            $clean = [];

            foreach ($parts as $part) {
                $part = rawurldecode((string)$part);
                $part = trim($part);

                if ($part === "" || $part === "." || $part === ".." || strpos($part, "..") !== false) {
                    continue;
                }

                $part = preg_replace('/[^a-zA-Z0-9_\-@.]/', "", $part);
                $part = substr((string)$part, 0, 120);

                if ($part !== "") {
                    $clean[] = $part;
                }
            }

            return $clean;
        }

        private function notFound($message)
        {
            http_response_code(404);
            echo "404 - " . htmlspecialchars((string)$message, ENT_QUOTES, "UTF-8");
            exit;
        }

        private function serverError($message)
        {
            http_response_code(500);
            echo "500 - " . htmlspecialchars((string)$message, ENT_QUOTES, "UTF-8");
            exit;
        }
    }
}
