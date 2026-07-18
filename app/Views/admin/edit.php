<?php

/** @var array $posisi */

?>

<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>

<div class="bg-white rounded-xl shadow">

    <div class="p-6 border-b">

        <h1 class="text-2xl font-bold">
            Edit Posisi Magang
        </h1>

    </div>

    <form
        action="/admin/pembaruan-posisi-magang-ku12/<?= $posisi['id']; ?>"
        method="post"
        class="p-6">

        <div class="mb-4">

            <label class="block mb-2 font-medium">
                Nama Posisi
            </label>

            <input
                type="text"
                name="nama_posisi"
                value="<?= $posisi['nama_posisi']; ?>"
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

                <option
                    value="Aktif"
                    <?= $posisi['status'] == 'Aktif' ? 'selected' : ''; ?>>
                    Aktif
                </option>

                <option
                    value="Tidak Aktif"
                    <?= $posisi['status'] == 'Tidak Aktif' ? 'selected' : ''; ?>>
                    Tidak Aktif
                </option>

            </select>

        </div>

        <button
            type="submit"
            class="bg-[#243B6B] text-white px-4 py-2 rounded-lg hover:bg-[#1a2c5a] transition">
            Update
        </button>

    </form>

</div>

<?= $this->endSection(); ?>