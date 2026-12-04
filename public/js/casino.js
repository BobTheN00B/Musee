document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("casino-form");
    const wheel = document.getElementById("casino-wheel");
    const noAnimation = document.getElementById("casino-no-animation");
    const status = document.getElementById("casino-status");

    if (!form || !wheel || !noAnimation || !status) {
        return;
    }

    let submitting = false;

    form.addEventListener("submit", (event) => {
        if (submitting) {
            event.preventDefault();
            return;
        }

        submitting = true;

        const reducedMotion = window.matchMedia(
            "(prefers-reduced-motion: reduce)"
        ).matches;

        if (noAnimation.checked || reducedMotion) {
            return;
        }

        event.preventDefault();

        const button = form.querySelector("button[type='submit']");

        button.disabled = true;

        status.textContent = "Sélection de votre invention en cours…";

        const rotation = 1440 + Math.floor(Math.random() * 360);

        wheel.style.setProperty("--rotation", `${rotation}deg`);

        wheel.classList.add("spinning");

        setTimeout(() => {
            HTMLFormElement.prototype.submit.call(form);
        }, 1800);
    });
});