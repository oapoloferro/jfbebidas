</main>

<footer class="jf-footer">
    <div class="jf-footer-grid">
        <div>
            <strong>JF Bebidas</strong>
            <span>Distribuidora e sistema de gestão comercial.</span>
            <small>© <?php echo date('Y'); ?> • Todos os direitos reservados</small>
        </div>
        <div>
            <strong>Painel Administrativo</strong>
            <span>Controle de estoque, vendas, equipe e operação de caixa.</span>
        </div>
        <div>
            <strong>Apolo Ferro</strong>
            <span>Interface, estrutura e experiência do sistema.</span>
        </div>
    </div>
</footer>

<script src="<?php echo rtrim((string)BASE_URL, '/'); ?>/assets/js/jf-admin-correcao-sem-duplicacoes.js?v=<?php echo @filemtime(APP_PATH . '/assets/js/jf-admin-correcao-sem-duplicacoes.js') ?: time(); ?>"></script>

<?php /* JF refino Caixa/PDV + bordas tema claro */ ?>
<link rel="stylesheet" href="<?php echo rtrim((string)BASE_URL, "/"); ?>/assets/css/jf-caixa-refino-leve-global.css?v=<?php echo @filemtime(APP_PATH . "/assets/css/jf-caixa-refino-leve-global.css") ?: time(); ?>">
<script src="<?php echo rtrim((string)BASE_URL, "/"); ?>/assets/js/jf-caixa-refino-leve-global.js?v=<?php echo @filemtime(APP_PATH . "/assets/js/jf-caixa-refino-leve-global.js") ?: time(); ?>"></script>


<?php /* JF sessão robusta + Histórico/MEI final */ ?>
<script src="<?php echo rtrim((string)BASE_URL, "/"); ?>/assets/js/jf-sessao-final.js?v=<?php echo @filemtime(APP_PATH . "/assets/js/jf-sessao-final.js") ?: time(); ?>"></script>
<script src="<?php echo rtrim((string)BASE_URL, "/"); ?>/assets/js/jf-historico-mei-final.js?v=<?php echo @filemtime(APP_PATH . "/assets/js/jf-historico-mei-final.js") ?: time(); ?>"></script>

</body>
</html>