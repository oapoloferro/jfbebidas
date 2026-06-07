/* JF Bebidas - Ajustes finais de Estoque e limpeza visual */
document.addEventListener("DOMContentLoaded", function () {
    const PLACEHOLDER = "___PSEUDO_INLINE_PLACEHOLDER___";

    function removePlaceholderTextNodes(root) {
        const walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
        const nodes = [];
        while (walker.nextNode()) nodes.push(walker.currentNode);
        nodes.forEach(function (node) {
            if (node.nodeValue && node.nodeValue.includes(PLACEHOLDER)) {
                node.nodeValue = node.nodeValue.replaceAll(PLACEHOLDER, "");
            }
        });
    }

    function icon(name) {
        const icons = {
            estoque: '<path d="M21 8 12 3 3 8l9 5 9-5z"></path><path d="M3 8v8l9 5 9-5V8"></path><path d="M12 13v8"></path>',
            produto: '<rect x="3" y="3" width="18" height="18" rx="3"></rect><path d="M7 8h10"></path><path d="M7 12h10"></path><path d="M7 16h6"></path>',
            itens: '<path d="M12 5v14"></path><path d="M5 12h14"></path>',
            esgotado: '<circle cx="12" cy="12" r="10"></circle><path d="M12 8v4"></path><path d="M12 16h.01"></path>',
            dinheiro: '<path d="M12 1v22"></path><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>',
            vendas: '<path d="M3 3v18h18"></path><path d="M7 15l4-4 3 3 5-6"></path>',
            ticket: '<path d="M4 7a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v3a2 2 0 0 0 0 4v3a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-3a2 2 0 0 0 0-4V7z"></path><path d="M9 9h6"></path><path d="M9 15h6"></path>',
            plus: '<path d="M12 5v14"></path><path d="M5 12h14"></path>',
            nome: '<path d="M20 21a8 8 0 0 0-16 0"></path><circle cx="12" cy="7" r="4"></circle>',
            categoria: '<path d="M20.59 13.41 11 3.83A2 2 0 0 0 9.59 3H4a2 2 0 0 0-2 2v5.59A2 2 0 0 0 2.59 12l9.59 9.59a2 2 0 0 0 2.82 0l5.59-5.59a2 2 0 0 0 0-2.59z"></path><path d="M7 7h.01"></path>',
            codigo: '<path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path>',
            preco: '<path d="M12 1v22"></path><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>',
            quantidade: '<rect x="3" y="3" width="18" height="18" rx="2"></rect><path d="M12 8v8"></path><path d="M8 12h8"></path>',
            descricao: '<path d="M4 6h16"></path><path d="M4 12h16"></path><path d="M4 18h10"></path>',
            imagem: '<rect x="3" y="3" width="18" height="18" rx="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><path d="M21 15 16 10 5 21"></path>',
            ativo: '<path d="M20 6 9 17l-5-5"></path>',
            inativo: '<circle cx="12" cy="12" r="10"></circle><path d="M15 9l-6 6"></path><path d="M9 9l6 6"></path>',
            busca: '<circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path>',
            filtro: '<path d="M22 3H2l8 9v7l4 2v-9l8-9z"></path>',
            lista: '<path d="M8 6h13"></path><path d="M8 12h13"></path><path d="M8 18h13"></path><path d="M3 6h.01"></path><path d="M3 12h.01"></path><path d="M3 18h.01"></path>'
        };
        const path = icons[name] || icons.estoque;
        return '<span class="jf-auto-icon" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">' + path + '</svg></span>';
    }

    function normalize(s) {
        return String(s || "").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "").replace(/\s+/g, " ").trim();
    }

    function addInlineIcon(el, name) {
        if (!el || el.querySelector(".jf-auto-icon")) return;
        el.classList.add("jf-with-icon");
        el.insertAdjacentHTML("afterbegin", icon(name));
    }

    function addCardIcon(card, name) {
        if (!card || card.querySelector(":scope > .jf-kpi-icon")) return;
        card.classList.add("jf-kpi-iconized");
        card.insertAdjacentHTML("afterbegin", '<span class="jf-kpi-icon">' + icon(name) + '</span>');
    }

    removePlaceholderTextNodes(document.body);

    // Remove botão vender em qualquer sobra antiga da Lista de Produtos.
    document.querySelectorAll('a[href*="vender"], .bt-v').forEach(function (el) {
        const text = normalize(el.textContent);
        const href = el.getAttribute("href") || "";
        if (text === "vender" || href.includes("vender")) el.remove();
    });

    // Estoque: título principal.
    document.querySelectorAll(".est-hero h1, h1").forEach(function (h) {
        if (normalize(h.textContent) === "estoque") addInlineIcon(h, "estoque");
    });

    // Estoque: cards de resumo.
    document.querySelectorAll(".est-kpi").forEach(function (card) {
        const label = normalize((card.querySelector(".est-kpi-label") || {}).textContent || "");
        if (label.includes("produtos")) addCardIcon(card, "produto");
        else if (label.includes("itens")) addCardIcon(card, "itens");
        else if (label.includes("esgotados")) addCardIcon(card, "esgotado");
        else if (label.includes("valor")) addCardIcon(card, "dinheiro");
        else if (label.includes("vendas hoje")) addCardIcon(card, "vendas");
        else if (label.includes("semana")) addCardIcon(card, "vendas");
        else if (label.includes("ticket")) addCardIcon(card, "ticket");
    });

    // Estoque: títulos de seções.
    document.querySelectorAll(".est-title").forEach(function (title) {
        const t = normalize(title.textContent);
        if (t.includes("cadastrar produto")) addInlineIcon(title, "plus");
        else if (t.includes("categorias do estoque")) addInlineIcon(title, "categoria");
        else if (t.includes("lista de produtos")) addInlineIcon(title, "lista");
    });

    // Estoque: labels de formulário.
    document.querySelectorAll(".est-field label").forEach(function (label) {
        const t = normalize(label.textContent);
        if (t === "nome") addInlineIcon(label, "nome");
        else if (t === "categoria") addInlineIcon(label, "categoria");
        else if (t === "codigo") addInlineIcon(label, "codigo");
        else if (t.includes("preco")) addInlineIcon(label, "preco");
        else if (t === "quantidade") addInlineIcon(label, "quantidade");
        else if (t === "descricao") addInlineIcon(label, "descricao");
        else if (t.includes("imagem")) addInlineIcon(label, "imagem");
        else if (t.includes("nome da categoria")) addInlineIcon(label, "categoria");
        else if (t.includes("busca")) addInlineIcon(label, "busca");
        else if (t.includes("filtro")) addInlineIcon(label, "filtro");
    });

    // Categorias dentro do estoque.
    document.querySelectorAll(".est-cat-stat").forEach(function (card) {
        const t = normalize((card.querySelector("small") || {}).textContent || "");
        if (t.includes("total")) addCardIcon(card, "categoria");
        else if (t.includes("ativas")) addCardIcon(card, "ativo");
        else if (t.includes("inativas")) addCardIcon(card, "inativo");
    });
});