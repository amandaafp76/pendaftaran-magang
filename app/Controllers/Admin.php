<?php

namespace App\Controllers;

use App\Models\PendaftaranModel;
use Dompdf\Dompdf;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class Admin extends BaseController
{
    public function dataPendaftar()
    {
        $pendaftaranModel = new PendaftaranModel();

        $keyword = $this->request->getGet('keyword');

        $builder = $pendaftaranModel
            ->select('
            pendaftaran.*,
            pendaftar.nama_lengkap,
            pendaftar.nim,
            posisi_magang.nama_posisi
        ')
            ->join('pendaftar', 'pendaftar.id = pendaftaran.pendaftar_id')
            ->join('posisi_magang', 'posisi_magang.id = pendaftaran.posisi_id');

        if (!empty($keyword)) {
            $builder->like('pendaftar.nama_lengkap', $keyword);
        }

        $data['pendaftar'] = $builder->findAll();

        return view('admin/pendaftar', $data);
    }
    public function terima($id)
    {
        $pendaftaranModel = new PendaftaranModel();

        $pendaftaranModel->update($id, [
            'status' => 'Diterima'
        ]);

        return redirect()->to('/admin/keseluruhan-data-pendaftaran-ku12');
    }

    public function tolak($id)
    {
        $pendaftaranModel = new PendaftaranModel();

        $pendaftaranModel->update($id, [
            'status' => 'Ditolak'
        ]);

        return redirect()->to('/admin/keseluruhan-data-pendaftaran-ku12');
    }
    public function detail($id)
    {
        $pendaftaranModel = new PendaftaranModel();

        $data['detail'] = $pendaftaranModel
            ->select('
            pendaftaran.*,
            pendaftar.nama_lengkap,
            pendaftar.nim,
            pendaftar.jenis_kelamin,
            pendaftar.tempat_lahir,
            pendaftar.tanggal_lahir,
            pendaftar.prodi,
            pendaftar.semester,
            pendaftar.no_hp,
            pendaftar.alamat,
            posisi_magang.nama_posisi
        ')
            ->join('pendaftar', 'pendaftar.id = pendaftaran.pendaftar_id')
            ->join('posisi_magang', 'posisi_magang.id = pendaftaran.posisi_id')
            ->where('pendaftaran.id', $id)
            ->first();

        return view('admin/detail_pendaftar', $data);
    }

    public function downloadPdf($id)
    {
        $pendaftaranModel = new PendaftaranModel();

        $data['detail'] = $pendaftaranModel
            ->select('
        pendaftaran.*,
        pendaftar.nama_lengkap,
        pendaftar.nim,
        pendaftar.jenis_kelamin,
        pendaftar.tempat_lahir,
        pendaftar.tanggal_lahir,
        pendaftar.prodi,
        pendaftar.semester,
        pendaftar.no_hp,
        pendaftar.alamat,
        posisi_magang.nama_posisi
        ')
            ->join('pendaftar', 'pendaftar.id = pendaftaran.pendaftar_id')
            ->join('posisi_magang', 'posisi_magang.id = pendaftaran.posisi_id')
            ->where('pendaftaran.id', $id)
            ->first();

        $html = view('pdf/detail_pendaftar_pdf', $data);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream(
            'Data_Pendaftaran_' . $data['detail']['nama_lengkap'] . '.pdf',
            ['Attachment' => true]
        );
    }

    public function exportExcel()
    {
        $pendaftaranModel = new PendaftaranModel();

        $data = $pendaftaranModel
            ->select('
            pendaftaran.*,
            pendaftar.nama_lengkap,
            pendaftar.nim,
            pendaftar.jenis_kelamin,
            pendaftar.tempat_lahir,
            pendaftar.tanggal_lahir,
            pendaftar.prodi,
            pendaftar.semester,
            pendaftar.no_hp,
            pendaftar.alamat,

            posisi_magang.nama_posisi
        ')
            ->join('pendaftar', 'pendaftar.id = pendaftaran.pendaftar_id')
            ->join('posisi_magang', 'posisi_magang.id = pendaftaran.posisi_id')
            ->findAll();

        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setCellValue('A3', 'No');
        $sheet->setCellValue('B3', 'Nama Lengkap');
        $sheet->setCellValue('C3', 'NIM');
        $sheet->setCellValue('D3', 'Jenis Kelamin');
        $sheet->setCellValue('E3', 'Tempat Lahir');
        $sheet->setCellValue('F3', 'Tanggal Lahir');
        $sheet->setCellValue('G3', 'Program Studi');
        $sheet->setCellValue('H3', 'Semester');
        $sheet->setCellValue('I3', 'No HP');
        $sheet->setCellValue('J3', 'Alamat');
        $sheet->setCellValue('K3', 'Posisi Magang');
        $sheet->setCellValue('L3', 'Tanggal Mulai');
        $sheet->setCellValue('M3', 'Tanggal Selesai');
        $sheet->setCellValue('N3', 'Status');

        $row = 4;
        $no = 1;

        foreach ($data as $item) {

            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $item['nama_lengkap']);
            $sheet->setCellValueExplicit(
                'C' . $row,
                $item['nim'],
                DataType::TYPE_STRING
            );
            $sheet->setCellValue('D' . $row, $item['jenis_kelamin']);
            $sheet->setCellValue('E' . $row, $item['tempat_lahir']);
            $sheet->setCellValue('F' . $row, $item['tanggal_lahir']);
            $sheet->setCellValue('G' . $row, $item['prodi']);
            $sheet->setCellValue('H' . $row, $item['semester']);
            $sheet->setCellValue('I' . $row, $item['no_hp']);
            $sheet->setCellValue('J' . $row, $item['alamat']);
            $sheet->setCellValue('K' . $row, $item['nama_posisi']);
            $sheet->setCellValue('L' . $row, $item['tanggal_mulai_magang']);
            $sheet->setCellValue('M' . $row, $item['tanggal_selesai_magang']);
            $sheet->setCellValue('N' . $row, $item['status']);

            $row++;
        }

        $lastRow = $row - 1;

        $sheet->getStyle('A3:N' . $lastRow)
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(
                \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN
            );

        foreach (range('A', 'N') as $column) {
            $sheet->getColumnDimension($column)
                ->setAutoSize(true);
        }

        $sheet->mergeCells('A1:N1');

        $sheet->mergeCells('A2:N2');

        $sheet->setCellValue(
            'A2',
            'Tanggal Cetak : ' . date('d-m-Y')
        );

        $sheet->getStyle('A2')->getAlignment()
            ->setHorizontal(
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
            );

        $sheet->setCellValue(
            'A1',
            'REKAP DATA PENDAFTAR MAGANG'
        );

        $sheet->getStyle('A1')->getFont()
            ->setBold(true)
            ->setSize(18);

        $sheet->getStyle('A1')->getAlignment()
            ->setHorizontal(
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
            );

        $sheet->getStyle('A3:N3')
            ->getAlignment()
            ->setHorizontal(
                \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER
            );

        $sheet->getStyle('A3:N3')
            ->getAlignment()
            ->setVertical(
                \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
            );

        $sheet->getStyle('A3:N3')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => [
                    'rgb' => 'FFFFFF'
                ]
            ],
            'fill' => [
                'fillType' =>
                \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                'startColor' => [
                    'rgb' => '243B6B'
                ]
            ]
        ]);

        $filename = 'Rekap_Pendaftar_Magang.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');

        exit;
    }
}
