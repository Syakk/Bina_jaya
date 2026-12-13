function animateValueWhenChanged(element, storageKey, value) {
    try {
        const previousValue = window.sessionStorage.getItem(storageKey);

        if (previousValue !== null && previousValue !== value) {
            element.dataset.valueChanged = "";
            window.setTimeout(() => delete element.dataset.valueChanged, 500);
        }

        window.sessionStorage.setItem(storageKey, value);
    } catch {
        // Keep the page interactive when browser storage is unavailable.
    }
}

export default function registerPageEffects() {
    const revealItems = [...document.querySelectorAll("[data-reveal]")];
    const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

    if (revealItems.length > 0) {
        if (reducedMotion || !("IntersectionObserver" in window)) {
            revealItems.forEach((item) => item.classList.add("is-visible"));
        } else {
            document.documentElement.classList.add("bj-motion-ready");

            const observer = new IntersectionObserver((entries, currentObserver) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add("is-visible");
                        currentObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12, rootMargin: "0px 0px -32px 0px" });

            revealItems.forEach((item) => observer.observe(item));
        }
    }

    const cartBadge = document.querySelector("[data-cart-badge]");
    if (cartBadge) {
        animateValueWhenChanged(cartBadge, "bj:cart-count", cartBadge.dataset.cartCount ?? "0");
    }

    const resultCount = document.querySelector("[data-result-count]");
    if (resultCount) {
        animateValueWhenChanged(resultCount, "bj:catalog-result-count", resultCount.dataset.count ?? "0");
    }
}
