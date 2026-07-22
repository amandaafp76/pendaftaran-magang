<?php

/** @var array $posisiMagang */
/** @var string $siteKey */
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Magang</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>

    <?php if (!empty($siteKey)): ?>
        <script
            src="https://challenges.cloudflare.com/turnstile/v0/api.js"
            async
            defer>
        </script>
    <?php endif; ?>
</head>

<body class="bg-slate-100 py-10">

    <div class="max-w-5xl mx-auto px-4">


        <div class="bg-[#243B6B] text-white rounded-3xl p-8 shadow-lg mb-8">

            <h1 class="text-3xl font-bold">
                Pendaftaran Magang
            </h1>

            <p class="text-slate-200 mt-2">
                Silahkan isi formulir pendaftaran magang dengan lengkap dan benar.
            </p>

        </div>


        <?php if (session()->getFlashdata('error')): ?>

            <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-5 rounded-xl shadow-sm">

                <div class="flex items-start justify-between gap-4">

                    <div>

                        <h3 class="font-semibold text-lg">
                            Pendaftaran Gagal
                        </h3>

                        <p class="mt-1">
                            <?= session()->getFlashdata('error'); ?>
                        </p>

                    </div>

                    <a href="/login-magang-dulu12"
                        class="bg-[#243B6B] text-white px-4 py-2 rounded-lg hover:bg-slate-800 transition whitespace-nowrap">
                        Masuk Sekarang
                    </a>

                </div>

            </div>

        <?php endif; ?>

        <form action="/pengisian-formulir-magang-pendaftaran-ku12"
            method="post"
            class="space-y-6">

            <!-- Data Akun -->
            <div class="bg-white rounded-3xl shadow-lg p-8">

                <h2 class="text-xl font-semibold mb-6">
                    Data Akun
                </h2>

                <div class="grid md:grid-cols-2 gap-6">

                    <div>

                        <label class="block font-medium mb-2">
                            Email
                        </label>

                        <input type="email"
                            name="email"
                            placeholder="Masukkan email"
                            required
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#243B6B] focus:border-[#243B6B]">

                    </div>

                    <div>

                        <label class="block font-medium mb-2">
                            Password
                        </label>

                        <div class="relative">

                            <input type="password"
                                name="password"
                                id="password"
                                placeholder="Masukkan password"
                                required
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-[#243B6B] focus:border-[#243B6B]">

                            <button
                                type="button"
                                id="togglePassword"
                                class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-500 hover:text-[#243B6B]">

                                <i
                                    id="passwordIcon"
                                    data-feather="eye-off"
                                    class="w-5 h-5">
                                </i>

                            </button>

                        </div>

                    </div>

                </div>

            </div>


            <div class="bg-white rounded-3xl shadow-lg p-8">

                <h2 class="text-xl font-semibold mb-6">
                    Data Pendaftar
                </h2>

                <div class="grid md:grid-cols-2 gap-6">

                    <div>

                        <label class="block font-medium mb-2">
                            NIM
                        </label>

                        <input type="text"
                            name="nim"
                            placeholder="Masukkan nim"
                            required
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#243B6B] focus:border-[#243B6B]">

                    </div>

                    <div>

                        <label class="block font-medium mb-2">
                            Nama Lengkap
                        </label>

                        <input type="text"
                            name="nama_lengkap"
                            placeholder="Masukkan nama lengkap"
                            required
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#243B6B] focus:border-[#243B6B]">

                    </div>

                    <div>

                        <label class="block font-medium mb-2">
                            Jenis Kelamin
                        </label>

                        <div class="flex gap-6 mt-3">

                            <label class="flex items-center gap-2">
                                <input type="radio"
                                    name="jenis_kelamin"
                                    value="Laki-laki"
                                    required>
                                Laki-laki
                            </label>

                            <label class="flex items-center gap-2">
                                <input type="radio"
                                    name="jenis_kelamin"
                                    value="Perempuan"
                                    required>
                                Perempuan
                            </label>

                        </div>

                    </div>

                    <div>

                        <label class="block font-medium mb-2">
                            Tempat Lahir
                        </label>

                        <input type="text"
                            name="tempat_lahir"
                            placeholder="Masukkan tempat lahir"
                            required
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#243B6B] focus:border-[#243B6B]">

                    </div>

                    <div>

                        <label class="block font-medium mb-2">
                            Tanggal Lahir
                        </label>

                        <input type="date"
                            name="tanggal_lahir"
                            placeholder="Masukkan tanggal lahir"
                            required
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#243B6B] focus:border-[#243B6B]">

                    </div>

                    <div>

                        <label class="block font-medium mb-2">
                            Program Studi
                        </label>

                        <input type="text"
                            name="prodi"
                            placeholder="Contoh: Teknologi Informasi"
                            required
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#243B6B] focus:border-[#243B6B]">

                    </div>

                    <div>

                        <label class="block font-medium mb-2">
                            Semester
                        </label>

                        <input type="number"
                            name="semester"
                            placeholder="Contoh: 4"
                            required
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#243B6B] focus:border-[#243B6B]">

                    </div>

                    <div>

                        <label class="block font-medium mb-2">
                            No Handphone
                        </label>

                        <input type="text"
                            name="no_hp"
                            placeholder="Contoh: 08xxxx"
                            required
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#243B6B] focus:border-[#243B6B]">

                    </div>

                    <div class="md:col-span-2">

                        <label class="block font-medium mb-2">
                            Alamat
                        </label>

                        <textarea
                            name="alamat"
                            placeholder="Masukkan alamat lengkap"
                            rows="4"
                            required
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#243B6B] focus:border-[#243B6B]"></textarea>

                    </div>

                </div>

            </div>


            <div class="bg-white rounded-3xl shadow-lg p-8">

                <h2 class="text-xl font-semibold mb-6">
                    Data Magang
                </h2>

                <div class="grid md:grid-cols-2 gap-6">

                    <div>

                        <label class="block font-medium mb-2">
                            Posisi Magang
                        </label>

                        <select
                            name="posisi_id"
                            required
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#243B6B] focus:border-[#243B6B]">

                            <option value="">
                                Pilih Posisi Magang
                            </option>

                            <?php foreach ($posisiMagang as $posisi): ?>

                                <option value="<?= $posisi['id']; ?>">
                                    <?= $posisi['nama_posisi']; ?>
                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div>

                        <label class="block font-medium mb-2">
                            Tanggal Mulai Magang
                        </label>

                        <input type="date"
                            name="tanggal_mulai_magang"
                            required
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#243B6B] focus:border-[#243B6B]">

                    </div>

                    <div>

                        <label class="block font-medium mb-2">
                            Tanggal Selesai Magang
                        </label>

                        <input type="date"
                            name="tanggal_selesai_magang"
                            required
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#243B6B] focus:border-[#243B6B]">

                    </div>

                </div>

            </div>


            <div class="text-center">

                <?php if (!empty($siteKey)): ?>
                    <div
                        class="cf-turnstile"
                        data-sitekey="<?= $siteKey ?>">
                    </div>
                <?php endif; ?>

                <button
                    type="submit"
                    class="bg-[#243B6B] text-white px-8 py-3 rounded-xl hover:bg-slate-800 transition">
                    Daftar Magang
                </button>

                <div class="text-center mt-6 text-sm text-slate-500">

                    <a href="/"
                        class="font-semibold text-slate-900 hover:underline">
                        Kembali ke Beranda
                    </a>

                </div>

            </div>

        </form>

    </div>

    <script>
        feather.replace();
    </script>

    <script>
        feather.replace();

        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        togglePassword.addEventListener('click', function() {

                if (password.type === 'password') {

                    password.type = 'text';

                    togglePassword.innerHTML =
                        '<i data-feather="eye" class="w-5 h-5"></i>';

                } else {

                    password.type = 'password';

                    togglePassword.innerHTML =
                        '<i data-feather="eye-off" class="w-5 h-5"></i>';

                }

                feather.replace();
            }

        );
    </script>

</body>

</html>