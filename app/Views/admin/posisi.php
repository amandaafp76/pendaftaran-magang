<?php

/** @var array $posisi */

?>

<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>

<div class="flex justify-between items-center mb-6">

    <h1 class="text-3xl font-bold mb-6">
        Posisi Magang
    </h1>

    <a href="/admin/penambahan-posisi-magang-ku12"
        class=" bg-[#243B6B] text-white px-4 py-2 rounded-lg hover:bg-slate-800">
        + Tambah Posisi
    </a>

</div>

<div class="bg-white rounded-xl shadow overflow-hidden">

    <table class="w-full">

        <thead class="bg-[#243B6B] text-white">

            <tr>
                <th class="p-4 text-center">No</th>
                <th class="p-4 text-center">Nama Posisi</th>
                <th class="p-4 text-center">Status</th>
                <th class="p-4 text-center">Aksi</th>
            </tr>

        </thead>

        <tbody>

            <?php $no = 1; ?>

            <?php foreach ($posisi as $row): ?>

                <tr class="border-t">

                    <td class="p-4 text-center">
                        <?= $no++; ?>
                    </td>

                    <td class="p-4 text-center">
                        <?= $row['nama_posisi']; ?>
                    </td>

                    <td class="p-4 text-center">
                        <?= $row['status']; ?>
                    </td>

                    <td class="px-6 py-4">

                        <div class="flex justify-center gap-2">

                            <a href="/admin/pengeditan-posisi-magang-ku12/<?= $row['id']; ?>"
                                class="bg-green-100 text-green-800 px-3 py-2 rounded-lg hover:bg-green-300 text-sm">
                                Edit
                            </a>

                            <a href="/admin/penghapusan-posisi-magang-ku12/<?= $row['id']; ?>"
                                onclick="return confirm('Yakin ingin menghapus posisi ini?')"
                                class="bg-red-100 text-red-800 px-3 py-2 rounded-lg hover:bg-red-300 text-sm">
                                Hapus
                            </a>
                        </div>

                    </td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</div>

<?= $this->endSection(); ?>