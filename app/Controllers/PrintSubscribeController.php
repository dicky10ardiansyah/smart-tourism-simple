<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\SubscribeModel;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class PrintSubscribeController extends BaseController
{
    public function index()
    {
        $subscribeModel = new SubscribeModel();
        $data = [
            'title' => 'Daftar Subscriber',
            'subscribes' => $subscribeModel->findAll()
        ];

        return view('subscribe/print_view', $data);
    }

    public function pdf()
    {
        ini_set('max_execution_time', 300); // Naikkan batas waktu eksekusi

        $month = $this->request->getGet('month'); // ambil parameter bulan dari query string

        $subscribeModel = new SubscribeModel();

        if ($month && preg_match('/^(0[1-9]|1[0-2])$/', $month)) {
            // Filter berdasarkan bulan di field created_at
            $builder = $subscribeModel->builder();
            $builder->where("MONTH(created_at)", $month);
            $subscribes = $builder->get()->getResultArray();
        } else {
            // Ambil semua data jika bulan tidak valid atau kosong
            $subscribes = $subscribeModel->findAll();
        }

        // Lokasi logo di folder public, sesuaikan dengan lokasi kamu
        $path = FCPATH . 'landings/assets/img/logo.png';

        if (file_exists($path)) {
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $dataLogo = file_get_contents($path);
            $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($dataLogo);
        } else {
            $base64Logo = ''; // Jika logo tidak ditemukan, biarkan kosong
        }

        $data = [
            'title' => 'Daftar Subscriber',
            'subscribes' => $subscribes,
            'base64Logo' => $base64Logo
        ];

        $html = view('subscribe/pdf_view', $data);

        $options = new Options();
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('daftar_subscriber.pdf', ['Attachment' => false]);

        exit();
    }

    public function excel()
    {
        $month = $this->request->getGet('month');

        $subscribeModel = new SubscribeModel();

        if ($month && preg_match('/^(0[1-9]|1[0-2])$/', $month)) {
            $builder = $subscribeModel->builder();
            $builder->where("MONTH(created_at)", $month);
            $subscribes = $builder->get()->getResultArray();
        } else {
            $subscribes = $subscribeModel->findAll();
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header
        $sheet->setCellValue('A1', 'No');
        $sheet->setCellValue('B1', 'Email');
        $sheet->setCellValue('C1', 'Tanggal Daftar');

        // Data
        $row = 2;
        $no = 1;
        foreach ($subscribes as $subscribe) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, $subscribe['email']);
            $sheet->setCellValue('C' . $row, date('d-m-Y H:i:s', strtotime($subscribe['created_at'])));
            $row++;
        }

        // Output Excel
        $filename = 'daftar_subscriber.xlsx';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"$filename\"");
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit();
    }
}
