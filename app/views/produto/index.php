<?php
$msg = $msg ?? "";
$erros = $erros ?? [];
$res = $res ?? null;
require_once APP_PATH . "/app/views/partials/topo.php";

$totalProdutos = 0;
$totalEstoque = 0;
$produtosArray = [];
$categorias = [
    "Cervejas", "Destilados", "Vinhos", "Refrigerantes",
    "Água", "Sucos", "Energéticos", "Petiscos", "Outros"
];

// Filtros
$filtroCategoria = $_GET["categoria"] ?? "";
$filtroBusca = $_GET["busca"] ?? "";
$filtroEstoque = $_GET["estoque"] ?? "";

if ($res && mysqli_num_rows($res) > 0) {
    while ($r = mysqli_fetch_assoc($res)) {
        // Aplica filtros
        if ($filtroCategoria && $r["categoria"] != $filtroCategoria) continue;
        if ($filtroBusca && !stripos($r["nome"], $filtroBusca) && !stripos($r["codigo"], $filtroBusca)) continue;

        $estoqueAtual = $r["quantidade"] ?? 0;
        if ($filtroEstoque) {
            if ($filtroEstoque == "baixo" && $estoqueAtual > 5) continue;
            if ($filtroEstoque == "medio" && ($estoqueAtual < 6 || $estoqueAtual > 20)) continue;
            if ($filtroEstoque == "alto" && $estoqueAtual < 21) continue;
        }

        $produtosArray[] = $r;
        $totalProdutos++;
        $totalEstoque += $estoqueAtual;
    }
}
?>

<style>
/* Estatísticas com Ícones */
.estatisticas-estoque{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:18px;
    margin-bottom:30px;
}
.stat-card{
    background:var(--cd);
    border:1px solid var(--cb);
    border-radius:14px;
    padding:22px;
    display:flex;
    align-items:center;
    gap:18px;
    transition:all .3s ease;
    position:relative;
    overflow:hidden;
}
.stat-card::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:4px;
    height:100%;
    background:var(--primary);
}
.stat-card:hover{
    transform:translateY(-4px);
    box-shadow:0 12px 32px rgba(0,0,0,.15);
}
.stat-icon{
    width:56px;
    height:56px;
    border-radius:14px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
    flex-shrink:0;
}
.stat-icon.total{
    background:linear-gradient(135deg,rgba(255,184,0,.15),rgba(255,184,0,.05));
    color:var(--primary);
}
.stat-icon.estoque{
    background:linear-gradient(135deg,rgba(39,174,96,.15),rgba(39,174,96,.05));
    color:var(--success);
}
.stat-icon.baixo{
    background:linear-gradient(135deg,rgba(231,76,60,.15),rgba(231,76,60,.05));
    color:var(--danger);
}
.stat-info{
    flex:1;
}
.stat-info h3{
    font-size:32px;
    font-weight:800;
    color:var(--tx);
    margin:0 0 6px 0;
    line-height:1;
}
.stat-info p{
    font-size:13px;
    color:var(--tx-soft);
    margin:0;
    font-weight:500;
}

