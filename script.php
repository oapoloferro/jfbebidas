<?php
/**
 * Code Dump — lista TODO o código da pasta htdocs em um único campo.
 *
 * Cada arquivo aparece precedido pelo seu caminho relativo, seguido
 * do conteúdo completo. Tudo num campo só, com botão de copiar tudo.
 *
 * COMO USAR:
 *   1. Coloque este arquivo dentro da pasta htdocs do XAMPP
 *      (ex: C:\xampp\htdocs\codedump.php)
 *   2. Inicie o Apache no painel do XAMPP
 *   3. Acesse: http://localhost/codedump.php
 *
 * AVISO: expõe o conteúdo de todos os arquivos. Use APENAS localmente.
 */

// ===================== CONFIGURAÇÃO =====================

$ROOT = __DIR__; // pasta a ser escaneada (padrão: onde o script está)

$TEXT_EXTENSIONS = [
    "php",
    "phtml",
    "html",
    "htm",
    "css",
    "scss",
    "sass",
    "less",
    "js",
    "jsx",
    "ts",
    "tsx",
    "json",
    "xml",
    "yml",
    "yaml",
    "sql",
    "md",
    "txt",
    "ini",
    "env",
    "htaccess",
    "sh",
    "bat",
    "py",
    "rb",
    "java",
    "c",
    "cpp",
    "h",
    "cs",
    "go",
    "rs",
    "vue",
];

$IGNORE_DIRS = [".git", "node_modules", "vendor", ".idea", ".vscode"];

$MAX_FILE_SIZE = 2 * 1024 * 1024; // 2 MB por arquivo

// Não incluir o próprio script no dump (opcional). Deixe true para ocultar.
$EXCLUDE_SELF = true;

// ===================== FUNÇÕES =====================

function listFiles(
    string $dir,
    string $root,
    array $textExt,
    array $ignore,
): array {
    $result = [];
    $items = @scandir($dir);
    if ($items === false) {
        return $result;
    }
    sort($items);
    foreach ($items as $item) {
        if ($item === "." || $item === "..") {
            continue;
        }
        $path = $dir . DIRECTORY_SEPARATOR . $item;
        if (is_dir($path)) {
            if (in_array($item, $ignore, true)) {
                continue;
            }
            $result = array_merge(
                $result,
                listFiles($path, $root, $textExt, $ignore),
            );
        } else {
            $ext = strtolower(pathinfo($item, PATHINFO_EXTENSION));
            $name = strtolower($item);
            if (
                in_array($ext, $textExt, true) ||
                in_array($name, [".htaccess", ".env", "dockerfile"], true)
            ) {
                $rel = ltrim(
                    str_replace($root, "", $path),
                    DIRECTORY_SEPARATOR,
                );
                $result[] = $rel;
            }
        }
    }
    return $result;
}

$files = listFiles($ROOT, $ROOT, $TEXT_EXTENSIONS, $IGNORE_DIRS);

$selfRel = basename(__FILE__);
$dump = "";
$fileCount = 0;

foreach ($files as $rel) {
    if ($EXCLUDE_SELF && $rel === $selfRel) {
        continue;
    }

    $full = $ROOT . DIRECTORY_SEPARATOR . $rel;
    $relDisplay = str_replace(DIRECTORY_SEPARATOR, "/", $rel);

    $dump .= "==================================================\n";
    $dump .= "ARQUIVO: " . $relDisplay . "\n";
    $dump .= "==================================================\n";

    if (filesize($full) > $MAX_FILE_SIZE) {
        $dump .=
            "[arquivo muito grande, omitido — limite de " .
            round($MAX_FILE_SIZE / 1024 / 1024, 1) .
            " MB]\n\n";
    } else {
        $content = file_get_contents($full);
        $dump .= $content;
        if (substr($content, -1) !== "\n") {
            $dump .= "\n";
        }
        $dump .= "\n";
    }
    $fileCount++;
}

if ($dump === "") {
    $dump = "Nenhum arquivo de código encontrado em:\n" . $ROOT;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Code Dump — htdocs</title>
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        background: #1e1e1e; color: #ddd; height: 100vh; display: flex; flex-direction: column;
    }
    header {
        padding: 14px 20px; background: #2d2d30; border-bottom: 1px solid #333;
        display: flex; align-items: center; justify-content: space-between; gap: 16px; flex-wrap: wrap;
    }
    header .info h1 { font-size: 16px; color: #fff; }
    header .info p { font-size: 12px; color: #888; margin-top: 3px; word-break: break-all; }
    .actions { display: flex; gap: 10px; }
    button {
        background: #0e639c; color: #fff; border: none; padding: 9px 18px;
        border-radius: 5px; font-size: 14px; cursor: pointer; white-space: nowrap;
        display: flex; align-items: center; gap: 6px; transition: background .15s;
    }
    button:hover { background: #1177bb; }
    button.copied { background: #2ea043; }
    button.secondary { background: #3a3d41; }
    button.secondary:hover { background: #4a4d51; }
    .wrap { flex: 1; padding: 14px 20px; overflow: hidden; }
    textarea {
        width: 100%; height: 100%; resize: none;
        background: #1a1a1a; color: #d4d4d4; border: 1px solid #333; border-radius: 6px;
        padding: 16px; font-family: "Consolas", "Monaco", "Courier New", monospace;
        font-size: 13px; line-height: 1.55; outline: none; white-space: pre; overflow: auto;
    }
    textarea:focus { border-color: #0e639c; }
    ::-webkit-scrollbar { width: 12px; height: 12px; }
    ::-webkit-scrollbar-thumb { background: #424242; border-radius: 6px; }
    ::-webkit-scrollbar-thumb:hover { background: #4f4f4f; }
</style>
</head>
<body>

<header>
    <div class="info">
        <h1>📋 Code Dump</h1>
        <p><?= htmlspecialchars($ROOT) ?> — <?= $fileCount ?> arquivo(s)</p>
    </div>
    <div class="actions">
        <button id="selectBtn" class="secondary">Selecionar tudo</button>
        <button id="copyBtn"><span id="copyIcon">📋</span> <span id="copyText">Copiar tudo</span></button>
    </div>
</header>

<div class="wrap">
    <textarea id="dump" readonly spellcheck="false"><?= htmlspecialchars(
        $dump,
    ) ?></textarea>
</div>

<script>
    const ta = document.getElementById('dump');

    document.getElementById('selectBtn').addEventListener('click', () => {
        ta.focus();
        ta.select();
    });

    const copyBtn = document.getElementById('copyBtn');
    copyBtn.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(ta.value);
        } catch (e) {
            ta.focus(); ta.select(); document.execCommand('copy');
        }
        copyBtn.classList.add('copied');
        document.getElementById('copyIcon').textContent = '✅';
        document.getElementById('copyText').textContent = 'Copiado!';
        setTimeout(() => {
            copyBtn.classList.remove('copied');
            document.getElementById('copyIcon').textContent = '📋';
            document.getElementById('copyText').textContent = 'Copiar tudo';
        }, 1800);
    });
</script>
</body>
</html>
