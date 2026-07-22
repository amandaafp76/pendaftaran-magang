<?php

/** @var array $pendaftar */

?>

<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>

<div class="bg-white rounded-xl shadow overflow-hidden">

    <div class="p-6 border-b">
        <h1 class="text-2xl font-bold">
            Data Pendaftar Magang
        </h1>

        <p class="text-gray-500 mt-1">
            Total <?= count($pendaftar); ?> pendaftar
        </p>

        <form method="GET" class="mt-4">

            <div class="flex flex-col md:flex-row gap-3">

                <input
                    type="text"
                    name="keyword"
                    value="<?= esc($_GET['keyword'] ?? '') ?>"
                    placeholder="Cari berdasarkan nama..."
                    class="w-full md:flex-1 border border-gray-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#243B6B]">

                <div class="flex gap-3">

                    <button
                        type="submit"
                        class="flex-1 md:flex-none bg-[#243B6B] text-white px-5 py-3 rounded-lg hover:bg-slate-800">
                        Cari
                    </button>

                    <a href="/admin/export-excel-pendaftaran"
                        class="flex-1 md:flex-none text-center bg-white text-[#243B6B] font-bold px-5 py-3 rounded-xl border border-[#243B6B] hover:bg-slate-800 hover:text-white transition">
                        Download Excel
                    </a>

                </div>

            </div>

        </form>
    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-gray-50">

                <tr>
                    <th class="text-left px-6 py-4">Nama</th>
                    <th class="text-left px-6 py-4">NIM</th>
                    <th class="text-left px-6 py-4">Status</th>
                    <th class="text-left px-6 py-4">Posisi</th>
                    <th class="text-center px-6 py-4">Aksi</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($pendaftar as $row): ?>

                    <tr class="border-t hover:bg-gray-50">

                        <td class="px-6 py-4 font-medium">
                            <?= $row['nama_lengkap']; ?>
                        </td>

                        <td class="px-6 py-4">
                            <?= $row['nim']; ?>
                        </td>

                        <td class="px-6 py-4">

                            <?php if ($row['status'] == 'Diproses'): ?>

                                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">
                                    Diproses
                                </span>

                            <?php elseif ($row['status'] == 'Diterima'): ?>

                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                                    Diterima
                                </span>

                            <?php else: ?>

                                <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">
                                    Ditolak
                                </span>

                            <?php endif; ?>

                        </td>

                        <td class="px-6 py-4">
                            <?= $row['nama_posisi']; ?>
                        </td>

                        <td class="px-6 py-4">

                            <div class="flex justify-center gap-2">

                                <a href="/admin/detail-data-pendaftaran-magang-ku12/<?= $row['id']; ?>"
                                    class="bg-[#243B6B] text-white px-3 py-2 rounded-lg hover:bg-slate-800 text-sm">
                                    Detail
                                </a>
                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

<?= $this->endSection(); ?>