document.addEventListener("DOMContentLoaded", () => {

    const wrapper = document.querySelector(".publication-wrapper");

    if (!wrapper) return;

    document.querySelectorAll(".filter-btn").forEach(button => {

        button.addEventListener("click", function () {

            document.querySelectorAll(".filter-btn")
                .forEach(btn => btn.classList.remove("active"));

            this.classList.add("active");

            const formData = new FormData();

            formData.append("action", "filter_publications");
            formData.append("slug", this.dataset.slug);
            formData.append("nonce", gvlaw_publications_ajax.nonce);

            fetch(gvlaw_publications_ajax.ajax_url, {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(res => {

                if (res.success) {

                    wrapper.innerHTML = res.data.html;

                }

            });

        });

    });

});
