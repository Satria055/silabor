<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\LabModel;
use App\Models\AssetModel;
use App\Models\UserModel;
// Impor library yang sudah diinstal
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Dompdf\Dompdf;

class ReportController extends \App\Controllers\Admin\BaseController
{
    /**
     * Halaman utama menu laporan.
     */
    public function index()
    {
        $data['title'] = 'Menu Laporan';
        return view('admin/reports/index', $data);
    }

    /**
     * Menampilkan halaman filter dan hasil laporan peminjaman.
     */
    public function bookings()
    {
        $bookingModel = new BookingModel();
        $labModel = new LabModel();

        // Ambil tanggal dari URL
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        $status = $this->request->getGet('status');
        $labId = $this->request->getGet('lab_id');

        // Buat array filter untuk dikirim ke model
        $filters = [
            'start_date' => $startDate,
            'end_date'   => $endDate,
            'status'     => $status,
            'lab_id'     => $labId
            // Anda bisa tambahkan filter status jika diperlukan di laporan
            // 'status'     => 'approved' 
        ];

        // Panggil method getBookings() yang sudah ada dengan filter
        $bookings = $bookingModel->getBookings($filters);

        $data = [
            'title'     => 'Laporan Peminjaman',
            'bookings'  => $bookings,
            'startDate' => $startDate,
            'endDate'   => $endDate,
            'filters'   => $filters,
            'labs'          => $labModel->findAll(), // Kirim daftar lab ke view
            'selectedLabId' => $labId // Kirim lab yang dipilih ke view
        ];

        return view('admin/reports/bookings', $data);
    }

    /**
     * Menghasilkan file PDF Laporan Peminjaman.
     */
    public function exportPdfBookings()
    {
        $bookingModel = new \App\Models\BookingModel();

        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        $status = $this->request->getGet('status');
        $labId = $this->request->getGet('lab_id');

        $filters = [
            'start_date' => $startDate,
            'end_date'   => $endDate,
            'status'     => $status,
            'lab_id'     => $labId
        ];

        $data = [
            'title'     => "Laporan Peminjaman Laboratorium",
            'bookings'  => $bookingModel->getBookings($filters),
            'filters'   => $filters,
            'startDate' => $startDate,
            'endDate'   => $endDate
        ];

        // Karena PDF menggunakan view yang sama dengan print,
        $html = view('admin/reports/print_bookings', $data);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream('laporan_peminjaman.pdf', ['Attachment' => 0]);
        exit();
    }

    /**
     * Menghasilkan file Excel Laporan Peminjaman.
     */
    
    public function exportExcelBookings()
    {
        $bookingModel = new \App\Models\BookingModel();
        
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        $status = $this->request->getGet('status');
        $labId = $this->request->getGet('lab_id');

        $filters = [
            'start_date' => $startDate,
            'end_date'   => $endDate,
            'status'     => $status,
            'lab_id'     => $labId
        ];

        $bookings = $bookingModel->getBookings($filters);
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $sheet->setCellValue('A1', 'No')->setCellValue('B1', 'Pemesan')->setCellValue('C1', 'Laboratorium')->setCellValue('D1', 'Kegiatan')->setCellValue('E1', 'Waktu Mulai')->setCellValue('F1', 'Waktu Selesai')->setCellValue('G1', 'Status');
        
        $row = 2;
        foreach ($bookings as $key => $booking) {
            $sheet->setCellValue('A' . $row, $key + 1);
            $sheet->setCellValue('B' . $row, $booking['pemesan']);
            $sheet->setCellValue('C' . $row, $booking['labs_booked']);
            $sheet->setCellValue('D' . $row, $booking['judul_kegiatan']);
            $sheet->setCellValue('E' . $row, date('d-m-Y H:i', strtotime($booking['waktu_mulai'])));
            $sheet->setCellValue('F' . $row, date('d-m-Y H:i', strtotime($booking['waktu_selesai'])));
            $sheet->setCellValue('G' . $row, ucfirst($booking['status']));
            $row++;
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'laporan_peminjaman_' . date('Ymd') . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $fileName . '"');
        $writer->save('php://output');
        exit();
    }
    /**
     * Menampilkan halaman cetak Laporan Peminjaman.
     */
    public function printBookings()
    {
        $bookingModel = new \App\Models\BookingModel();

        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        $status = $this->request->getGet('status');
        $labId = $this->request->getGet('lab_id');

        $filters = [
            'start_date' => $startDate,
            'end_date'   => $endDate,
            'status'     => $status,
            'lab_id'     => $labId
        ];

        $data = [
            'title'     => "Laporan Peminjaman Laboratorium",
            'bookings'  => $bookingModel->getBookings($filters),
            'filters'   => $filters,
            'startDate' => $startDate, // Variabel yang hilang ditambahkan di sini
            'endDate'   => $endDate    // Variabel yang hilang ditambahkan di sini
        ];

        return view('admin/reports/print_bookings', $data);
    }
    public function labs()
    {
        $labModel = new LabModel();
        $data = [
            'title' => 'Laporan Data Laboratorium',
            'labs'  => $labModel->findAll()
        ];
        return view('admin/reports/labs', $data);
    }

