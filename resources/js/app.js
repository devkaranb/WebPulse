document.addEventListener("DOMContentLoaded", function () {

    const userButton = document.getElementById("userButton");
    const userDropdown = document.getElementById("userDropdown");

    const sidebarToggle = document.getElementById("sidebarToggle");
    const sidebar = document.getElementById("sidebar");


    /* ========================================
       USER DROPDOWN
    ======================================== */

    if (userButton && userDropdown) {

        userButton.addEventListener("click", function (event) {

            event.stopPropagation();

            userDropdown.classList.toggle("show");

        });


        document.addEventListener("click", function () {

            userDropdown.classList.remove("show");

        });

    }


    /* ========================================
       MOBILE SIDEBAR
    ======================================== */

    if (sidebarToggle && sidebar) {

        sidebarToggle.addEventListener("click", function () {

            sidebar.classList.toggle("open");

        });

    }

});