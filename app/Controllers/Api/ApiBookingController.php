<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use App\Models\BookingModel;

class ApiBookingController extends ResourceController
{
    public function getEvents()
    {
        $bookingModel = new BookingModel();
        
        // Ambil data dari query parameter jika ada (untuk filter per lab)
        $labId = $this->request->getGet('lab_id');

        // Panggil method yang sudah kita buat sebelumnya di model
        $events = $bookingModel->getApprovedBookingsForCalendar($labId);

        // Kirim response dalam format JSON
        return $this->respond($events);
    }
    /**
     * Mengecek apakah ada jadwal yang bentrok (konflik).
     * Menerima data melalui POST dan mengembalikan response JSON.
     */
    public function checkConflict()
    {
        // Validasi input
        $rules = [
            'lab_ids'       => 'required',
            'waktu_mulai'   => 'required|valid_date',
            'waktu_selesai' => 'required|valid_date'
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        // Ambil data dari request POST
        $labIds          = $this->request->getVar('lab_ids');
        $startTime       = $this->request->getVar('waktu_mulai');
        $endTime         = $this->request->getVar('waktu_selesai');
        $excludeBookingId = $this->request->getVar('exclude_booking_id'); // Untuk halaman edit

        $bookingModel = new BookingModel();

        // Panggil method hasConflict dari model
        $hasConflict = $bookingModel->hasConflict($labIds, $startTime, $endTime, $excludeBookingId);

        // Kirim response dalam format JSON
        return $this->respond([
            'hasConflict' => $hasConflict
        ]);
    }
    public function checkConflictBatch()
    {
        $labIds = $this->request->getVar('lab_ids');
        $dates = $this->request->getVar('dates');

        if (empty($labIds) || empty($dates)) {
            return $this->failValidationErrors('Lab dan tanggal dibutuhkan.');
        }

        $bookingModel = new \App\Models\BookingModel();

        foreach ($dates as $date) {
            // Gunakan metode baru findConflict()
            $conflict = $bookingModel->findConflict($labIds, $date['start'], $date['end']);
            
            // Jika ada konflik, kirim detailnya
            if ($conflict) {
                return $this->respond([
                    'hasConflict'   => true,
                    'conflict_date' => date('d F Y', strtotime($date['start'])),
                    'conflict_details' => [
                        'lab'           => $conflict['nama_lab'],
                        'kegiatan'      => $conflict['judul_kegiatan'],
                        'waktu_mulai'   => date('H:i', strtotime($conflict['waktu_mulai'])),
                        'waktu_selesai' => date('H:i', strtotime($conflict['waktu_selesai'])),
                    ]
                ]);
            }
        }

        return $this->respond(['hasConflict' => false]);
    }
}