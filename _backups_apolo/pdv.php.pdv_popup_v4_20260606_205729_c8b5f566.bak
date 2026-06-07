<?php
$produtos = $produtos ?? null;
$carrinho = $carrinho ?? [];
$totalCarrinho = (float)($totalCarrinho ?? 0);
$totaisHoje = $totaisHoje ?? ["total" => 0, "valor" => 0];
$pesquisa = $pesquisa ?? "";
$msg = $msg ?? "";
$erro = $erro ?? "";
$erros = []; if (!empty($erro)) { $erros[] = $erro;
} $produtosLista = []; if ($produtos && $produtos instanceof mysqli_result) { while ($p = mysqli_fetch_assoc($produtos)) { $produtosLista[] = $p; }
} elseif (is_array($produtos)) { $produtosLista = $produtos;
} $totalItensCarrinho = 0;
$totalCarrinho = 0; foreach ($carrinho as $item) { $qtd = (int)($item["qtd"] ?? 0); $preco = (float)($item["preco"] ?? 0); $totalItensCarrinho += $qtd; $totalCarrinho += $qtd * $preco;
} function pdvNormalizarTexto($texto)
{ $texto = (string)$texto; if (function_exists("iconv")) { $convertido = @iconv("UTF-8", "ASCII//TRANSLIT//IGNORE", $texto); if ($convertido !== false) { $texto = $convertido; } } $texto = strtolower($texto); $texto = preg_replace('/[^a-z0-9\s]/i', ' ', $texto); $texto = preg_replace('/\s+/', ' ', $texto); return trim($texto);
} function pdvSvg($nome)
{ $icons = [ "beer" => '<path d="M7 4h8v15a3 3 0 0 1-3 3h-2a3 3 0 0 1-3-3V4Z"></path><path d="M15 7h2a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2h-2"></path><path d="M7 8h8"></path><path d="M9 12v5"></path><path d="M12 12v5"></path>', "search" => '<circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path>', "cart" => '<circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.5 13h11L22 6H6"></path>', "clock" => '<circle cx="12" cy="12" r="10"></circle><path d="M12 6v6l4 2"></path>', "user" => '<path d="M20 21a8 8 0 0 0-16 0"></path><circle cx="12" cy="7" r="4"></circle>', "plus" => '<path d="M12 5v14"></path><path d="M5 12h14"></path>', "minus" => '<path d="M5 12h14"></path>', "money" => '<line x1="12" y1="1" x2="12" y2="23"></line><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>', "box" => '<path d="M21 8 12 3 3 8l9 5 9-5z"></path><path d="M3 8v8l9 5 9-5V8"></path><path d="M12 13v8"></path>', "check" => '<path d="M20 6 9 17l-5-5"></path>', "empty" => '<rect x="3" y="3" width="18" height="18" rx="3"></rect><path d="M8 8h8"></path><path d="M8 12h8"></path><path d="M8 16h5"></path>', "info" => '<circle cx="12" cy="12" r="10"></circle><path d="M12 16v-4"></path><path d="M12 8h.01"></path>', ]; $path = $icons[$nome] ?? $icons["info"]; return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">'. $path. '</svg>';
} require_once APP_PATH. "/app/views/partials/topo.php";
?> <style>
body.pdv-direct-page.ct { max-width: 1220px;
}.pdv-direct { display: grid; gap: 18px; animation: pdvFadeIn.28s ease-out both;
} @keyframes pdvFadeIn { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); }
}.pdv-hero-direct { background: linear-gradient(180deg, rgba(255,255,255,.035), rgba(255,255,255,.018)); border: 1px solid rgba(255,255,255,.09); border-radius: 20px; box-shadow: 0 20px 46px rgba(0,0,0,.24); padding: 22px 24px;
}.pdv-hero-inner { display: grid; grid-template-columns: auto minmax(0,1fr) minmax(180px, auto) minmax(118px, auto); gap: 16px; align-items: center;
}.pdv-beer-icon { width: 58px; height: 58px; border-radius: 17px; background: linear-gradient(180deg, #ffc514, #efac00); color: #111; display: inline-flex; align-items: center; justify-content: center; box-shadow: 0 16px 32px rgba(255,184,0,.20), inset 0 0 0 1px rgba(255,255,255,.18);
}.pdv-beer-icon svg { width: 28px; height: 28px; stroke: #111;
}.pdv-brand-title { font-size: 23px; line-height: 1.05; font-weight: 950; color: var(--tx); margin-bottom: 5px;
}.pdv-brand-sub { color: var(--tx-soft); font-size: 12px; letter-spacing:.08em; text-transform: uppercase; font-weight: 800;
}.pdv-operator-card,.pdv-clock { min-height: 74px; padding: 13px 15px; border-radius: 15px; border: 1px solid rgba(255,255,255,.09); background: rgba(255,255,255,.022); display: grid; align-content: center;
}.pdv-operator-card small,.pdv-clock small { display: inline-flex; align-items: center; gap: 7px; color: var(--tx-soft); font-size: 10.5px; text-transform: uppercase; letter-spacing:.055em; font-weight: 850; margin-bottom: 7px;
}.pdv-operator-card small svg,.pdv-clock small svg { width: 14px; height: 14px; color: var(--primary);
}.pdv-operator-card strong { color: var(--tx); font-size: 14px; line-height: 1.15; font-weight: 900;
}.pdv-clock strong { color: var(--primary); font-size: 24px; line-height: 1; font-weight: 900;
}.pdv-status-direct { display: grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: 12px;
}.pdv-status-card { border: 1px solid rgba(255,255,255,.08); background: rgba(255,255,255,.018); border-radius: 16px; padding: 14px; display: grid; grid-template-columns: 38px minmax(0,1fr); gap: 12px; align-items: center; transition: transform.16s ease, border-color.16s ease, box-shadow.16s ease;
}.pdv-status-card:hover { transform: translateY(-2px); border-color: rgba(255,184,0,.25); box-shadow: 0 14px 28px rgba(0,0,0,.18);
}.pdv-status-icon { width: 38px; height: 38px; border-radius: 12px; background: rgba(255,184,0,.08); color: var(--primary); border: 1px solid rgba(255,184,0,.22); display: inline-flex; align-items: center; justify-content: center;
}.pdv-status-icon svg { width: 17px; height: 17px;
}.pdv-status-label { display: block; font-size: 10px; color: var(--tx-soft); font-weight: 800; text-transform: uppercase; letter-spacing:.04em; margin-bottom: 4px;
}.pdv-status-value { display: block; color: var(--tx); font-size: 15px; line-height: 1.2; font-weight: 850;
}.pdv-main-direct { display: grid; grid-template-columns: minmax(0, 1.42fr) minmax(360px,.72fr); gap: 20px; align-items: start;
}.pdv-left,.pdv-right { background: linear-gradient(180deg, rgba(255,255,255,.03), rgba(255,255,255,.014)); border: 1px solid rgba(255,255,255,.09); border-radius: 20px; box-shadow: 0 18px 42px rgba(0,0,0,.22); padding: 18px;
}.pdv-right { position: sticky; top: 15px; min-height: 560px;
}.pdv-search-row { display: grid; grid-template-columns: minmax(0,1fr) 148px; gap: 12px; align-items: stretch; margin-bottom: 14px;
}.pdv-search-wrap { position: relative;
}.pdv-search-wrap svg { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); width: 18px; height: 18px; stroke: var(--primary); color: var(--primary); pointer-events: none;
}.pdv-search-wrap input { padding-left: 48px !important; min-height: 50px; margin: 0; border-radius: 14px;
}.pdv-search-btn { min-height: 50px; margin: 0 !important; border-radius: 14px !important; display: inline-flex !important; align-items: center; justify-content: center; gap: 8px; color: #111 !important; font-weight: 900 !important;
}.pdv-search-btn svg { width: 15px; height: 15px; stroke: #111;
}.pdv-help { display: flex; align-items: center; justify-content: space-between; gap: 10px; flex-wrap: wrap; padding: 12px 14px; border-radius: 14px; border: 1px solid rgba(255,184,0,.18); background: rgba(255,184,0,.045); color: var(--tx-soft); font-size: 12px; margin-bottom: 16px;
}.pdv-help strong { color: var(--tx);
}.pdv-help kbd { display: inline-flex; align-items: center; justify-content: center; min-height: 22px; min-width: 30px; padding: 0 7px; border-radius: 6px; border: 1px solid rgba(255,255,255,.12); background: rgba(255,255,255,.06); color: var(--tx); font-size: 10px; font-weight: 800;
}.pdv-products-grid { min-height: 330px; display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 16px; align-content: start;
}.pdv-product-card { position: relative; border-radius: 17px; border: 1px solid rgba(255,255,255,.09); background: linear-gradient(180deg, rgba(255,255,255,.024), rgba(255,255,255,.012)); overflow: hidden; transition: transform.16s ease, border-color.16s ease, box-shadow.16s ease, opacity.16s ease;
}.pdv-product-card:hover { transform: translateY(-3px); border-color: rgba(255,184,0,.30); box-shadow: 0 16px 32px rgba(0,0,0,.20);
}.pdv-product-card.hidden { display: none;
}.pdv-product-card.match { border-color: rgba(255,184,0,.50); box-shadow: 0 0 0 2px rgba(255,184,0,.10), 0 18px 34px rgba(255,184,0,.12);
}.pdv-product-image { height: 150px; background: rgba(0,0,0,.18); border-bottom: 1px solid rgba(255,255,255,.06); display: flex; align-items: center; justify-content: center; overflow: hidden;
}.pdv-product-image img { width: 100%; height: 100%; object-fit: contain; padding: 10px;
}.pdv-product-noimage { color: var(--primary); opacity:.9;
}.pdv-product-noimage svg { width: 34px; height: 34px;
}.pdv-product-body { padding: 14px;
}.pdv-product-code { display: inline-flex; max-width: 100%; padding: 4px 8px; border-radius: 6px; background: rgba(0,0,0,.16); border: 1px solid rgba(255,255,255,.08); color: var(--tx-soft); font-size: 10px; font-weight: 800; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; margin-bottom: 10px;
}.pdv-product-name { min-height: 38px; color: var(--tx); font-size: 13px; line-height: 1.35; font-weight: 850; margin-bottom: 12px;
}.pdv-product-price { color: var(--tx); font-size: 20px; font-weight: 900; margin-bottom: 10px;
}.pdv-product-stock { color: var(--tx-soft); font-size: 12px; margin-bottom: 12px;
}.pdv-product-stock strong { color: var(--success);
}.pdv-add-btn { width: 100%; min-height: 40px; margin: 0 !important; border-radius: 11px !important; background: transparent !important; border: 1px solid rgba(255,255,255,.12) !important; color: var(--tx) !important; display: inline-flex !important; align-items: center; justify-content: center; gap: 8px; text-decoration: none; font-size: 12px; font-weight: 900;
}.pdv-add-btn svg { width: 14px; height: 14px; color: var(--primary);
}.pdv-add-btn:hover { border-color: rgba(255,184,0,.40) !important; background: rgba(255,184,0,.06) !important;
}.pdv-empty { grid-column: 1 / -1; min-height: 280px; display: grid; place-items: center; text-align: center; color: var(--tx-soft); padding: 30px;
}.pdv-empty-icon { width: 58px; height: 58px; border-radius: 18px; margin: 0 auto 14px; color: var(--primary); border: 1px solid rgba(255,184,0,.22); background: rgba(255,184,0,.06); display: inline-flex; align-items: center; justify-content: center;
}.pdv-empty-icon svg { width: 25px; height: 25px;
}.pdv-empty-title { color: var(--tx); font-size: 17px; font-weight: 850; margin-bottom: 6px;
}.pdv-empty-text { font-size: 13px; line-height: 1.5;
}.pdv-order-header { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 14px; padding-bottom: 14px; border-bottom: 1px solid rgba(255,255,255,.08);
}.pdv-order-title { display: inline-flex; align-items: center; gap: 10px;
}.pdv-order-title svg { width: 20px; height: 20px; color: var(--primary);
}.pdv-order-title span { color: var(--tx); font-size: 17px; line-height: 1; font-weight: 900;
}.pdv-order-badge { display: inline-flex; min-width: 26px; height: 26px; padding: 0 8px; border-radius: 999px; align-items: center; justify-content: center; background: var(--primary); color: #111; font-size: 12px; line-height: 1; font-weight: 900; box-shadow: 0 10px 18px rgba(255,184,0,.16);
}.pdv-order-info-icon { color: var(--primary); opacity:.9;
}.pdv-order-info-icon svg { width: 17px; height: 17px;
}.pdv-order-meta { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 10px 12px; border-radius: 12px; background: rgba(255,255,255,.02); border: 1px solid rgba(255,255,255,.06); color: var(--tx-soft); font-size: 12px; margin-bottom: 12px;
}.pdv-order-meta strong { color: var(--tx);
}.pdv-order-list { display: grid; gap: 12px;
}.pdv-order-item { border-radius: 15px; border: 1px solid rgba(255,255,255,.09); background: linear-gradient(180deg, rgba(255,255,255,.028), rgba(255,255,255,.012)); padding: 14px;
}.pdv-order-top { display: flex; justify-content: space-between; align-items: start; gap: 12px;
}.pdv-order-name { color: var(--tx); font-size: 14px; font-weight: 850; line-height: 1.3; margin-bottom: 4px;
}.pdv-order-sub { color: var(--tx-soft); font-size: 12px; line-height: 1.35;
}.pdv-remove { color: var(--primary); text-decoration: none; line-height: 1; font-size: 19px; font-weight: 900;
}.pdv-order-controls { display: grid; grid-template-columns: 122px minmax(0,1fr); gap: 12px; align-items: end; margin-top: 12px;
}.pdv-field { display: grid; gap: 6px;
}.pdv-field label { margin: 0 !important; color: var(--tx-soft); font-size: 10px; line-height: 1; font-weight: 800; letter-spacing:.05em; text-transform: uppercase;
}.pdv-qty { display: grid; grid-template-columns: 34px 1fr 34px; gap: 6px; align-items: center;
}.pdv-qty button { width: 34px !important; height: 34px !important; min-height: 34px !important; padding: 0 !important; margin: 0 !important; border-radius: 10px !important; background: rgba(255,255,255,.02) !important; border: 1px solid rgba(255,255,255,.12) !important; color: var(--tx) !important; font-size: 18px !important; line-height: 1 !important; font-weight: 900 !important;
}.pdv-qty button:hover { border-color: rgba(255,184,0,.36) !important; background: rgba(255,184,0,.08) !important; color: var(--primary) !important;
}.pdv-qty input,.pdv-price-input { width: 100%; min-height: 34px !important; padding: 0 10px !important; margin: 0 !important; border-radius: 10px !important; border: 1px solid rgba(255,255,255,.12) !important; background: rgba(0,0,0,.24) !important; color: var(--tx) !important; font-weight: 800 !important; outline: none;
}.pdv-qty input { text-align: center;
}.pdv-line-total { display: flex; align-items: center; justify-content: flex-end; gap: 7px; margin-top: 10px; color: var(--tx-soft); font-size: 13px;
}.pdv-line-total strong { color: var(--tx); font-size: 22px; font-weight: 900;
}.pdv-summary { margin-top: 14px; padding-top: 14px; border-top: 1px solid rgba(255,255,255,.08); display: grid; gap: 8px;
}.pdv-summary-line { display: flex; align-items: center; justify-content: space-between; gap: 10px; color: var(--tx-soft); font-size: 13px;
}.pdv-summary-line strong { color: var(--tx);
}.pdv-summary-line.total strong:last-child { color: var(--primary); font-size: 20px; font-weight: 900;
}.pdv-actions { display: grid; gap: 10px; margin-top: 14px;
}.pdv-actions-row { display: grid; grid-template-columns: 1fr 1fr; gap: 10px;
}.pdv-secondary-btn { min-height: 42px; border-radius: 12px !important; border: 1px solid rgba(255,255,255,.12) !important; background: transparent !important; color: var(--tx) !important; margin: 0 !important;
}.pdv-final-btn { min-height: 48px; border-radius: 13px !important; margin: 0 !important; font-size: 13px !important; color: #111 !important; font-weight: 900 !important;
}.pdv-modal { position: fixed; inset: 0; background: rgba(0,0,0,.72); display: none; place-items: center; z-index: 5000; padding: 20px;
}.pdv-modal.ativo { display: grid;
}.pdv-modal-card { width: min(540px, 100%); background: var(--cd); border: 1px solid var(--cb); border-radius: 18px; box-shadow: 0 30px 80px rgba(0,0,0,.45); padding: 24px;
}.pdv-pay-grid { display: grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap: 10px; margin-top: 10px;
}.pdv-pay-grid input { display: none;
}.pdv-pay-grid label { margin: 0 !important; border: 1px solid var(--cb); background: var(--bg2); border-radius: 12px; padding: 12px; text-align: center; color: var(--tx); cursor: pointer; font-size: 12px; font-weight: 800;
}.pdv-pay-grid input:checked + label { border-color: var(--primary); background: rgba(255,184,0,.12); color: var(--primary);
}.pdv-modal-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 18px;
} @media (max-width: 960px) {.pdv-main-direct,.pdv-status-direct { grid-template-columns: 1fr; }.pdv-right { position: static; min-height: auto; }.pdv-hero-inner { grid-template-columns: auto 1fr; }.pdv-operator-card,.pdv-clock { grid-column: 1 / -1; }
} @media (max-width: 720px) {.pdv-search-row,.pdv-order-controls,.pdv-modal-actions,.pdv-actions-row,.pdv-pay-grid { grid-template-columns: 1fr; }
}
</style>
<style id="pdv-popup-finalizar-profissional-corrigido">
/* ========== POPUP FINALIZAR VENDA PROFISSIONAL ========== */
#modalFinalizar { background: rgba(0,0,0,0.72); display:none; place-items:center; padding:20px; z-index:5000; }
#modalFinalizar.ativo { display:grid; }
.pdv-modal-card {
    width:min(580px,100%);
    max-width:580px;
    background: radial-gradient(circle at top right, rgba(255,184,0,.08), transparent 32%), linear-gradient(180deg, rgba(255,255,255,.04), rgba(255,255,255,.018)), #181818;
    border-radius:24px;
    box-shadow:0 20px 50px rgba(0,0,0,.45);
    padding:26px 24px;
    font-family:'Inter', sans-serif;
    color:#f6f6f6;
    animation:popupOpen 0.3s ease-out;
}
.pdv-modal-card label { display:block;margin-bottom:8px;font-weight:700;color:#f6f6f6;font-size:13px;}
.pdv-pay-grid label {
    background:#222;
    border:1px solid rgba(255,184,0,.25);
    border-radius:14px;
    padding:12px;
    color:#fff;
    font-weight:800;
    cursor:pointer;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    transition:all .2s ease;
}
.pdv-pay-grid input:checked + label { background: linear-gradient(180deg,#ffc514,#efac00);border-color:#ffb800;color:#111; }
.pdv-modal-actions button, .pdv-modal-actions .pdv-secondary-btn { border-radius:12px;font-weight:900; }
@keyframes popupOpen { from {opacity:0;transform:translateY(-10px);} to {opacity:1;transform:translateY(0);} }
@media(max-width:720px){ .pdv-modal-card { width:90%;padding:20px; } }
</style>
<script>
document.body.classList.add("pdv-direct-page");
</script> <div class="pdv-direct"> <?php echo exibirMensagem($msg); ?> <?php echo exibirErros($erros); ?> <section class="pdv-hero-direct"> <div class="pdv-hero-inner"> <div class="pdv-brand-logo-card"> <img src="<?php echo BASE_URL; ?>/assets/img/logo-jf-bebidas.svg" alt="JF Bebidas"> </div> <div> <div class="pdv-brand-title">JF Bebidas</div> <div class="pdv-brand-sub">Ponto de venda</div> </div> <div class="pdv-operator-card"> <small><?php echo pdvSvg("user"); ?> Operador</small> <strong><?php echo htmlspecialchars(Auth::nome(), ENT_QUOTES, "UTF-8"); ?></strong> </div> <div class="pdv-clock"> <small><?php echo pdvSvg("clock"); ?> Horário</small> <strong id="pdvClock">--:--</strong> </div> </div> </section> <section class="pdv-status-direct"> <div class="pdv-status-card"> <div class="pdv-status-icon"><?php echo pdvSvg("cart"); ?></div> <div> <span class="pdv-status-label">Itens no pedido</span> <span class="pdv-status-value" id="statusItens"><?php echo (int)$totalItensCarrinho; ?></span> </div> </div> <div class="pdv-status-card"> <div class="pdv-status-icon"><?php echo pdvSvg("money"); ?></div> <div> <span class="pdv-status-label">Total atual</span> <span class="pdv-status-value" id="statusTotal"><?php echo formatarPrecoBR($totalCarrinho); ?></span> </div> </div> <div class="pdv-status-card"> <div class="pdv-status-icon"><?php echo pdvSvg("check"); ?></div> <div> <span class="pdv-status-label">Vendas hoje</span> <span class="pdv-status-value"><?php echo (int)($totaisHoje["total"] ?? 0); ?></span> </div> </div> <div class="pdv-status-card"> <div class="pdv-status-icon"><?php echo pdvSvg("money"); ?></div> <div> <span class="pdv-status-label">Valor hoje</span> <span class="pdv-status-value"><?php echo formatarPrecoBR($totaisHoje["valor"] ?? 0); ?></span> </div> </div> </section> <section class="pdv-main-direct"> <div class="pdv-left"> <form method="GET" action="<?php echo BASE_URL; ?>/index.php" id="pdvSearchForm"> <input type="hidden" name="url" value="venda/pdv"> <div class="pdv-search-row"> <div class="pdv-search-wrap"> <?php echo pdvSvg("search"); ?> <input type="text" name="pesquisa" id="pdvBusca" placeholder="Digite nome, código ou categoria do produto.." value="<?php echo htmlspecialchars($pesquisa, ENT_QUOTES, "UTF-8"); ?>" autocomplete="off" > </div> <button type="submit" class="pdv-search-btn" style="background:linear-gradient(180deg,#ffc514,#efac00);border:1px solid rgba(255,184,0,.72);color:#111;font-weight:900;font-size:12px;border-radius:14px;padding:0 14px;transition:all .2s ease;" style="background:linear-gradient(180deg,#ffc514,#efac00);border:1px solid rgba(255,184,0,.72);color:#111;font-weight:900;font-size:12px;border-radius:14px;padding:0 14px;transition:all .2s ease;"> <?php echo pdvSvg("search"); ?> Buscar </button> </div> </form> <div class="pdv-help"> <span>Digite <strong>2 letras ou mais</strong> para localizar automaticamente no estoque.</span> <span><kbd>F2</kbd> focar busca &nbsp; <kbd>Enter</kbd> adicionar único resultado</span> </div> <div class="pdv-products-grid" id="pdvProducts"> <?php if (empty($produtosLista)): ?> <div class="pdv-empty"> <div> <div class="pdv-empty-icon"><?php echo pdvSvg("empty"); ?></div> <div class="pdv-empty-title">Nenhum produto encontrado</div> <div class="pdv-empty-text">Cadastre produtos ou limpe a busca para visualizar o estoque.</div> </div> </div> <?php else: ?> <?php foreach ($produtosLista as $p): ?> <?php $id = (int)$p["id"]; $nome = (string)$p["nome"]; $codigo = (string)$p["codigo"]; $categoria = (string)($p["categoria"] ?? ""); $preco = (float)$p["preco"]; $estoque = (int)$p["quantidade"]; $imagem = (string)($p["imagem"] ?? ""); $descricao = (string)($p["descricao"] ?? ""); $searchText = pdvNormalizarTexto($nome. " ". $codigo. " ". $categoria. " ". $descricao); ?> <article class="pdv-product-card" data-search="<?php echo htmlspecialchars($searchText, ENT_QUOTES, "UTF-8"); ?>" data-add-url="<?php echo htmlspecialchars(linkRota("venda", "pdv", ["add" => $id, "qtd" => 1]), ENT_QUOTES, "UTF-8"); ?>" > <div class="pdv-product-image"> <?php if (!empty($imagem)): ?> <img src="<?php echo BASE_URL; ?>/assets/uploads/produtos/<?php echo htmlspecialchars($imagem, ENT_QUOTES, "UTF-8"); ?>" alt="<?php echo htmlspecialchars($nome, ENT_QUOTES, "UTF-8"); ?>"> <?php else: ?> <div class="pdv-product-noimage"><?php echo pdvSvg("box"); ?></div> <?php endif; ?> </div> <div class="pdv-product-body"> <span class="pdv-product-code"><?php echo htmlspecialchars($codigo, ENT_QUOTES, "UTF-8"); ?></span> <div class="pdv-product-name"><?php echo htmlspecialchars($nome, ENT_QUOTES, "UTF-8"); ?></div> <div class="pdv-product-price"><?php echo formatarPrecoBR($preco); ?></div> <div class="pdv-product-stock">Estoque: <strong><?php echo $estoque; ?></strong></div> <?php if ($estoque > 0): ?> <a href="<?php echo linkRota("venda", "pdv", ["add" => $id, "qtd" => 1]); ?>" class="pdv-add-btn"> <?php echo pdvSvg("plus"); ?> Adicionar </a> <?php else: ?> <span class="pdv-add-btn" style="opacity:.45;pointer-events:none"> Esgotado </span> <?php endif; ?> </div> </article> <?php endforeach; ?> <?php endif; ?> </div> </div> <aside class="pdv-right"> <div class="pdv-order-header"> <div class="pdv-order-title"> <?php echo pdvSvg("cart"); ?> <span>Pedido Atual</span> <b class="pdv-order-badge" id="pedidoBadge"><?php echo count($carrinho); ?></b> </div> <span class="pdv-order-info-icon"><?php echo pdvSvg("info"); ?></span> </div> <div class="pdv-order-meta"> <span>Produtos diferentes</span> <strong id="metaProdutos"><?php echo count($carrinho); ?></strong> </div> <div class="pdv-order-list" id="orderList"> <?php if (empty($carrinho)): ?> <div class="pdv-empty" style="min-height:280px"> <div> <div class="pdv-empty-icon"><?php echo pdvSvg("cart"); ?></div> <div class="pdv-empty-title">O carrinho está vazio</div> <div class="pdv-empty-text">Adicione produtos para iniciar a venda.</div> </div> </div> <?php else: ?> <?php foreach ($carrinho as $item): ?> <?php $id = (int)$item["id"]; $nome = (string)$item["nome"]; $codigo = (string)$item["codigo"]; $preco = (float)$item["preco"]; $qtd = (int)$item["qtd"]; $estoque = (int)($item["estoque"] ?? 9999); $sub = $preco * $qtd; ?> <article class="pdv-order-item" data-id="<?php echo $id; ?>" data-price="<?php echo htmlspecialchars((string)$preco, ENT_QUOTES, "UTF-8"); ?>" data-stock="<?php echo $estoque; ?>" data-update-url="<?php echo htmlspecialchars(linkRota("venda", "pdv", ["upd" => $id]), ENT_QUOTES, "UTF-8"); ?>" > <div class="pdv-order-top"> <div> <div class="pdv-order-name"><?php echo htmlspecialchars($nome, ENT_QUOTES, "UTF-8"); ?></div> <div class="pdv-order-sub"><?php echo htmlspecialchars($codigo, ENT_QUOTES, "UTF-8"); ?> • <?php echo formatarPrecoBR($preco); ?> un.</div> </div> <a href="<?php echo linkRota("venda", "pdv", ["rem" => $id]); ?>" class="pdv-remove" title="Remover item">×</a> </div> <div class="pdv-order-controls"> <div class="pdv-field"> <label>UND</label> <div class="pdv-qty"> <button type="button" class="qty-minus"><?php echo pdvSvg("minus"); ?></button> <input type="number" class="qty-input" min="1" max="<?php echo $estoque; ?>" step="1" value="<?php echo $qtd; ?>"> <button type="button" class="qty-plus"><?php echo pdvSvg("plus"); ?></button> </div> </div> <div class="pdv-field"> <label>Valor un.</label> <input type="text" class="pdv-price-input" value="<?php echo formatarPrecoBR($preco); ?>" readonly> </div> </div> <div class="pdv-line-total"> <span>Subtotal</span> <strong><?php echo formatarPrecoBR($sub); ?></strong> </div> </article> <?php endforeach; ?> <?php endif; ?> </div> <div class="pdv-summary"> <div class="pdv-summary-line"> <span>Total de unidades</span> <strong id="summaryUnits"><?php echo (int)$totalItensCarrinho; ?></strong> </div> <div class="pdv-summary-line"> <span>Subtotal</span> <strong id="summarySubtotal"><?php echo formatarPrecoBR($totalCarrinho); ?></strong> </div> <div class="pdv-summary-line total"> <strong>Total do pedido</strong> <strong id="summaryTotal"><?php echo formatarPrecoBR($totalCarrinho); ?></strong> </div> </div> <div class="pdv-actions"> <div class="pdv-actions-row"> <a href="<?php echo linkRota("venda", "pdv", ["limpar" => 1]); ?>" class="pdv-secondary-btn" onclick="return confirm('Limpar pedido atual?')"> Limpar </a> <button type="button" class="pdv-secondary-btn" onclick="document.getElementById('pdvBusca').focus()"> Nova busca </button> </div> <button type="button" class="pdv-final-btn" onclick="abrirModalFinalizar()" <?php echo empty($carrinho) ? "disabled" : ""; ?>> <?php echo pdvSvg("check"); ?>Finalizar venda</button> </div> </aside> </section>
</div> <div class="pdv-modal" id="modalFinalizar"> <div class="pdv-modal-card"> <h2 style="margin-bottom:14px"> <?php echo pdvSvg("check"); ?> Finalizar venda </h2> <form method="POST" action="<?php echo linkRota("venda", "pdv"); ?>"> <?php echo campoCsrf(); ?> <input type="hidden" name="finalizar" value="1"> <label><span class="fv-svg-icon fv-icon-payment" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"></rect><path d="M2 10h20"></path><path d="M6 15h4"></path></svg></span>Forma de pagamento</label> <div class="pdv-pay-grid"> <input type="radio" name="forma_pagamento" value="dinheiro" id="fp_dinheiro" checked> <label for="fp_dinheiro"><span class="fv-svg-icon fv-icon-cash" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="12" rx="2"></rect><circle cx="12" cy="12" r="3"></circle><path d="M6 9h.01"></path><path d="M18 15h.01"></path></svg></span>Dinheiro</label> <input type="radio" name="forma_pagamento" value="debito" id="fp_debito"> <label for="fp_debito"><span class="fv-svg-icon fv-icon-debit" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 10h18"></path><path d="M7 15h3"></path><path d="M14 15h3"></path></svg></span>Débito</label> <input type="radio" name="forma_pagamento" value="credito" id="fp_credito"> <label for="fp_credito"><span class="fv-svg-icon fv-icon-credit" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 9V7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2"></path><path d="M4 9h16v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2Z"></path><path d="M8 14h3"></path><path d="M15 14h1"></path></svg></span>Crédito</label> <input type="radio" name="forma_pagamento" id="fp_pix" value="pix"> <label for="fp_pix"><span class="pix-logo-custom" aria-hidden="true"> <svg viewBox="0 0 64 64" role="img" focusable="false"> <path fill="currentColor" d="M32 4c5.1 0 9.8 2 13.4 5.6l9 9c3.6 3.6 5.6 8.3 5.6 13.4s-2 9.8-5.6 13.4l-9 9C41.8 58 37.1 60 32 60s-9.8-2-13.4-5.6l-9-9C6 41.8 4 37.1 4 32s2-9.8 5.6-13.4l9-9C22.2 6 26.9 4 32 4Z"/> <path fill="#171717" d="M15.4 29.5h5.1c3.1 0 5.2 1.2 7.4 3.4l4.1 4.1 4.1-4.1c2.2-2.2 4.3-3.4 7.4-3.4h5.1c-1.2 2.3-2.8 4.4-4.7 6.3l-7.9 7.9c-2.2 2.2-5.7 2.2-7.9 0l-7.9-7.9c-1.9-1.9-3.5-4-4.7-6.3Z"/> <path fill="currentColor" d="M14.7 34.4h5.8c2.1 0 3.4.8 4.9 2.3l4.3 4.3a3.3 3.3 0 0 0 4.6 0l4.3-4.3c1.5-1.5 2.8-2.3 4.9-2.3h5.8c-.8 1.1-1.7 2.2-2.7 3.2l-9 9c-3.1 3.1-8.1 3.1-11.2 0l-9-9c-1-1-1.9-2.1-2.7-3.2Z"/> <path fill="currentColor" d="M14.7 29.6c.8-1.1 1.7-2.2 2.7-3.2l9-9c3.1-3.1 8.1-3.1 11.2 0l9 9c1 1 1.9 2.1 2.7 3.2h-5.8c-2.1 0-3.4-.8-4.9-2.3L34.3 23a3.3 3.3 0 0 0-4.6 0l-4.3 4.3c-1.5 1.5-2.8 2.3-4.9 2.3h-5.8Z"/> </svg> </span>PIX</label> </div> <div class="ln" style="margin-top:16px"> <div class="cp"> <label><span class="fv-svg-icon fv-icon-discount" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41 11 3.83A2 2 0 0 0 9.59 3H4a2 2 0 0 0-2 2v5.59A2 2 0 0 0 2.59 12l9.59 9.59a2 2 0 0 0 2.82 0l5.59-5.59a2 2 0 0 0 0-2.59z"></path><path d="M7 7h.01"></path><path d="m9 15 6-6"></path><path d="M9.5 9.5h.01"></path><path d="M14.5 14.5h.01"></path></svg></span>Desconto (R$)</label> <input type="text" name="desconto" id="desconto" value="0,00"> </div> <div class="cp"> <label><span class="fv-svg-icon fv-icon-cash" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="12" rx="2"></rect><circle cx="12" cy="12" r="3"></circle><path d="M6 9h.01"></path><path d="M18 15h.01"></path></svg></span>Valor pago (R$)</label> <input type="text" name="valor_pago" id="valor_pago" value="<?php echo number_format($totalCarrinho, 2, ",", ""); ?>"> </div> </div> <div class="pdv-troco-para-wrap" id="trocoParaWrap"> <label><span class="fv-svg-icon fv-icon-change" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="8" r="5"></circle><circle cx="16" cy="16" r="5"></circle><path d="M6 8h4"></path><path d="M14 16h4"></path></svg></span>Troco para (R$)</label> <input type="text" id="troco_para" placeholder="Ex: 20,00"> <small>Preencha quando o cliente pagar em dinheiro e precisar de troco.</small> </div> <div class="pdv-summary" style="margin-bottom:14px"> <div class="pdv-summary-line"> <span><span class="fv-svg-icon fv-icon-total" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1v22"></path><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg></span>Total final</span> <strong id="modalTotal"><?php echo formatarPrecoBR($totalCarrinho); ?></strong> </div> <div class="pdv-summary-line"> <span><span class="fv-svg-icon fv-icon-change" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="8" cy="8" r="5"></circle><circle cx="16" cy="16" r="5"></circle><path d="M6 8h4"></path><path d="M14 16h4"></path></svg></span>Troco</span> <strong id="modalTroco">R$ 0,00</strong> </div> </div> <label><span class="fv-svg-icon fv-icon-note" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"></path><path d="M8 8h8"></path><path d="M8 12h8"></path><path d="M8 16h5"></path></svg></span>Observação / Cliente</label> <input type="text" name="observacao" placeholder="Ex: Consumidor final" maxlength="255"> <div class="pdv-modal-actions"> <button type="button" class="pdv-secondary-btn" onclick="fecharModalFinalizar()">Voltar</button> <button type="submit" class="pdv-final-btn" style="margin:0"> Confirmar venda </button> </div> </form> </div>
</div> <script>
const moedaBR = new Intl.NumberFormat("pt-BR", { style: "currency", currency: "BRL" });
let syncTimers = {}; function parseBR(value) { value = String(value || "").replace(/[^\d,.-]/g, "").replace(/\./g, "").replace(",", "."); const n = parseFloat(value); return isNaN(n) ? 0 : n;
} function updateClock() { const el = document.getElementById("pdvClock"); if (!el) return; const d = new Date(); el.textContent = String(d.getHours()).padStart(2, "0") + ":" + String(d.getMinutes()).padStart(2, "0");
} function normalizeText(text) { return String(text || "").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/[^\w\s]/g, " ").replace(/\s+/g, " ").trim();
} function filterProducts(force = false) { const input = document.getElementById("pdvBusca"); const cards = Array.from(document.querySelectorAll(".pdv-product-card")); const q = normalizeText(input ? input.value : ""); const terms = q.split(" ").filter(Boolean); let visible = []; cards.forEach(card => { const text = card.dataset.search || ""; let ok = !q || (q.length < 2 && !force); if (!ok) { ok = terms.every(term => text.includes(term)) || text.includes(q); } card.classList.toggle("hidden", !ok); card.classList.toggle("match", ok && q.length >= 2); if (ok) visible.push(card); }); return visible;
} function addOnlyResult() { const visible = filterProducts(true).filter(card => !card.classList.contains("hidden")); if (visible.length !== 1) return false; const url = visible[0].dataset.addUrl; if (url) { window.location.href = url; return true; } return false;
} function updateCartTotals() { let units = 0; let total = 0; document.querySelectorAll(".pdv-order-item").forEach(row => { const qtyInput = row.querySelector(".qty-input"); const qty = Math.max(1, parseInt(qtyInput.value || "1", 10) || 1); const price = parseFloat(row.dataset.price || "0") || 0; const subtotal = qty * price; units += qty; total += subtotal; const subEl = row.querySelector(".pdv-line-total strong"); if (subEl) subEl.textContent = moedaBR.format(subtotal); }); const setText = (id, value) => { const el = document.getElementById(id); if (el) el.textContent = value; }; setText("summaryUnits", String(units)); setText("summarySubtotal", moedaBR.format(total)); setText("summaryTotal", moedaBR.format(total)); setText("statusItens", String(units)); setText("statusTotal", moedaBR.format(total)); const badge = document.getElementById("pedidoBadge"); const meta = document.getElementById("metaProdutos"); const diff = document.querySelectorAll(".pdv-order-item").length; if (badge) badge.textContent = diff; if (meta) meta.textContent = diff; const valorPago = document.getElementById("valor_pago"); if (valorPago && !valorPago.dataset.changed) { valorPago.value = total.toFixed(2).replace(".", ","); } calcularFinalizacao();
} function syncQty(row, immediate = false) { const id = row.dataset.id; const input = row.querySelector(".qty-input"); const stock = parseInt(row.dataset.stock || "9999", 10); let qtd = Math.max(1, parseInt(input.value || "1", 10) || 1); if (qtd > stock) qtd = stock; input.value = qtd; const url = row.dataset.updateUrl + "&qtd=" + encodeURIComponent(qtd); if (syncTimers[id]) clearTimeout(syncTimers[id]); const run = () => fetch(url, { credentials: "same-origin" }).catch(() => {}); if (immediate) return run(); syncTimers[id] = setTimeout(run, 220);
} function changeQty(row, delta) { const input = row.querySelector(".qty-input"); const stock = parseInt(row.dataset.stock || "9999", 10); let qtd = Math.max(1, parseInt(input.value || "1", 10) || 1); qtd += delta; if (qtd < 1) qtd = 1; if (qtd > stock) qtd = stock; input.value = qtd; updateCartTotals(); syncQty(row);
} function bindHold(button, callback) { let starter = null; let repeat = null; button.addEventListener("click", e => { e.preventDefault(); callback(); }); button.addEventListener("mousedown", () => { starter = setTimeout(() => { repeat = setInterval(callback, 85); }, 220); }); ["mouseup", "mouseleave"].forEach(evt => { button.addEventListener(evt, () => { clearTimeout(starter); clearInterval(repeat); }); });
} function calcularFinalizacao() { const subtotal = Array.from(document.querySelectorAll(".pdv-order-item")).reduce((sum, row) => { const qty = Math.max(1, parseInt((row.querySelector(".qty-input") || {}).value || "1", 10) || 1); const price = parseFloat(row.dataset.price || "0") || 0; return sum + qty * price; }, 0); const desconto = parseBR((document.getElementById("desconto") || {}).value || "0"); const valorPago = parseBR((document.getElementById("valor_pago") || {}).value || "0"); const totalFinal = Math.max(0, subtotal - desconto); const troco = Math.max(0, valorPago - totalFinal); const modalTotal = document.getElementById("modalTotal"); const modalTroco = document.getElementById("modalTroco"); if (modalTotal) modalTotal.textContent = moedaBR.format(totalFinal); if (modalTroco) modalTroco.textContent = moedaBR.format(troco);
} function abrirModalFinalizar() { const rows = Array.from(document.querySelectorAll(".pdv-order-item")); Promise.all(rows.map(row => syncQty(row, true))).finally(() => { updateCartTotals(); const modal = document.getElementById("modalFinalizar"); if (modal) modal.classList.add("ativo"); const valorPago = document.getElementById("valor_pago"); if (valorPago) setTimeout(() => valorPago.focus(), 80); });
} function fecharModalFinalizar() { const modal = document.getElementById("modalFinalizar"); if (modal) modal.classList.remove("ativo");
} document.addEventListener("DOMContentLoaded", () => { updateClock(); setInterval(updateClock, 1000); const busca = document.getElementById("pdvBusca"); if (busca) { busca.addEventListener("input", () => filterProducts(false)); busca.addEventListener("keydown", e => { if (e.key === "Enter") { const ok = addOnlyResult(); if (ok) e.preventDefault(); } }); } const form = document.getElementById("pdvSearchForm"); if (form) { form.addEventListener("submit", e => { e.preventDefault(); filterProducts(true); if (busca) busca.focus(); }); } document.addEventListener("keydown", e => { if (e.key === "F2" && busca) { e.preventDefault(); busca.focus(); busca.select(); } if (e.key === "Escape") { fecharModalFinalizar(); } }); document.querySelectorAll(".pdv-order-item").forEach(row => { const input = row.querySelector(".qty-input"); const minus = row.querySelector(".qty-minus"); const plus = row.querySelector(".qty-plus"); if (input) { input.addEventListener("input", () => { updateCartTotals(); syncQty(row); }); input.addEventListener("change", () => { updateCartTotals(); syncQty(row, true); }); } if (minus) bindHold(minus, () => changeQty(row, -1)); if (plus) bindHold(plus, () => changeQty(row, 1)); }); ["desconto", "valor_pago"].forEach(id => { const el = document.getElementById(id); if (!el) return; el.addEventListener("input", () => { if (id === "valor_pago") el.dataset.changed = "1"; calcularFinalizacao(); }); el.addEventListener("blur", () => { const n = parseBR(el.value); el.value = n.toFixed(2).replace(".", ","); calcularFinalizacao(); }); }); const modal = document.getElementById("modalFinalizar"); if (modal) { modal.addEventListener("mousedown", e => { if (e.target === modal) fecharModalFinalizar(); }); } updateCartTotals();
});
</script> <!-- PDV_BOTOES_DEFINITIVO_START -->
<style id="pdv-botoes-definitivo">
/* ========================================================= PDV - Botões do carrinho corrigidos definitivamente ========================================================= */ /* Grade dos botões */.pdv-right.pdv-actions { display: grid !important; gap: 10px !important; margin-top: 14px !important;
}.pdv-right.pdv-actions-row { display: grid !important; grid-template-columns: 1fr 1fr !important; gap: 10px !important; align-items: stretch !important;
} /* LIMPAR e NOVA BUSCA */.pdv-right.pdv-actions.pdv-secondary-btn,.pdv-right.pdv-actions a.pdv-secondary-btn,.pdv-right.pdv-actions button.pdv-secondary-btn,.pdv-right.pdv-actions.pdv-secondary-btn:link,.pdv-right.pdv-actions.pdv-secondary-btn:visited { width: 100% !important; height: 42px !important; min-height: 42px !important; max-height: 42px !important; padding: 0 14px !important; margin: 0 !important; border-radius: 12px !important; border: 1px solid rgba(255,255,255,.14) !important; background: rgba(255,255,255,.025) !important; color: var(--tx) !important; font-size: 11.5px !important; line-height: 1 !important; font-weight: 900 !important; letter-spacing:.01em !important; text-transform: uppercase !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; gap: 8px !important; text-decoration: none !important; text-align: center !important; white-space: nowrap !important; box-shadow: none !important; cursor: pointer !important; appearance: none !important; -webkit-appearance: none !important; transition: transform.14s ease, border-color.14s ease, background-color.14s ease, color.14s ease, box-shadow.14s ease !important;
}.pdv-right.pdv-actions.pdv-secondary-btn:hover,.pdv-right.pdv-actions a.pdv-secondary-btn:hover,.pdv-right.pdv-actions button.pdv-secondary-btn:hover { transform: translateY(-1px) !important; border-color: rgba(255,184,0,.36) !important; background: rgba(255,184,0,.07) !important; color: var(--primary) !important; text-decoration: none !important; box-shadow: 0 9px 18px rgba(0,0,0,.14) !important;
} /* FINALIZAR VENDA */.pdv-right.pdv-actions.pdv-final-btn,.pdv-right.pdv-actions button.pdv-final-btn,.pdv-right.pdv-actions a.pdv-final-btn { width: 100% !important; height: 48px !important; min-height: 48px !important; max-height: 48px !important; padding: 0 18px !important; margin: 0 !important; border-radius: 13px !important; border: 0 !important; background: linear-gradient(180deg, #ffc514, #efac00) !important; color: #111 !important; font-size: 12.5px !important; line-height: 1 !important; font-weight: 950 !important; letter-spacing:.01em !important; text-transform: uppercase !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; gap: 9px !important; text-decoration: none !important; text-align: center !important; white-space: nowrap !important; box-shadow: 0 12px 20px rgba(255,184,0,.15) !important; cursor: pointer !important; overflow: hidden !important; appearance: none !important; -webkit-appearance: none !important; transition: transform.14s ease, box-shadow.14s ease, filter.14s ease !important;
}.pdv-right.pdv-actions.pdv-final-btn:hover:not(:disabled),.pdv-right.pdv-actions button.pdv-final-btn:hover:not(:disabled),.pdv-right.pdv-actions a.pdv-final-btn:hover { transform: translateY(-1px) !important; filter: brightness(1.03) saturate(1.04) !important; box-shadow: 0 16px 26px rgba(255,184,0,.22) !important;
}.pdv-right.pdv-actions.pdv-final-btn:disabled,.pdv-right.pdv-actions button.pdv-final-btn:disabled { opacity:.42 !important; cursor: not-allowed !important; filter: grayscale(.25) !important; box-shadow: none !important; transform: none !important;
} /* Ícones nos botões do carrinho */.pdv-right.pdv-actions svg,.pdv-right.pdv-actions.pdv-secondary-btn svg,.pdv-right.pdv-actions.pdv-final-btn svg { width: 14px !important; height: 14px !important; min-width: 14px !important; min-height: 14px !important; max-width: 14px !important; max-height: 14px !important; flex: 0 0 14px !important; display: block !important; stroke-width: 2.25 !important;
}.pdv-right.pdv-actions.pdv-final-btn svg { color: #111 !important; stroke: #111 !important;
} /* Remove qualquer estilo de link interno que ainda force sublinhado */.pdv-right.pdv-actions a,.pdv-right.pdv-actions a *,.pdv-right.pdv-actions.pdv-secondary-btn,.pdv-right.pdv-actions.pdv-secondary-btn * { text-decoration: none !important;
} /* Botões de quantidade */.pdv-right.pdv-qty { display: grid !important; grid-template-columns: 30px 42px 30px !important; gap: 5px !important; align-items: center !important;
}.pdv-right.pdv-qty button,.pdv-right.qty-minus,.pdv-right.qty-plus { width: 30px !important; height: 30px !important; min-width: 30px !important; min-height: 30px !important; max-width: 30px !important; max-height: 30px !important; padding: 0 !important; margin: 0 !important; border-radius: 9px !important; border: 1px solid rgba(255,255,255,.14) !important; background: rgba(255,255,255,.025) !important; color: var(--tx) !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; font-size: 14px !important; line-height: 1 !important; font-weight: 900 !important;
}.pdv-right.pdv-qty button:hover,.pdv-right.qty-minus:hover,.pdv-right.qty-plus:hover { border-color: rgba(255,184,0,.36) !important; background: rgba(255,184,0,.07) !important; color: var(--primary) !important;
}.pdv-right.pdv-qty svg,.pdv-right.qty-minus svg,.pdv-right.qty-plus svg { width: 12px !important; height: 12px !important; min-width: 12px !important; min-height: 12px !important; max-width: 12px !important; max-height: 12px !important;
} /* Input da quantidade */.pdv-right.pdv-qty input,.pdv-right.qty-input { width: 42px !important; height: 30px !important; min-height: 30px !important; max-height: 30px !important; padding: 0 4px !important; margin: 0 !important; border-radius: 9px !important; text-align: center !important; font-size: 12px !important; line-height: 1 !important; font-weight: 900 !important;
} /* Valor unitário */.pdv-right.pdv-price-input { height: 30px !important; min-height: 30px !important; max-height: 30px !important; padding: 0 10px !important; border-radius: 9px !important; font-size: 12px !important; font-weight: 850 !important;
} /* Subtotal do item */.pdv-right.pdv-line-total { margin-top: 9px !important; gap: 7px !important; font-size: 12px !important;
}.pdv-right.pdv-line-total strong { font-size: 19px !important; line-height: 1.05 !important; font-weight: 900 !important;
} /* Modal também fica proporcional */.pdv-modal-actions { display: grid !important; grid-template-columns: 1fr 1fr !important; gap: 10px !important; margin-top: 18px !important;
}.pdv-modal-actions.pdv-secondary-btn,.pdv-modal-actions.pdv-final-btn { height: 42px !important; min-height: 42px !important; max-height: 42px !important;
}.pdv-modal-actions svg { width: 14px !important; height: 14px !important;
} /* Responsivo */
@media (max-width: 720px) {.pdv-right.pdv-actions-row,.pdv-modal-actions { grid-template-columns: 1fr !important; }.pdv-right.pdv-qty { grid-template-columns: 34px 1fr 34px !important; }.pdv-right.pdv-qty input,.pdv-right.qty-input { width: 100% !important; }
}
</style> <script id="pdv-botoes-definitivo-js">
document.addEventListener("DOMContentLoaded", function () { function svg(name) { const icons = { trash: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"></path><path d="M8 6V4h8v2"></path><path d="M19 6l-1 14H6L5 6"></path></svg>', search: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path></svg>', check: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.45" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>' }; return icons[name] || ""; } function buttonText(el) { const clone = el.cloneNode(true); clone.querySelectorAll("svg").forEach(s => s.remove()); return (clone.textContent || clone.value || "").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/\s+/g, " ").trim(); } const area = document.querySelector(".pdv-right.pdv-actions"); if (!area) return; area.querySelectorAll(".pdv-secondary-btn").forEach(function (btn) { const txt = buttonText(btn); if (!btn.querySelector("svg")) { if (txt.includes("limpar")) { btn.insertAdjacentHTML("afterbegin", svg("trash")); } else if (txt.includes("busca")) { btn.insertAdjacentHTML("afterbegin", svg("search")); } } }); area.querySelectorAll(".pdv-final-btn").forEach(function (btn) { if (!btn.querySelector("svg")) { btn.insertAdjacentHTML("afterbegin", svg("check")); } });
});
</script>
<!-- PDV_BOTOES_DEFINITIVO_END -->
<style id="pdv-modal-estavel-pos-reversao">
/* Estabilização simples do modal após remoção do patch bugado. */.pdv-modal { overflow-y: auto !important;
}.pdv-modal-card { max-height: 90vh !important; overflow-y: auto !important;
}.pdv-modal-card svg { max-width: 18px !important; max-height: 18px !important;
}.pdv-modal-card h2 svg,.pdv-modal-card h1 svg { max-width: 18px !important; max-height: 18px !important;
}.pdv-modal-actions,.pdv-actions { animation: none !important;
}
</style> <!-- FINALIZAR_VENDA_PROFISSIONAL_START -->
<style id="finalizar-venda-profissional-style">
/* ========================================================= Finalizar venda - layout profissional estável ========================================================= */.pdv-modal { overflow-y: auto !important; padding: 20px !important;
}.pdv-modal-card { width: min(580px, calc(100vw - 28px)) !important; max-width: 580px !important; max-height: 92vh !important; overflow-y: auto !important; padding: 26px 24px 22px !important; border-radius: 24px !important; border: 1px solid rgba(255,255,255,.09) !important; background: radial-gradient(circle at top right, rgba(255,184,0,.08), transparent 32%), linear-gradient(180deg, rgba(255,255,255,.04), rgba(255,255,255,.018)), #181818 !important; box-shadow: 0 26px 70px rgba(0,0,0,.50) !important; animation: finalizarVendaPop.20s ease-out both !important;
} @keyframes finalizarVendaPop { from { opacity: 0; transform: translateY(8px) scale(.988); } to { opacity: 1; transform: translateY(0) scale(1); }
}.pdv-modal-card h1,.pdv-modal-card h2,.pdv-modal-card h3 { display: flex !important; align-items: center !important; gap: 9px !important; margin: 0 0 20px !important; color: #f6f6f6 !important; font-size: 24px !important; line-height: 1.1 !important; font-weight: 950 !important; letter-spacing: -.025em !important;
}.pdv-modal-card h1 svg,.pdv-modal-card h2 svg,.pdv-modal-card h3 svg { width: 18px !important; height: 18px !important; min-width: 18px !important; min-height: 18px !important; max-width: 18px !important; max-height: 18px !important; color: #ffffff !important; stroke: #ffffff !important;
}.pdv-modal-card label { display: block !important; margin: 0 0 7px !important; color: rgba(255,255,255,.68) !important; font-size: 11px !important; line-height: 1.2 !important; font-weight: 850 !important; text-transform: uppercase !important; letter-spacing:.03em !important;
}.pdv-pay-grid { display: grid !important; grid-template-columns: repeat(3, minmax(0, 1fr)) !important; gap: 10px !important; margin: 8px 0 18px !important;
}.pdv-pay-grid label { margin: 0 !important; height: 42px !important; min-height: 42px !important; border-radius: 14px !important; border: 1px solid rgba(255,255,255,.11) !important; background: rgba(255,255,255,.025) !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; color: #d7d7d7 !important; font-size: 12px !important; font-weight: 900 !important; text-transform: uppercase !important; letter-spacing:.02em !important; transition: transform.14s ease, border-color.14s ease, background.14s ease, color.14s ease, box-shadow.14s ease !important;
}.pdv-pay-grid label:hover { transform: translateY(-1px) !important; border-color: rgba(255,184,0,.35) !important;
}.pdv-pay-grid input:checked + label { background: linear-gradient(180deg, rgba(255,184,0,.22), rgba(255,184,0,.10)) !important; border-color: rgba(255,184,0,.88) !important; color: #ffc514 !important; box-shadow: 0 10px 18px rgba(255,184,0,.12) !important;
}.pdv-modal-card.ln { display: grid !important; grid-template-columns: repeat(2, minmax(0, 1fr)) !important; gap: 14px !important;
}.pdv-modal-card.cp { min-width: 0 !important;
}.pdv-modal-card input[type="text"],.pdv-modal-card input[type="number"],.pdv-modal-card input[type="search"],.pdv-modal-card textarea,.pdv-modal-card select { width: 100% !important; min-height: 44px !important; height: 44px !important; padding: 0 14px !important; border-radius: 13px !important; border: 1px solid rgba(255,255,255,.11) !important; background: rgba(0,0,0,.35) !important; color: #ffffff !important; font-size: 15px !important; font-weight: 800 !important; outline: none !important; box-shadow: none !important; transition: border-color.14s ease, box-shadow.14s ease, background.14s ease !important;
}.pdv-modal-card input:focus,.pdv-modal-card textarea:focus,.pdv-modal-card select:focus { border-color: rgba(255,184,0,.82) !important; box-shadow: 0 0 0 4px rgba(255,184,0,.10) !important; background: rgba(0,0,0,.42) !important;
}.pdv-troco-para-wrap { display: none; margin: 14px 0 0 !important; padding: 12px !important; border-radius: 16px !important; border: 1px dashed rgba(255,184,0,.34) !important; background: rgba(255,184,0,.045) !important;
}.pdv-troco-para-wrap.visivel { display: block !important; animation: finalizarVendaPop.18s ease-out both !important;
}.pdv-troco-para-wrap small { display: block !important; margin-top: 7px !important; color: rgba(255,255,255,.58) !important; font-size: 12px !important; line-height: 1.35 !important;
}.pdv-modal-card.pdv-summary { margin: 16px 0 18px !important; padding: 14px 16px !important; border-radius: 16px !important; border: 1px solid rgba(255,255,255,.08) !important; background: linear-gradient(180deg, rgba(255,255,255,.032), rgba(255,255,255,.016)) !important;
}.pdv-modal-card.pdv-summary-line { display: flex !important; align-items: center !important; justify-content: space-between !important; gap: 10px !important; color: rgba(255,255,255,.78) !important; font-size: 14px !important; padding: 5px 0 !important;
}.pdv-modal-card.pdv-summary-line strong { color: #ffffff !important; font-weight: 900 !important;
}.pdv-modal-card.pdv-summary-line:first-child { margin-top: 4px !important; padding-top: 10px !important; border-top: 1px solid rgba(255,255,255,.08) !important;
}.pdv-modal-card.pdv-summary-line:first-child strong { color: var(--primary) !important; font-size: 21px !important;
}.pdv-modal-card > label:last-of-type { margin-top: 4px !important;
}.pdv-modal-actions { display: grid !important; grid-template-columns: 1fr 1fr !important; gap: 12px !important; margin-top: 18px !important;
}.pdv-modal-actions.pdv-secondary-btn,.pdv-modal-actions.pdv-final-btn { height: 44px !important; min-height: 44px !important; max-height: 44px !important; margin: 0 !important; border-radius: 14px !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; font-size: 12px !important; font-weight: 900 !important; text-transform: uppercase !important;
}.pdv-modal-actions.pdv-secondary-btn { border: 1px solid rgba(255,255,255,.12) !important; background: rgba(255,255,255,.02) !important; color: #eeeeee !important;
}.pdv-modal-actions.pdv-final-btn { border: 0 !important; background: linear-gradient(180deg, #ffc514, #efac00) !important; color: #111111 !important; box-shadow: 0 12px 24px rgba(255,184,0,.16) !important;
} @media (max-width: 720px) {.pdv-modal-card { width: calc(100vw - 18px) !important; padding: 20px 16px 16px !important; border-radius: 20px !important; }.pdv-pay-grid,.pdv-modal-card.ln,.pdv-modal-actions { grid-template-columns: 1fr !important; }
}
</style> <script id="finalizar-venda-profissional-script">
function atualizarTrocoPara() { const dinheiro = document.getElementById("fp_dinheiro"); const wrap = document.getElementById("trocoParaWrap"); const trocoInput = document.getElementById("troco_para"); const valorPago = document.getElementById("valor_pago"); if (!wrap || !dinheiro) return; if (dinheiro.checked) { wrap.classList.add("visivel"); } else { wrap.classList.remove("visivel"); if (trocoInput) trocoInput.value = ""; } if (trocoInput && valorPago && !trocoInput.dataset.boundTroco) { trocoInput.dataset.boundTroco = "1"; trocoInput.addEventListener("input", () => { valorPago.value = trocoInput.value; valorPago.dataset.changed = "1"; valorPago.dispatchEvent(new Event("input", { bubbles: true })); valorPago.dispatchEvent(new Event("change", { bubbles: true })); if (typeof calcularFinalizacao === "function") { calcularFinalizacao(); } }); }
} document.addEventListener("DOMContentLoaded", () => { document.querySelectorAll("input[name='forma_pagamento']").forEach(radio => { radio.addEventListener("change", atualizarTrocoPara); }); atualizarTrocoPara();
});
</script>
<!-- FINALIZAR_VENDA_PROFISSIONAL_END -->
<!-- FINALIZAR_VENDA_ICONS_START -->
<style id="finalizar-venda-icons-style">
/* Ícones SVG no Finalizar Venda, sem emojis. */.pdv-modal-card.fv-svg-icon { width: 15px !important; height: 15px !important; min-width: 15px !important; min-height: 15px !important; max-width: 15px !important; max-height: 15px !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; margin-right: 7px !important; color: var(--primary, #ffb800) !important; vertical-align: -2px !important; line-height: 1 !important;
}.pdv-modal-card.fv-svg-icon svg { width: 15px !important; height: 15px !important; min-width: 15px !important; min-height: 15px !important; max-width: 15px !important; max-height: 15px !important; stroke: currentColor !important; display: block !important;
}.pdv-modal-card label.fv-svg-icon,.pdv-modal-card.pdv-summary-line span.fv-svg-icon { margin-right: 7px !important;
} /* Botões de pagamento com ícones alinhados */.pdv-pay-grid label { display: inline-flex !important; align-items: center !important; justify-content: center !important; gap: 0 !important;
}.pdv-pay-grid label.fv-svg-icon { margin-right: 7px !important;
}.pdv-pay-grid input:checked + label.fv-svg-icon { color: currentColor !important;
} /* Summary: Total final e Troco com ícone e texto alinhados */.pdv-modal-card.pdv-summary-line span { display: inline-flex !important; align-items: center !important; gap: 0 !important;
} /* Label com ícone */.pdv-modal-card label { display: flex !important; align-items: center !important;
} /* Evita emoji residual se o navegador cachear algo */.pdv-modal-card.fv-svg-icon + span { display: inline-flex !important;
}
</style>
<!-- FINALIZAR_VENDA_ICONS_END -->
<!-- FINALIZAR_BLOCO_AMARELO_START -->
<style id="finalizar-venda-sem-check-style">
/* Título Finalizar venda sem checks */.pdv-modal-card h1,.pdv-modal-card h2,.pdv-modal-card h3 { width: 100% !important; display: flex !important; align-items: center !important; justify-content: center !important; text-align: center !important; gap: 8px !important; background: linear-gradient(180deg, #ffc629 0%, #f2b705 100%) !important; color: #171717 !important; border: 1px solid rgba(255,199,41,.95) !important; border-radius: 16px !important; padding: 14px 18px !important; min-height: 58px !important; margin: 0 0 18px 0 !important; box-shadow: 0 10px 28px rgba(255,184,0,.18), inset 0 1px 0 rgba(255,255,255,.22) !important;
}.pdv-modal-card h1 *,.pdv-modal-card h2 *,.pdv-modal-card h3 * { color: inherit !important;
} /* Grade de pagamento */.pdv-pay-grid { grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
} /* Padroniza todos os botões da forma de pagamento */.pdv-pay-grid label { min-height: 46px !important; height: 46px !important; padding: 0 12px !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; gap: 0 !important; white-space: nowrap !important;
} /* PIX com o mesmo comportamento visual dos demais */.pix-logo-custom { width: 16px !important; height: 16px !important; min-width: 16px !important; min-height: 16px !important; max-width: 16px !important; max-height: 16px !important; display: inline-flex !important; align-items: center !important; justify-content: center !important; margin-right: 7px !important; color: currentColor !important; transition: transform.18s ease, opacity.18s ease !important;
}.pix-logo-custom svg { width: 16px !important; height: 16px !important; display: block !important;
} #fp_pix + label { color: inherit !important;
} #fp_pix:hover + label.pix-logo-custom,
#fp_pix:focus + label.pix-logo-custom,
#fp_pix:checked + label.pix-logo-custom { transform: scale(1.05) !important;
} #fp_pix:checked + label { /* sem visual exclusivo: deixa o mesmo efeito/estrutura dos demais */ color: inherit !important;
} @media (max-width: 720px) {.pdv-pay-grid { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }.pdv-modal-card h1,.pdv-modal-card h2,.pdv-modal-card h3 { min-height: auto !important; padding: 12px 14px !important; border-radius: 14px !important; font-size: 1.05rem !important; }
}
</style>
<!-- FINALIZAR_BLOCO_AMARELO_END --> <!-- PDV_BORDAS_TEMA_CLARO_START -->
<style id="pdv-bordas-tema-claro">
/* ========================================================= PDV - bordas visíveis nos cards superiores no tema claro ========================================================= */ /* Tema claro: reforça os cards de indicadores do PDV */
body:not(.dark).pdv-status-direct.pdv-status-card,
html:not(.dark-preload) body:not(.dark).pdv-status-direct.pdv-status-card { border: 1px solid rgba(20, 20, 20,.16) !important; background: linear-gradient(180deg, rgba(255,255,255,.98), rgba(250,250,250,.94)) !important; box-shadow: 0 12px 28px rgba(0, 0, 0,.075), inset 0 1px 0 rgba(255,255,255,.88) !important;
} /* Hover discreto para perceber o limite do card */
body:not(.dark).pdv-status-direct.pdv-status-card:hover { border-color: rgba(255, 184, 0,.52) !important; box-shadow: 0 14px 32px rgba(0, 0, 0,.095), 0 0 0 3px rgba(255, 184, 0,.055), inset 0 1px 0 rgba(255,255,255,.92) !important;
} /* Ícones dos cards no tema claro */
body:not(.dark).pdv-status-direct.pdv-status-card.pdv-status-icon { border: 1px solid rgba(255, 184, 0,.42) !important; background: rgba(255, 184, 0,.085) !important; color: #d49400 !important; box-shadow: inset 0 1px 0 rgba(255,255,255,.78) !important;
} /* Texto dos cards no tema claro */
body:not(.dark).pdv-status-direct.pdv-status-card.pdv-status-label { color: rgba(30, 30, 30,.62) !important;
} body:not(.dark).pdv-status-direct.pdv-status-card.pdv-status-value { color: #202020 !important;
} /* Caso o card de status do caixa exista depois */
body:not(.dark).pdv-status-direct.pdv-status-card.caixa-status.aberto { border-color: rgba(34, 197, 94,.38) !important;
} body:not(.dark).pdv-status-direct.pdv-status-card.caixa-status.fechado { border-color: rgba(239, 68, 68,.38) !important;
} /* Tema escuro: mantém o visual atual, apenas garante borda discreta */
body.dark.pdv-status-direct.pdv-status-card { border-color: rgba(255,255,255,.09) !important;
}






</style>
<!-- PDV_BORDAS_TEMA_CLARO_END --> <!-- PDV_LOGO_BORDAS_START -->
<script>
document.addEventListener("DOMContentLoaded", function () { var beer = document.querySelector(".pdv-beer-icon"); if (beer && !document.querySelector(".pdv-brand-logo-card")) { beer.className = "pdv-brand-logo-card"; beer.innerHTML = '<img src="<?php echo BASE_URL; ?>/assets/img/logo-jf-bebidas.svg" alt="JF Bebidas">'; }
});
</script>
<!-- PDV_LOGO_BORDAS_END -->
<!-- JF_PDV_CARRINHO_PRO_START -->
<style id="jf-pdv-carrinho-pro-style">
/* =========================================================
   JF Bebidas - PDV Carrinho Profissional
   ========================================================= */
:root {
    --jf-cart-gold:#FFB800;
    --jf-cart-gold-2:#FFD15A;
    --jf-cart-gold-3:#D99A00;
    --jf-cart-line:rgba(255,255,255,.105);
    --jf-cart-line-strong:rgba(255,184,0,.42);
    --jf-cart-panel:linear-gradient(180deg, rgba(255,255,255,.040), rgba(255,255,255,.014));
    --jf-cart-soft:rgba(255,184,0,.075);
    --jf-cart-shadow:0 24px 58px rgba(0,0,0,.32);
}
body:not(.dark) {
    --jf-cart-line:rgba(18,18,18,.13);
    --jf-cart-line-strong:rgba(255,184,0,.54);
    --jf-cart-panel:linear-gradient(180deg, rgba(255,255,255,.98), rgba(250,250,250,.94));
    --jf-cart-soft:rgba(255,184,0,.11);
    --jf-cart-shadow:0 22px 48px rgba(0,0,0,.09);
}

/* Ícone superior do PDV: carrinho especial */
.pdv-brand-logo-card.jf-cart-hero-icon,
.jf-cart-hero-icon {
    position:relative !important;
    width:68px !important;
    height:68px !important;
    min-width:68px !important;
    border-radius:22px !important;
    border:1px solid rgba(255,184,0,.72) !important;
    background:
        radial-gradient(circle at 30% 20%, rgba(255,255,255,.34), transparent 32%),
        linear-gradient(180deg, #FFC928 0%, #FFB800 55%, #DA9900 100%) !important;
    color:#141414 !important;
    display:inline-flex !important;
    align-items:center !important;
    justify-content:center !important;
    overflow:hidden !important;
    box-shadow:
        0 16px 34px rgba(255,184,0,.24),
        0 0 0 6px rgba(255,184,0,.055),
        inset 0 1px 0 rgba(255,255,255,.34) !important;
    isolation:isolate !important;
    animation:jfCartHeroBreath 4.8s ease-in-out infinite !important;
}
.pdv-brand-logo-card.jf-cart-hero-icon::before,
.jf-cart-hero-icon::before {
    content:"" !important;
    position:absolute !important;
    inset:8px !important;
    border-radius:17px !important;
    border:1px solid rgba(20,20,20,.16) !important;
    background:linear-gradient(135deg, rgba(255,255,255,.18), transparent 55%) !important;
    z-index:-1 !important;
}
.pdv-brand-logo-card.jf-cart-hero-icon::after,
.jf-cart-hero-icon::after {
    content:"" !important;
    position:absolute !important;
    inset:-45% auto auto -65% !important;
    width:60% !important;
    height:190% !important;
    transform:rotate(18deg) !important;
    background:linear-gradient(90deg, transparent, rgba(255,255,255,.45), transparent) !important;
    animation:jfCartHeroShine 5.5s ease-in-out infinite !important;
}
.pdv-brand-logo-card.jf-cart-hero-icon svg,
.jf-cart-hero-icon svg {
    width:31px !important;
    height:31px !important;
    color:#141414 !important;
    stroke:#141414 !important;
    filter:drop-shadow(0 2px 6px rgba(0,0,0,.16)) !important;
    position:relative !important;
    z-index:2 !important;
}
.jf-cart-spark {
    position:absolute !important;
    width:7px !important;
    height:7px !important;
    border-radius:999px !important;
    background:#FFFFFF !important;
    box-shadow:0 0 14px rgba(255,255,255,.9), 0 0 22px rgba(255,184,0,.8) !important;
    opacity:.0 !important;
    z-index:3 !important;
}
.jf-cart-spark-a { right:10px !important; bottom:12px !important; animation:jfCartSpark 3.2s ease-in-out infinite !important; }
.jf-cart-spark-b { left:12px !important; top:12px !important; animation:jfCartSpark 3.2s ease-in-out infinite .9s !important; }

@keyframes jfCartHeroBreath {
    0%,100% { transform:translateY(0); box-shadow:0 16px 34px rgba(255,184,0,.24), 0 0 0 6px rgba(255,184,0,.055), inset 0 1px 0 rgba(255,255,255,.34); }
    50% { transform:translateY(-1px); box-shadow:0 22px 44px rgba(255,184,0,.31), 0 0 0 8px rgba(255,184,0,.065), inset 0 1px 0 rgba(255,255,255,.38); }
}
@keyframes jfCartHeroShine {
    0%,55% { left:-65%; opacity:0; }
    68% { opacity:1; }
    90%,100% { left:120%; opacity:0; }
}
@keyframes jfCartSpark {
    0%,72%,100% { transform:scale(.4); opacity:0; }
    80% { transform:scale(1); opacity:1; }
    88% { transform:scale(.65); opacity:.55; }
}

/* Painel Pedido Atual */
.pdv-right {
    border:1px solid var(--jf-cart-line-strong) !important;
    background:
        radial-gradient(circle at 50% 18%, rgba(255,184,0,.055), transparent 30%),
        var(--jf-cart-panel) !important;
    box-shadow:var(--jf-cart-shadow), inset 0 1px 0 rgba(255,255,255,.05) !important;
    border-radius:22px !important;
    overflow:hidden !important;
}
body:not(.dark) .pdv-right {
    box-shadow:var(--jf-cart-shadow), inset 0 1px 0 rgba(255,255,255,.75) !important;
}
.pdv-right .pdv-order-header {
    border-bottom:1px solid var(--jf-cart-line) !important;
    padding-bottom:15px !important;
    margin-bottom:14px !important;
}
.pdv-right .pdv-order-title {
    gap:11px !important;
}
.pdv-right .pdv-order-title svg {
    width:22px !important;
    height:22px !important;
    color:var(--jf-cart-gold) !important;
    stroke:var(--jf-cart-gold) !important;
    filter:drop-shadow(0 0 9px rgba(255,184,0,.20)) !important;
}
.pdv-right .pdv-order-title span {
    font-size:19px !important;
    font-weight:950 !important;
    letter-spacing:-.025em !important;
}
.pdv-right .pdv-order-badge {
    min-width:30px !important;
    height:30px !important;
    border-radius:999px !important;
    background:linear-gradient(180deg, #FFD15A, #FFB800) !important;
    color:#111 !important;
    font-size:13px !important;
    box-shadow:0 12px 24px rgba(255,184,0,.26) !important;
}
.pdv-right .pdv-order-info-icon svg {
    color:var(--jf-cart-gold) !important;
    stroke:var(--jf-cart-gold) !important;
}
.pdv-right .pdv-order-meta {
    border:1px solid var(--jf-cart-line) !important;
    background:rgba(255,255,255,.025) !important;
    min-height:42px !important;
    border-radius:14px !important;
    padding:0 14px !important;
}
body:not(.dark) .pdv-right .pdv-order-meta {
    background:rgba(255,255,255,.72) !important;
}
.pdv-right .pdv-empty {
    min-height:270px !important;
    padding:28px 18px !important;
}
.pdv-right .pdv-empty-icon {
    position:relative !important;
    width:82px !important;
    height:82px !important;
    border-radius:28px !important;
    background:radial-gradient(circle, rgba(255,184,0,.15), rgba(255,184,0,.035)) !important;
    border:1px solid rgba(255,184,0,.48) !important;
    color:var(--jf-cart-gold) !important;
    box-shadow:0 0 0 8px rgba(255,184,0,.035), 0 18px 38px rgba(255,184,0,.12) !important;
    animation:jfEmptyCartGlow 3.8s ease-in-out infinite !important;
}
.pdv-right .pdv-empty-icon::after {
    content:"" !important;
    position:absolute !important;
    inset:-9px !important;
    border-radius:32px !important;
    border:1px dashed rgba(255,184,0,.38) !important;
    opacity:.8 !important;
    animation:jfEmptyCartRotate 14s linear infinite !important;
}
.pdv-right .pdv-empty-icon svg {
    width:34px !important;
    height:34px !important;
    color:var(--jf-cart-gold) !important;
    stroke:var(--jf-cart-gold) !important;
}
.pdv-right .pdv-empty-title {
    font-size:18px !important;
    font-weight:950 !important;
    letter-spacing:-.018em !important;
}
.pdv-right .pdv-empty-text {
    font-size:13px !important;
    color:var(--tx-soft) !important;
}
@keyframes jfEmptyCartGlow {
    0%,100% { transform:translateY(0); box-shadow:0 0 0 8px rgba(255,184,0,.035), 0 18px 38px rgba(255,184,0,.12); }
    50% { transform:translateY(-2px); box-shadow:0 0 0 11px rgba(255,184,0,.055), 0 24px 48px rgba(255,184,0,.19); }
}
@keyframes jfEmptyCartRotate { from { transform:rotate(0deg); } to { transform:rotate(360deg); } }

/* Totais */
.pdv-right .pdv-summary {
    margin-top:16px !important;
    padding-top:16px !important;
    border-top:1px solid var(--jf-cart-line) !important;
    gap:8px !important;
}
.pdv-right .pdv-summary-line {
    min-height:25px !important;
    font-size:13px !important;
}
.pdv-right .pdv-summary-line strong {
    font-weight:950 !important;
}
.pdv-right .pdv-summary-line.total {
    margin-top:2px !important;
}
.pdv-right .pdv-summary-line.total strong:first-child {
    color:var(--tx) !important;
    font-size:14px !important;
}
.pdv-right .pdv-summary-line.total strong:last-child {
    color:var(--jf-cart-gold) !important;
    font-size:25px !important;
    line-height:1 !important;
    text-shadow:0 0 18px rgba(255,184,0,.18) !important;
}

/* Botões do carrinho */
.pdv-right .pdv-actions {
    display:grid !important;
    gap:11px !important;
    margin-top:16px !important;
}
.pdv-right .pdv-actions-row {
    display:grid !important;
    grid-template-columns:1fr 1fr !important;
    gap:10px !important;
    align-items:stretch !important;
}
.pdv-right .pdv-secondary-btn,
.pdv-right .pdv-actions a.pdv-secondary-btn,
.pdv-right .pdv-actions button.pdv-secondary-btn {
    width:100% !important;
    height:46px !important;
    min-height:46px !important;
    max-height:46px !important;
    padding:0 15px !important;
    margin:0 !important;
    border-radius:14px !important;
    border:1px solid var(--jf-cart-line) !important;
    background:linear-gradient(180deg, rgba(255,255,255,.045), rgba(255,255,255,.018)) !important;
    color:var(--tx) !important;
    display:inline-flex !important;
    align-items:center !important;
    justify-content:center !important;
    gap:9px !important;
    font-size:12px !important;
    line-height:1 !important;
    font-weight:900 !important;
    letter-spacing:.015em !important;
    text-transform:uppercase !important;
    text-decoration:none !important;
    box-shadow:inset 0 1px 0 rgba(255,255,255,.035) !important;
    cursor:pointer !important;
    white-space:nowrap !important;
    overflow:hidden !important;
    transition:transform .16s ease, border-color .16s ease, background .16s ease, color .16s ease, box-shadow .16s ease !important;
}
body:not(.dark) .pdv-right .pdv-secondary-btn,
body:not(.dark) .pdv-right .pdv-actions a.pdv-secondary-btn,
body:not(.dark) .pdv-right .pdv-actions button.pdv-secondary-btn {
    background:linear-gradient(180deg, rgba(255,255,255,.92), rgba(248,248,248,.88)) !important;
    box-shadow:0 8px 18px rgba(0,0,0,.045), inset 0 1px 0 rgba(255,255,255,.9) !important;
}
.pdv-right .pdv-secondary-btn:hover,
.pdv-right .pdv-actions a.pdv-secondary-btn:hover,
.pdv-right .pdv-actions button.pdv-secondary-btn:hover {
    transform:translateY(-2px) !important;
    border-color:rgba(255,184,0,.52) !important;
    background:linear-gradient(180deg, rgba(255,184,0,.105), rgba(255,184,0,.040)) !important;
    color:var(--jf-cart-gold) !important;
    box-shadow:0 12px 24px rgba(0,0,0,.14), 0 0 0 3px rgba(255,184,0,.055) !important;
}
.pdv-right .pdv-secondary-btn svg {
    width:16px !important;
    height:16px !important;
    min-width:16px !important;
    color:currentColor !important;
    stroke:currentColor !important;
}
.pdv-right .pdv-secondary-btn span,
.pdv-right .pdv-final-btn span {
    display:inline-flex !important;
    align-items:center !important;
    line-height:1 !important;
}

.pdv-right .pdv-final-btn,
.pdv-right .pdv-actions button.pdv-final-btn,
.pdv-right .pdv-actions a.pdv-final-btn {
    position:relative !important;
    width:100% !important;
    height:54px !important;
    min-height:54px !important;
    max-height:54px !important;
    padding:0 18px !important;
    margin:0 !important;
    border:0 !important;
    border-radius:16px !important;
    background:linear-gradient(180deg, #FFD15A 0%, #FFB800 56%, #E0A000 100%) !important;
    color:#111111 !important;
    display:inline-flex !important;
    align-items:center !important;
    justify-content:center !important;
    gap:10px !important;
    font-size:13px !important;
    font-weight:950 !important;
    letter-spacing:.02em !important;
    text-transform:uppercase !important;
    text-decoration:none !important;
    box-shadow:0 16px 30px rgba(255,184,0,.24), inset 0 1px 0 rgba(255,255,255,.34) !important;
    cursor:pointer !important;
    overflow:hidden !important;
    transition:transform .16s ease, filter .16s ease, box-shadow .16s ease !important;
}
.pdv-right .pdv-final-btn::before {
    content:"" !important;
    position:absolute !important;
    top:0 !important;
    bottom:0 !important;
    left:-42% !important;
    width:32% !important;
    transform:skewX(-18deg) !important;
    background:rgba(255,255,255,.36) !important;
    opacity:0 !important;
    transition:left .48s ease, opacity .18s ease !important;
}
.pdv-right .pdv-final-btn:hover:not(:disabled) {
    transform:translateY(-2px) !important;
    filter:brightness(1.04) saturate(1.05) !important;
    box-shadow:0 20px 40px rgba(255,184,0,.34), 0 0 0 4px rgba(255,184,0,.065), inset 0 1px 0 rgba(255,255,255,.38) !important;
}
.pdv-right .pdv-final-btn:hover:not(:disabled)::before {
    left:122% !important;
    opacity:1 !important;
}
.pdv-right .pdv-final-btn:disabled {
    opacity:.78 !important;
    cursor:not-allowed !important;
    filter:saturate(.92) !important;
}
.pdv-right .pdv-final-btn svg {
    width:17px !important;
    height:17px !important;
    min-width:17px !important;
    color:#111111 !important;
    stroke:#111111 !important;
    position:relative !important;
    z-index:1 !important;
}
.pdv-right .pdv-final-btn span {
    position:relative !important;
    z-index:1 !important;
}

/* Ajusta botão Limpar quando algum CSS antigo deixa o texto fora do centro */
.pdv-right .pdv-actions .pdv-secondary-btn,
.pdv-right .pdv-actions .pdv-final-btn,
.pdv-right .pdv-actions .pdv-secondary-btn *,
.pdv-right .pdv-actions .pdv-final-btn * {
    box-sizing:border-box !important;
}
.pdv-right .pdv-actions a,
.pdv-right .pdv-actions button {
    font-family:inherit !important;
}

@media (max-width:720px) {
    .pdv-right .pdv-actions-row { grid-template-columns:1fr !important; }
    .pdv-brand-logo-card.jf-cart-hero-icon,
    .jf-cart-hero-icon {
        width:60px !important;
        height:60px !important;
        min-width:60px !important;
        border-radius:19px !important;
    }
    .pdv-brand-logo-card.jf-cart-hero-icon svg,
    .jf-cart-hero-icon svg {
        width:28px !important;
        height:28px !important;
    }
}
</style>

<script id="jf-pdv-carrinho-pro-script">
document.addEventListener("DOMContentLoaded", function () {
    function svg(name) {
        const icons = {
            cart: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.35" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.55 13.2a2 2 0 0 0 2 1.6h8.95a2 2 0 0 0 1.95-1.55L22 6H6"></path></svg>',
            trash: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"></path><path d="M8 6V4h8v2"></path><path d="M19 6l-1 14H6L5 6"></path><path d="M10 11v5"></path><path d="M14 11v5"></path></svg>',
            search: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path></svg>',
            check: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.45" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"></circle><path d="m8.5 12.5 2.3 2.3 4.9-5.6"></path></svg>',
            arrow: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.45" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>'
        };
        return icons[name] || "";
    }

    function cleanText(el) {
        const clone = el.cloneNode(true);
        clone.querySelectorAll("svg").forEach(s => s.remove());
        return (clone.textContent || "")
            .toLowerCase()
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .replace(/\s+/g, " ")
            .trim();
    }

    /* Segurança: troca o logo antigo pelo carrinho caso o PHP não tenha batido no HTML exato. */
    const logo = document.querySelector(".pdv-brand-logo-card");
    if (logo && !logo.classList.contains("jf-cart-hero-icon")) {
        logo.classList.add("jf-cart-hero-icon");
        logo.setAttribute("aria-hidden", "true");
        logo.innerHTML = svg("cart") + '<span class="jf-cart-spark jf-cart-spark-a"></span><span class="jf-cart-spark jf-cart-spark-b"></span>';
    }

    const actions = document.querySelector(".pdv-right .pdv-actions");
    if (!actions) return;

    actions.querySelectorAll(".pdv-secondary-btn").forEach(function (btn) {
        const txt = cleanText(btn);
        if (txt.includes("limpar")) {
            btn.innerHTML = svg("trash") + '<span>Limpar</span>';
        } else if (txt.includes("busca")) {
            btn.innerHTML = svg("search") + '<span>Nova busca</span>';
        }
    });

    actions.querySelectorAll(".pdv-final-btn").forEach(function (btn) {
        btn.innerHTML = svg("check") + '<span>Finalizar venda</span>' + svg("arrow");
    });
});
</script>
<!-- JF_PDV_CARRINHO_PRO_END -->

<!-- CAIXA_AJAX_PAGAMENTO_PRO_START -->
<style id="caixa-ajax-pagamento-pro-style">
/* =========================================================
   JF Bebidas — Caixa rápido/AJAX + pagamento profissional
   ========================================================= */
:root{--jf-caixa-border:rgba(255,184,0,.26);--jf-caixa-glow:rgba(255,184,0,.20);--jf-caixa-soft:rgba(255,184,0,.075)}
body:not(.dark){--jf-caixa-border:rgba(20,20,20,.14);--jf-caixa-glow:rgba(255,184,0,.18);--jf-caixa-soft:rgba(255,184,0,.09)}

.pdv-brand-logo-card.jf-cart-logo-ativo,
.pdv-beer-icon.jf-cart-logo-ativo{
    width:72px!important;height:72px!important;min-width:72px!important;border-radius:22px!important;
    position:relative!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;
    color:#111!important;background:linear-gradient(180deg,#ffca28,#f0ad00)!important;
    border:1px solid rgba(255,184,0,.78)!important;box-shadow:0 16px 34px rgba(255,184,0,.24),0 0 0 6px rgba(255,184,0,.055)!important;
    overflow:visible!important;isolation:isolate!important;
}
.pdv-brand-logo-card.jf-cart-logo-ativo::before,
.pdv-beer-icon.jf-cart-logo-ativo::before{
    content:"";position:absolute;inset:-8px;border-radius:28px;border:1px solid rgba(255,184,0,.30);
    background:radial-gradient(circle at 30% 20%,rgba(255,255,255,.35),transparent 28%);
    opacity:.75;animation:jfCartLogoPulse 2.8s ease-in-out infinite;z-index:-1;
}
.pdv-brand-logo-card.jf-cart-logo-ativo::after,
.pdv-beer-icon.jf-cart-logo-ativo::after{
    content:"";position:absolute;right:-5px;bottom:7px;width:10px;height:10px;border-radius:999px;
    background:#fff;box-shadow:0 0 18px rgba(255,255,255,.92),0 0 28px rgba(255,184,0,.70);
    animation:jfCartLogoSpark 2.2s ease-in-out infinite;
}
.jf-cart-logo-svg{width:34px!important;height:34px!important;display:block!important;stroke:#111!important;filter:drop-shadow(0 7px 12px rgba(0,0,0,.18))}
@keyframes jfCartLogoPulse{0%,100%{transform:scale(.985);opacity:.55}50%{transform:scale(1.045);opacity:1}}
@keyframes jfCartLogoSpark{0%,100%{transform:scale(.65);opacity:.25}45%{transform:scale(1.25);opacity:1}}

.pdv-right{border-color:rgba(255,184,0,.40)!important;box-shadow:0 22px 56px rgba(0,0,0,.30),0 0 0 1px rgba(255,184,0,.13) inset!important}
body:not(.dark) .pdv-right{border-color:rgba(20,20,20,.14)!important;box-shadow:0 18px 42px rgba(0,0,0,.075),0 0 0 1px rgba(255,184,0,.11) inset!important;background:linear-gradient(180deg,rgba(255,255,255,.98),rgba(255,250,238,.94))!important}

.pdv-order-header{border-bottom:1px solid rgba(255,184,0,.14)!important;padding-bottom:16px!important;margin-bottom:14px!important}
.pdv-order-title span{letter-spacing:-.02em!important}
.pdv-order-badge{box-shadow:0 12px 24px rgba(255,184,0,.26)!important}
.pdv-order-meta{border-radius:16px!important;border:1px solid rgba(255,255,255,.10)!important;background:rgba(255,255,255,.025)!important;min-height:42px!important}
body:not(.dark) .pdv-order-meta{border-color:rgba(20,20,20,.12)!important;background:rgba(255,255,255,.78)!important}

.pdv-empty .pdv-empty-icon{width:82px!important;height:82px!important;border-radius:28px!important;position:relative!important;background:radial-gradient(circle at 35% 25%,rgba(255,184,0,.16),rgba(255,184,0,.035))!important;border:1px solid rgba(255,184,0,.36)!important;box-shadow:0 16px 34px rgba(255,184,0,.09)!important}
.pdv-empty .pdv-empty-icon::before{content:"";position:absolute;inset:-12px;border-radius:36px;border:1px dashed rgba(255,184,0,.32);animation:jfCartOrbit 8s linear infinite}
@keyframes jfCartOrbit{to{transform:rotate(360deg)}}

.pdv-summary{border-top:1px solid rgba(255,184,0,.14)!important;margin-top:16px!important;padding-top:16px!important}
.pdv-summary-line{min-height:28px!important;font-size:13px!important}
.pdv-summary-line.total{border-top:1px solid rgba(255,255,255,.08)!important;margin-top:6px!important;padding-top:12px!important}
body:not(.dark) .pdv-summary-line.total{border-top-color:rgba(20,20,20,.10)!important}
.pdv-summary-line.total strong:last-child{font-size:28px!important;color:var(--primary)!important;letter-spacing:-.035em!important;text-shadow:0 12px 32px rgba(255,184,0,.24)!important}

.pdv-actions{gap:12px!important;margin-top:16px!important}
.pdv-actions-row{display:grid!important;grid-template-columns:1fr 1fr!important;gap:10px!important}
.pdv-actions .pdv-secondary-btn,
.pdv-actions a.pdv-secondary-btn,
.pdv-actions button.pdv-secondary-btn{
    width:100%!important;height:46px!important;min-height:46px!important;margin:0!important;padding:0 14px!important;
    border-radius:15px!important;border:1px solid rgba(255,255,255,.14)!important;background:linear-gradient(180deg,rgba(255,255,255,.035),rgba(255,255,255,.014))!important;
    color:var(--tx)!important;font-size:12px!important;font-weight:900!important;text-transform:none!important;letter-spacing:0!important;text-decoration:none!important;
    display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:9px!important;box-shadow:inset 0 1px 0 rgba(255,255,255,.045)!important;
    transition:transform .16s ease,border-color .16s ease,box-shadow .16s ease,background .16s ease,color .16s ease!important;
}
body:not(.dark) .pdv-actions .pdv-secondary-btn,
body:not(.dark) .pdv-actions a.pdv-secondary-btn,
body:not(.dark) .pdv-actions button.pdv-secondary-btn{border-color:rgba(20,20,20,.14)!important;background:linear-gradient(180deg,#fff,#f7f7f7)!important;box-shadow:0 8px 18px rgba(0,0,0,.035)!important}
.pdv-actions .pdv-secondary-btn:hover{transform:translateY(-2px)!important;border-color:rgba(255,184,0,.52)!important;color:var(--primary)!important;box-shadow:0 12px 26px rgba(0,0,0,.13),0 0 0 4px rgba(255,184,0,.055)!important}
.pdv-actions .pdv-secondary-btn svg{width:16px!important;height:16px!important;color:currentColor!important;stroke:currentColor!important;flex:0 0 16px!important}

.pdv-actions .pdv-final-btn,
.pdv-actions button.pdv-final-btn{
    width:100%!important;height:56px!important;min-height:56px!important;margin:0!important;padding:0 20px!important;border:0!important;border-radius:17px!important;
    background:linear-gradient(180deg,#ffca28,#f0ad00)!important;color:#111!important;font-size:15px!important;font-weight:950!important;text-transform:none!important;letter-spacing:-.015em!important;
    display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:12px!important;position:relative!important;overflow:hidden!important;
    box-shadow:0 16px 30px rgba(255,184,0,.26),0 0 0 1px rgba(255,255,255,.12) inset!important;transition:transform .16s ease,box-shadow .16s ease,filter .16s ease!important;
}
.pdv-actions .pdv-final-btn::before{content:"";position:absolute;top:0;bottom:0;left:-42%;width:30%;background:rgba(255,255,255,.34);transform:skewX(-20deg);opacity:0;transition:left .45s ease,opacity .20s ease}
.pdv-actions .pdv-final-btn:hover:not(:disabled){transform:translateY(-2px)!important;filter:brightness(1.03) saturate(1.05)!important;box-shadow:0 20px 40px rgba(255,184,0,.36),0 0 0 4px rgba(255,184,0,.07)!important}
.pdv-actions .pdv-final-btn:hover:not(:disabled)::before{left:118%;opacity:1}
.pdv-actions .pdv-final-btn:disabled{opacity:.55!important;cursor:not-allowed!important;filter:grayscale(.22)!important;box-shadow:none!important}
.pdv-actions .pdv-final-btn svg{width:18px!important;height:18px!important;color:#111!important;stroke:#111!important;flex:0 0 18px!important}
.jf-final-arrow{position:absolute;right:18px;width:18px;height:18px;display:inline-flex;align-items:center;justify-content:center}

.pdv-order-item{border-radius:18px!important;border:1px solid rgba(255,255,255,.10)!important;transition:transform .15s ease,border-color .15s ease,box-shadow .15s ease!important}
.pdv-order-item:hover{transform:translateY(-1px)!important;border-color:rgba(255,184,0,.35)!important;box-shadow:0 12px 28px rgba(0,0,0,.14)!important}
body:not(.dark) .pdv-order-item{border-color:rgba(20,20,20,.12)!important;background:linear-gradient(180deg,#fff,#fbfbfb)!important;box-shadow:0 8px 18px rgba(0,0,0,.04)!important}
.pdv-qty{grid-template-columns:34px 1fr 34px!important;gap:7px!important}
.pdv-qty button{width:34px!important;height:34px!important;min-height:34px!important;border-radius:11px!important;margin:0!important;background:rgba(255,184,0,.08)!important;border:1px solid rgba(255,184,0,.28)!important;color:var(--primary)!important}
.pdv-qty button:hover{background:rgba(255,184,0,.16)!important;border-color:rgba(255,184,0,.52)!important;transform:translateY(-1px)!important}
.pdv-qty input{height:34px!important;min-height:34px!important;border-radius:11px!important}

.jf-caixa-toast{position:fixed;right:18px;bottom:18px;z-index:99999;max-width:min(360px,calc(100vw - 36px));padding:13px 15px;border-radius:16px;border:1px solid rgba(255,184,0,.36);background:rgba(17,17,17,.92);color:#fff;box-shadow:0 18px 42px rgba(0,0,0,.32);font-size:13px;font-weight:800;transform:translateY(18px);opacity:0;pointer-events:none;transition:.22s ease;backdrop-filter:blur(12px)}
.jf-caixa-toast.ativo{transform:translateY(0);opacity:1}
.jf-caixa-toast.ok{border-color:rgba(39,174,96,.44)}.jf-caixa-toast.err{border-color:rgba(231,76,60,.44)}
body:not(.dark) .jf-caixa-toast{background:rgba(255,255,255,.96);color:#171717;box-shadow:0 18px 42px rgba(0,0,0,.14)}

/* Forma de pagamento */
.pdv-modal{backdrop-filter:blur(10px)!important;background:rgba(0,0,0,.76)!important}
.pdv-modal-card{border-radius:26px!important;border:1px solid rgba(255,184,0,.22)!important;background:radial-gradient(circle at top right,rgba(255,184,0,.10),transparent 32%),linear-gradient(180deg,rgba(255,255,255,.052),rgba(255,255,255,.018)),#151515!important;box-shadow:0 32px 90px rgba(0,0,0,.56),0 0 0 1px rgba(255,184,0,.06) inset!important}
body:not(.dark) .pdv-modal-card{background:radial-gradient(circle at top right,rgba(255,184,0,.14),transparent 32%),linear-gradient(180deg,#fff,#fffaf0)!important;border-color:rgba(20,20,20,.14)!important;box-shadow:0 32px 90px rgba(0,0,0,.18)!important}
.pdv-modal-card h2{background:linear-gradient(180deg,#ffca28,#f0ad00)!important;color:#111!important;border-radius:18px!important;border:0!important;min-height:58px!important;padding:0 18px!important;display:flex!important;align-items:center!important;justify-content:center!important;font-size:20px!important;letter-spacing:-.025em!important;margin:0 0 18px!important}
.pdv-modal-card h2 svg{stroke:#111!important;color:#111!important}
.pdv-pay-grid{display:grid!important;grid-template-columns:repeat(4,minmax(0,1fr))!important;gap:10px!important;margin:10px 0 18px!important}
.pdv-pay-grid input{display:none!important}
.pdv-pay-grid label{height:58px!important;min-height:58px!important;border-radius:17px!important;border:1px solid rgba(255,255,255,.12)!important;background:linear-gradient(180deg,rgba(255,255,255,.035),rgba(255,255,255,.012))!important;color:var(--tx)!important;font-size:12px!important;font-weight:950!important;text-transform:uppercase!important;letter-spacing:.03em!important;display:inline-flex!important;align-items:center!important;justify-content:center!important;gap:8px!important;padding:0 10px!important;transition:.16s ease!important;box-shadow:inset 0 1px 0 rgba(255,255,255,.04)!important}
body:not(.dark) .pdv-pay-grid label{border-color:rgba(20,20,20,.13)!important;background:linear-gradient(180deg,#fff,#f7f7f7)!important;box-shadow:0 8px 18px rgba(0,0,0,.035)!important}
.pdv-pay-grid label:hover{transform:translateY(-2px)!important;border-color:rgba(255,184,0,.52)!important;box-shadow:0 12px 24px rgba(0,0,0,.12)!important}
.pdv-pay-grid input:checked + label{background:linear-gradient(180deg,rgba(255,184,0,.28),rgba(255,184,0,.12))!important;border-color:rgba(255,184,0,.90)!important;color:var(--primary)!important;box-shadow:0 14px 28px rgba(255,184,0,.16),0 0 0 4px rgba(255,184,0,.055)!important}
.pdv-modal-card input[type="text"],.pdv-modal-card textarea,.pdv-modal-card select{height:46px!important;border-radius:15px!important;border:1px solid rgba(255,255,255,.13)!important;background:rgba(0,0,0,.28)!important;color:var(--tx)!important;font-weight:800!important}
body:not(.dark) .pdv-modal-card input[type="text"],body:not(.dark) .pdv-modal-card textarea,body:not(.dark) .pdv-modal-card select{border-color:rgba(20,20,20,.15)!important;background:#fff!important;color:#171717!important}
.pdv-troco-para-wrap{border-radius:18px!important;border:1px dashed rgba(255,184,0,.36)!important;background:rgba(255,184,0,.055)!important;margin:14px 0!important;padding:14px!important}
.pdv-modal-card .pdv-summary{border:1px solid rgba(255,255,255,.09)!important;border-radius:18px!important;background:rgba(255,255,255,.025)!important;padding:14px!important;margin:16px 0!important}
body:not(.dark) .pdv-modal-card .pdv-summary{border-color:rgba(20,20,20,.11)!important;background:rgba(255,255,255,.78)!important}
.pdv-modal-actions{grid-template-columns:1fr 1.2fr!important;gap:12px!important}
.pdv-modal-actions .pdv-secondary-btn,.pdv-modal-actions .pdv-final-btn{height:48px!important;border-radius:16px!important;margin:0!important;font-weight:950!important}
@media(max-width:720px){.pdv-pay-grid{grid-template-columns:repeat(2,minmax(0,1fr))!important}.pdv-actions-row,.pdv-modal-actions{grid-template-columns:1fr!important}.pdv-actions .pdv-final-btn{height:54px!important}.jf-final-arrow{display:none}}
</style>

<script id="caixa-ajax-pagamento-pro-script">
(function(){
    if (window.JFCaixaAjaxPagamentoPro) return;
    window.JFCaixaAjaxPagamentoPro = true;

    const moeda = new Intl.NumberFormat("pt-BR", {style:"currency", currency:"BRL"});
    let toastTimer = null;
    let requestSeq = 0;

    function svg(name){
        const icons = {
            cart:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.5 13h11L22 6H6"></path></svg>',
            trash:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"></path><path d="M8 6V4h8v2"></path><path d="M19 6l-1 14H6L5 6"></path></svg>',
            search:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path></svg>',
            check:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>',
            arrow:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path><path d="m13 6 6 6-6 6"></path></svg>',
            plus:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14"></path><path d="M5 12h14"></path></svg>',
            minus:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"></path></svg>',
            close:'<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"></path><path d="m6 6 12 12"></path></svg>'
        };
        return icons[name] || icons.cart;
    }

    function escapeHtml(v){
        return String(v ?? "").replace(/[&<>'"]/g, s => ({"&":"&amp;","<":"&lt;",">":"&gt;","'":"&#039;","\"":"&quot;"}[s]));
    }

    function normalizeUrl(url, params){
        const u = new URL(url, window.location.href);
        u.searchParams.set("ajax", "1");
        if (params) Object.keys(params).forEach(k => u.searchParams.set(k, params[k]));
        return u.toString();
    }

    function showToast(msg, type){
        let el = document.getElementById("jfCaixaToast");
        if (!el) {
            el = document.createElement("div");
            el.id = "jfCaixaToast";
            el.className = "jf-caixa-toast";
            document.body.appendChild(el);
        }
        el.textContent = msg || "Carrinho atualizado.";
        el.className = "jf-caixa-toast ativo " + (type || "ok");
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => el.classList.remove("ativo"), 2300);
    }

    async function fetchCart(url, params){
        const seq = ++requestSeq;
        const res = await fetch(normalizeUrl(url, params), {
            method:"GET",
            credentials:"same-origin",
            headers:{"X-Requested-With":"XMLHttpRequest","Accept":"application/json"}
        });
        const data = await res.json();
        if (seq >= requestSeq) renderCart(data);
        showToast(data.erro || data.msg || (data.ok ? "Carrinho atualizado." : "Não foi possível atualizar."), data.ok ? "ok" : "err");
        return data;
    }

    function emptyCartHtml(){
        return '<div class="pdv-empty" style="min-height:280px"><div><div class="pdv-empty-icon">'+svg('cart')+'</div><div class="pdv-empty-title">O carrinho está vazio</div><div class="pdv-empty-text">Adicione produtos para iniciar a venda.</div></div></div>';
    }

    function itemHtml(item){
        const id = parseInt(item.id || 0, 10);
        const qtd = parseInt(item.qtd || 1, 10);
        const estoque = parseInt(item.estoque || 9999, 10);
        const preco = parseFloat(item.preco || 0) || 0;
        const subtotal = parseFloat(item.subtotal || (preco * qtd)) || 0;
        return '<article class="pdv-order-item" data-id="'+id+'" data-price="'+preco+'" data-stock="'+estoque+'" data-update-url="'+escapeHtml(item.updateUrl || '')+'">'
            + '<div class="pdv-order-top"><div><div class="pdv-order-name">'+escapeHtml(item.nome)+'</div><div class="pdv-order-sub">'+escapeHtml(item.codigo)+' • '+escapeHtml(item.preco_formatado || moeda.format(preco))+' un.</div></div>'
            + '<a href="'+escapeHtml(item.removeUrl || '#')+'" class="pdv-remove" title="Remover item">×</a></div>'
            + '<div class="pdv-order-controls"><div class="pdv-field"><label>UND</label><div class="pdv-qty">'
            + '<button type="button" class="qty-minus">'+svg('minus')+'</button>'
            + '<input type="number" class="qty-input" min="1" max="'+estoque+'" step="1" value="'+qtd+'">'
            + '<button type="button" class="qty-plus">'+svg('plus')+'</button>'
            + '</div></div><div class="pdv-field"><label>Valor un.</label><input type="text" class="pdv-price-input" value="'+escapeHtml(item.preco_formatado || moeda.format(preco))+'" readonly></div></div>'
            + '<div class="pdv-line-total"><span>Subtotal</span><strong>'+escapeHtml(item.subtotal_formatado || moeda.format(subtotal))+'</strong></div></article>';
    }

    function setText(id, value){ const el = document.getElementById(id); if (el) el.textContent = value; }

    function renderCart(data){
        if (!data || typeof data !== "object") return;
        const itens = Array.isArray(data.itens) ? data.itens : [];
        const orderList = document.getElementById("orderList");
        if (orderList) orderList.innerHTML = itens.length ? itens.map(itemHtml).join("") : emptyCartHtml();

        setText("summaryUnits", String(data.totalItens || 0));
        setText("summarySubtotal", data.totalFormatado || moeda.format(data.total || 0));
        setText("summaryTotal", data.totalFormatado || moeda.format(data.total || 0));
        setText("statusItens", String(data.totalItens || 0));
        setText("statusTotal", data.totalFormatado || moeda.format(data.total || 0));
        setText("pedidoBadge", String(itens.length));
        setText("metaProdutos", String(itens.length));
        setText("modalTotal", data.totalFormatado || moeda.format(data.total || 0));

        const valorPago = document.getElementById("valor_pago");
        if (valorPago && !valorPago.dataset.changed) {
            valorPago.value = Number(data.total || 0).toFixed(2).replace(".", ",");
        }
        if (typeof calcularFinalizacao === "function") calcularFinalizacao();

        const finalBtn = document.querySelector(".pdv-final-btn");
        if (finalBtn) finalBtn.disabled = itens.length === 0;
    }

    function enhanceHeaderIcon(){
        const logo = document.querySelector(".pdv-brand-logo-card") || document.querySelector(".pdv-beer-icon");
        if (!logo || logo.classList.contains("jf-cart-logo-ativo")) return;
        logo.classList.add("jf-cart-logo-ativo");
        logo.innerHTML = '<svg class="jf-cart-logo-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1.6"></circle><circle cx="20" cy="21" r="1.6"></circle><path d="M1 1h4l2.7 13.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 2-1.5L22 6H6"></path><path d="M9 8h10"></path></svg>';
    }

    function enhanceButtons(){
        document.querySelectorAll(".pdv-actions .pdv-secondary-btn").forEach(btn => {
            const t = (btn.textContent || "").toLowerCase();
            if (!btn.querySelector("svg")) {
                if (t.includes("limpar")) btn.insertAdjacentHTML("afterbegin", svg("trash"));
                else if (t.includes("busca")) btn.insertAdjacentHTML("afterbegin", svg("search"));
            }
        });
        document.querySelectorAll(".pdv-actions .pdv-final-btn").forEach(btn => {
            if (!btn.querySelector("svg")) btn.insertAdjacentHTML("afterbegin", svg("check"));
            if (!btn.querySelector(".jf-final-arrow")) btn.insertAdjacentHTML("beforeend", '<span class="jf-final-arrow">'+svg('arrow')+'</span>');
        });
    }

    document.addEventListener("click", function(e){
        const add = e.target.closest("a.pdv-add-btn");
        if (add && add.getAttribute("href")) {
            e.preventDefault(); e.stopImmediatePropagation();
            fetchCart(add.href).catch(() => showToast("Erro ao adicionar produto.", "err"));
            return;
        }

        const plus = e.target.closest(".qty-plus");
        if (plus) {
            e.preventDefault(); e.stopImmediatePropagation();
            const row = plus.closest(".pdv-order-item"); if (!row) return;
            const input = row.querySelector(".qty-input");
            const stock = parseInt(row.dataset.stock || "9999", 10);
            const current = Math.max(1, parseInt(input.value || "1", 10) || 1);
            const next = Math.min(stock, current + 1);
            input.value = next;
            fetchCart(row.dataset.updateUrl, {qtd: next}).catch(() => showToast("Erro ao atualizar quantidade.", "err"));
            return;
        }

        const minus = e.target.closest(".qty-minus");
        if (minus) {
            e.preventDefault(); e.stopImmediatePropagation();
            const row = minus.closest(".pdv-order-item"); if (!row) return;
            const input = row.querySelector(".qty-input");
            const current = Math.max(1, parseInt(input.value || "1", 10) || 1);
            const next = Math.max(1, current - 1);
            input.value = next;
            fetchCart(row.dataset.updateUrl, {qtd: next}).catch(() => showToast("Erro ao atualizar quantidade.", "err"));
            return;
        }

        const rem = e.target.closest(".pdv-remove");
        if (rem && rem.getAttribute("href")) {
            e.preventDefault(); e.stopImmediatePropagation();
            fetchCart(rem.href).catch(() => showToast("Erro ao remover item.", "err"));
            return;
        }

        const limpar = e.target.closest("a.pdv-secondary-btn[href*='limpar']");
        if (limpar) {
            e.preventDefault(); e.stopImmediatePropagation();
            fetchCart(limpar.href).catch(() => showToast("Erro ao limpar carrinho.", "err"));
            return;
        }
    }, true);

    document.addEventListener("change", function(e){
        const input = e.target.closest(".qty-input");
        if (!input) return;
        e.preventDefault(); e.stopImmediatePropagation();
        const row = input.closest(".pdv-order-item"); if (!row) return;
        const stock = parseInt(row.dataset.stock || "9999", 10);
        let qtd = Math.max(1, parseInt(input.value || "1", 10) || 1);
        qtd = Math.min(stock, qtd);
        input.value = qtd;
        fetchCart(row.dataset.updateUrl, {qtd}).catch(() => showToast("Erro ao atualizar quantidade.", "err"));
    }, true);

    document.addEventListener("keydown", function(e){
        if (e.key !== "Enter") return;
        const busca = e.target && e.target.id === "pdvBusca" ? e.target : null;
        if (!busca) return;
        const visible = Array.from(document.querySelectorAll(".pdv-product-card:not(.hidden)")).filter(card => card.offsetParent !== null);
        if (visible.length === 1) {
            const href = visible[0].dataset.addUrl || (visible[0].querySelector("a.pdv-add-btn") || {}).href;
            if (href) {
                e.preventDefault(); e.stopImmediatePropagation();
                fetchCart(href).catch(() => showToast("Erro ao adicionar produto.", "err"));
            }
        }
    }, true);

    document.addEventListener("DOMContentLoaded", function(){
        enhanceHeaderIcon();
        enhanceButtons();
        setTimeout(enhanceButtons, 250);
    });
})();
</script>
<!-- CAIXA_AJAX_PAGAMENTO_PRO_END -->

<!-- APOLO_POPUP_FINALIZAR_V3_START -->
<style id="apolo-popup-finalizar-v3-style">
/* =========================================================
   APOLO - Popup Finalizar Venda V3
   ========================================================= */
#modalFinalizar {
    backdrop-filter: blur(7px) !important;
}
#modalFinalizar .pdv-modal-card {
    width: min(700px, 96vw) !important;
    max-width: 700px !important;
    padding: 28px 26px 24px !important;
    border-radius: 26px !important;
    border: 1px solid rgba(255,184,0,.22) !important;
    background:
        radial-gradient(circle at 50% 0%, rgba(255,184,0,.18), transparent 34%),
        radial-gradient(circle at 100% 70%, rgba(34,197,94,.08), transparent 26%),
        linear-gradient(180deg, rgba(255,255,255,.055), rgba(255,255,255,.018)),
        #171717 !important;
    box-shadow: 0 34px 90px rgba(0,0,0,.58), inset 0 1px 0 rgba(255,255,255,.035) !important;
    color: #f7f7f7 !important;
    position: relative !important;
    overflow: hidden !important;
}
#modalFinalizar .pdv-modal-card::before {
    content: "";
    position: absolute;
    inset: 0;
    pointer-events: none;
    background: linear-gradient(135deg, rgba(255,184,0,.12), transparent 28%, transparent 70%, rgba(255,184,0,.05));
}
#modalFinalizar .pdv-modal-card > * {
    position: relative;
    z-index: 1;
}
#modalFinalizar .pdv-modal-card h2 {
    min-height: 58px !important;
    margin: 0 0 20px !important;
    padding: 0 20px !important;
    border-radius: 18px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 10px !important;
    background: linear-gradient(180deg, #ffd23b 0%, #ffb800 58%, #eba600 100%) !important;
    color: #111 !important;
    font-size: 21px !important;
    line-height: 1 !important;
    font-weight: 950 !important;
    letter-spacing: -.02em !important;
    box-shadow: 0 16px 36px rgba(255,184,0,.24), inset 0 1px 0 rgba(255,255,255,.24) !important;
}
#modalFinalizar .pdv-modal-card h2 svg {
    width: 18px !important;
    height: 18px !important;
    stroke: #111 !important;
    color: #111 !important;
}
#modalFinalizar .pdv-modal-card form > label,
#modalFinalizar .pdv-modal-card .cp > label,
#modalFinalizar .pdv-troco-para-wrap > label {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
    margin: 0 0 9px !important;
    color: rgba(255,255,255,.78) !important;
    font-size: 11px !important;
    line-height: 1.2 !important;
    font-weight: 900 !important;
    text-transform: uppercase !important;
    letter-spacing: .04em !important;
}
#modalFinalizar .fv-svg-icon,
#modalFinalizar .pix-logo-custom,
#modalFinalizar .apolo-fv-label-icon {
    width: 18px !important;
    height: 18px !important;
    min-width: 18px !important;
    min-height: 18px !important;
    max-width: 18px !important;
    max-height: 18px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    margin-right: 0 !important;
    color: #ffbf18 !important;
    line-height: 1 !important;
}
#modalFinalizar .fv-svg-icon svg,
#modalFinalizar .pix-logo-custom svg,
#modalFinalizar .apolo-fv-label-icon svg {
    width: 18px !important;
    height: 18px !important;
    min-width: 18px !important;
    min-height: 18px !important;
    max-width: 18px !important;
    max-height: 18px !important;
    display: block !important;
    stroke: currentColor !important;
}
#modalFinalizar .pdv-pay-grid {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
    gap: 12px !important;
    margin: 8px 0 18px !important;
}
#modalFinalizar .pdv-pay-grid input {
    position: absolute !important;
    opacity: 0 !important;
    pointer-events: none !important;
}
#modalFinalizar .pdv-pay-grid label {
    position: relative !important;
    height: 68px !important;
    min-height: 68px !important;
    padding: 12px 10px !important;
    border-radius: 18px !important;
    border: 1px solid rgba(255,255,255,.095) !important;
    background: linear-gradient(180deg, rgba(255,255,255,.055), rgba(255,255,255,.022)) !important;
    color: #f4f4f4 !important;
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 7px !important;
    font-size: 11px !important;
    line-height: 1 !important;
    font-weight: 950 !important;
    text-transform: uppercase !important;
    letter-spacing: .025em !important;
    text-align: center !important;
    cursor: pointer !important;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.035) !important;
    transition: transform .16s ease, border-color .16s ease, background .16s ease, box-shadow .16s ease, color .16s ease !important;
}
#modalFinalizar .pdv-pay-grid label::after {
    content: "";
    position: absolute;
    top: 9px;
    right: 9px;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: rgba(255,255,255,.17);
    box-shadow: 0 0 0 4px rgba(255,255,255,.035);
}
#modalFinalizar .pdv-pay-grid label:hover {
    transform: translateY(-2px) !important;
    border-color: rgba(255,184,0,.44) !important;
    box-shadow: 0 16px 28px rgba(0,0,0,.20), inset 0 1px 0 rgba(255,255,255,.04) !important;
}
#modalFinalizar .pdv-pay-grid input:checked + label {
    background: linear-gradient(180deg, #ffd23b, #ffb800) !important;
    border-color: rgba(255,210,59,.95) !important;
    color: #111 !important;
    box-shadow: 0 18px 34px rgba(255,184,0,.28), inset 0 1px 0 rgba(255,255,255,.25) !important;
}
#modalFinalizar .pdv-pay-grid input:checked + label::after {
    background: #16a34a;
    box-shadow: 0 0 0 4px rgba(22,163,74,.18);
}
#modalFinalizar .pdv-pay-grid input:checked + label .fv-svg-icon,
#modalFinalizar .pdv-pay-grid input:checked + label .pix-logo-custom,
#modalFinalizar .pdv-pay-grid input:checked + label .apolo-fv-label-icon {
    color: #111 !important;
}
#modalFinalizar .ln {
    display: grid !important;
    grid-template-columns: 1fr 1fr !important;
    gap: 14px !important;
    margin-top: 14px !important;
}
#modalFinalizar .pdv-modal-card input[type="text"] {
    width: 100% !important;
    min-height: 48px !important;
    height: 48px !important;
    margin: 0 !important;
    padding: 0 15px !important;
    border-radius: 16px !important;
    border: 1px solid rgba(255,255,255,.09) !important;
    background: rgba(0,0,0,.36) !important;
    color: #fff !important;
    font-size: 15px !important;
    font-weight: 850 !important;
    box-shadow: inset 0 1px 0 rgba(255,255,255,.035) !important;
}
#modalFinalizar .pdv-modal-card input[type="text"]:focus {
    outline: none !important;
    border-color: rgba(255,184,0,.62) !important;
    box-shadow: 0 0 0 4px rgba(255,184,0,.10), inset 0 1px 0 rgba(255,255,255,.035) !important;
}
#modalFinalizar .pdv-summary,
#modalFinalizar .pdv-troco-para-wrap {
    border-radius: 18px !important;
    border: 1px solid rgba(255,255,255,.08) !important;
    background: linear-gradient(180deg, rgba(255,255,255,.04), rgba(255,255,255,.018)) !important;
    padding: 15px 16px !important;
}
#modalFinalizar .pdv-summary-line {
    min-height: 34px !important;
}
#modalFinalizar .pdv-summary-line span {
    display: flex !important;
    align-items: center !important;
    gap: 8px !important;
}
#modalFinalizar .pdv-summary-line strong {
    color: #fff !important;
    font-weight: 950 !important;
}
#modalFinalizar #modalTotal {
    color: #ffcf33 !important;
}
#modalFinalizar #modalTroco {
    color: #22c55e !important;
}
#modalFinalizar .pdv-modal-actions {
    display: grid !important;
    grid-template-columns: 1fr 1.2fr !important;
    gap: 14px !important;
    margin-top: 18px !important;
}
#modalFinalizar .pdv-modal-actions .pdv-secondary-btn,
#modalFinalizar .pdv-modal-actions .pdv-final-btn {
    height: 50px !important;
    min-height: 50px !important;
    max-height: 50px !important;
    margin: 0 !important;
    padding: 0 18px !important;
    border-radius: 17px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 10px !important;
    font-size: 13px !important;
    font-weight: 950 !important;
    text-transform: uppercase !important;
    letter-spacing: .015em !important;
    text-decoration: none !important;
    white-space: nowrap !important;
    cursor: pointer !important;
    transition: transform .16s ease, box-shadow .16s ease, filter .16s ease !important;
}
#modalFinalizar .pdv-modal-actions .pdv-secondary-btn {
    border: 1px solid rgba(255,255,255,.11) !important;
    background: linear-gradient(180deg, rgba(255,255,255,.045), rgba(255,255,255,.018)) !important;
    color: #f5f5f5 !important;
}
#modalFinalizar .pdv-modal-actions .pdv-final-btn {
    border: 0 !important;
    background: linear-gradient(180deg, #27d267, #19b353) !important;
    color: #fff !important;
    box-shadow: 0 16px 30px rgba(34,197,94,.25), inset 0 1px 0 rgba(255,255,255,.16) !important;
}
#modalFinalizar .pdv-modal-actions .pdv-final-btn:hover,
#modalFinalizar .pdv-modal-actions .pdv-secondary-btn:hover {
    transform: translateY(-2px) !important;
}
#modalFinalizar .pdv-modal-actions .pdv-final-btn svg,
#modalFinalizar .pdv-modal-actions .pdv-secondary-btn svg {
    width: 17px !important;
    height: 17px !important;
    min-width: 17px !important;
    max-width: 17px !important;
}
#apoloVendaConfirmadaOverlay {
    position: fixed;
    inset: 0;
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 99999;
    background: rgba(0,0,0,.62);
    backdrop-filter: blur(7px);
    padding: 24px;
}
#apoloVendaConfirmadaOverlay.ativo {
    display: flex;
}
.apolo-venda-confirmada-card {
    width: min(390px, 92vw);
    border-radius: 28px;
    padding: 31px 25px 29px;
    text-align: center;
    color: #fff;
    border: 1px solid rgba(34,197,94,.28);
    background: radial-gradient(circle at top, rgba(34,197,94,.18), transparent 38%), linear-gradient(180deg, rgba(24,24,24,.98), rgba(12,12,12,.97));
    box-shadow: 0 30px 90px rgba(0,0,0,.56);
    opacity: 0;
    transform: scale(.92) translateY(8px);
    animation: apoloVendaCardIn .34s ease forwards;
}
.apolo-venda-check {
    width: 92px;
    height: 92px;
    margin: 0 auto 18px;
    border-radius: 999px;
    display: grid;
    place-items: center;
    background: linear-gradient(180deg, #28d76b, #16a34a);
    box-shadow: 0 18px 40px rgba(34,197,94,.34), inset 0 1px 0 rgba(255,255,255,.22);
}
.apolo-venda-check svg {
    width: 44px;
    height: 44px;
    fill: none;
    stroke: #fff;
    stroke-width: 3;
    stroke-linecap: round;
    stroke-linejoin: round;
    stroke-dasharray: 44;
    stroke-dashoffset: 44;
    animation: apoloVendaCheck .46s .12s ease forwards;
}
.apolo-venda-confirmada-card h3 {
    margin: 0 0 9px;
    color: #fff;
    font-size: 24px;
    font-weight: 950;
    letter-spacing: -.025em;
}
.apolo-venda-confirmada-card p {
    margin: 0;
    color: rgba(255,255,255,.78);
    font-size: 14px;
    line-height: 1.45;
    font-weight: 650;
}
@keyframes apoloVendaCardIn {
    to { opacity: 1; transform: scale(1) translateY(0); }
}
@keyframes apoloVendaCheck {
    to { stroke-dashoffset: 0; }
}
@media (max-width: 720px) {
    #modalFinalizar .pdv-modal-card {
        width: min(95vw, 700px) !important;
        padding: 22px 18px 18px !important;
    }
    #modalFinalizar .pdv-pay-grid {
        grid-template-columns: repeat(2, minmax(0,1fr)) !important;
    }
    #modalFinalizar .ln,
    #modalFinalizar .pdv-modal-actions {
        grid-template-columns: 1fr !important;
    }
}
</style>

