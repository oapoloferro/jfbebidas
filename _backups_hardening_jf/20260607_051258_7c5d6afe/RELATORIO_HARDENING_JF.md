# Relatório de hardening - JF Bebidas

Gerado em: 2026-06-07 05:13:00

## Correções aplicadas
- Roteador `app/core/app.php` substituído por versão com whitelist de controllers.
- `Auth::getIpReal()` ajustado para não confiar em headers forjáveis por padrão.
- Fallbacks hardcoded de CNPJ/razão social removidos de arquivos fora do `config/empresa.php`.
- Comentário/tipos de `Compra::registrar()` normalizados.
- Scripts de manutenção soltos na raiz movidos para pasta desativada, exceto este script.

## Pontos mantidos para próxima etapa
- Criar migração segura para `compras.venda_id` e ajustar comprovante para buscar itens por venda.
- Consolidar CSS/JS acumulados em poucos arquivos estáveis.
- Mover filtros de view para controller/model onde ainda existir lógica de negócio.
- Revisar upload de imagem com validação MIME real e limite de tamanho.

## Manifesto
```json
{
    "script": "hardening_essencial_v1",
    "batch": "20260607_051258_7c5d6afe",
    "created_at": "2026-06-07T05:12:58+02:00",
    "files": {
        "app": {
            "target": "C:\\xampp\\htdocs\\app\\core\\app.php",
            "backup": "C:\\xampp\\htdocs\\_backups_hardening_jf\\20260607_051258_7c5d6afe\\app.php.app.bak"
        },
        "auth": {
            "target": "C:\\xampp\\htdocs\\app\\core\\helpers\\auth.php",
            "backup": "C:\\xampp\\htdocs\\_backups_hardening_jf\\20260607_051258_7c5d6afe\\auth.php.auth.bak"
        },
        "compra_model": {
            "target": "C:\\xampp\\htdocs\\app\\models\\compra.php",
            "backup": "C:\\xampp\\htdocs\\_backups_hardening_jf\\20260607_051258_7c5d6afe\\compra.php.compra_model.bak"
        },
        "compra_controller": {
            "target": "C:\\xampp\\htdocs\\app\\core\\controllers\\compracontroller.php",
            "backup": "C:\\xampp\\htdocs\\_backups_hardening_jf\\20260607_051258_7c5d6afe\\compracontroller.php.compra_controller.bak"
        },
        "comprovante_view": {
            "target": "C:\\xampp\\htdocs\\app\\views\\venda\\comprovante.php",
            "backup": "C:\\xampp\\htdocs\\_backups_hardening_jf\\20260607_051258_7c5d6afe\\comprovante.php.comprovante_view.bak"
        },
        "historico_view": {
            "target": "C:\\xampp\\htdocs\\app\\views\\compra\\index.php",
            "backup": "C:\\xampp\\htdocs\\_backups_hardening_jf\\20260607_051258_7c5d6afe\\index.php.historico_view.bak"
        }
    },
    "disabled_scripts": [
        {
            "from": "C:\\xampp\\htdocs\\app\\views\\partials\\topo_backup.php",
            "to": "C:\\xampp\\htdocs\\_backups_hardening_jf\\20260607_051258_7c5d6afe\\scripts_raiz_desativados\\topo_backup.php.disabled_20260607_051300"
        }
    ],
    "validations": {
        "app": {
            "ok": true,
            "output": "No syntax errors detected in C:\\Users\\apolo\\AppData\\Local\\Temp\\jf_B068.tmp.php"
        },
        "auth": {
            "ok": true,
            "output": "No syntax errors detected in C:\\Users\\apolo\\AppData\\Local\\Temp\\jf_B49F.tmp.php"
        },
        "compra_model": {
            "ok": true,
            "output": "No syntax errors detected in C:\\Users\\apolo\\AppData\\Local\\Temp\\jf_B51D.tmp.php"
        },
        "compra_controller": {
            "ok": true,
            "output": "No syntax errors detected in C:\\Users\\apolo\\AppData\\Local\\Temp\\jf_B59B.tmp.php"
        },
        "comprovante_view": {
            "ok": true,
            "output": "No syntax errors detected in C:\\Users\\apolo\\AppData\\Local\\Temp\\jf_B60A.tmp.php"
        },
        "historico_view": {
            "ok": true,
            "output": "No syntax errors detected in C:\\Users\\apolo\\AppData\\Local\\Temp\\jf_B6C6.tmp.php"
        }
    },
    "stats": {
        "app": {
            "router_replaced": 1
        },
        "auth": {
            "getIpReal_replaced": 1
        },
        "compra_model": {
            "bind_comment_fixed": 1,
            "bad_bind_issidds_fixed": 0,
            "bad_bind_issiddss_fixed": 0,
            "bad_bind_issiddds_fixed": 0,
            "bad_bind_issiddii_fixed": 0
        },
        "compra_controller": {
            "replaced_6af42b459cb0708aeeb302cfd27ba2ff": 1,
            "replaced_a2b814eddcf4ad8e94a60c4a6f9c08f6": 1,
            "replaced_b006dc8800652e0e0c010adb0ea949c5": 0
        },
        "comprovante_view": {
            "replaced_6af42b459cb0708aeeb302cfd27ba2ff": 1,
            "replaced_a2b814eddcf4ad8e94a60c4a6f9c08f6": 1,
            "replaced_b006dc8800652e0e0c010adb0ea949c5": 0
        },
        "historico_view": {
            "replaced_6af42b459cb0708aeeb302cfd27ba2ff": 1,
            "replaced_a2b814eddcf4ad8e94a60c4a6f9c08f6": 1,
            "replaced_b006dc8800652e0e0c010adb0ea949c5": 0
        }
    },
    "messages": [
        "1 script(s)/backup(s) de manutenção movido(s) para: C:\\xampp\\htdocs\\_backups_hardening_jf\\20260607_051258_7c5d6afe\\scripts_raiz_desativados"
    ]
}
```