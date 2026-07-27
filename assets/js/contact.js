document.addEventListener("DOMContentLoaded", function () {

    const tabs = document.querySelectorAll(".office-tab");
    const contents = document.querySelectorAll(".office-content");

    tabs.forEach(tab => {

        tab.addEventListener("click", function () {

            tabs.forEach(btn => btn.classList.remove("active"));

            contents.forEach(content =>
                content.classList.remove("active")
            );

            this.classList.add("active");

            document
                .getElementById("office-" + this.dataset.office)
                .classList.add("active");

        });

    });

});