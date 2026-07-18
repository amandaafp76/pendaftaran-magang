<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>


<div class="bg-white rounded-xl shadow">


    <div class="p-6 border-b">

        <h1 class="text-2xl font-bold text-slate-800">
            Pengaturan Sistem
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Kelola konfigurasi Captcha dan API WhatsApp
        </p>

    </div>



    <?php if (session()->getFlashdata('success')): ?>

        <div class="mx-6 mt-5 bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-lg">

            <?= session()->getFlashdata('success') ?>

        </div>

    <?php endif; ?>



    <form
        action="/admin/pengaturan-update-ku12"
        method="post"
        class="p-6">


        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">


            <div>

                <label class="block mb-2 font-medium">
                    Captcha Site Key
                </label>

                <input
                    type="text"
                    name="captcha_site_key"
                    value="<?= $pengaturan['captcha_site_key'] ?? '' ?>"
                    class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#243B6B]">


            </div>



            <div>

                <label class="block mb-2 font-medium">
                    Captcha Secret Key
                </label>

                <input
                    type="password"
                    name="captcha_secret_key"
                    value="<?= $pengaturan['captcha_secret_key'] ?? '' ?>"
                    class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#243B6B]">


            </div>

            <div>

                <label class="block mb-2 font-medium">
                    Wablas Token
                </label>

                <input
                    type="text"
                    name="wablas_token"
                    value="<?= $pengaturan['wablas_token'] ?? '' ?>"
                    class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#243B6B]">


            </div>



            <div>

                <label class="block mb-2 font-medium">
                    Wablas Secret
                </label>

                <input
                    type="password"
                    name="wablas_secret"
                    value="<?= $pengaturan['wablas_secret'] ?? '' ?>"
                    class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-[#243B6B]">


            </div>


        </div>




        <div class="mt-8 flex gap-3">


            <a href="/admin/dashboard-admin-ku12"
                class="bg-gray-500 text-white px-5 py-2 rounded-lg hover:bg-gray-700 transition">

                Kembali

            </a>



            <button
                type="submit"
                class="bg-[#243B6B] text-white px-5 py-2 rounded-lg hover:bg-[#1a2c5a] transition">

                Simpan Pengaturan

            </button>


        </div>


    </form>


</div>


<?= $this->endSection(); ?>