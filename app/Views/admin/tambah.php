<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>

<div class="bg-white rounded-xl shadow">

    <div class="p-6 border-b">

        <h1 class="text-2xl font-bold">
            Tambah Posisi Magang
        </h1>
    </div>

    <form action="/admin/penyimpanan-posisi-magang-ku12"
        method="post"
        class="p-6">

        <div class="mb-4">
            <label class="block mb-2 font-medium">
                Nama Posisi
            </label>

            <input
                type="text"
                name="nama_posisi"
                required
                class="w-full border rounded-lg px-4 py-3">
        </div>

        <div class="mb-6">
            <label class="block mb-2 font-medium">
                Status
            </label>

            <select
                name="status"
                class="w-full border rounded-lg px-4 py-3">

                <option value="Aktif">
                    Aktif
                </option>

                <option value="Tidak Aktif">
                    Tidak Aktif
                </option>

            </select>
        </div>

        <div class="mt-8 flex gap-3">

            <a href="/admin/pilihan-posisi-magang-ku12"
                class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-700 transition">
                Kembali
            </a>

            <button
                type="submit"
                class="bg-[#243B6B] text-white px-4 py-2 rounded-lg hover:bg-[#1a2c5a] transition">
                Simpan
            </button>

        </div>
    </form>

</div>

<?= $this->endSection(); ?>