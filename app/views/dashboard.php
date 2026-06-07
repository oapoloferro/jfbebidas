<?php
$msg = $msg ?? "";
$erros = $erros ?? [];
$res = $res ?? null;
$resumo = $resumo ?? ["total_produtos" => 0, "total_itens" => 0, "esgotados" => 0, "valor_total" => 0];
$categorias = $categorias ?? [];
$form = $form ?? ["nome" => "", "categoria" => "", "codigo" => "", "preco" => "", "quantidade" => "", "descricao" => ""];
$pesquisa = $pesquisa ?? "";
$filtro = $filtro ?? "";
$estatisticas = $estatisticas ?? null;

if (!function_exists('jfEstoqueIcon')) {
    function jfEstoqueIcon($nome, $size = 17) {
        $icons = [
            'estoque' => '<path d="M21 8 12 3 3 8l9 5 9-5z"></path><path d="M3 8v8l9 5 9-5V8"></path><path d="M12 13v8"></path>',
            'produto' => '<rect x="3" y="4" width="18" height="16" rx="3"></rect><path d="M7 9h10"></path><path d="M7 13h7"></path>',
            'itens' => '<path d="M4 7h16"></path><path d="M4 12h16"></path><path d="M4 17h16"></path>',
            'esgotado' => '<circle cx="12" cy="12" r="9"></circle><path d="m9 9 6 6"></path><path d="m15 9-6 6"></path>',
            'valor' => '<path d="M12 1v22"></path><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>',
            'vendas' => '<path d="M3 3v18h18"></path><path d="M7 15l4-4 3 3 5-6"></path>',
            'ticket' => '<path d="M4 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-3a2 2 0 0 0 0-4V7z"></path><path d="M9 9h6"></path><path d="M9 15h6"></path>',
            'add' => '<path d="M12 5v14"></path><path d="M5 12h14"></path>',
            'nome' => '<path d="M20 21a8 8 0 0 0-16 0"></path><circle cx="12" cy="7" r="4"></circle>',
            'categoria' => '<path d="M20.59 13.41 11 3.83A2 2 0 0 0 9.59 3H4a2 2 0 0 0-2 2v5.59A2 2 0 0 0 2.59 12l9.59 9.59a2 2 0 0 0 2.82 0l5.59-5.59a2 2 0 0 0 0-2.59z"></path><path d="M7 7h.01"></path>',
            'codigo' => '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>',
            'preco' => '<path d="M12 1v22"></path><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>',
            'quantidade' => '<rect x="3" y="3" width="18" height="18" rx="2"></rect><path d="M12 8v8"></path><path d="M8 12h8"></path>',
            'descricao' => '<path d="M4 6h16"></path><path d="M4 12h16"></path><path d="M4 18h10"></path>',
            'imagem' => '<rect x="3" y="3" width="18" height="18" rx="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><path d="M21 15 16 10 5 21"></path>',
            'busca' => '<circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path>',
            'filtro' => '<path d="M22 3H2l8 9v7l4 2v-9l8-9z"></path>',
            'check' => '<path d="M20 6 9 17l-5-5"></path>',
            'x' => '<path d="M18 6 6 18"></path><path d="m6 6 12 12"></path>'
        ];
        $path = $icons[$nome] ?? $icons['produto'];
        return '<span class="jf-clean-icon" aria-hidden="true"><svg width="' . (int)$size . '" height="' . (int)$size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.15" stroke-linecap="round" stroke-linejoin="round">' . $path . '</svg></span>';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cadastrar_categoria_estoque'])) {
    if (!Auth::podeGerenciar()) {
        header('Location: ' . linkRota('produto', 'index', ['erro' => 'Sem permissão para cadastrar categorias.']));
        exit;
    }

    $token = $_POST['csrf_token'] ?? '';
    if (!csrfValido($token)) {
        die('Token de segurança inválido. Recarregue a página e tente novamente.');
    }

    $nomeCategoria = htmlspecialchars(trim($_POST['nome_categoria_estoque'] ?? ''));
    $errosCategoria = [];

    if ($nomeCategoria === '') {
        $errosCategoria[] = 'Nome da categoria obrigatório.';
    } elseif (strlen($nomeCategoria) < 2) {
        $errosCategoria[] = 'Nome da categoria muito curto.';
    }

    $catPost = new Categoria();
    if (empty($errosCategoria) && $catPost->existe($nomeCategoria)) {
        $errosCategoria[] = 'Categoria já existe.';
    }

    if (empty($errosCategoria)) {
        if ($catPost->inserir($nomeCategoria)) {
            header('Location: ' . linkRota('produto', 'index', ['msg' => 'Categoria criada com sucesso.']));
            exit;
        }
        $errosCategoria[] = 'Erro ao criar categoria.';
    }

    if (!empty($errosCategoria)) {
        $erros = array_merge($erros, $errosCategoria);
    }
}

$catModelEstoque = new Categoria();
$catResEstoque = $catModelEstoque->listar(false);
$categoriasEstoque = [];
$totalCategoriasEstoque = 0;
$totalCategoriasAtivas = 0;
$totalCategoriasInativas = 0;

if ($catResEstoque && mysqli_num_rows($catResEstoque) > 0) {
    while ($cat = mysqli_fetch_assoc($catResEstoque)) {
        $categoriasEstoque[] = $cat;
        $totalCategoriasEstoque++;
        if ((int)($cat['ativo'] ?? 0) === 1) $totalCategoriasAtivas++;
        else $totalCategoriasInativas++;
    }
}

require_once APP_PATH . '/app/views/partials/topo.php';
?>

<?php echo exibirMensagem($msg); ?>
<?php echo exibirErros($erros); ?>

<?php if (isset($_GET['debug_view'])): ?>
    <div class="jf-debug-view">VIEW ATIVA: app/views/dashboard.php — ESTOQUE SEM DUPLICAÇÕES</div>
<?php endif; ?>

<div class="est-wrap jf-final-scope">
    <section class="est-hero jf-panel">
        <div class="est-hero-main">
            <div class="jf-hero-icon"><?php echo jfEstoqueIcon('estoque', 28); ?></div>
            <div>
                <h1>Estoque</h1>
                <p>Gestão de produtos, categorias, disponibilidade e controle operacional.</p>
            </div>
        </div>
        <div class="est-chip">Painel administrativo</div>
    </section>

    <section class="est-kpis">
        <div class="est-kpi jf-card"><div class="jf-kpi-icon"><?php echo jfEstoqueIcon('produto', 21); ?></div><div><div class="est-kpi-label">Produtos</div><div class="est-kpi-value"><?php echo (int)($resumo['total_produtos'] ?? 0); ?></div></div></div>
        <div class="est-kpi jf-card"><div class="jf-kpi-icon"><?php echo jfEstoqueIcon('itens', 21); ?></div><div><div class="est-kpi-label">Itens em estoque</div><div class="est-kpi-value"><?php echo (int)($resumo['total_itens'] ?? 0); ?></div></div></div>
        <div class="est-kpi jf-card"><div class="jf-kpi-icon danger"><?php echo jfEstoqueIcon('esgotado', 21); ?></div><div><div class="est-kpi-label">Esgotados</div><div class="est-kpi-value"><?php echo (int)($resumo['esgotados'] ?? 0); ?></div></div></div>
        <div class="est-kpi jf-card"><div class="jf-kpi-icon success"><?php echo jfEstoqueIcon('valor', 21); ?></div><div><div class="est-kpi-label">Valor em estoque</div><div class="est-kpi-value money"><?php echo formatarPrecoBR($resumo['valor_total'] ?? 0); ?></div></div></div>
    </section>

    <?php if ($estatisticas): ?>
        <section class="est-kpis three">
            <div class="est-kpi jf-card"><div class="jf-kpi-icon"><?php echo jfEstoqueIcon('vendas', 21); ?></div><div><div class="est-kpi-label">Vendas hoje</div><div class="est-kpi-value money"><?php echo formatarPrecoBR($estatisticas['hoje']['valor'] ?? 0); ?></div></div></div>
            <div class="est-kpi jf-card"><div class="jf-kpi-icon"><?php echo jfEstoqueIcon('vendas', 21); ?></div><div><div class="est-kpi-label">Vendas na semana</div><div class="est-kpi-value money"><?php echo formatarPrecoBR($estatisticas['semana']['valor'] ?? 0); ?></div></div></div>
            <div class="est-kpi jf-card"><div class="jf-kpi-icon"><?php echo jfEstoqueIcon('ticket', 21); ?></div><div><div class="est-kpi-label">Ticket médio</div><div class="est-kpi-value money"><?php echo formatarPrecoBR($estatisticas['ticket'] ?? 0); ?></div></div></div>
        </section>
    <?php endif; ?>

    <?php if (Auth::podeGerenciar()): ?>
        <section class="est-box jf-panel">
            <div class="est-title"><span><?php echo jfEstoqueIcon('add', 18); ?> Cadastrar Produto</span></div>
            <div class="est-body">
                <form method="POST" action="<?php echo linkRota('produto', 'index'); ?>" enctype="multipart/form-data">
                    <?php echo campoCsrf(); ?>
                    <input type="hidden" name="cadastrar" value="1">

                    <div class="est-grid two">
                        <div class="est-field"><label><?php echo jfEstoqueIcon('nome', 14); ?> Nome</label><input type="text" name="nome" placeholder="Ex: Heineken 600ml" required value="<?php echo htmlspecialchars($form['nome'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"></div>
                        <div class="est-field"><label><?php echo jfEstoqueIcon('categoria', 14); ?> Categoria</label><select name="categoria" required><option value="">Selecione...</option><?php foreach ($categorias as $c): ?><option value="<?php echo htmlspecialchars($c, ENT_QUOTES, 'UTF-8'); ?>" <?php echo (($form['categoria'] ?? '') === $c) ? 'selected' : ''; ?>><?php echo htmlspecialchars($c, ENT_QUOTES, 'UTF-8'); ?></option><?php endforeach; ?></select></div>
                    </div>

                    <div class="est-grid three-fields">
                        <div class="est-field"><label><?php echo jfEstoqueIcon('codigo', 14); ?> Código</label><input type="text" name="codigo" placeholder="Ex: HNK600" required value="<?php echo htmlspecialchars($form['codigo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"></div>
                        <div class="est-field"><label><?php echo jfEstoqueIcon('preco', 14); ?> Preço</label><input type="text" name="preco" placeholder="Ex: 12,90" required value="<?php echo htmlspecialchars($form['preco'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"></div>
                        <div class="est-field"><label><?php echo jfEstoqueIcon('quantidade', 14); ?> Quantidade</label><input type="number" name="quantidade" required min="0" value="<?php echo htmlspecialchars($form['quantidade'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"></div>
                    </div>

                    <div class="est-field"><label><?php echo jfEstoqueIcon('descricao', 14); ?> Descrição</label><textarea name="descricao" placeholder="Descrição do produto"><?php echo htmlspecialchars($form['descricao'] ?? '', ENT_QUOTES, 'UTF-8'); ?></textarea></div>
                    <div class="est-field"><label><?php echo jfEstoqueIcon('imagem', 14); ?> Imagem de produto</label><input type="file" name="imagem" accept="image/*"></div>

                    <div class="est-footer"><button type="submit" class="jf-primary-btn"><?php echo jfEstoqueIcon('add', 15); ?> Cadastrar Produto</button></div>
                </form>
            </div>
        </section>

        <section class="est-box jf-panel" id="categorias-estoque">
            <div class="est-title"><span><?php echo jfEstoqueIcon('categoria', 18); ?> Categorias do estoque</span><small>Cadastro e controle das categorias usadas nos produtos</small></div>
            <div class="est-body">
                <div class="est-cat-summary">
                    <div class="est-cat-stat"><div class="jf-kpi-icon"><?php echo jfEstoqueIcon('categoria', 19); ?></div><div><small>Total de categorias</small><strong><?php echo (int)$totalCategoriasEstoque; ?></strong></div></div>
                    <div class="est-cat-stat"><div class="jf-kpi-icon success"><?php echo jfEstoqueIcon('check', 19); ?></div><div><small>Ativas</small><strong><?php echo (int)$totalCategoriasAtivas; ?></strong></div></div>
                    <div class="est-cat-stat"><div class="jf-kpi-icon danger"><?php echo jfEstoqueIcon('x', 19); ?></div><div><small>Inativas</small><strong><?php echo (int)$totalCategoriasInativas; ?></strong></div></div>
                </div>

                <form method="POST" action="<?php echo linkRota('produto', 'index'); ?>">
                    <?php echo campoCsrf(); ?>
                    <input type="hidden" name="cadastrar_categoria_estoque" value="1">
                    <div class="est-cat-form"><div class="est-field"><label><?php echo jfEstoqueIcon('categoria', 14); ?> Nome da Categoria</label><input type="text" name="nome_categoria_estoque" required maxlength="80"></div><button type="submit" class="jf-primary-btn"><?php echo jfEstoqueIcon('add', 15); ?> Adicionar</button></div>
                </form>

                <div class="est-table-wrap"><table class="est-table"><thead><tr><th>ID</th><th>Categoria</th><th>Status</th><th>Criada em</th><th>Ações</th></tr></thead><tbody>
                <?php if (!empty($categoriasEstoque)): foreach ($categoriasEstoque as $cat): ?>
                    <tr><td><?php echo (int)$cat['id']; ?></td><td><b><?php echo htmlspecialchars($cat['nome'], ENT_QUOTES, 'UTF-8'); ?></b></td><td><?php if ((int)($cat['ativo'] ?? 0) === 1): ?><span class="st-on">Ativa</span><?php else: ?><span class="st-off">Inativa</span><?php endif; ?></td><td><?php echo !empty($cat['created_at']) ? date('d/m/Y', strtotime($cat['created_at'])) : '-'; ?></td><td><div class="est-actions"><a href="<?php echo linkRota('categoria', 'editar', ['id' => $cat['id']]); ?>" class="bt bt-e">Editar</a><a href="<?php echo linkRota('categoria', 'excluir', ['id' => $cat['id']]); ?>" class="bt bt-x" onclick="return confirm('Excluir?')">Excluir</a></div></td></tr>
                <?php endforeach; else: ?>
                    <tr><td colspan="5" class="jf-empty-cell">Nenhuma categoria cadastrada.</td></tr>
                <?php endif; ?>
                </tbody></table></div>
            </div>
        </section>
    <?php endif; ?>

    <section class="est-box jf-panel">
        <div class="est-title"><span><?php echo jfEstoqueIcon('produto', 18); ?> Lista de Produtos</span></div>
        <div class="est-body">
            <form method="GET" action="<?php echo BASE_URL; ?>/index.php" class="jf-filter-form">
                <input type="hidden" name="url" value="produto/index">
                <div class="est-grid three-fields">
                    <div class="est-field"><label><?php echo jfEstoqueIcon('busca', 14); ?> Busca</label><input type="text" name="pesquisa" placeholder="Nome, código, categoria..." value="<?php echo htmlspecialchars($pesquisa, ENT_QUOTES, 'UTF-8'); ?>"></div>
                    <div class="est-field"><label><?php echo jfEstoqueIcon('filtro', 14); ?> Filtro</label><select name="filtro"><option value="">Todos</option><option value="disponivel" <?php echo $filtro === 'disponivel' ? 'selected' : ''; ?>>Disponível</option><option value="baixo" <?php echo $filtro === 'baixo' ? 'selected' : ''; ?>>Baixo Estoque</option><option value="esgotado" <?php echo $filtro === 'esgotado' ? 'selected' : ''; ?>>Esgotado</option></select></div>
                    <div class="est-field"><label>&nbsp;</label><button type="submit" class="jf-primary-btn full"><?php echo jfEstoqueIcon('busca', 15); ?> Buscar</button></div>
                </div>
            </form>

            <div class="est-table-wrap"><table class="est-table"><thead><tr><th>Produto</th><th>Categoria</th><th>Preço</th><th>Qtd</th><th>Status</th><th>Descrição</th><th>Ações</th></tr></thead><tbody>
            <?php if ($res && mysqli_num_rows($res) > 0): while ($r = mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td><div class="est-product"><?php if (!empty($r['imagem'])): ?><img src="<?php echo BASE_URL . '/assets/uploads/produtos/' . htmlspecialchars($r['imagem'], ENT_QUOTES, 'UTF-8'); ?>" class="est-thumb" alt="Produto"><?php endif; ?><div><b><?php echo htmlspecialchars($r['nome'], ENT_QUOTES, 'UTF-8'); ?></b><br><span class="bc"><?php echo htmlspecialchars($r['codigo'], ENT_QUOTES, 'UTF-8'); ?></span></div></div></td>
                    <td><?php echo htmlspecialchars($r['categoria'], ENT_QUOTES, 'UTF-8'); ?></td><td><?php echo formatarPrecoBR($r['preco']); ?></td><td><?php echo (int)$r['quantidade']; ?></td><td><?php echo statusEstoque($r['quantidade']); ?></td><td class="jf-ellipsis" title="<?php echo htmlspecialchars($r['descricao'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($r['descricao'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><div class="est-actions"><?php if (Auth::podeGerenciar()): ?><a href="<?php echo linkRota('produto', 'editar', ['id' => $r['id']]); ?>" class="bt bt-e">Editar</a><?php endif; ?><?php if (Auth::admin()): ?><a href="<?php echo linkRota('produto', 'excluir', ['id' => $r['id']]); ?>" class="bt bt-x" onclick="return confirm('Excluir?')">Excluir</a><?php endif; ?></div></td>
                </tr>
            <?php endwhile; else: ?>
                <tr><td colspan="7" class="jf-empty-cell">Nenhum produto cadastrado.</td></tr>
            <?php endif; ?>
            </tbody></table></div>
        </div>
    </section>
</div>

<?php require_once APP_PATH . '/app/views/partials/rodape.php'; ?>