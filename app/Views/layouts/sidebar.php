<?php
$uri = service('uri');
?>

<aside id="sidebar"
    class="fixed top-0 left-0 h-screen w-64
       bg-[#243B6B] text-white
       shadow-2xl
       flex flex-col
       transition-transform duration-300
       z-50">

    <div class="flex items-center justify-between p-6 border-b border-slate-600">

        <span class="text-xl font-bold">
            Admin Panel
        </span>

        <button
            id="closeSidebar"
            class="md:hidden p-2">

            ✕

        </button>

    </div>

    <nav class="px-4 flex-1">

        <a href="/admin/dashboard-admin-ku12"
            class="block py-3 px-4 rounded transition
    <?= str_contains(current_url(), 'dashboard-admin-ku12')
        ? 'bg-white text-[#243B6B] font-semibold shadow'
        : 'hover:bg-slate-800'; ?>">
            Dashboard
        </a>

        <a href="/admin/keseluruhan-data-pendaftaran-ku12"
            class="block py-3 px-4 rounded transition
    <?= str_contains(current_url(), 'keseluruhan-data-pendaftaran-ku12')
        ? 'bg-white text-[#243B6B] font-semibold shadow'
        : 'hover:bg-slate-800'; ?>">
            Data Pendaftar
        </a>

        <a href="/admin/pilihan-posisi-magang-ku12"
            class="block py-3 px-4 rounded transition
    <?= str_contains(current_url(), 'pilihan-posisi-magang-ku12')
        ? 'bg-white text-[#243B6B] font-semibold shadow'
        : 'hover:bg-slate-800'; ?>">
            Posisi Magang
        </a>

        <a href="/admin/pengaturan-ku12"
            class="block py-3 px-4 rounded transition
    <?= str_contains(current_url(), 'pengaturan')
        ? 'bg-white text-[#243B6B] font-semibold shadow'
        : 'hover:bg-slate-800'; ?>">
            Pengaturan API
        </a>

    </nav>

    <div class="p-4 border-t border-slate-600">

        <a href="/logout-magang-aja12"
            class="block py-3 px-4 rounded bg-red-600 hover:bg-red-700 text-center">
            Logout
        </a>

    </div>

</aside>

<script>
    document.addEventListener("DOMContentLoaded", () => {

        const sidebar = document.getElementById("sidebar");
        const overlay = document.getElementById("overlay");
        const closeBtn = document.getElementById("closeSidebar");

        closeBtn.addEventListener("click", () => {

            sidebar.classList.add("-translate-x-full");
            overlay.classList.add("hidden");

        });

    });
</script>