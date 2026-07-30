document.addEventListener("DOMContentLoaded", () => {
    const searchButton = document.querySelector(".search-btn");
    const searchOverlay = document.querySelector(".header-search-overlay");
    const searchCloseButton = document.querySelector(".header-search-close");
    const headerSearchInput = document.querySelector("#header-search-input");

    const closeHeaderSearch = () => {
        if (!searchOverlay) return;

        searchOverlay.classList.remove("is-open");
        searchOverlay.setAttribute("aria-hidden", "true");
        document.body.classList.remove("header-search-open");
        searchButton?.setAttribute("aria-expanded", "false");
    };

    const openHeaderSearch = () => {
        if (!searchOverlay) return;

        searchOverlay.classList.add("is-open");
        searchOverlay.setAttribute("aria-hidden", "false");
        document.body.classList.add("header-search-open");
        searchButton?.setAttribute("aria-expanded", "true");
        window.setTimeout(() => headerSearchInput?.focus(), 100);
    };

    searchButton?.addEventListener("click", openHeaderSearch);
    searchCloseButton?.addEventListener("click", closeHeaderSearch);

    searchOverlay?.addEventListener("click", (event) => {
        if (event.target === searchOverlay) closeHeaderSearch();
    });

    document.addEventListener("keydown", (event) => {
        if (event.key === "Escape") closeHeaderSearch();
    });

    const initLiveSearch = (input, results, action, language = "") => {
        if (!input || !results || !window.gvlaw_ajax) return;

        let timeout;

        input.addEventListener("input", () => {
            window.clearTimeout(timeout);
            const keyword = input.value.trim();

            if (keyword.length < 2) {
                results.innerHTML = "";
                results.style.display = "none";
                return;
            }

            timeout = window.setTimeout(() => {
                fetch(gvlaw_ajax.ajax_url, {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: new URLSearchParams({
                        action,
                        keyword,
                        lang: language,
                        nonce: gvlaw_ajax.nonce,
                    }),
                })
                    .then((response) => response.text())
                    .then((html) => {
                        results.innerHTML = html;
                        results.style.display = "block";
                    });
            }, 300);
        });
    };

    initLiveSearch(
        document.querySelector("#live-search"),
        document.querySelector("#search-results"),
        "gvlaw_live_search"
    );

    initLiveSearch(
        headerSearchInput,
        document.querySelector("#header-search-results"),
        "gvlaw_header_search",
        gvlaw_ajax.lang || ""
    );
});
