<header
    id="header"
    class="fixed top-0 left-64 right-0 bg-white shadow px-6 py-4 flex items-center z-40 transition-all duration-300">
    <div class="flex items-center gap-4">

        <button id="toggleSidebar"
            class="p-2 rounded-lg hover:bg-gray-100">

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

        <h1 class="text-2xl font-bold">
            Sistem Pendaftaran Magang
        </h1>

    </div>

</header>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const sidebar = document.getElementById('sidebar');
        const content = document.getElementById('content');
        const header = document.getElementById('header');
        const btn = document.getElementById('toggleSidebar');

        btn.addEventListener('click', function() {

            sidebar.classList.toggle('-translate-x-full');

            if (sidebar.classList.contains('-translate-x-full')) {

                content.classList.remove('ml-64');
                content.classList.add('ml-0');

                header.classList.remove('left-64');
                header.classList.add('left-0');

            } else {

                content.classList.remove('ml-0');
                content.classList.add('ml-64');

                header.classList.remove('left-0');
                header.classList.add('left-64');

            }

        });

    });
</script>