document.addEventListener('DOMContentLoaded', function () {
    const body = document.body;
    const themeBtn = document.getElementById('tg');
    if (themeBtn) {
        themeBtn.addEventListener('click', function () {
            const dark = body.classList.toggle('dark');
            document.cookie = 'tema_escuro=' + (dark ? 'true' : 'false') + ';path=/;max-age=' + (86400 * 365);
        });
    }

    function removePlaceholderText() {
        const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
        const nodes = [];
        while (walker.nextNode()) {
            if (walker.currentNode.nodeValue && walker.currentNode.nodeValue.includes('___PSEUDO_INLINE_PLACEHOLDER___')) nodes.push(walker.currentNode);
        }
        nodes.forEach(n => n.nodeValue = n.nodeValue.replace(/___PSEUDO_INLINE_PLACEHOLDER___/g, ''));
    }

    function dedupeIcons() {
        document.querySelectorAll('.jf-final-scope label,.jf-final-scope h1,.jf-final-scope h2,.jf-final-scope .est-title span,.jf-final-scope button,.jf-final-scope a,.jf-nav a,.jf-nav button').forEach(el => {
            const icons = Array.from(el.querySelectorAll(':scope > .jf-clean-icon, :scope > .jf-icon, :scope > svg'));
            if (icons.length > 1) {
                icons.slice(1).forEach(icon => icon.remove());
            }
        });
    }

    function historyFilter() {
        const search = document.getElementById('jfHistSearch');
        const tabs = Array.from(document.querySelectorAll('.jf-hist-tab'));
        const rows = Array.from(document.querySelectorAll('.jf-hist-table tbody tr[data-periods]'));
        let active = 'all';
        function apply() {
            const q = (search ? search.value : '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').trim();
            rows.forEach(row => {
                const periods = row.dataset.periods || '';
                const text = (row.dataset.search || row.textContent || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
                const okPeriod = active === 'all' || periods.includes(active);
                const okSearch = !q || text.includes(q);
                row.style.display = okPeriod && okSearch ? '' : 'none';
            });
        }
        tabs.forEach(btn => btn.addEventListener('click', () => {
            tabs.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            active = btn.dataset.histTab || 'all';
            apply();
        }));
        if (search) search.addEventListener('input', apply);
    }

    function userModal() {
        document.querySelectorAll('.jf-user-consultar-btn').forEach(btn => {
            btn.addEventListener('click', function () {
                let data = {};
                try { data = JSON.parse(btn.dataset.user || '{}'); } catch (e) { data = {}; }
                const old = document.querySelector('.jf-modal-backdrop');
                if (old) old.remove();
                const wrap = document.createElement('div');
                wrap.className = 'jf-modal-backdrop';
                wrap.innerHTML = `
                    <div class="jf-modal-card" role="dialog" aria-modal="true">
                        <div class="jf-modal-head"><div><h3>${escapeHtml(data.nome || 'Usuário')}</h3><p style="color:var(--tx-soft);font-size:13px;margin-top:5px">Detalhes do usuário cadastrado</p></div><button class="jf-modal-close" type="button">×</button></div>
                        <div class="jf-modal-row"><span>ID</span><b>${escapeHtml(String(data.id || '-'))}</b></div>
                        <div class="jf-modal-row"><span>Nome</span><b>${escapeHtml(data.nome || '-')}</b></div>
                        <div class="jf-modal-row"><span>Email</span><b>${escapeHtml(data.email || '-')}</b></div>
                        <div class="jf-modal-row"><span>Tipo</span><b>${escapeHtml(data.tipo || '-')}</b></div>
                        <div class="jf-modal-row"><span>Desde</span><b>${escapeHtml(data.desde || '-')}</b></div>
                    </div>`;
                document.body.appendChild(wrap);
                wrap.querySelector('.jf-modal-close').addEventListener('click', () => wrap.remove());
                wrap.addEventListener('mousedown', e => { if (e.target === wrap) wrap.remove(); });
            });
        });
    }

    function escapeHtml(str) {
        return String(str).replace(/[&<>'"]/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#039;','"':'&quot;'}[s]));
    }

    removePlaceholderText();
    dedupeIcons();
    historyFilter();
    userModal();
});