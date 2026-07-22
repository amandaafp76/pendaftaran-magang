<?php

/** @var array $detail */

?>

<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>

<div class="bg-white rounded-xl shadow">

    <div class="p-4 md:p-6 border-b">
        <h1 class="text-xl md:text-2xl font-bold">
            Detail Pendaftar
        </h1>

        <p class="text-sm md:text-base text-gray-500 mt-1">
            Informasi lengkap pendaftar magang
        </p>

    </div>

    <div class="p-4 md:p-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-6">

            <div>
                <p class="text-gray-500 text-sm">Nama Lengkap</p>
                <p class="font-semibold break-words">
                    <?= $detail['nama_lengkap']; ?>
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">NIM</p>
                <p class="font-semibold break-words">
                    <?= $detail['nim']; ?>
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Jenis Kelamin</p>
                <p class="font-semibold break-words">
                    <?= $detail['jenis_kelamin']; ?>
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Tempat Lahir</p>
                <p class="font-semibold break-words">
                    <?= $detail['tempat_lahir']; ?>
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Tanggal Lahir</p>
                <p class="font-semibold break-words">
                    <?= $detail['tanggal_lahir']; ?>
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Program Studi</p>
                <p class="font-semibold break-words">
                    <?= $detail['prodi']; ?>
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Semester</p>
                <p class="font-semibold break-words">
                    <?= $detail['semester']; ?>
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">No HP</p>
                <p class="font-semibold break-words">
                    <?= $detail['no_hp']; ?>
                </p>
            </div>

        </div>

        <div class="mt-6">
            <p class="text-gray-500 text-sm">Alamat</p>
            <p class="font-semibold break-words">
                <?= $detail['alamat']; ?>
            </p>
        </div>

        <hr class="my-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-6">

            <div>
                <p class="text-gray-500 text-sm">Posisi Magang</p>
                <p class="font-semibold break-words">
                    <?= $detail['nama_posisi']; ?>
                </p>
            </div>


            <div>
                <p class="text-gray-500 text-sm">Tanggal Mulai Magang</p>
                <p class="font-semibold break-words">
                    <?= $detail['tanggal_mulai_magang']; ?>
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Tanggal Selesai Magang</p>
                <p class="font-semibold break-words">
                    <?= $detail['tanggal_selesai_magang']; ?>
                </p>
            </div>

            <div>
                <p class="text-gray-500 text-sm">Status</p>

                <?php if ($detail['status'] == 'Diproses'): ?>

                    <span class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm">
                        Diproses
                    </span>

                <?php elseif ($detail['status'] == 'Diterima'): ?>

                    <span class="inline-block bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">
                        Diterima
                    </span>

                <?php else: ?>

                    <span class="inline-block bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">
                        Ditolak
                    </span>

                <?php endif; ?>

            </div>

        </div>

        <div class="mt-8 flex flex-col md:flex-row gap-3">

            <a href="/admin/download-pdf-pendaftaran/<?= $detail['id']; ?>"
                class="w-full md:w-auto text-center bg-white text-[#243B6B] font-bold px-6 py-3 rounded-xl border border-[#243B6B] hover:bg-slate-800 hover:text-white transition">
                Download PDF
            </a>

            <a href="/admin/keseluruhan-data-pendaftaran-ku12"
                class="w-full md:w-auto text-center bg-gray-600 text-white px-4 py-3 rounded-lg hover:bg-gray-700">
                Kembali
            </a>

            <?php if ($detail['status'] == 'Diproses'): ?>

                <a href="/admin/penerimaan-pendaftaran-magang-ku12/<?= $detail['id']; ?>"
                    class="w-full md:w-auto text-center bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700">
                    Terima
                </a>

                <a href="/admin/penolakan-pendaftaran-magang-ku12/<?= $detail['id']; ?>"
                    class="w-full md:w-auto text-center bg-red-600 text-white px-4 py-3 rounded-lg hover:bg-red-700">
                    Tolak
                </a>

            <?php elseif ($detail['status'] == 'Diterima'): ?>

                <a href="/admin/penolakan-pendaftaran-magang-ku12/<?= $detail['id']; ?>"
                    class="w-full md:w-auto text-center bg-red-600 text-white px-4 py-3 rounded-lg hover:bg-red-700">
                    Ubah ke Ditolak
                </a>

            <?php elseif ($detail['status'] == 'Ditolak'): ?>

                <a href="/admin/penerimaan-pendaftaran-magang-ku12/<?= $detail['id']; ?>"
                    class="w-full md:w-auto text-center bg-green-600 text-white px-4 py-3 rounded-lg hover:bg-green-700">
                    Ubah ke Diterima
                </a>

            <?php endif; ?>

        </div>

    </div>

</div>

<?= $this->endSection(); ?>