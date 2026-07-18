<?php

/** @var array $pendaftar*/
/** @var array $pendaftaran*/

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            margin: 25px;
            line-height: 1.5;
        }

        .header {
            text-align: center;
            border-bottom: 3px solid #243B6B;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            color: #243B6B;
            margin: 0;
            font-size: 26px;
        }

        .header p {
            margin: 5px 0 0;
            color: #666;
        }

        .document-title {
            text-align: center;
            margin-bottom: 25px;
        }

        .document-title h2 {
            margin: 0;
            font-size: 18px;
            color: #243B6B;
        }

        .section-title {
            background: #243B6B;
            color: white;
            padding: 10px 12px;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        td {
            border: 1px solid #d1d5db;
            padding: 10px;
        }

        .label {
            width: 35%;
            font-weight: bold;
            background: #f8fafc;
        }

        .status-box {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 4px;
            font-weight: bold;
        }

        .status-diproses {
            background: #FEF3C7;
            color: #B45309;
        }

        .status-diterima {
            background: #DCFCE7;
            color: #15803D;
        }

        .status-ditolak {
            background: #FEE2E2;
            color: #B91C1C;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 11px;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 8px;
        }
    </style>

</head>

<body>

    <div class="header">
        <h1>SIPMAG</h1>
        <p>Sistem Pendaftaran Magang</p>
    </div>

    <div class="document-title">
        <h2>BUKTI PENDAFTARAN MAGANG</h2>
    </div>

    <div class="section-title">
        DATA PENDAFTAR
    </div>

    <table>

        <tr>
            <td class="label">Nama Lengkap</td>
            <td><?= $pendaftar['nama_lengkap']; ?></td>
        </tr>

        <tr>
            <td class="label">NIM</td>
            <td><?= $pendaftar['nim']; ?></td>
        </tr>

        <tr>
            <td class="label">Jenis Kelamin</td>
            <td><?= $pendaftar['jenis_kelamin']; ?></td>
        </tr>

        <tr>
            <td class="label">Tempat Lahir</td>
            <td><?= $pendaftar['tempat_lahir']; ?></td>
        </tr>

        <tr>
            <td class="label">Tanggal Lahir</td>
            <td><?= $pendaftar['tanggal_lahir']; ?></td>
        </tr>

        <tr>
            <td class="label">Program Studi</td>
            <td><?= $pendaftar['prodi']; ?></td>
        </tr>

        <tr>
            <td class="label">Semester</td>
            <td><?= $pendaftar['semester']; ?></td>
        </tr>

        <tr>
            <td class="label">No Handphone</td>
            <td><?= $pendaftar['no_hp']; ?></td>
        </tr>

        <tr>
            <td class="label">Alamat</td>
            <td><?= $pendaftar['alamat']; ?></td>
        </tr>

    </table>


    <div class="section-title">
        DATA MAGANG
    </div>

    <table>

        <tr>
            <td class="label">Posisi Magang</td>
            <td><?= $pendaftaran['nama_posisi']; ?></td>
        </tr>

        <tr>
            <td class="label">Tanggal Mulai Magang</td>
            <td><?= $pendaftaran['tanggal_mulai_magang']; ?></td>
        </tr>

        <tr>
            <td class="label">Tanggal Selesai Magang</td>
            <td><?= $pendaftaran['tanggal_selesai_magang']; ?></td>
        </tr>

        <tr>
            <td class="label">Status</td>
            <td>

                <?php if ($pendaftaran['status'] == 'Diproses'): ?>

                    <span class="status-box status-diproses">
                        Diproses
                    </span>

                <?php elseif ($pendaftaran['status'] == 'Diterima'): ?>

                    <span class="status-box status-diterima">
                        Diterima
                    </span>

                <?php else: ?>

                    <span class="status-box status-ditolak">
                        Ditolak
                    </span>

                <?php endif; ?>

            </td>
        </tr>

    </table>


    <div class="footer">
        Dicetak melalui SIPMAG pada <?= date('d-m-Y'); ?>
    </div>

</body>

</html>