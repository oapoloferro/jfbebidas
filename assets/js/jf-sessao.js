(function () {
    "use strict";

    if (window.__JF_SESSAO_ATIVA__) {
        return;
    }
    window.__JF_SESSAO_ATIVA__ = true;

    const config = window.JF_SESSION || {};
    const timerHidden = document.getElementById("sessionTimer");
    const timerText = document.getElementById("sessionTimerText");
    const chip = document.getElementById("userSessionChip") || (timerText ? timerText.closest(".user-session-chip") : null);

    let expiraEm = Number(config.expiraEm || 0);

    if (!expiraEm && timerHidden && timerHidden.dataset.expira) {
        expiraEm = Number(timerHidden.dataset.expira || 0);
    }

    const logoutUrl = String(config.logoutUrl || "");
    const avisarEm = Number(config.avisarEm || 300);
    let toastShown = false;
    let dismissed = false;
    let redirected = false;

    function pad(n) {
        return String(n).padStart(2, "0");
    }

    function formatSeconds(totalSeconds) {
        totalSeconds = Math.max(0, Number(totalSeconds || 0));
        const hours = Math.floor(totalSeconds / 3600);
        const minutes = Math.floor((totalSeconds % 3600) / 60);
        const seconds = Math.floor(totalSeconds % 60);

        if (hours > 0) {
            return pad(hours) + ":" + pad(minutes) + ":" + pad(seconds);
        }

        return pad(minutes) + ":" + pad(seconds);
    }

    function remainingSeconds() {
        if (!expiraEm) {
            return 0;
        }

        return Math.floor(expiraEm - (Date.now() / 1000));
    }

    function setChipState(restante) {
        if (!chip) return;

        chip.classList.remove("jf-session-warn", "jf-session-danger", "jf-session-expired");

        if (restante <= 0) {
            chip.classList.add("jf-session-expired");
        } else if (restante <= 60) {
            chip.classList.add("jf-session-danger");
        } else if (restante <= avisarEm) {
            chip.classList.add("jf-session-warn");
        }
    }

    function createToast() {
        let toast = document.getElementById("jfSessionToast");
        if (toast) return toast;

        toast = document.createElement("div");
        toast.id = "jfSessionToast";
        toast.className = "jf-session-toast";
        toast.setAttribute("role", "status");
        toast.setAttribute("aria-live", "polite");

        toast.innerHTML =
            '<div class="jf-session-toast-icon">!</div>' +
            '<div style="min-width:0;flex:1">' +
                '<h3>Sessão perto de expirar</h3>' +
                '<p>Para manter o painel ativo, clique em “Manter sessão”. A página será recarregada para renovar sua sessão.</p>' +
                '<div class="jf-session-toast-actions">' +
                    '<button type="button" class="jf-session-renew">Manter sessão</button>' +
                    '<button type="button" class="jf-session-dismiss">Agora não</button>' +
                '</div>' +
            '</div>';

        document.body.appendChild(toast);

        const renew = toast.querySelector(".jf-session-renew");
        const dismiss = toast.querySelector(".jf-session-dismiss");

        if (renew) {
            renew.addEventListener("click", function () {
                window.location.reload();
            });
        }

        if (dismiss) {
            dismiss.addEventListener("click", function () {
                dismissed = true;
                toast.classList.remove("ativo");
            });
        }

        return toast;
    }

    function showToast(restante) {
        if (dismissed || toastShown || restante <= 0 || restante > avisarEm) {
            return;
        }

        toastShown = true;
        const toast = createToast();
        toast.classList.add("ativo");
    }

    function redirectExpired() {
        if (redirected) return;
        redirected = true;

        window.setTimeout(function () {
            if (logoutUrl) {
                window.location.href = logoutUrl;
            }
        }, 900);
    }

    function tick() {
        const restante = remainingSeconds();

        if (timerText) {
            timerText.textContent = restante > 0 ? formatSeconds(restante) : "expirada";
        }

        setChipState(restante);
        showToast(restante);

        if (restante <= 0) {
            redirectExpired();
        }
    }

    if (!expiraEm) {
        if (timerText) {
            timerText.textContent = "--:--";
        }
        return;
    }

    tick();
    window.setInterval(tick, 1000);
})();
