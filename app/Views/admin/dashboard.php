<?php

/** @var string $total */
/** @var string $diproses */
/** @var string $diterima */
/** @var string $ditolak */
/** @var array $pendaftarTerbaru */

?>

<?= $this->extend('layouts/main'); ?>

<?= $this->section('content'); ?>

<h1 class="text-2xl md:text-3xl font-bold mb-6">
    Dashboard Admin
</h1>


<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 md:gap-6">

    <div class="bg-white p-4 md:p-6 rounded-xl shadow">
        <h3 class="text-xs md:text-sm text-gray-500 uppercase tracking-wide">
            Total Pendaftar
        </h3>
        <p class="text-2xl md:text-3xl md:text-4xl font-bold mt-3">
            <?= $total; ?>
        </p>
    </div>

    <div class="bg-yellow-100 p-4 md:p-6 rounded-xl shadow">
        <h3 class="text-xs md:text-sm uppercase tracking-wide text-yellow-700">
            Diproses
        </h3>
        <p class="text-2xl md:text-3xl font-bold mt-2">
            <?= $diproses; ?>
        </p>
    </div>

    <div class="bg-green-100 p-4 md:p-6 rounded-xl shadow">
        <h3 class="text-xs md:text-sm uppercase tracking-wide text-green-700">
            Diterima
        </h3>
        <p class="text-2xl md:text-3xl font-bold mt-2">
            <?= $diterima; ?>
        </p>
    </div>

    <div class="bg-red-100 p-4 md:p-6 rounded-xl shadow">
        <h3 class="text-xs md:text-sm uppercase tracking-wide text-red-700">
            Ditolak
        </h3>
        <p class="text-2xl md:text-3xl font-bold mt-2">
            <?= $ditolak; ?>
        </p>
    </div>

</div>


<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">


    <div class="bg-white rounded-xl shadow p-4 md:p-6">

        <div class="flex justify-between items-center mb-4">

            <h2 class="text-xl font-semibold">
                Status Pendaftaran
            </h2>

        </div>

        <div class="h-64 flex justify-center">
            <canvas id="statusChart"></canvas>
        </div>

    </div>


    <div class="bg-white rounded-xl shadow p-4 md:p-6">

        <div class="flex justify-between items-center mb-4">

            <h2 class="text-xl font-semibold">
                Ringkasan Statistik
            </h2>

        </div>

        <div class="h-56 md:h-64">
            <canvas id="barChart"></canvas>
        </div>

    </div>

</div>


<div class="bg-white rounded-xl shadow mt-8">

    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 p-4 md:p-6 border-b">

        <h2 class="text-xl font-semibold">
            Pendaftar Terbaru
        </h2>

        <a href="<?= base_url('/admin/keseluruhan-data-pendaftaran-ku12') ?>"
            class="bg-[#243B6B] text-white px-4 py-2 rounded-lg hover:bg-slate-800 text-center">
            Lihat Semua
        </a>

    </div>

    <div class="overflow-x-auto rounded-b-xl">

        <table class="min-w-[650px] w-full">

            <thead class="bg-gray-50">

                <tr>
                    <th class="text-left p-4 whitespace-nowrap">Nama</th>
                    <th class="text-left p-4 whitespace-nowrap">NIM</th>
                    <th class="text-left p-4 whitespace-nowrap">Posisi</th>
                    <th class="text-left p-4 whitespace-nowrap">Status</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach ($pendaftarTerbaru as $row): ?>

                    <tr class="border-t hover:bg-gray-50">

                        <td class="p-4 whitespace-nowrap">
                            <?= $row['nama_lengkap']; ?>
                        </td>

                        <td class="p-4 whitespace-nowrap">
                            <?= $row['nim']; ?>
                        </td>

                        <td class="p-4 whitespace-nowrap">
                            <?= $row['nama_posisi']; ?>
                        </td>

                        <td class="p-4">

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

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    new Chart(document.getElementById('statusChart'), {

        type: 'doughnut',

        data: {
            labels: [
                'Diproses',
                'Diterima',
                'Ditolak'
            ],
            datasets: [{
                data: [
                    <?= $diproses; ?>,
                    <?= $diterima; ?>,
                    <?= $ditolak; ?>
                ],
                backgroundColor: [
                    'rgba(255, 193, 7, 0.2)',
                    'rgba(40, 167, 69, 0.2)',
                    'rgba(220, 53, 69, 0.2)'
                ],
                borderColor: [
                    'rgba(255, 193, 7, 1)',
                    'rgba(40, 167, 69, 1)',
                    'rgba(220, 53, 69, 1)'
                ],
                borderWidth: 1
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }

    });

    new Chart(document.getElementById('barChart'), {

        type: 'bar',

        data: {
            labels: [
                'Total',
                'Diproses',
                'Diterima',
                'Ditolak'
            ],
            datasets: [{
                data: [
                    <?= $total; ?>,
                    <?= $diproses; ?>,
                    <?= $diterima; ?>,
                    <?= $ditolak; ?>
                ],
                backgroundColor: [
                    'rgba(51, 96, 209, 0.2)',
                    'rgba(255, 193, 7, 0.2)',
                    'rgba(40, 167, 69, 0.2)',
                    'rgba(220, 53, 69, 0.2)'
                ],
                borderColor: [
                    'rgb(66, 71, 223)',
                    'rgba(255, 193, 7, 1)',
                    'rgba(40, 167, 69, 1)',
                    'rgba(220, 53, 69, 1)'
                ],
                borderWidth: 1
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }

    });
</script>

<?= $this->endSection(); ?>