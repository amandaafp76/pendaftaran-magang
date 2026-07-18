<?php

/** @var array $pendaftar */
/** @var array $pendaftaran */
/** @var array $posisi */

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pendaftaran</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-4xl mx-auto py-10 px-4">


        <div class="bg-[#243B6B] rounded-3xl shadow-xl p-8 text-white mb-6">

            <p class="text-blue-100">
                Status Pendaftaran Magang
            </p>

            <h1 class="text-3xl font-bold mt-2">
                <?= $pendaftar['nama_lengkap']; ?>
            </h1>

            <p class="mt-3 text-blue-100">
                Pantau perkembangan proses pendaftaran magang Anda melalui SIPMAG.
            </p>

        </div>


        <div class="bg-white rounded-2xl shadow p-8 mb-6">

            <h2 class="text-xl font-semibold mb-5">
                Status Pendaftaran
            </h2>

            <?php if ($pendaftaran['status'] == 'Diproses'): ?>

                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-5 rounded-xl">
                    <h3 class="font-semibold text-yellow-700">
                        Sedang Diproses
                    </h3>

                    <p class="text-yellow-600 mt-1">
                        Data Anda sedang diverfikasi oleh admin
                    </p>
                </div>

            <?php elseif ($pendaftaran['status'] == 'Diterima'): ?>

                <div class="bg-green-50 border-l-4 border-green-500 p-5 rounded-xl">
                    <h3 class="font-semibold text-green-700">
                        Diterima
                    </h3>

                    <p class="text-green-600 mt-1">
                        Selamat! Anda diterima dalam program magang.
                    </p>
                </div>

            <?php else: ?>

                <div class="bg-red-50 border-l-4 border-red-500 p-5 rounded-xl">
                    <h3 class="font-semibold text-red-700">
                        Ditolak
                    </h3>

                    <p class="text-red-600 mt-1">
                        Mohon maaf, pendaftaran Anda belum dapat diterima
                    </p>
                </div>

            <?php endif; ?>
        </div>


        <div class="bg-white rounded-2xl shadow p-8 mb-6">

            <h2 class="text-xl font-semibold mb-6">
                Data Pendaftar
            </h2>

            <div class="grid md:grid-cols-2 gap-6">

                <div>
                    <p class="text-[#243B6B] text-sm">
                        Nama Lengkap
                    </p>

                    <p class="font-semibold text-lg">
                        <?= $pendaftar['nama_lengkap']; ?>
                    </p>
                </div>

                <div>
                    <p class="text-[#243B6B] text-sm">
                        NIM
                    </p>

                    <p class="font-semibold text-lg">
                        <?= $pendaftar['nim']; ?>
                    </p>
                </div>

                <div>
                    <p class="text-[#243B6B] text-sm">
                        Posisi Magang
                    </p>

                    <p class="font-semibold text-lg">
                        <?= $posisi['nama_posisi']; ?>
                    </p>
                </div>

                <div>
                    <p class="text-[#243B6B] text-sm">
                        Status Saat ini
                    </p>

                    <p class="font-semibold text-lg">
                        <?= $pendaftaran['status']; ?>
                    </p>

                </div>
            </div>

        </div>


        <div class="bg-white rounded-2xl shadow p-8">

            <h2 class="text-xl font-semibold mb-6">
                Informasi Magang
            </h2>

            <div class="grid md:grid-cols-2 gap-6">

                <div>
                    <p class="text-[#243B6B] text-sm">
                        Tanggal Mulai
                    </p>

                    <p class="font-semibold text-lg">
                        <?= $pendaftaran['tanggal_mulai_magang']; ?>
                    </p>
                </div>

                <div>
                    <p class="text-[#243B6B] text-sm">
                        Tanggal Selesai
                    </p>

                    <p class="font-semibold text-lg">
                        <?= $pendaftaran['tanggal_selesai_magang']; ?>
                    </p>
                </div>

            </div>

        </div>


        <div class="flex justify-end mt-6 gap-4">

            <a href="/download-pdf-pendaftaran-ku12"
                class="bg-white text-[#243B6B] font-bold px-6 py-3 rounded-xl border border-[#243B6B] hover:bg-slate-800 hover:text-white transition">
                Download PDF
            </a>


            <a href="/pendaftar/dashboard-pendaftar-ku12"
                class="bg-[#243B6B] text-white font-bold px-6 py-3 rounded-xl hover:bg-slate-800 transition">
                Kembali ke Dashboard
            </a>

        </div>

    </div>

</body>

</html>