<?php
$msg = $msg ?? "";
$erros = $erros ?? [];
$res = $res ?? null;

if (!function_exists('jfEquipeIcon')) {
    function jfEquipeIcon($nome, $size = 16) {
        $icons = [
            'add' => '<path d="M12 5v14"></path><path d="M5 12h14"></path>',
            'admin' => '<path d="M12 2 4 5v6c0 5 3.5 9 8 11 4.5-2 8-6 8-11V5l-8-3z"></path><path d="m9 12 2 2 4-5"></path>',
            'gerente' => '<path d="M6 3h12l-2 6H8L6 3z"></path><path d="M8 9h8l1 12H7L8 9z"></path>',
            'vendedor' => '<circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.5 13h11L22 6H6"></path>',
            'user' => '<path d="M20 21a8 8 0 0 0-16 0"></path><circle cx="12" cy="7" r="4"></circle>',
            'email' => '<rect x="3" y="5" width="18" height="14" rx="2"></rect><path d="m3 7 9 6 9-6"></path>',
            'senha' => '<rect x="4" y="10" width="16" height="10" rx="2"></rect><path d="M8 10V7a4 4 0 0 1 8 0v3"></path>',
            'nivel' => '<path d="M12 2 4 5v6c0 5 3.5 9 8 11 4.5-2 8-6 8-11V5l-8-3z"></path>',
            'equipe' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>',
            'eye' => '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path><circle cx="12" cy="12" r="3"></circle>',
            'edit' => '<path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.12 2.12 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>',
            'trash' => '<path d="M3 6h18"></path><path d="M8 6V4h8v2"></path><path d="M19 6l-1 14H6L5 6"></path>',
            'calendar' => '<rect x="3" y="4" width="18" height="17" rx="2"></rect><path d="M16 2v4"></path><path d="M8 2v4"></path><path d="M3 10h18"></path>'
        ];
        $path = $icons[$nome] ?? $icons['user'];
        return '<span class="jf-clean-icon" aria-hidden="true"><svg width="' . (int)$size . '" height="' . (int)$size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.15" stroke-linecap="round" stroke-linejoin="round">' . $path . '</svg></span>';
    }
}

$totalUsuarios = 0; $totalAdmin = 0; $totalGerente = 0; $totalVendedor = 0; $usuariosArray = [];
if ($res && mysqli_num_rows($res) > 0) {
    while ($r = mysqli_fetch_assoc($res)) {
        $usuariosArray[] = $r;
        $totalUsuarios++;
        $tipo = ($r['tipo'] ?? '') === 'usuario' ? 'vendedor' : ($r['tipo'] ?? 'vendedor');
        if ($tipo === 'admin') $totalAdmin++;
        if ($tipo === 'gerente') $totalGerente++;
        if ($tipo === 'vendedor') $totalVendedor++;
    }
}

require_once APP_PATH . '/app/views/partials/topo.php';
?>
<section class="apolo-page-hero apolo-page-hero-equipe">
    <div class="apolo-page-hero-icon" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M22 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
    </div>
    <div class="apolo-page-hero-content">
        
        
    </div>
</section>


<?php echo exibirMensagem($msg); ?>
<?php echo exibirErros($erros); ?>

