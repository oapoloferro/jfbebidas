(function () {
    "use strict";

    function ready(fn) {
        if (document.readyState !== "loading") fn();
        else document.addEventListener("DOMContentLoaded", fn);
    }

    function norm(text) {
        return String(text || "")
            .toLowerCase()
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "");
    }

    function brl(value) {
        return new Intl.NumberFormat("pt-BR", { style: "currency", currency: "BRL" }).format(Number(value || 0));
    }

    function todayYmd() {
        return new Date().toISOString().slice(0, 10);
    }

    function addDays(date, days) {
        const d = new Date(date + "T00:00:00");
        d.setDate(d.getDate() + days);
        return d.toISOString().slice(0, 10);
    }

    function monthStart() {
        const d = new Date();
        return d.getFullYear() + "-" + String(d.getMonth() + 1).padStart(2, "0") + "-01";
    }

    function tableRows() {
        return Array.from(document.querySelectorAll("#histTabela tbody tr[data-hist-row='1']"));
    }

    function getFilters() {
        return {
            busca: norm((document.getElementById("histBusca") || {}).value || ""),
            periodo: (document.getElementById("histPeriodo") || {}).value || "todos",
            inicio: (document.getElementById("histInicio") || {}).value || "",
            fim: (document.getElementById("histFim") || {}).value || ""
        };
    }

    function periodRange(periodo, inicio, fim) {
        const hoje = todayYmd();

        if (periodo === "hoje") return [hoje, hoje];
        if (periodo === "semana") return [addDays(hoje, -6), hoje];
        if (periodo === "mes") return [monthStart(), hoje];
        if (periodo === "personalizado") return [inicio || "0000-01-01", fim || "9999-12-31"];

        return ["0000-01-01", "9999-12-31"];
    }

    function periodoLabel(f) {
        if (f.periodo === "hoje") return "Hoje";
        if (f.periodo === "semana") return "Últimos 7 dias";
        if (f.periodo === "mes") return "Mês atual";
        if (f.periodo === "personalizado") return "Personalizado: " + (f.inicio || "início") + " até " + (f.fim || "fim");
        return "Todos os registros";
    }

    function applyFilters() {
        const f = getFilters();
        const range = periodRange(f.periodo, f.inicio, f.fim);

        let visibleCount = 0;
        let receita = 0;
        let itens = 0;

        tableRows().forEach(function (row) {
            const date = row.dataset.date || "";
            const search = norm(row.dataset.search || row.textContent || "");
            const subtotal = Number(row.dataset.subtotal || 0);
            const qtd = Number(row.dataset.qtd || 0);

            const matchText = !f.busca || search.indexOf(f.busca) >= 0;
            const matchDate = date >= range[0] && date <= range[1];

            const visible = matchText && matchDate;
            row.classList.toggle("hist-row-hidden", !visible);

            if (visible) {
                visibleCount++;
                receita += subtotal;
                itens += qtd;
            }
        });

        const count = document.getElementById("histResultadoCount");
        if (count) count.textContent = String(visibleCount);

        const meiPeriodo = document.getElementById("meiPeriodoLabel");
        const meiTotal = document.getElementById("meiTotalVendas");
        const meiReceita = document.getElementById("meiReceitaBruta");
        const meiItens = document.getElementById("meiItensVendidos");

        if (meiPeriodo) meiPeriodo.textContent = periodoLabel(f);
        if (meiTotal) meiTotal.textContent = String(visibleCount);
        if (meiReceita) meiReceita.textContent = brl(receita);
        if (meiItens) meiItens.textContent = String(itens);

        return { visibleCount, receita, itens };
    }

    function visibleRows() {
        return tableRows().filter(row => !row.classList.contains("hist-row-hidden"));
    }

    function exportCsv() {
        applyFilters();

        const rows = visibleRows();
        const header = ["ID", "Produto", "Codigo", "Qtd", "Preco Unitario", "Subtotal", "Vendedor", "Data"];

        const lines = [header];

        rows.forEach(function (row) {
            const cells = Array.from(row.children).map(td => td.textContent.replace(/\s+/g, " ").trim());
            lines.push(cells);
        });

        const csv = lines.map(line => line.map(value => '"' + String(value).replace(/"/g, '""') + '"').join(";")).join("\n");
        const blob = new Blob(["\ufeff" + csv], { type: "text/csv;charset=utf-8" });
        const url = URL.createObjectURL(blob);
        const a = document.createElement("a");

        a.href = url;
        a.download = "historico_mei_" + todayYmd() + ".csv";
        document.body.appendChild(a);
        a.click();
        a.remove();

        URL.revokeObjectURL(url);
    }

    function generateMei() {
        applyFilters();

        const panel = document.getElementById("histMeiPanel");
        if (panel) {
            panel.classList.remove("jf-highlight");
            void panel.offsetWidth;
            panel.classList.add("jf-highlight");
            panel.scrollIntoView({ behavior: "smooth", block: "center" });
        }

        setTimeout(function () {
            window.print();
        }, 350);
    }

    function bind() {
        if (!document.querySelector(".hist-page-mei")) return;

        ["histBusca", "histPeriodo", "histInicio", "histFim"].forEach(function (id) {
            const el = document.getElementById(id);
            if (el) el.addEventListener("input", applyFilters);
            if (el) el.addEventListener("change", applyFilters);
        });

        const csv = document.getElementById("btnHistCsv");
        const print = document.getElementById("btnHistPrint");
        const mei = document.getElementById("btnHistMei");

        if (csv) csv.addEventListener("click", exportCsv);
        if (print) print.addEventListener("click", function () { applyFilters(); window.print(); });
        if (mei) mei.addEventListener("click", generateMei);

        applyFilters();
    }

    ready(bind);
})();