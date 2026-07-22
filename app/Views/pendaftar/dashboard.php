<?php

/** @var string $status */

?>


<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Pendaftar</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">


    <nav class="bg-[#243B6B] shadow-lg">

        <div class="max-w-6xl mx-auto px-4 py-4">

            <div class="flex items-center justify-between md:justify-between">

                <h1 class="text-2xl font-bold text-white">
                    SIPMAG
                </h1>

                <button
                    id="menuButton"
                    class="md:hidden text-white">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="w-7 h-7"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />

                    </svg>

                </button>

                <div class="hidden md:flex items-center gap-6">

                    <a href="/pendaftar/dashboard-pendaftar-ku12"
                        class="text-white font-semibold hover:text-blue-200 transition">
                        Dashboard
                    </a>

                    <a href="/cek-status-pendaftaran-magang-ku12"
                        class="text-blue-100 hover:text-white transition">
                        Status Pnedaftaran
                    </a>

                    <a href="/logout-magang-aja12"
                        class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                        Logout
                    </a>

                </div>
            </div>

            <div
                id="menu"
                class="hidden fixed inset-0 bg-black/40 z-50 md:hidden">

                <div
                    id="sidebar"
                    class="bg-white w-72 h-full shadow-xl transform -translate-x-full transition-transform duration-300 ease-in-out">

                    <div class="flex items-center justify-between px-6 py-5 border-b">

                        <h2 class="text-xl font-bold text-[#243B6B]">
                            SIPMAG
                        </h2>

                        <button id="closeMenu"
                            class="text-3xl text-gray-700">
                            &times;
                        </button>

                    </div>

                    <div class="flex flex-col mt-3">

                        <a href="/pendaftar/dashboard-pendaftar-ku12"
                            class="mx-3 px-4 py-3 rounded-lg text-gray-700 font-semibold transition-all duration-200 hover:bg-blue-50 hover:text-[#243B6B]">
                            Dashboard
                        </a>

                        <a href="/cek-status-pendaftaran-magang-ku12"
                            class="mx-3 px-4 py-3 rounded-lg text-gray-700 transition-all duration-200 hover:bg-blue-50 hover:text-[#243B6B]">
                            Status Pendaftaran
                        </a>

                        <a href="/logout-magang-aja12"
                            class="mx-3 px-4 py-3 rounded-lg text-red-600 font-semibold transition-all duration-200 hover:bg-red-50 hover:text-red-700">
                            Logout
                        </a>

                    </div>
                </div>

            </div>
        </div>

    </nav>


    <div class="max-w-6xl mx-auto p-6">


        <div class="bg-[#243B6B] rounded-3xl shadow-xl p-8 text-white">

            <p class="text-blue-100">
                Dashboard Pendaftaran
            </p>

            <h2 class="text-3xl font-bold mt-2">
                Selamat Datang,
                <?= session()->get('nama'); ?>
            </h2>

            <p class="mt-3 text-blue-100">
                Pantau status pendaftaran magang Anda melalui SIPMAG
            </p>

        </div>


        <div class="grid md:grid-cols-3 gap-6 mt-6">

            <div class="bg-white rounded-2xl shadow p-6 text-center">
                <h3 class="text-3xl"></h3>

                <p class="font-semibold mt-2">
                    Formulir
                </p>

                <p class="text-green-600">
                    Sudah diisi
                </p>

            </div>

            <div class="bg-white rounded-2xl shadow p-6 text-center">
                <h3 class="text-3xl"></h3>

                <p class="font-semibold mt-2">
                    Proses Seleksi
                </p>

                <p class="text-yellow-600">
                    Berjalan
                </p>
            </div>

            <div class="bg-white rounded-2xl shadow p-6 text-center">
                <h3 class="text-3xl"></h3>

                <p class="font-semibold mt-2">
                    Pengumuman
                </p>

                <p class="text-blue-600">
                    Cek Berkala
                </p>

            </div>
        </div>


        <div class="bg-white rounded-2xl shadow p-8 mt-6">

            <h3 class="text-xl font-semibold mb-6">
                Status Pendaftaran Anda
            </h3>

            <?php if ($status == 'Diproses'): ?>

                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded-xl">
                    <p class="font-semibold text-yellow-700">
                        Sedang Diproses
                    </p>

                    <p class="text-yellow-600 mt-1">
                        Data anda sedang diverifikasi oleh Admin
                    </p>
                </div>

            <?php elseif ($status == 'Diterima'): ?>

                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-xl">

                    <p class="font-semibold text-green-700">
                        Diterima
                    </p>

                    <p class="text-green-600 mt-1">
                        Selamat! Anda diterima dalam program magang
                    </p>

                </div>


            <?php elseif ($status == 'Ditolak'): ?>

                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-xl">
                    <p class="font-semibold text-red-700">
                        Ditolak
                    </p>

                    <p class="text-red-600 mt-1">
                        Mohon maaf, Pendaftaran Anda belum dapat diterima
                    </p>
                </div>

            <?php endif; ?>

        </div>


        <div class="grid md:grid-cols-2 gap-6 mt-6">

            <div class="bg-white rounded-2xl shadow overflow-hidden">

                <div class="bg-[#243B6B] text-white px-6 py-4">
                    <h3 class="font-semibold text-lg">
                        Langkah Selanjutnya
                    </h3>
                </div>

                <div class="p-6 space-y-4">

                    <div class="flex gap-3">
                        <span class="font-bold text-[#243B6B]">1</span>
                        <p>Pastikan seluruh data pendaftaran yang dikirim sudah benar</p>
                    </div>

                    <div class="flex gap-3">
                        <span class="font-bold text-[#243B6B]">2</span>
                        <p>Tunggu proses verifikasi dan seleksi dari admin</p>
                    </div>

                    <div class="flex gap-3">
                        <span class="font-bold text-[#243B6B]">3</span>
                        <p>Pantau perkembangan melalui menu Status Pendaftaran</p>
                    </div>

                </div>
            </div>


            <div class="bg-white rounded-2xl shadow overflow-hidden">

                <div class="bg-[#243B6B] text-white px-6 py-4">
                    <h3 class="font-semibold text-lg">
                        Informasi Penting
                    </h3>
                </div>

                <div class="p-6 space-y-4">
                    <p class="text-gray-600">
                        Status pendaftaran akan diperbarui secara otomatis oleh Admin melalui sistem
                    </p>

                    <p class="text-gray-600">
                        Gunakan akun yang telah dibuat untuk mengakses SIPMAG dan memantau hasil seleksi
                    </p>

                    <p class="text-gray-600">
                        Simpan email dan password Anda dengan baik untuk login kembali
                    </p>
                </div>

            </div>

        </div>

    </div>

    <script>
        const menuButton = document.getElementById('menuButton');
        const menu = document.getElementById('menu');
        const sidebar = document.getElementById('sidebar');
        const closeMenu = document.getElementById('closeMenu');

        menuButton.addEventListener('click', () => {
            menu.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');

            sidebar.classList.remove('-translate-x-full');
        });

        closeMenu.addEventListener('click', () => {
            sidebar.classList.add('-translate-x-full');

            setTimeout(() => {
                menu.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }, 300);
        });

        menu.addEventListener('click', (e) => {
            if (e.target === menu) {
                sidebar.classList.add('-translate-x-full');

                setTimeout(() => {
                    menu.classList.add('hidden');
                    document.body.classList.remove('overflow-hidden');
                }, 300);
            }
        });
    </script>

</body>

</html>