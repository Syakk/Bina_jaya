export default function registerSubmitFeedback() {
    document.addEventListener("submit", (event) => {
        const form = event.target;
        if (event.defaultPrevented || !(form instanceof HTMLFormElement)) return;

        const submitter = event.submitter;
        if (!(submitter instanceof HTMLButtonElement) || submitter.disabled) return;

        submitter.dataset.bjSubmitting = "";
        submitter.setAttribute("aria-busy", "true");
    });
}