/* Filtros */
.filtros-estoque{
    display:flex;
    flex-wrap:wrap;
    gap:16px;
    margin-bottom:24px;
    align-items:flex-end;
    background:var(--cd);
    padding:20px;
    border-radius:14px;
    border:1px solid var(--cb);
}
.filtro-grupo{
    display:flex;
    flex-direction:column;
    gap:8px;
    min-width:160px;
}
.filtro-grupo label{
    font-size:12px;
    font-weight:700;
    color:var(--tx-soft);
    text-transform:uppercase;
    letter-spacing:.5px;
    display:flex;
    align-items:center;
    gap:6px;
}
.filtro-grupo label svg{
    width:16px;
    height:16px;
    color:var(--primary);
}
.filtro-grupo select,
.filtro-grupo input{
    padding:10px 14px;
    border:1px solid var(--ir);
    border-radius:10px;
    font-size:14px;
    background:var(--bg);
    color:var(--tx);
    transition:all .2s ease;
}
.filtro-grupo select:focus,
.filtro-grupo input:focus{
    outline:none;
    border-color:var(--primary);
    box-shadow:0 0 0 3px rgba(255,184,0,.1);
}
.btn-filtrar{
    background:var(--gold-grad);
    color:#1A1A1A;
    border:none;
    padding:12px 24px;
    border-radius:10px;
    font-weight:700;
    cursor:pointer;
    align-self:flex-end;
    transition:all .2s ease;
    display:flex;
    align-items:center;
    gap:8px;
}
.btn-filtrar:hover{
    transform:translateY(-2px);
    box-shadow:0 8px 20px rgba(255,184,0,.3);
}
.btn-limpar{
    background:var(--bg2);
    color:var(--tx);
    border:1px solid var(--cb);
    padding:12px 24px;
    border-radius:10px;
    font-weight:700;
    cursor:pointer;
    text-decoration:none;
    display:inline-block;
    transition:all .2s ease;
}
.btn-limpar:hover{
    background:var(--cb);
}

/* Grid de Produtos */
.produtos-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(300px,1fr));
    gap:24px;
}

