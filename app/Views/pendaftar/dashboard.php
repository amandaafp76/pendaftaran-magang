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

        <div class="max-w-6xl mx-auto px-6 py-4 flex justify-between items-center">

            <h1 class="text-2xl font-bold text-white">
                SIPMAG
            </h1>

            <div class="flex items-center gap-6">

                <a href="/pendaftar/dashboard-pendaftar-ku12"
                    class="text-white font-semibold">
                    Dashboard
                </a>

                <a href="/cek-status-pendaftaran-magang-ku12"
                    class="text-blue-100 hover:text-white">
                    Status Pendaftaran
                </a>

                <a href="/logout-magang-aja12"
                    class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-600">
                    Logout
                </a>

            </div>

        </div>

    </nav>


    <div class="max-w-6xl mx-auto p-6">


        <div class="bg-[#243B6B] rounded-3xl shadow-xl p-8 text-white">

            <p class="text-blue-100">
                Dashboard Pendaftar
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
                        Data Anda sedang diverifikasi oleh admin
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

    </div>

</body>

</html>