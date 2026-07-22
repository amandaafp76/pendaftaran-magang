<header
    id="header"
    class="sticky top-0 bg-white shadow px-4 md:px-6 py-3 md:py-4 flex items-center z-30">

    <button
        id="toggleSidebar"
        class="p-2 rounded-lg hover:bg-gray-100 flex-shrink-0">

        <svg xmlns="http://www.w3.org/2000/svg"
            class="w-6 h-6"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor">

            <path stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16" />

        </svg>

    </button>

    <h1 class="ml-3 text-lg md:text-2xl font-bold truncate">
        Sistem Pendaftaran Magang
    </h1>

</header>

<script>
    document.addEventListener("DOMContentLoaded", () => {

        const sidebar = document.getElementById("sidebar");
        const wrapper = document.getElementById("wrapper");
        const overlay = document.getElementById("overlay");
        const btn = document.getElementById("toggleSidebar");

        function isMobile() {
            return window.innerWidth < 768;
        }

        btn.addEventListener("click", () => {

            if (isMobile()) {

                sidebar.classList.toggle("-translate-x-full");
                overlay.classList.toggle("hidden");

            } else {

                if (sidebar.classList.contains("-translate-x-full")) {

                    sidebar.classList.remove("-translate-x-full");

                    wrapper.classList.remove("md:ml-0");
                    wrapper.classList.add("md:ml-64");

                } else {

                    sidebar.classList.add("-translate-x-full");

                    wrapper.classList.remove("md:ml-64");
                    wrapper.classList.add("md:ml-0");

                }

            }

        });

        overlay.addEventListener("click", () => {

            sidebar.classList.add("-translate-x-full");
            overlay.classList.add("hidden");

        });

        window.addEventListener("resize", () => {

            if (!isMobile()) {

                overlay.classList.add("hidden");

                sidebar.classList.remove("-translate-x-full");

                wrapper.classList.remove("md:ml-0");
                wrapper.classList.add("md:ml-64");

            } else {

                overlay.classList.add("hidden");

                sidebar.classList.add("-translate-x-full");

            }

        });

    });
</script>