/* Card de Produto */
.produto-card{
    background:var(--cd);
    border:1px solid var(--cb);
    border-radius:14px;
    overflow:hidden;
    transition:all .3s ease;
    position:relative;
}
.produto-card:hover{
    transform:translateY(-6px);
    box-shadow:0 16px 40px rgba(0,0,0,.18);
    border-color:var(--primary);
}
.produto-imagem{
    width:100%;
    height:200px;
    background:var(--bg2);
    display:flex;
    align-items:center;
    justify-content:center;
    position:relative;
    overflow:hidden;
}
.produto-imagem img{
    max-width:100%;
    max-height:100%;
    object-fit:contain;
    transition:transform .3s ease;
}
.produto-card:hover .produto-imagem img{
    transform:scale(1.05);
}
.produto-imagem .sem-imagem{
    color:var(--tx-soft);
    font-size:15px;
    text-align:center;
    padding:24px;
    display:flex;
    align-items:center;
    gap:10px;
}
.produto-imagem .sem-imagem svg{
    width:48px;
    height:48px;
    color:var(--primary);
}
.badge-estoque{
    position:absolute;
    top:14px;
    right:14px;
    padding:8px 14px;
    border-radius:999px;
    font-size:12px;
    font-weight:800;
    text-transform:uppercase;
    border:3px solid #fff;
    box-shadow:0 4px 12px rgba(0,0,0,.2);
    z-index:10;
}
.badge-estoque.alto{background:var(--success);color:#fff;}
.badge-estoque.medio{background:#f39c12;color:#fff;}
.badge-estoque.baixo{background:var(--danger);color:#fff;}
.badge-estoque.zero{background:#95a5a6;color:#fff;}

.produto-info{
    padding:22px;
}
.produto-nome{
    font-size:18px;
    font-weight:700;
    color:var(--tx);
    margin:0 0 10px 0;
    display:flex;
    align-items:center;
    gap:10px;
    line-height:1.3;
}
.produto-nome svg{
    color:var(--primary);
    flex-shrink:0;
}
.produto-codigo{
    font-size:13px;
    color:var(--tx-soft);
    background:var(--bg2);
    padding:6px 12px;
    border-radius:8px;
    font-weight:600;
    display:inline-flex;
    align-items:center;
    gap:6px;
}
.produto-codigo svg{
    width:14px;
    height:14px;
    color:var(--primary);
}
.produto-preco{
    font-size:28px;
    font-weight:800;
    color:var(--primary);
    margin:14px 0;
    font-family:'Playfair Display',serif;
}
.produto-estoque{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-top:16px;
    padding-top:16px;
    border-top:1px solid var(--cb);
}
.estoque-info{
    display:flex;
    align-items:center;
    gap:8px;
    font-size:14px;
    font-weight:700;
    color:var(--tx);
}
.estoque-info svg{
    color:var(--primary);
    width:18px;
    height:18px;
}
.estoque-barra{
    flex:1;
    height:8px;
    background:var(--bg2);
    border-radius:4px;
    overflow:hidden;
    margin-left:12px;
}
.estoque-barra-fill{
    height:100%;
    background:var(--success);
    transition:width .3s ease;
}
.estoque-barra-fill.medio{background:#f39c12;}
.estoque-barra-fill.baixo{background:var(--danger);}
.produto-acoes{
    display:flex;
    gap:10px;
    margin-top:18px;
}
.btn-produto{
    flex:1;
    padding:10px 16px;
    border-radius:10px;
    font-size:13px;
    font-weight:700;
    text-align:center;
    text-decoration:none;
    transition:all .2s ease;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:6px;
}
.btn-editar{
    background:var(--primary);
    color:#1A1A1A;
    border:1px solid var(--primary);
}
.btn-editar:hover{
    background:var(--primary-dark);
    border-color:var(--primary-dark);
    transform:translateY(-2px);
}
.btn-excluir{
    background:transparent;
    color:var(--danger);
    border:1px solid var(--danger);
}
.btn-excluir:hover{
    background:var(--danger);
    color:#fff;
    transform:translateY(-2px);
}

.sem-resultados{
    text-align:center;
    padding:80px 20px;
    color:var(--tx-soft);
}
.sem-resultados svg{
    width:80px;
    height:80px;
    margin-bottom:20px;
    opacity:.5;
}
.sem-resultados h3{
    font-size:24px;
    margin:0 0 12px 0;
    color:var(--tx);
}
.sem-resultados p{
    font-size:15px;
    margin:0;
}

@media(max-width:768px){
    .filtros-estoque{flex-direction:column;align-items:stretch;}
    .filtro-grupo{min-width:100%;}
    .produtos-grid{grid-template-columns:1fr;}
    .stat-card{padding:18px;}
    .stat-icon{width:48px;height:48px;font-size:24px;}
    .stat-info h3{font-size:28px;}
}


</style>

<div class="estatisticas-estoque">
    <div class="stat-card">
        <div class="stat-icon total">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                <rect x="3" y="14" width="7" height="7" rx="1"></rect>
            </svg>
        </div>
        <div class="stat-info">
            <h3><?php echo $totalProdutos; ?></h3>
            <p>Total de Produtos</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon estoque">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 3v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2zm8 0v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2zm8 0v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V3a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2z"></path>
            </svg>
        </div>
        <div class="stat-info">
            <h3><?php echo number_format($totalEstoque); ?></h3>
            <p>Items em Estoque</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon baixo">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"></circle>
                <path d="M12 6v6l4 2"></path>
            </svg>
        </div>
        <div class="stat-info">
            <h3><?php echo count(array_filter($produtosArray, fn($p) => ($p["quantidade"] ?? 0) <= 5)); ?></h3>
            <p>Estoque Baixo</p>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="filtros-estoque">
    <form method="GET" style="display:contents;">
        <div class="filtro-grupo">
            <label>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                Buscar Produto
            </label>
            <input type="text" name="busca" placeholder="Nome ou código..." value="<?php echo htmlspecialchars($filtroBusca); ?>">
        </div>

        <div class="filtro-grupo">
            <label>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                    <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                    <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                    <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                </svg>
                Categoria
            </label>
            <select name="categoria">
                <option value="">Todas</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?php echo $cat; ?>" <?php echo $filtroCategoria == $cat ? "selected" : ""; ?>>
                        <?php echo $cat; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="filtro-grupo">
            <label>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                </svg>
                Estoque
            </label>
            <select name="estoque">
                <option value="">Todos</option>
                <option value="alto" <?php echo $filtroEstoque == "alto" ? "selected" : ""; ?>>Alto (>20)</option>
                <option value="medio" <?php echo $filtroEstoque == "medio" ? "selected" : ""; ?>>Médio (6-20)</option>
                <option value="baixo" <?php echo $filtroEstoque == "baixo" ? "selected" : ""; ?>>Baixo (≤5)</option>
            </select>
        </div>

        <button type="submit" class="btn-filtrar">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:18px;height:18px;">
                <circle cx="12" cy="12" r="9"></circle>
                <polyline points="12 7 12 12 16 14"></polyline>
            </svg>
            Filtrar
        </button>
        <a href="<?php echo linkRota("produto", "index"); ?>" class="btn-limpar">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;">
                <polyline points="23 4 23 10 17 10"></polyline>
                <polyline points="1 20 1 14 7 14"></polyline>
                <path d="M3.51 9a9 9 0 0 1 14.85-3.36L23 10M1 14l4.64 4.36A9 9 0 0 0 20.49 15"></path>
            </svg>
            Limpar
        </a>
    </form>
</div>

<!-- Produtos -->
<div class="produtos-grid">
    <?php if (empty($produtosArray)): ?>
        <div class="sem-resultados">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8"></circle>
                <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <h3>Nenhum produto encontrado</h3>
            <p>Tente ajustar os filtros ou adicione novos produtos</p>
        </div>
    <?php else: ?>
        <?php foreach ($produtosArray as $p):
            $estoque = $p["quantidade"] ?? 0;
            $nivelEstoque = $estoque > 20 ? "alto" : ($estoque > 5 ? "medio" : "baixo");
            $percentual = min(100, ($estoque / 30) * 100);
        ?>
            <div class="produto-card">
                <div class="produto-imagem">
                    <?php if (!empty($p["imagem"])): ?>
                        <img src="<?php echo BASE_URL; ?>/assets/uploads/produtos/<?php echo $p["imagem"]; ?>" alt="<?php echo htmlspecialchars($p["nome"]); ?>">
                    <?php else: ?>
                        <div class="sem-imagem">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                <polyline points="21 15 16 10 5 21"></polyline>
                            </svg>
                            Sem imagem
                        </div>
                    <?php endif; ?>
                    <span class="badge-estoque <?php echo $nivelEstoque; ?>">
                        <?php echo $estoque; ?> items
                    </span>
                </div>

                <div class="produto-info">
                    <h3 class="produto-nome">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:20px;height:20px;">
                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                            <circle cx="8.5" cy="8.5" r="1.5"></circle>
                            <polyline points="21 15 16 10 5 21"></polyline>
                        </svg>
                        <?php echo htmlspecialchars($p["nome"]); ?>
                        <span class="produto-codigo">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="3" width="7" height="7" rx="1"></rect>
                                <rect x="14" y="3" width="7" height="7" rx="1"></rect>
                                <rect x="14" y="14" width="7" height="7" rx="1"></rect>
                                <rect x="3" y="14" width="7" height="7" rx="1"></rect>
                            </svg>
                            <?php echo $p["codigo"]; ?>
                        </span>
                    </h3>

                    <div class="produto-preco">
                        R$ <?php echo number_format($p["preco"], 2, ",", "."); ?>
                    </div>

                    <div class="produto-estoque">
                        <div class="estoque-info">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                            </svg>
                            <span>Estoque:</span>
                            <strong><?php echo $estoque; ?></strong>
                        </div>
                        <div class="estoque-barra">
                            <div class="estoque-barra-fill <?php echo $nivelEstoque; ?>" style="width: <?php echo $percentual; ?>%"></div>
                        </div>
                    </div>

                    <div class="produto-acoes">
                        <a href="<?php echo linkRota("produto", "editar", ["id" => $p["id"]]); ?>" class="btn-produto btn-editar">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                            </svg>
                            Editar
                        </a>
                        <a href="<?php echo linkRota("produto", "excluir", ["id" => $p["id"]]); ?>"
                           class="btn-produto btn-excluir"
                           onclick="return confirm('Tem certeza que deseja excluir este produto?')">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width:16px;height:16px;">
                                <polyline points="3 6 5 6 21 6"></polyline>
                                <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            </svg>
                            Excluir
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>


<?php require_once APP_PATH . "/app/views/partials/rodape.php"; ?>