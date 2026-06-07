/* JF Bebidas - Ajusta botão Consultar da Equipe proporcional aos botões Editar/Excluir. */
(function(){
    function icon(){
        return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path></svg>';
    }

    function normalizeText(el){
        var clone = el.cloneNode(true);
        clone.querySelectorAll('svg').forEach(function(svg){ svg.remove(); });
        return (clone.textContent || '').trim();
    }

    function ajustar(){
        document.querySelectorAll('.jf-user-consultar-btn').forEach(function(btn){
            btn.classList.add('bt-consultar-ajustado');
            btn.style.height = '34px';
            btn.style.minHeight = '34px';
            btn.style.minWidth = '86px';
            btn.style.width = 'auto';
            btn.style.margin = '0';
            btn.style.display = 'inline-flex';
            btn.style.alignItems = 'center';
            btn.style.justifyContent = 'center';
            btn.style.gap = '6px';

            var txt = normalizeText(btn) || 'Consultar';
            if (!btn.querySelector('svg')) {
                btn.innerHTML = icon() + '<span>' + txt + '</span>';
            }

            var td = btn.closest('td');
            if (td) {
                td.classList.add('jf-equipe-acoes-celula');
                var stack = td.querySelector('.ac') || td.querySelector('.jf-eq-action-stack');
                if (stack) stack.classList.add('jf-eq-action-stack');
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function(){
        ajustar();
        setTimeout(ajustar, 250);
        setTimeout(ajustar, 900);

        var obs = new MutationObserver(function(){ ajustar(); });
        obs.observe(document.body, {childList:true, subtree:true});
    });
})();