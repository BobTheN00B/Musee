
/*!
 * Litha Espresso Loader
 * Version: 1.0.0
 * Nuit de l'Info - 2026
 */

(function (root, factory) {
    const LithaEspresso = factory();

    if (typeof module === "object" && module.exports) {
        module.exports = LithaEspresso;
    }

    if (root) {
        root.LithaEspresso = LithaEspresso;
    }
})(typeof globalThis !== "undefined" ? globalThis : this, function () {

    "use strict";

    class LithaEspresso {

        constructor(options = {}) {

            this.options = {
                duration: null,
                message: "Votre café est en préparation...",
                successMessage: "Votre café est prêt ! ☕",
                theme: "dark",
                autoClose: false,
                autoCloseDelay: 2000,
                closeButton: true,
                onComplete: null,
                onClose: null,
                ...options
            };

            this.progress = 0;
            this.visible = false;
            this.completed = false;
            this.timer = null;
            this.startedAt = null;
            this.animationFrame = null;

            this.reducedMotion =
                window.matchMedia &&
                window.matchMedia("(prefers-reduced-motion: reduce)").matches;

            this.create();
        }

        // Création de la fenêtre modale
        create() {

            if (document.getElementById("litha-loader")) {
                throw new Error(
                    "Un Litha Espresso Loader existe déjà sur cette page."
                );
            }

            this.overlay = document.createElement("div");
            this.overlay.id = "litha-loader";
            this.overlay.className = "litha-overlay";

            this.overlay.setAttribute("role", "dialog");
            this.overlay.setAttribute("aria-modal", "true");
            this.overlay.setAttribute("aria-labelledby", "litha-title");
            this.overlay.setAttribute("aria-hidden", "true");

            this.overlay.innerHTML = `
                <div class="litha-modal">

                    ${this.options.closeButton ? `
                        <button
                            type="button"
                            class="litha-close"
                            aria-label="Fermer le chargement"
                        >&times;</button>
                    ` : ""}

                    <p class="eyebrow">LITHA ESPRESSO</p>

                    <h2 id="litha-title">Pause café !</h2>

                    <p class="litha-message" aria-live="polite">
                        ${this.escapeHTML(this.options.message)}
                    </p>

                    <div class="coffee-machine" aria-hidden="true">

                        <div class="machine-top"></div>

                        <div class="machine-body">
                            <div class="machine-logo">
                                LITHA
                            </div>
                            <div class="coffee-outlet"></div>
                        </div>

                        <div class="coffee-stream"></div>

                        <div class="coffee-glass">
                            <div class="coffee-liquid"></div>
                        </div>

                    </div>

                    <div
                        class="litha-progress"
                        role="progressbar"
                        aria-label="Progression du chargement"
                        aria-valuemin="0"
                        aria-valuemax="100"
                    >
                        <div class="litha-progress-bar"></div>
                    </div>

                    <span class="litha-percent" aria-live="off">
                        0%
                    </span>

                    <p class="litha-status">
                        Préparation en cours...
                    </p>

                </div>
            `;

            document.body.appendChild(this.overlay);

            this.modal = this.overlay.querySelector(".litha-modal");
            this.liquid = this.overlay.querySelector(".coffee-liquid");
            this.progressBar = this.overlay.querySelector(".litha-progress-bar");
            this.progressElement = this.overlay.querySelector(".litha-progress");
            this.percentElement = this.overlay.querySelector(".litha-percent");
            this.messageElement = this.overlay.querySelector(".litha-message");
            this.statusElement = this.overlay.querySelector(".litha-status");
            this.stream = this.overlay.querySelector(".coffee-stream");

            this.previousFocus = null;

            this.bindEvents();
        }

        // Événements
        bindEvents() {

            this.closeButton = this.overlay.querySelector(".litha-close");

            if (this.closeButton) {
                this.closeButton.addEventListener("click", () => {
                    this.hide();
                });
            }

            this.onKeyDown = (event) => {

                if (!this.visible) return;

                if (event.key === "Escape") {
                    this.hide();
                    return;
                }

                if (event.key === "Tab") {
                    this.trapFocus(event);
                }
            };

            document.addEventListener("keydown", this.onKeyDown);

            this.overlay.addEventListener("click", (event) => {
                if (event.target === this.overlay) {
                    this.hide();
                }
            });
        }

        // Empêcher de sortir de la fenêtre avec Tab
        trapFocus(event) {

            const focusable = [
                ...this.modal.querySelectorAll(
                    'button:not([disabled]), [href], input:not([disabled]), [tabindex]:not([tabindex="-1"])'
                )
            ].filter(element => element.offsetParent !== null);

            if (!focusable.length) {
                event.preventDefault();
                this.modal.focus();
                return;
            }

            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last.focus();
            } else if (!event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first.focus();
            }
        }

        // Afficher le loader
        show() {

            if (this.visible) return this;

            this.previousFocus = document.activeElement;

            this.visible = true;

            this.overlay.style.display = "flex";
            this.overlay.setAttribute("aria-hidden", "false");

            document.body.style.overflow = "hidden";

            if (this.closeButton) {
                this.closeButton.focus();
            } else {
                this.modal.setAttribute("tabindex", "-1");
                this.modal.focus();
            }

            return this;
        }

        // Masquer le loader
        hide() {

            if (!this.visible) return this;

            this.visible = false;

            this.stopTimer();

            this.overlay.style.display = "none";
            this.overlay.setAttribute("aria-hidden", "true");

            document.body.style.overflow = "";

            if (
                this.previousFocus &&
                typeof this.previousFocus.focus === "function" &&
                document.contains(this.previousFocus)
            ) {
                this.previousFocus.focus();
            }

            if (typeof this.options.onClose === "function") {
                this.options.onClose();
            }

            return this;
        }

        // Lancer le chargement
        start() {

            this.stopTimer();

            this.completed = false;
            this.progress = 0;

            this.show();
            this.updateProgress(0);

            this.messageElement.textContent = this.options.message;
            this.statusElement.textContent = "Préparation en cours...";

            this.stream.style.display = "block";

            if (
                typeof this.options.duration === "number" &&
                this.options.duration > 0
            ) {

                this.startedAt = performance.now();

                const animate = (now) => {

                    if (!this.visible || this.completed) return;

                    const elapsed = now - this.startedAt;
                    const progress = Math.min(
                        100,
                        (elapsed / this.options.duration) * 100
                    );

                    this.setProgress(progress);

                    if (progress >= 100) {
                        this.complete();
                    } else {
                        this.animationFrame = requestAnimationFrame(animate);
                    }
                };

                this.animationFrame = requestAnimationFrame(animate);

            } else {

                this.startIndeterminateAnimation();
            }

            return this;
        }

        // Animation quand la durée est inconnue
        startIndeterminateAnimation() {

            this.progressElement.removeAttribute("aria-valuenow");
            this.progressElement.setAttribute(
                "aria-label",
                "Chargement en cours, durée indéterminée"
            );

            this.progressBar.classList.add("litha-indeterminate");

            if (!this.reducedMotion) {
                this.liquid.style.height = "65%";
            }
        }

        // Définir une progression réelle
        setProgress(value) {

            if (this.completed) return this;

            const progress = Math.max(
                0,
                Math.min(100, Number(value) || 0)
            );

            this.progress = progress;

            this.progressBar.classList.remove("litha-indeterminate");

            this.updateProgress(progress);

            if (progress >= 100) {
                this.complete();
            }

            return this;
        }

        // Actualiser visuellement la progression
        updateProgress(progress) {

            this.progressBar.style.width = progress + "%";
            this.liquid.style.height = progress + "%";

            this.percentElement.textContent =
                Math.round(progress) + "%";

            this.progressElement.setAttribute(
                "aria-valuenow",
                Math.round(progress)
            );

            this.progressElement.setAttribute(
                "aria-label",
                "Progression du chargement"
            );
        }

        // Terminer le chargement
        complete() {

            if (this.completed) return this;

            this.completed = true;
            this.progress = 100;

            this.stopTimer();

            this.updateProgress(100);

            this.stream.style.display = "none";

            this.messageElement.textContent =
                this.options.successMessage;

            this.statusElement.textContent =
                "Votre café est prêt à être dégusté ! ☕";

            if (typeof this.options.onComplete === "function") {
                this.options.onComplete();
            }

            if (this.options.autoClose) {

                this.timer = setTimeout(() => {
                    this.hide();
                }, this.options.autoCloseDelay);
            }

            return this;
        }

        // Arrêter les animations et timers
        stopTimer() {

            if (this.animationFrame !== null) {
                cancelAnimationFrame(this.animationFrame);
                this.animationFrame = null;
            }

            if (this.timer !== null) {
                clearTimeout(this.timer);
                this.timer = null;
            }
        }

        // Changer le message
        setMessage(message) {

            this.options.message = String(message);
            this.messageElement.textContent = this.options.message;

            return this;
        }

        // Changer le thème
        setTheme(theme) {

            if (theme === "dark") {
                this.modal.style.background = "#f7f3e8";
                this.modal.style.borderColor = "#f6c85f";
            }

            if (theme === "light") {
                this.modal.style.background = "#ffffff";
                this.modal.style.borderColor = "#dde7f0";
            }

            this.options.theme = theme;

            return this;
        }

        // Supprimer proprement le composant
        destroy() {

            this.hide();
            this.stopTimer();

            document.removeEventListener(
                "keydown",
                this.onKeyDown
            );

            this.overlay.remove();

            return null;
        }

        // Protection contre les injections HTML
        escapeHTML(value) {

            return String(value).replace(/[&<>"']/g, character => ({
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#039;"
            })[character]);
        }
    }

    return LithaEspresso;

});
