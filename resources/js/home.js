
const wpMenuToggle = document.getElementById("wpMenuToggle");
const wpNavbar = document.querySelector(".wp-navbar");
const wpNavLinks = document.getElementById("wpNavLinks");

if (wpMenuToggle && wpNavbar && wpNavLinks) {
    wpMenuToggle.addEventListener("click", () => {
        const isOpen = wpNavbar.classList.toggle("wp-menu-open");

        wpMenuToggle.setAttribute("aria-expanded", String(isOpen));
        wpMenuToggle.innerHTML = isOpen
            ? '<i class="fa-solid fa-xmark"></i>'
            : '<i class="fa-solid fa-bars"></i>';
    });

    wpNavLinks.querySelectorAll("a").forEach((link) => {
        link.addEventListener("click", () => {
            wpNavbar.classList.remove("wp-menu-open");
            wpMenuToggle.setAttribute("aria-expanded", "false");
            wpMenuToggle.innerHTML = '<i class="fa-solid fa-bars"></i>';
        });
    });
}
