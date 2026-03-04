document.addEventListener("DOMContentLoaded", function () {

    /* =========================
       BUTTON BACK
    ==========================*/
    const backBtn = document.querySelector(".btn-back");
    if (backBtn) {
        backBtn.addEventListener("click", function () {
            window.history.back();
        });
    }

    /* =========================
       CONFIRM DELETE
    ==========================*/
    const deleteButtons = document.querySelectorAll(".btn-danger");
    deleteButtons.forEach(btn => {
        btn.addEventListener("click", function (e) {
            if (!confirm("Yakin ingin menghapus data ini?")) {
                e.preventDefault();
            }
        });
    });

    /* =========================
       LOADING ANIMATION
    ==========================*/
    const forms = document.querySelectorAll("form");
    forms.forEach(form => {
        form.addEventListener("submit", function () {
            const loader = document.querySelector(".loader");
            if (loader) {
                loader.style.display = "block";
            }
        });
    });

    /* =========================
       SCROLL TO TOP
    ==========================*/
    const scrollBtn = document.getElementById("scrollTop");

    window.addEventListener("scroll", function () {
        if (window.scrollY > 300) {
            scrollBtn.style.display = "block";
        } else {
            scrollBtn.style.display = "none";
        }
    });

    if (scrollBtn) {
        scrollBtn.addEventListener("click", function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

});