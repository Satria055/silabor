<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\LabModel;
use App\Models\UserModel;
use App\Models\JamPelajaranModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $bookingModel = new BookingModel();
        $data = [
            'title' => 'Dashboard Saya',
            'my_bookings' => $bookingModel->getBookingsByUser(session()->get('user_id')),
            'pending_bookings_count' => $bookingModel->getPendingBookingsCount()
        ];
        return view('user/dashboard', $data);
    }

    public function createBooking()
    {
        $labModel = new LabModel();
        $jamModel = new JamPelajaranModel();
        $bookingModel = new BookingModel();

        $data = [
            'title' => 'Buat Peminjaman Baru',
            'labs' => $labModel->findAll(),
            'jam_pelajaran' => $jamModel->orderBy('waktu_mulai', 'ASC')->findAll(),
            'pending_bookings_count' => $bookingModel->getPendingBookingsCount()
        ];
        return view('user/create_booking', $data);
    }

    public function storeBooking()
    {
        // Aturan validasi dasar
        $rules = [
            'judul_kegiatan' => 'required',
            'lab_ids'        => 'required',
            'tipe_kegiatan'  => 'required',
            'metode_waktu'   => 'required',
        ];

        if ($this->request->getPost('tipe_kegiatan') === 'khusus') {
            $rules['surat_peminjaman'] = 'uploaded[surat_peminjaman]|max_size[surat_peminjaman,2048]|ext_in[surat_peminjaman,pdf,doc,docx]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Proses upload file (jika ada) sekali saja di awal
        $namaFile = null;
        $fileSurat = $this->request->getFile('surat_peminjaman');
        if ($fileSurat && $fileSurat->isValid() && !$fileSurat->hasMoved()) {
            $namaFile = $fileSurat->getRandomName();
            $fileSurat->move('uploads/surat_peminjaman', $namaFile);
        }

        // Ambil data umum
        $bookingData = [
            'user_id'          => session()->get('user_id'),
            'judul_kegiatan'   => $this->request->getVar('judul_kegiatan'),
            'tipe_kegiatan'    => $this->request->getVar('tipe_kegiatan'),
            'surat_peminjaman' => $namaFile,
            'status'           => 'pending',
            'tipe_waktu'       => $this->request->getVar('metode_waktu'),
            'event_group_id'   => uniqid('evt_', true) // Buat ID unik untuk grup acara ini
        ];

        $labIds = $this->request->getVar('lab_ids');
        $metode = $this->request->getVar('metode_waktu');
        $bookingModel = new \App\Models\BookingModel();

        if ($metode === 'jam_pelajaran') {
            $jamModel = new \App\Models\JamPelajaranModel();
            $jam = $jamModel->find($this->request->getVar('sesi_jam_id'));
            $date = $this->request->getVar('start_date');

            $bookingData['id_jam_pelajaran'] = $this->request->getVar('sesi_jam_id');
            $bookingData['waktu_mulai']   = $date . ' ' . $jam['waktu_mulai'];
            $bookingData['waktu_selesai'] = $date . ' ' . $jam['waktu_selesai'];

            // Cek konflik untuk satu hari ini
            if ($bookingModel->hasConflict($labIds, $bookingData['waktu_mulai'], $bookingData['waktu_selesai'])) {
                return redirect()->back()->withInput()->with('error', 'Jadwal yang Anda pilih bentrok dengan pemesanan lain.');
            }

            // Simpan satu pemesanan
            $bookingModel->saveMultiLabBooking($bookingData, $labIds);

        } else { // Metode Manual (bisa multi-hari)
            $startDateStr = $this->request->getVar('start_date');
            $endDateStr = $this->request->getVar('end_date') ?: $startDateStr;
            $startTime = $this->request->getVar('start_time');
            $endTime = $this->request->getVar('end_time');

            $startDate = new \DateTime($startDateStr);
            $endDate = new \DateTime($endDateStr);
            $period = new \DatePeriod($startDate, new \DateInterval('P1D'), $endDate->modify('+1 day'));

            // Tahap 1: Validasi semua hari sebelum menyimpan apapun
            foreach ($period as $date) {
                $waktuMulai = $date->format('Y-m-d') . ' ' . $startTime;
                $waktuSelesai = $date->format('Y-m-d') . ' ' . $endTime;
                if ($bookingModel->hasConflict($labIds, $waktuMulai, $waktuSelesai)) {
                    return redirect()->back()->withInput()->with('error', 'Jadwal bentrok pada tanggal ' . $date->format('d-m-Y'));
                }
            }
            
            // Tahap 2: Jika semua valid, simpan satu per satu
            foreach ($period as $date) {
                $bookingData['waktu_mulai']   = $date->format('Y-m-d') . ' ' . $startTime;
                $bookingData['waktu_selesai'] = $date->format('Y-m-d') . ' ' . $endTime;
                $bookingModel->saveMultiLabBooking($bookingData, $labIds);
            }
        }

        return redirect()->to('/dashboard')->with('success', 'Peminjaman berhasil diajukan.');
    }

    public function profile()
    {
        $userModel = new UserModel();
        $bookingModel = new BookingModel();
        $userId = session()->get('user_id');
        
        $data = [
            'title' => 'Profil Saya',
            'user'  => $userModel->find($userId),
            'pending_bookings_count' => $bookingModel->getPendingBookingsCount() 
        ];
        return view('user/profile', $data);
    }

    public function updateProfile()
    {
        $userModel = new UserModel();
        $userId = session()->get('user_id');
        $user = $userModel->find($userId);
        $rules = [
            'nama_lengkap' => 'required',
            'nomor_hp'     => 'required|numeric',
            'photo'        => 'max_size[photo,2048]|ext_in[photo,jpg,png,jpeg]'
        ];
        if ($this->request->getVar('password')) {
            $rules['password'] = 'required|min_length[6]';
            $rules['passconf'] = 'required|matches[password]';
        }
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $fileName = $user['photo'];
        $filePhoto = $this->request->getFile('photo');
        if ($filePhoto->isValid() && !$filePhoto->hasMoved()) {
            if ($user['photo'] && $user['photo'] != 'default.svg' && file_exists('uploads/profile/' . $user['photo'])) {
                unlink('uploads/profile/' . $user['photo']);
            }
            $fileName = $filePhoto->getRandomName();
            $filePhoto->move('uploads/profile', $fileName);
        }
        $dataToUpdate = [
            'nama_lengkap' => $this->request->getVar('nama_lengkap'),
            'nomor_hp'     => $this->request->getVar('nomor_hp'),
            'photo'        => $fileName
        ];
        if ($this->request->getVar('password')) {
            // DIPERBAIKI: Lakukan hashing pada password baru
            $dataToUpdate['password'] = password_hash($this->request->getVar('password'), PASSWORD_DEFAULT);
        }
        $userModel->update($userId, $dataToUpdate);
        session()->set('nama_lengkap', $dataToUpdate['nama_lengkap']);
        session()->set('photo', $dataToUpdate['photo']);
        return redirect()->to('/profile')->with('success', 'Profil berhasil diperbarui.');
    }

    public function changePassword()
    {
        $bookingModel = new BookingModel(); // Tambahkan ini
        $data = [
            'title' => 'Ganti Password',
            'pending_bookings_count' => $bookingModel->getPendingBookingsCount() // Tambahkan ini
        ];
        return view('user/change_password', $data);
    }

    public function processChangePassword()
    {
        $rules = [
            'password' => 'required|min_length[6]',
            'passconf' => 'required|matches[password]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $userModel = new UserModel();
        $userId = session()->get('user_id');
        $userModel->update($userId, [
            // DIPERBAIKI: Lakukan hashing pada password baru
            'password' => password_hash($this->request->getVar('password'), PASSWORD_DEFAULT),
            'wajib_ganti_password' => false
        ]);
        session()->set('wajib_ganti_password', false);
        return redirect()->to('/dashboard')->with('success', 'Password Anda telah berhasil diperbarui!');
    }
}