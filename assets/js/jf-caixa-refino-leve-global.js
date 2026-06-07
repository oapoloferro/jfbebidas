/*
|--------------------------------------------------------------------------
| JF Bebidas — Caixa/PDV AJAX + UX refinado
|--------------------------------------------------------------------------
| Não depende de alteração no controller: faz fetch das rotas existentes,
| lê o HTML retornado e troca apenas as partes do caixa.
|--------------------------------------------------------------------------
*/

(function () {
    "use strict";

    const money = new Intl.NumberFormat("pt-BR", { style: "currency", currency: "BRL" });
    const qtyTimers = new Map();

    function hasPdv() {
        return !!document.querySelector(".pdv-direct, .pdv-right, .pdv-main-direct");
    }

    function svg(name) {
        const icons = {
            cart: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="21" r="1"></circle><circle cx="20" cy="21" r="1"></circle><path d="M1 1h4l2.5 13h11L22 6H6"></path></svg>',
            trash: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"></path><path d="M8 6V4h8v2"></path><path d="M19 6l-1 14H6L5 6"></path></svg>',
            search: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"></circle><path d="m21 21-4.35-4.35"></path></svg>',
            pix: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 9 9-9 9-9-9 9-9Z"></path><path d="m8 12 4-4 4 4-4 4-4-4Z"></path></svg>',
            money: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="6" width="18" height="12" rx="2"></rect><circle cx="12" cy="12" r="3"></circle><path d="M6 9h.01"></path><path d="M18 15h.01"></path></svg>',
            card: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2"></rect><path d="M2 10h20"></path><path d="M6 15h4"></path></svg>',
            check: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.35" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"></path></svg>'
        };
        return icons[name] || icons.cart;
    }

    function init() {
        if (!hasPdv()) return;

        document.body.classList.add("jf-caixa-refinado");

        enhanceHeroCart();
        injectPaymentShortcuts();
        bindPaymentModal();
        normalizeButtons();
    }

    function enhanceHeroCart() {
        const logo = document.querySelector(".pdv-brand-logo-card, .pdv-beer-icon");
        if (!logo || logo.dataset.jfCartDone === "1") return;

        logo.dataset.jfCartDone = "1";
        logo.classList.add("jf-cart-special");
        logo.innerHTML = svg("cart");
    }

    function normalizeButtons() {
        const limpar = Array.from(document.querySelectorAll(".pdv-secondary-btn, .pdv-actions a, .pdv-actions button"))
            .filter(el => /limpar/i.test(el.textContent || ""))[0];

        if (limpar && !limpar.dataset.jfIconDone) {
            limpar.dataset.jfIconDone = "1";
            limpar.innerHTML = svg("trash") + "<span>Limpar</span>";
        }

        const busca = Array.from(document.querySelectorAll(".pdv-secondary-btn, .pdv-actions a, .pdv-actions button"))
            .filter(el => /busca/i.test(el.textContent || ""))[0];

        if (busca && !busca.dataset.jfIconDone) {
            busca.dataset.jfIconDone = "1";
            busca.innerHTML = svg("search") + "<span>Nova busca</span>";
        }
    }

    function injectPaymentShortcuts() {
        const right = document.querySelector(".pdv-right");
        if (!right || right.querySelector(".jf-payment-shortcuts")) return;

        const actions = right.querySelector(".pdv-actions");
        if (!actions) return;

        const panel = document.createElement("section");
        panel.className = "jf-payment-shortcuts";
        panel.innerHTML = `
            <div class="jf-pay-head">
                <strong>${svg("card")} Forma de pagamento</strong>
                <small>Atalhos rápidos</small>
            </div>
            <div class="jf-pay-grid">
                <button type="button" class="jf-pay-shortcut destaque" data-pay="dinheiro">${svg("money")} Dinheiro</button>
                <button type="button" class="jf-pay-shortcut" data-pay="pix">${svg("pix")} Pix</button>
                <button type="button" class="jf-pay-shortcut" data-pay="debito">${svg("card")} Débito</button>
                <button type="button" class="jf-pay-shortcut" data-pay="credito">${svg("card")} Crédito</button>
            </div>
        `;

        actions.insertAdjacentElement("afterend", panel);
    }

    function openPayment(method) {
        const finalBtn = document.querySelector(".pdv-final-btn");
        if (finalBtn && finalBtn.disabled) return;

        if (typeof window.abrirModalFinalizar === "function") {
            window.abrirModalFinalizar();
        } else {
            const modal = document.getElementById("modalFinalizar");
            if (modal) modal.classList.add("ativo");
        }

        setTimeout(function () {
            const input = document.querySelector("input[name='forma_pagamento'][value='" + method + "']");
            if (input) {
                input.checked = true;
                input.dispatchEvent(new Event("change", { bubbles: true }));
            }

            const valor = document.getElementById("valor_pago");
            if (valor) valor.focus();

            bindPaymentModal();
            calculatePayment();
        }, 90);
    }

    function parseBR(value) {
        value = String(value || "").replace(/[^\d,.-]/g, "").replace(/\./g, "").replace(",", ".");
        const n = parseFloat(value);
        return isNaN(n) ? 0 : n;
    }

    function readCurrentTotal() {
        let total = 0;

        document.querySelectorAll(".pdv-order-item").forEach(row => {
            const qty = Math.max(1, parseInt((row.querySelector(".qty-input") || {}).value || "1", 10) || 1);
            const price = parseFloat(row.dataset.price || "0") || 0;
            total += qty * price;
        });

        if (total > 0) return total;

        const summary = document.getElementById("summaryTotal");
        if (summary) return parseBR(summary.textContent);

        return 0;
    }

    function calculatePayment() {
        const subtotal = readCurrentTotal();
        const desconto = parseBR((document.getElementById("desconto") || {}).value || "0");
        const valorPago = parseBR((document.getElementById("valor_pago") || {}).value || "0");
        const totalFinal = Math.max(0, subtotal - desconto);
        const troco = Math.max(0, valorPago - totalFinal);

        const totalEl = document.getElementById("modalTotal");
        const trocoEl = document.getElementById("modalTroco");

        if (totalEl) totalEl.textContent = money.format(totalFinal);
        if (trocoEl) trocoEl.textContent = money.format(troco);
    }

    function bindPaymentModal() {
        const modal = document.getElementById("modalFinalizar");
        if (!modal || modal.dataset.jfPaymentBound === "1") return;

        modal.dataset.jfPaymentBound = "1";

        modal.addEventListener("input", function (e) {
            if (e.target && (e.target.id === "desconto" || e.target.id === "valor_pago" || e.target.id === "troco_para")) {
                calculatePayment();
            }
        });

        modal.addEventListener("change", function (e) {
            if (e.target && e.target.name === "forma_pagamento") {
                calculatePayment();
            }
        });
    }

    function replaceFromDocument(doc) {
        const selectors = [
            ".pdv-status-direct",
            ".pdv-right",
            "#modalFinalizar"
        ];

        let replaced = false;

        selectors.forEach(sel => {
            const current = document.querySelector(sel);
            const next = doc.querySelector(sel);

            if (current && next) {
                current.replaceWith(next);
                replaced = true;
            }
        });

        return replaced;
    }

    async function fetchAndSwap(url) {
        document.body.classList.add("jf-caixa-loading");

        try {
            const response = await fetch(url, {
                credentials: "same-origin",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    "Accept": "text/html,application/xhtml+xml"
                }
            });

            const text = await response.text();
            const doc = new DOMParser().parseFromString(text, "text/html");

            const ok = replaceFromDocument(doc);

            if (!ok) {
                window.location.href = url;
                return;
            }

            init();
        } catch (err) {
            window.location.href = url;
        } finally {
            document.body.classList.remove("jf-caixa-loading");
        }
    }

    function updateOptimisticTotals() {
        let units = 0;
        let total = 0;

        document.querySelectorAll(".pdv-order-item").forEach(row => {
            const input = row.querySelector(".qty-input");
            const qty = Math.max(1, parseInt((input || {}).value || "1", 10) || 1);
            const price = parseFloat(row.dataset.price || "0") || 0;
            const subtotal = qty * price;

            units += qty;
            total += subtotal;

            const subtotalEl = row.querySelector(".pdv-line-total strong");
            if (subtotalEl) subtotalEl.textContent = money.format(subtotal);
        });

        const set = (id, value) => {
            const el = document.getElementById(id);
            if (el) el.textContent = value;
        };

        set("summaryUnits", String(units));
        set("summarySubtotal", money.format(total));
        set("summaryTotal", money.format(total));
        set("statusItens", String(units));
        set("statusTotal", money.format(total));

        const valorPago = document.getElementById("valor_pago");
        if (valorPago && !valorPago.dataset.changed) {
            valorPago.value = total.toFixed(2).replace(".", ",");
        }

        calculatePayment();
    }

    function syncQty(row) {
        const input = row.querySelector(".qty-input");
        if (!input) return;

        const id = row.dataset.id || Math.random().toString(16).slice(2);
        const base = row.dataset.updateUrl;
        if (!base) return;

        if (qtyTimers.has(id)) {
            clearTimeout(qtyTimers.get(id));
        }

        const timer = setTimeout(function () {
            const qtd = Math.max(1, parseInt(input.value || "1", 10) || 1);
            const sep = base.indexOf("?") >= 0 ? "&" : "?";
            fetchAndSwap(base + sep + "qtd=" + encodeURIComponent(qtd));
            qtyTimers.delete(id);
        }, 160);

        qtyTimers.set(id, timer);
    }

    function handleQtyButton(btn, delta) {
        const row = btn.closest(".pdv-order-item");
        if (!row) return;

        const input = row.querySelector(".qty-input");
        if (!input) return;

        const stock = parseInt(row.dataset.stock || "9999", 10);
        let qtd = Math.max(1, parseInt(input.value || "1", 10) || 1);
        qtd += delta;

        if (qtd < 1) qtd = 1;
        if (qtd > stock) qtd = stock;

        input.value = qtd;
        updateOptimisticTotals();
        syncQty(row);
    }

    document.addEventListener("click", function (e) {
        if (!hasPdv()) return;

        const pay = e.target.closest(".jf-pay-shortcut");
        if (pay) {
            e.preventDefault();
            openPayment(pay.dataset.pay || "dinheiro");
            return;
        }

        const qtyPlus = e.target.closest(".qty-plus");
        const qtyMinus = e.target.closest(".qty-minus");

        if (qtyPlus || qtyMinus) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            handleQtyButton(qtyPlus || qtyMinus, qtyPlus ? 1 : -1);
            return;
        }

        const link = e.target.closest("a[href]");
        if (!link) return;

        const href = link.getAttribute("href") || "";
        const isCartAction =
            link.classList.contains("pdv-add-btn") ||
            link.classList.contains("pdv-remove") ||
            href.indexOf("add=") >= 0 ||
            href.indexOf("rem=") >= 0 ||
            href.indexOf("limpar=") >= 0;

        if (!isCartAction || link.closest(".pdv-modal")) return;

        if (href.indexOf("limpar=") >= 0 && !confirm("Limpar pedido atual?")) {
            e.preventDefault();
            return;
        }

        e.preventDefault();
        e.stopPropagation();
        e.stopImmediatePropagation();

        fetchAndSwap(link.href);
    }, true);

    document.addEventListener("keydown", function (e) {
        if (!hasPdv()) return;

        const busca = document.getElementById("pdvBusca");
        if (!busca || e.target !== busca || e.key !== "Enter") return;

        const visible = Array.from(document.querySelectorAll(".pdv-product-card"))
            .filter(card => card.offsetParent !== null && !card.classList.contains("hidden"));

        if (visible.length === 1) {
            const add = visible[0].querySelector("a.pdv-add-btn[href]");
            if (add) {
                e.preventDefault();
                fetchAndSwap(add.href);
            }
        }
    }, true);

    document.addEventListener("input", function (e) {
        if (!hasPdv()) return;

        if (e.target && e.target.classList && e.target.classList.contains("qty-input")) {
            const row = e.target.closest(".pdv-order-item");
            if (row) {
                updateOptimisticTotals();
                syncQty(row);
            }
        }
    }, true);

    document.addEventListener("DOMContentLoaded", init);
    setTimeout(init, 80);
})();