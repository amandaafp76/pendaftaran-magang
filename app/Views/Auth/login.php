<?php

/** @var string $siteKey */
/** @var string $loginType */
$action = ($loginType == 'admin')
    ? 'admin-login-rahasia12'
    : 'login-magang-dulu12';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Sistem Pendaftaran Magang</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <?php if (!empty($siteKey)): ?>
        <script
            src="https://challenges.cloudflare.com/turnstile/v0/api.js"
            async
            defer>
        </script>
    <?php endif; ?>

</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-[#243B6B] to-slate-800 px-4">

    <div class="w-full max-w-md">

        <div class="bg-white rounded-3xl shadow-2xl p-8">


            <div class="text-center mb-8">

                <h1 class="text-4xl font-bold text-slate-800">
                    SIPMAG
                </h1>

                <p class="text-slate-800 mt-1">
                    Sistem Pendaftaran Magang
                </p>

            </div>


            <div class="text-center mb-8">

                <h2 class="text-2xl font-semibold text-slate-800">
                    Selamat Datang
                </h2>

                <p class="text-slate-800 mt-2">
                    Silahkan masuk untuk melanjutkan
                </p>

            </div>


            <?php if (session()->getFlashdata('success')): ?>

                <div class="mb-5 bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-lg">
                    <?= session()->getFlashdata('success'); ?>
                </div>

            <?php endif; ?>


            <?php if (session()->getFlashdata('error')): ?>

                <div class="mb-5 bg-red-100 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                    <?= session()->getFlashdata('error'); ?>
                </div>

            <?php endif; ?>


            <form action="/<?= $action ?>" method="post" class="space-y-5">

                <div>

                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        placeholder="Masukkan Email"
                        required
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-slate-700">

                </div>

                <div>

                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Kata Sandi
                    </label>

                    <div class="relative">

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan Kata Sandi"
                            required
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 pr-12 focus:outline-none focus:ring-2 focus:ring-slate-700">

                        <button
                            type="button"
                            onclick="togglePassword()"
                            class="absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 hover:text-slate-800">

                            <i id="eyeIcon" class="bi bi-eye-slash text-lg"></i>

                        </button>

                    </div>

                </div>

                <?php if (!empty($siteKey)): ?>
                    <div
                        class="cf-turnstile"
                        data-sitekey="<?= $siteKey ?>">
                    </div>
                <?php endif; ?>

                <button
                    type="submit"
                    class="w-full bg-[#243B6B] text-white py-3 rounded-xl font-semibold hover:bg-[#1E325C] transition">

                    Masuk

                </button>

            </form>

            <?php if ($loginType == 'pendaftar'): ?>

                <div class="text-center mt-6 text-sm text-slate-500">

                    <a href="/"
                        class="font-semibold text-slate-900 hover:underline">
                        Kembali ke Beranda
                    </a>

                </div>
            <?php endif; ?>
        </div>

    </div>

    <script>
        function togglePassword() {

            const password = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (password.type === 'password') {

                password.type = 'text';

                eyeIcon.classList.remove('bi-eye-slash');
                eyeIcon.classList.add('bi-eye');

            } else {

                password.type = 'password';

                eyeIcon.classList.remove('bi-eye');
                eyeIcon.classList.add('bi-eye-slash');

            }
        }
    </script>

</body>

</html>