<script id="apolo-popup-finalizar-v3-script">
(function () {
    if (window.__apoloPopupFinalizarV3) return;
    window.__apoloPopupFinalizarV3 = true;

    function svg(name) {
        var icons = {
            check: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.45" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>',
            back: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.35" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"></path></svg>',
            money: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="12" rx="2"></rect><circle cx="12" cy="12" r="3"></circle><path d="M6 9h.01"></path><path d="M18 15h.01"></path></svg>',
            card: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 10h18"></path><path d="M7 15h3"></path></svg>',
            credit: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="M3 10h18"></path><path d="M15 15h2"></path><path d="M7 15h4"></path></svg>',
            pix: '<svg viewBox="0 0 64 64" fill="currentColor"><path d="M32 4c5.1 0 9.8 2 13.4 5.6l9 9c3.6 3.6 5.6 8.3 5.6 13.4s-2 9.8-5.6 13.4l-9 9C41.8 58 37.1 60 32 60s-9.8-2-13.4-5.6l-9-9C6 41.8 4 37.1 4 32s2-9.8 5.6-13.4l9-9C22.2 6 26.9 4 32 4Z"></path><path fill="#171717" d="M15.4 29.5h5.1c3.1 0 5.2 1.2 7.4 3.4l4.1 4.1 4.1-4.1c2.2-2.2 4.3-3.4 7.4-3.4h5.1c-1.2 2.3-2.8 4.4-4.7 6.3l-7.9 7.9c-2.2 2.2-5.7 2.2-7.9 0l-7.9-7.9c-1.9-1.9-3.5-4-4.7-6.3Z"></path></svg>',
            payment: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"></rect><path d="M2 10h20"></path><path d="M6 15h4"></path></svg>',
            discount: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41 11 3.83A2 2 0 0 0 9.59 3H4a2 2 0 0 0-2 2v5.59A2 2 0 0 0 2.59 12l9.59 9.59a2 2 0 0 0 2.82 0l5.59-5.59a2 2 0 0 0 0-2.59z"></path><path d="M7 7h.01"></path><path d="m9 15 6-6"></path></svg>',
            note: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"></path><path d="M8 8h8"></path><path d="M8 12h8"></path><path d="M8 16h5"></path></svg>'
        };
        return icons[name] || icons.check;
    }

    function setPaymentLabel(modal, selector, icon, text) {
        var label = modal.querySelector(selector);
        if (!label) return;
        label.innerHTML = '<span class="apolo-fv-label-icon" aria-hidden="true">' + svg(icon) + '</span><span>' + text + '</span>';
    }

    function ensureOverlay() {
        var overlay = document.getElementById('apoloVendaConfirmadaOverlay');
        if (overlay) return overlay;

        overlay = document.createElement('div');
        overlay.id = 'apoloVendaConfirmadaOverlay';
        overlay.innerHTML =
            '<div class="apolo-venda-confirmada-card">' +
                '<div class="apolo-venda-check">' + svg('check') + '</div>' +
                '<h3>Venda confirmada</h3>' +
                '<p>A venda foi confirmada e registrada com sucesso.</p>' +
            '</div>';

        document.body.appendChild(overlay);
        return overlay;
    }

    function enhanceModal() {
        var modal = document.getElementById('modalFinalizar');
        if (!modal || modal.dataset.apoloV3 === '1') return;

        modal.dataset.apoloV3 = '1';

        var h2 = modal.querySelector('.pdv-modal-card h2');
        if (h2) {
            h2.innerHTML = svg('check') + '<span>Finalizar venda</span>';
        }

        setPaymentLabel(modal, 'label[for="fp_dinheiro"]', 'money', 'Dinheiro');
        setPaymentLabel(modal, 'label[for="fp_debito"]', 'card', 'Débito');
        setPaymentLabel(modal, 'label[for="fp_credito"]', 'credit', 'Crédito');
        setPaymentLabel(modal, 'label[for="fp_pix"]', 'pix', 'PIX');

        Array.from(modal.querySelectorAll('.pdv-modal-card form > label, .pdv-modal-card .cp > label, .pdv-troco-para-wrap > label')).forEach(function(label) {
            var text = (label.textContent || '').toLowerCase();
            if (text.indexOf('forma de pagamento') >= 0) {
                label.innerHTML = '<span class="apolo-fv-label-icon" aria-hidden="true">' + svg('payment') + '</span><span>Forma de pagamento</span>';
            } else if (text.indexOf('desconto') >= 0) {
                label.innerHTML = '<span class="apolo-fv-label-icon" aria-hidden="true">' + svg('discount') + '</span><span>Desconto (R$)</span>';
            } else if (text.indexOf('valor pago') >= 0) {
                label.innerHTML = '<span class="apolo-fv-label-icon" aria-hidden="true">' + svg('money') + '</span><span>Valor pago (R$)</span>';
            } else if (text.indexOf('observ') >= 0 || text.indexOf('cliente') >= 0) {
                label.innerHTML = '<span class="apolo-fv-label-icon" aria-hidden="true">' + svg('note') + '</span><span>Observação / Cliente</span>';
            }
        });

        var backBtn = modal.querySelector('.pdv-modal-actions .pdv-secondary-btn');
        if (backBtn) {
            backBtn.innerHTML = svg('back') + '<span>Voltar</span>';
        }

        var submitBtn = modal.querySelector('.pdv-modal-actions .pdv-final-btn');
        if (submitBtn) {
            submitBtn.innerHTML = svg('check') + '<span>Confirmar venda</span>';
        }

        var form = modal.querySelector('form');
        if (form) {
            form.addEventListener('submit', function(e) {
                if (form.dataset.apoloSubmitting === '1') return;

                e.preventDefault();
                form.dataset.apoloSubmitting = '1';

                if (submitBtn) submitBtn.disabled = true;
                if (backBtn) backBtn.disabled = true;

                ensureOverlay().classList.add('ativo');

                setTimeout(function() {
                    form.submit();
                }, 1050);
            });
        }

        ensureOverlay();
    }

    document.addEventListener('DOMContentLoaded', function() {
        enhanceModal();
        ensureOverlay();

        var observer = new MutationObserver(function() {
            enhanceModal();
        });

        observer.observe(document.body, { childList: true, subtree: true });
    });
})();
</script>
<!-- APOLO_POPUP_FINALIZAR_V3_END -->

<?php require_once APP_PATH. "/app/views/partials/rodape.php"; ?>