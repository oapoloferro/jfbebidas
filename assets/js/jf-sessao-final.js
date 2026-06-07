(function () {
    "use strict";

    function ready(fn) {
        if (document.readyState !== "loading") fn();
        else document.addEventListener("DOMContentLoaded", fn);
    }

    function getBaseUrl() {
        if (window.JF_SESSION && window.JF_SESSION.logoutUrl) {
            return String(window.JF_SESSION.logoutUrl).split("/index.php")[0];
        }

        const scripts = Array.from(document.scripts || []);
        for (const s of scripts) {
            const src = s.getAttribute("src") || "";
            const idx = src.indexOf("/assets/");
            if (idx > -1) return src.slice(0, idx);
        }

        return "";
    }

    function format(seconds) {
        seconds = Math.max(0, Number(seconds || 0));

        const h = Math.floor(seconds / 3600);
        const m = Math.floor((seconds % 3600) / 60);
        const s = Math.floor(seconds % 60);

        if (h > 0) {
            return String(h).padStart(2, "0") + ":" + String(m).padStart(2, "0") + ":" + String(s).padStart(2, "0");
        }

        return String(m).padStart(2, "0") + ":" + String(s).padStart(2, "0");
    }

    function init() {
        const text = document.getElementById("sessionTimerText");
        const hidden = document.getElementById("sessionTimer");

        if (!text && !hidden && !window.JF_SESSION) return;

        const base = getBaseUrl();
        const statusUrl = base + "/index.php?url=auth/status";

        const state = {
            expiraEm: Number((window.JF_SESSION && window.JF_SESSION.expiraEm) || (hidden && hidden.dataset.expira) || 0),
            logoutUrl: (window.JF_SESSION && window.JF_SESSION.logoutUrl) || (base + "/index.php?url=auth/logout&motivo=sessao_expirada"),
            lastSync: 0
        };

        function render() {
            if (!state.expiraEm) return;

            const now = Math.floor(Date.now() / 1000);
            const restante = Math.max(0, state.expiraEm - now);

            if (text) {
                text.textContent = format(restante);
                text.classList.toggle("jf-session-warn", restante > 60 && restante <= 300);
                text.classList.toggle("jf-session-danger", restante <= 60);
            }

            if (hidden) {
                hidden.dataset.expira = String(state.expiraEm);
            }

            if (window.JF_SESSION) {
                window.JF_SESSION.expiraEm = state.expiraEm;
                window.JF_SESSION.restante = restante;
            }

            if (restante <= 0 && !/auth\/login/i.test(location.href)) {
                if (text) text.textContent = "expirada";
                setTimeout(function () {
                    location.href = state.logoutUrl;
                }, 900);
            }
        }

        async function syncStatus() {
            const now = Date.now();
            if (now - state.lastSync < 25000) return;
            state.lastSync = now;

            try {
                const res = await fetch(statusUrl, {
                    credentials: "same-origin",
                    headers: {
                        "Accept": "application/json",
                        "X-Requested-With": "XMLHttpRequest"
                    }
                });

                if (!res.ok) return;

                const data = await res.json();

                if (!data || !data.logado) {
                    if (text) text.textContent = "offline";
                    return;
                }

                if (data.expira_em) {
                    state.expiraEm = Number(data.expira_em);
                } else if (data.restante) {
                    state.expiraEm = Math.floor(Date.now() / 1000) + Number(data.restante);
                }

                render();
            } catch (e) {
                // silencioso para não quebrar operação em alta demanda
            }
        }

        render();
        syncStatus();

        setInterval(render, 1000);
        setInterval(syncStatus, 30000);

        document.addEventListener("visibilitychange", function () {
            if (!document.hidden) syncStatus();
        });
    }

    ready(init);
})();