    public function printLabs()
    {
        $labModel = new LabModel();
        $data['labs'] = $labModel->findAll();
        $data['title'] = 'Cetak Laporan Laboratorium';
        return view('admin/reports/print_labs', $data);
    }

    public function exportPdfLabs()
    {
        $labModel = new LabModel();
        $data['labs'] = $labModel->findAll();
        $html = view('admin/reports/print_labs', $data);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('laporan_laboratorium.pdf', ['Attachment' => 0]);
        exit();
    }

    public function exportExcelLabs()
    {
        $labModel = new LabModel();
        $labs = $labModel->findAll();
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'No')->setCellValue('B1', 'Nama Lab')->setCellValue('C1', 'Kapasitas')->setCellValue('D1', 'Penanggung Jawab');
        $row = 2;
        foreach ($labs as $key => $lab) {
            $sheet->setCellValue('A' . $row, $key + 1);
            $sheet->setCellValue('B' . $row, $lab['nama_lab']);
            $sheet->setCellValue('C' . $row, $lab['kapasitas']);
            $sheet->setCellValue('D' . $row, $lab['penanggung_jawab']);
            $row++;
        }
        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="laporan_laboratorium.xlsx"');
        $writer->save('php://output');
        exit();
    }

    // --- LAPORAN ASET ---
    public function assets()
    {
        $assetModel = new AssetModel();
        $labModel = new LabModel();
        $labId = $this->request->getGet('lab_id');

        $data = [
            'title' => 'Laporan Data Aset',
            'assets'  => $assetModel->getAssetsWithLab($labId),
            'labs'          => $labModel->findAll(), // Ambil semua lab untuk dropdown
            'selectedLabId' => $labId // Kirim ID lab yang dipilih
        ];
        return view('admin/reports/assets', $data);
    }

    public function printAssets()
    {
        $assetModel = new AssetModel();
        $labId = $this->request->getGet('lab_id');
        $data['assets'] = $assetModel->getAssetsWithLab($labId);
        $data['title'] = 'Cetak Laporan Aset';
        return view('admin/reports/print_assets', $data);
    }

    public function exportPdfAssets()
    {
        $assetModel = new AssetModel();
        $labId = $this->request->getGet('lab_id');
        $data['assets'] = $assetModel->getAssetsWithLab($labId);
        $html = view('admin/reports/print_assets', $data);
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();
        $dompdf->stream('laporan_aset.pdf', ['Attachment' => 0]);
        exit();
    }

    public function exportExcelAssets()
    {
        $assetModel = new AssetModel();
        $labId = $this->request->getGet('lab_id');
        $assets = $assetModel->getAssetsWithLab($labId);
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'No')->setCellValue('B1', 'Kode Aset')->setCellValue('C1', 'Nama Aset')->setCellValue('D1', 'Laboratorium')->setCellValue('E1', 'Status');
        $row = 2;
        foreach ($assets as $key => $asset) {
            $sheet->setCellValue('A' . $row, $key + 1);
            $sheet->setCellValue('B' . $row, $asset['kode_aset']);
            $sheet->setCellValue('C' . $row, $asset['nama_aset']);
            $sheet->setCellValue('D' . $row, $asset['nama_lab']);
            $sheet->setCellValue('E' . $row, $asset['status']);
            $row++;
        }
        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="laporan_aset.xlsx"');
        $writer->save('php://output');
        exit();
    }

    // --- LAPORAN PENGGUNA ---
    public function users()
    {
        $userModel = new UserModel();
        $data = [
            'title' => 'Laporan Data Pengguna',
            'users'  => $userModel->where('role', 'user')->findAll()
        ];
        return view('admin/reports/users', $data);
    }

    public function printUsers()
    {
        $userModel = new UserModel();
        $data['users'] = $userModel->where('role', 'user')->findAll();
        $data['title'] = 'Cetak Laporan Pengguna';
        return view('admin/reports/print_users', $data);
    }

    public function exportPdfUsers()
    {
        $userModel = new UserModel();
        $data['users'] = $userModel->where('role', 'user')->findAll();
        $html = view('admin/reports/print_users', $data);
        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('laporan_pengguna.pdf', ['Attachment' => 0]);
        exit();
    }

    public function exportExcelUsers()
    {
        $userModel = new UserModel();
        $users = $userModel->where('role', 'user')->findAll();
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1', 'No')->setCellValue('B1', 'Nama Lengkap')->setCellValue('C1', 'Username')->setCellValue('D1', 'Email')->setCellValue('E1', 'Nomor HP');
        $row = 2;
        foreach ($users as $key => $user) {
            $sheet->setCellValue('A' . $row, $key + 1);
            $sheet->setCellValue('B' . $row, $user['nama_lengkap']);
            $sheet->setCellValue('C' . $row, $user['username']);
            $sheet->setCellValue('D' . $row, $user['email']);
            $sheet->setCellValue('E' . $row, $user['nomor_hp']);
            $row++;
        }
        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="laporan_pengguna.xlsx"');
        $writer->save('php://output');
        exit();
    }
}