<div class="jf-final-scope jf-equipe-page">
    <section class="est-kpis four">
        <div class="est-kpi jf-card"><div class="jf-kpi-icon"><?php echo jfEquipeIcon('equipe', 21); ?></div><div><div class="est-kpi-label">Total de usuários</div><div class="est-kpi-value"><?php echo (int)$totalUsuarios; ?></div></div></div>
        <div class="est-kpi jf-card"><div class="jf-kpi-icon admin"><?php echo jfEquipeIcon('admin', 21); ?></div><div><div class="est-kpi-label">Administradores</div><div class="est-kpi-value"><?php echo (int)$totalAdmin; ?></div></div></div>
        <div class="est-kpi jf-card"><div class="jf-kpi-icon"><?php echo jfEquipeIcon('gerente', 21); ?></div><div><div class="est-kpi-label">Gerentes</div><div class="est-kpi-value"><?php echo (int)$totalGerente; ?></div></div></div>
        <div class="est-kpi jf-card"><div class="jf-kpi-icon"><?php echo jfEquipeIcon('vendedor', 21); ?></div><div><div class="est-kpi-label">Vendedores</div><div class="est-kpi-value"><?php echo (int)$totalVendedor; ?></div></div></div>
    </section>

    <section class="est-box jf-panel jf-user-form-panel">
        <div class="est-title"><span><span class="jf-title-icon-black"><?php echo jfEquipeIcon('add', 18); ?></span> Cadastrar Usuário</span></div>
        <div class="est-body">
            <form method="POST" action="<?php echo linkRota('usuario', 'index'); ?>">
                <?php echo campoCsrf(); ?>
                <input type="hidden" name="cadastrar" value="1">

                <div class="est-grid two">
                    <div class="est-field"><label><?php echo jfEquipeIcon('user', 14); ?> Nome</label><input type="text" name="nome" required></div>
                    <div class="est-field"><label><?php echo jfEquipeIcon('email', 14); ?> Email</label><input type="email" name="email" required></div>
                    <div class="est-field"><label><?php echo jfEquipeIcon('senha', 14); ?> Senha</label><input type="password" name="senha" required minlength="6"></div>
                </div>

                <label class="jf-type-label"><?php echo jfEquipeIcon('nivel', 14); ?> Tipo de Usuário</label>
                <div class="jf-type-grid-clean">
                    <label class="jf-type-radio-clean">
                        <input type="radio" name="tipo" value="admin">
                        <span class="jf-type-box-clean"><span class="jf-type-icon admin"><?php echo jfEquipeIcon('admin', 28); ?></span><strong>Admin</strong><small>Acesso total ao sistema</small></span>
                    </label>
                    <label class="jf-type-radio-clean">
                        <input type="radio" name="tipo" value="gerente">
                        <span class="jf-type-box-clean"><span class="jf-type-icon gerente"><?php echo jfEquipeIcon('gerente', 28); ?></span><strong>Gerente</strong><small>Gerencia estoque e categorias</small></span>
                    </label>
                    <label class="jf-type-radio-clean">
                        <input type="radio" name="tipo" value="vendedor" checked>
                        <span class="jf-type-box-clean"><span class="jf-type-icon vendedor"><?php echo jfEquipeIcon('vendedor', 28); ?></span><strong>Vendedor</strong><small>Operação de vendas e caixa</small></span>
                    </label>
                </div>

                <div class="est-footer"><button type="submit" class="jf-primary-btn jf-user-submit"><span class="jf-submit-icon-black"><?php echo jfEquipeIcon('add', 15); ?></span> Cadastrar Usuário</button></div>
            </form>
        </div>
    </section>

    <section class="est-box jf-panel">
        <div class="est-title"><span><?php echo jfEquipeIcon('equipe', 18); ?> Equipe Cadastrada</span></div>
        <div class="est-body">
            <div class="est-table-wrap"><table class="est-table jf-equipe-table"><thead><tr><th>Usuário</th><th>Email</th><th>Tipo</th><th>Desde</th><th>Ações</th></tr></thead><tbody>
            <?php if (!empty($usuariosArray)): foreach ($usuariosArray as $r): ?>
                <?php
                    $tipo = ($r['tipo'] ?? '') === 'usuario' ? 'vendedor' : ($r['tipo'] ?? 'vendedor');
                    $payload = [
                        'id' => (int)($r['id'] ?? 0),
                        'nome' => (string)($r['nome'] ?? ''),
                        'email' => (string)($r['email'] ?? ''),
                        'tipo' => ucfirst($tipo),
                        'desde' => !empty($r['created_at']) ? date('d/m/Y', strtotime($r['created_at'])) : '-'
                    ];
                ?>
                <tr>
                    <td><b><?php echo htmlspecialchars($r['nome'], ENT_QUOTES, 'UTF-8'); ?></b></td>
                    <td><?php echo htmlspecialchars($r['email'], ENT_QUOTES, 'UTF-8'); ?></td>
                    <td><span class="jf-role-badge <?php echo htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8'); ?>"><?php echo strtoupper(htmlspecialchars($tipo, ENT_QUOTES, 'UTF-8')); ?></span></td>
                    <td><?php echo !empty($r['created_at']) ? date('d/m/Y', strtotime($r['created_at'])) : '-'; ?></td>
                    <td>
                        <div class="jf-equipe-actions">
                            <button type="button" class="bt bt-c jf-user-consultar-btn" data-user="<?php echo htmlspecialchars(json_encode($payload, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8'); ?>"><?php echo jfEquipeIcon('eye', 13); ?> Consultar</button>
                            <a href="<?php echo linkRota('usuario', 'editar', ['id' => (int)$r['id']]); ?>" class="bt bt-e"><?php echo jfEquipeIcon('edit', 13); ?> Editar</a>
                            <?php if ((int)$r['id'] !== (int)Auth::id()): ?>
                                <a href="<?php echo linkRota('usuario', 'excluir', ['id' => (int)$r['id']]); ?>" class="bt bt-x" onclick="return confirm('Excluir?')"><?php echo jfEquipeIcon('trash', 13); ?> Excluir</a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; else: ?>
                <tr><td colspan="5" class="jf-empty-cell">Nenhum usuário cadastrado.</td></tr>
            <?php endif; ?>
            </tbody></table></div>
        </div>
    </section>
</div>

<?php require_once APP_PATH . '/app/views/partials/rodape.php'; ?>

<!-- APOLO_HEADER_PADRAO_ESTOQUE_STYLE_START -->
<style id="apolo-header-padrao-estoque-style">
/* =========================================================
   APOLO - Header padrão Estoque replicado em páginas internas
   Histórico, Categorias, Equipe, Logs e Conta.
   ========================================================= */

.apolo-page-hero{
    position:relative!important;
    min-height:132px!important;
    margin:0 0 22px!important;
    padding:24px 26px!important;
    border-radius:24px!important;
    border:1px solid rgba(255,255,255,.10)!important;
    background:
        radial-gradient(circle at top left, rgba(255,184,0,.15), transparent 35%),
        radial-gradient(circle at bottom right, rgba(255,184,0,.055), transparent 32%),
        linear-gradient(180deg, rgba(255,255,255,.045), rgba(255,255,255,.016)),
        var(--cd, #171717)!important;
    box-shadow:
        0 20px 55px rgba(0,0,0,.20),
        inset 0 1px 0 rgba(255,255,255,.045)!important;
    display:flex!important;
    align-items:center!important;
    gap:18px!important;
    overflow:hidden!important;
}

body:not(.dark) .apolo-page-hero{
    border-color:rgba(17,24,39,.10)!important;
    background:
        radial-gradient(circle at top left, rgba(255,184,0,.15), transparent 35%),
        radial-gradient(circle at bottom right, rgba(255,184,0,.060), transparent 32%),
        linear-gradient(180deg, rgba(255,255,255,.98), rgba(247,247,247,.95))!important;
    box-shadow:
        0 16px 42px rgba(17,24,39,.07),
        inset 0 1px 0 rgba(255,255,255,.80)!important;
}

.apolo-page-hero::before{
    content:""!important;
    position:absolute!important;
    inset:0!important;
    pointer-events:none!important;
    background:linear-gradient(135deg, rgba(255,184,0,.10), transparent 28%, transparent 72%, rgba(255,184,0,.04))!important;
}

.apolo-page-hero::after{
    content:""!important;
    position:absolute!important;
    left:26px!important;
    right:26px!important;
    bottom:0!important;
    height:1px!important;
    background:linear-gradient(90deg, rgba(255,184,0,.55), transparent)!important;
    opacity:.6!important;
}

.apolo-page-hero-icon{
    position:relative!important;
    z-index:1!important;
    width:58px!important;
    height:58px!important;
    min-width:58px!important;
    border-radius:20px!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    color:var(--primary, #FFB800)!important;
    background:rgba(255,184,0,.095)!important;
    border:1px solid rgba(255,184,0,.34)!important;
    box-shadow:inset 0 1px 0 rgba(255,255,255,.05)!important;
}

body:not(.dark) .apolo-page-hero-icon{
    background:rgba(255,184,0,.12)!important;
    border-color:rgba(255,184,0,.42)!important;
    color:#c28700!important;
}

.apolo-page-hero-icon svg{
    width:28px!important;
    height:28px!important;
    display:block!important;
    stroke:currentColor!important;
}

.apolo-page-hero-content{
    position:relative!important;
    z-index:1!important;
    min-width:0!important;
    display:flex!important;
    flex-direction:column!important;
    gap:6px!important;
}

.apolo-page-hero-kicker{
    width:max-content!important;
    max-width:100%!important;
    min-height:26px!important;
    padding:0 11px!important;
    border-radius:999px!important;
    border:1px solid rgba(255,184,0,.28)!important;
    background:rgba(255,184,0,.08)!important;
    color:var(--primary, #FFB800)!important;
    display:inline-flex!important;
    align-items:center!important;
    justify-content:center!important;
    font-family:'Inter', system-ui, sans-serif!important;
    font-size:10px!important;
    line-height:1!important;
    font-weight:900!important;
    text-transform:uppercase!important;
    letter-spacing:.05em!important;
}

body:not(.dark) .apolo-page-hero-kicker{
    background:rgba(255,184,0,.11)!important;
    color:#b98200!important;
}

.apolo-page-hero h1{
    margin:0!important;
    color:var(--tx, #F5F5F5)!important;
    font-family:'Inter', system-ui, sans-serif!important;
    font-size:26px!important;
    line-height:1.06!important;
    font-weight:950!important;
    letter-spacing:-.035em!important;
}

body:not(.dark) .apolo-page-hero h1{
    color:#202020!important;
}

.apolo-page-hero p{
    margin:0!important;
    max-width:780px!important;
    color:var(--tx-soft, rgba(255,255,255,.68))!important;
    font-family:'Inter', system-ui, sans-serif!important;
    font-size:13px!important;
    line-height:1.42!important;
    font-weight:650!important;
}

body:not(.dark) .apolo-page-hero p{
    color:rgba(32,32,32,.66)!important;
}

/* Oculta headers antigos apenas quando substituídos pelo padrão Apolo */
.apolo-header-substituido{
    display:none!important;
}

@media(max-width:720px){
    .apolo-page-hero{
        min-height:auto!important;
        padding:20px 18px!important;
        border-radius:20px!important;
        align-items:flex-start!important;
    }

    .apolo-page-hero-icon{
        width:48px!important;
        height:48px!important;
        min-width:48px!important;
        border-radius:17px!important;
    }

    .apolo-page-hero-icon svg{
        width:24px!important;
        height:24px!important;
    }

    .apolo-page-hero h1{
        font-size:22px!important;
    }

    .apolo-page-hero p{
        font-size:12px!important;
    }
}
</style>
<!-- APOLO_HEADER_PADRAO_ESTOQUE_STYLE_END -->

