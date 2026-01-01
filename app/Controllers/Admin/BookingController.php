<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\LabModel;
use App\Models\UserModel;
use App\Models\JamPelajaranModel;

class BookingController extends \App\Controllers\Admin\BaseController
{
    protected $bookingModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
    }

    public function index()
    {
        $status = $this->request->getGet('status');
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');

        if (empty($status) && empty($startDate) && empty($endDate)) {
            $filters = ['default_view' => true];
        } else {
            $filters = [
                'default_view' => false,
                'status'     => $status,
                'start_date' => $startDate,
                'end_date'   => $endDate
            ];
        }
        
        $bookings = $this->bookingModel->getBookings($filters);

        // Kelompokkan semua booking berdasarkan event_group_id
        $groupedBookings = [];
        foreach ($bookings as $booking) {
            $groupId = !empty($booking['event_group_id']) ? $booking['event_group_id'] : 'single_' . $booking['id'];
            $groupedBookings[$groupId][] = $booking;
        }

        // --- LOGIKA BARU: Pisahkan grup pending dari lainnya ---
        $pendingGroups = [];
        $otherBookings = [];

        foreach ($groupedBookings as $groupId => $bookingsInGroup) {
            $isMultiDayGroup = (count($bookingsInGroup) > 1 && strpos($groupId, 'single_') !== 0);
            $hasPending = false;
            if ($isMultiDayGroup) {
                foreach($bookingsInGroup as $b) { if($b['status'] === 'pending') $hasPending = true; }
            }

            // Jika ini adalah grup multi-hari & punya item pending, masukkan ke $pendingGroups
            if ($isMultiDayGroup && $hasPending) {
                $pendingGroups[$groupId] = $bookingsInGroup;
            } else {
                // Jika tidak, masukkan ke $otherBookings untuk ditampilkan di tabel
                $otherBookings[$groupId] = $bookingsInGroup;
            }
        }
        // --- AKHIR LOGIKA BARU ---

        $data = [
            'title'         => 'Manajemen Peminjaman',
            'pendingGroups' => $pendingGroups, // Data untuk panel baru
            'otherBookings' => $otherBookings, // Data untuk tabel
            'filters'       => $filters
        ];

        return view('admin/bookings/index', $data);
    }

    public function create()
    {
        $labModel = new LabModel();
        $userModel = new UserModel();
        $jamModel = new JamPelajaranModel();

        $data = [
            'title' => 'Tambah Peminjaman Baru',
            'labs'  => $labModel->findAll(),
            'users' => $userModel->where('role', 'user')->findAll(),
            'jam_pelajaran' => $jamModel->orderBy('waktu_mulai', 'ASC')->findAll()
        ];
        return view('admin/bookings/create', $data);
    }

    public function store()
    {
        // Aturan validasi
        $rules = [
            'user_id'        => 'required',
            'lab_ids'        => 'required',
            'judul_kegiatan' => 'required',
            'tipe_kegiatan'  => 'required',
            'metode_waktu'   => 'required',
        ];

        if ($this->request->getPost('tipe_kegiatan') === 'khusus') {
            $rules['surat_peminjaman'] = 'uploaded[surat_peminjaman]|max_size[surat_peminjaman,2048]|ext_in[surat_peminjaman,pdf,jpg,png,jpeg,doc,docx]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Proses upload file (jika ada)
        $namaFile = null;
        $fileSurat = $this->request->getFile('surat_peminjaman');
        if ($fileSurat && $fileSurat->isValid() && !$fileSurat->hasMoved()) {
            $namaFile = $fileSurat->getRandomName();
            $fileSurat->move('uploads/surat_peminjaman', $namaFile);
        }

        // Siapkan data umum, perhatikan user_id diambil dari form
        $bookingData = [
            'user_id'          => $this->request->getVar('user_id'),
            'judul_kegiatan'   => $this->request->getVar('judul_kegiatan'),
            'tipe_kegiatan'    => $this->request->getVar('tipe_kegiatan'),
            'surat_peminjaman' => $namaFile,
            'status'           => 'approved', // Peminjaman dari admin langsung disetujui
            'tipe_waktu'       => $this->request->getVar('metode_waktu'),
            'event_group_id'   => uniqid('evt_', true) // Buat ID unik untuk grup acara ini
        ];

        $labIds = $this->request->getVar('lab_ids');
        $metode = $this->request->getVar('metode_waktu');

        if ($metode === 'jam_pelajaran') {
            $jamModel = new \App\Models\JamPelajaranModel();
            $jam = $jamModel->find($this->request->getVar('sesi_jam_id'));
            $date = $this->request->getVar('start_date');

            $bookingData['id_jam_pelajaran'] = $this->request->getVar('sesi_jam_id');
            $bookingData['waktu_mulai']   = $date . ' ' . $jam['waktu_mulai'];
            $bookingData['waktu_selesai'] = $date . ' ' . $jam['waktu_selesai'];

            // Cek konflik untuk satu hari ini
            if ($this->bookingModel->hasConflict($labIds, $bookingData['waktu_mulai'], $bookingData['waktu_selesai'])) {
                return redirect()->back()->withInput()->with('error', 'Jadwal yang dipilih bentrok dengan peminjaman lain.');
            }

            // Simpan satu pemesanan
            $this->bookingModel->saveMultiLabBooking($bookingData, $labIds);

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
                if ($this->bookingModel->hasConflict($labIds, $waktuMulai, $waktuSelesai)) {
                    return redirect()->back()->withInput()->with('error', 'Jadwal bentrok pada tanggal ' . $date->format('d-m-Y'));
                }
            }
            
            // Tahap 2: Jika semua valid, simpan satu per satu
            foreach ($period as $date) {
                $bookingData['waktu_mulai']   = $date->format('Y-m-d') . ' ' . $startTime;
                $bookingData['waktu_selesai'] = $date->format('Y-m-d') . ' ' . $endTime;
                $this->bookingModel->saveMultiLabBooking($bookingData, $labIds);
            }
        }

        return redirect()->to('/admin/bookings')->with('success', 'Peminjaman baru berhasil ditambahkan dan disetujui.');
    }

    public function edit($id)
    {
        $booking = $this->bookingModel->getBookingDetails($id);
        if (!$booking) {
            return redirect()->to('/admin/bookings')->with('error', 'Peminjaman tidak ditemukan.');
        }
        if (!in_array($booking['status'], ['pending', 'approved'])) {
            return redirect()->to('/admin/bookings')->with('error', 'Hanya peminjaman dengan status pending atau approved yang bisa diedit.');
        }
        
        $labModel = new LabModel();

        $data = [
            'title'           => 'Edit Peminjaman',
            'booking'         => $booking,
            'labs'            => $labModel->findAll(),
            'booked_lab_ids'  => array_column($this->bookingModel->getLabsByBookingId($id), 'lab_id')
        ];
        return view('admin/bookings/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'lab_ids'        => 'required',
            'judul_kegiatan' => 'required',
            'waktu_mulai'    => 'required',
            'waktu_selesai'  => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $labIds = $this->request->getVar('lab_ids');
        $startTime = $this->request->getVar('waktu_mulai');
        $endTime = $this->request->getVar('waktu_selesai');

        if ($this->bookingModel->hasConflict($labIds, $startTime, $endTime, $id)) {
            return redirect()->back()->withInput()->with('error', 'Jadwal yang dipilih bentrok dengan peminjaman lain.');
        }

        $dataToUpdate = [
            'judul_kegiatan' => $this->request->getVar('judul_kegiatan'),
            'waktu_mulai'    => $startTime,
            'waktu_selesai'  => $endTime,
        ];
        
        if ($this->bookingModel->updateMultiLabBooking($id, $dataToUpdate, $labIds)) {
            return redirect()->to('/admin/bookings')->with('success', 'Data peminjaman berhasil diupdate.');
        } else {
            return redirect()->to('/admin/bookings')->with('error', 'Gagal mengupdate data peminjaman.');
        }
    }

    public function approve($id)
    {
        $booking = $this->bookingModel->find($id);
        if (!$booking) {
            return redirect()->to('/admin/bookings')->with('error', 'Booking tidak ditemukan.');
        }

        $labs = $this->bookingModel->getLabsByBookingId($id);
        $labIds = array_column($labs, 'lab_id');

        if ($this->bookingModel->hasConflict($labIds, $booking['waktu_mulai'], $booking['waktu_selesai'], $id)) {
            return redirect()->to('/admin/bookings')->with('error', 'Gagal menyetujui. Jadwal bentrok dengan peminjaman lain yang sudah disetujui.');
        }

        $this->bookingModel->update($id, ['status' => 'approved', 'catatan_admin' => null]);
        return redirect()->to('/admin/bookings')->with('success', 'Peminjaman berhasil disetujui.');
    }

    public function reject($id)
    {
        $catatan = $this->request->getPost('catatan_admin');
        $this->bookingModel->update($id, [
            'status' => 'rejected',
            'catatan_admin' => $catatan
        ]);
        return redirect()->to('/admin/bookings')->with('success', 'Peminjaman telah ditolak.');
    }

    public function cancel($id)
    {
        $booking = $this->bookingModel->find($id);
        if ($booking && $booking['status'] === 'approved') {
            $this->bookingModel->update($id, ['status' => 'canceled']);
            return redirect()->to('/admin/bookings')->with('success', 'Peminjaman berhasil dibatalkan.');
        }
        return redirect()->to('/admin/bookings')->with('error', 'Aksi tidak valid.');
    }
    public function delete($id)
    {
        $booking = $this->bookingModel->find($id);
        if ($booking) {
            $this->bookingModel->delete($id);
            return redirect()->to('/admin/bookings')->with('success', 'Data peminjaman berhasil dihapus secara permanen.');
        } else {
            return redirect()->to('/admin/bookings')->with('error', 'Data peminjaman tidak ditemukan.');
        }
    }
    public function deleteMultiple()
    {
        $ids = $this->request->getPost('booking_ids');

        if (!empty($ids) && is_array($ids)) {
            $deleted = $this->bookingModel->delete($ids);
            return redirect()->to('/admin/bookings')->with('success', $deleted . ' data peminjaman berhasil dihapus.');
        }

        return redirect()->to('/admin/bookings')->with('error', 'Tidak ada data yang dipilih untuk dihapus.');
    }
    public function approveGroup($groupId)
    {
        // Cek apakah ini benar-benar sebuah grup
        if (strpos($groupId, 'single_') === 0) {
            return redirect()->to('/admin/bookings')->with('error', 'Aksi tidak valid untuk peminjaman tunggal.');
        }

        // Ambil semua booking dalam grup yang masih pending
        $bookingsInGroup = $this->bookingModel->where('event_group_id', $groupId)
                                            ->where('status', 'pending')
                                            ->findAll();

        if (empty($bookingsInGroup)) {
            return redirect()->to('/admin/bookings')->with('error', 'Grup peminjaman tidak ditemukan atau sudah diproses.');
        }

        // Lakukan pengecekan konflik sekali lagi untuk semua booking dalam grup (sebagai pengaman)
        foreach ($bookingsInGroup as $booking) {
            $labs = $this->bookingModel->getLabsByBookingId($booking['id']);
            $labIds = array_column($labs, 'lab_id');
            if ($this->bookingModel->hasConflict($labIds, $booking['waktu_mulai'], $booking['waktu_selesai'], $booking['id'])) {
                $conflictDate = date('d F Y', strtotime($booking['waktu_mulai']));
                return redirect()->to('/admin/bookings')->with('error', "Gagal menyetujui. Salah satu jadwal (tanggal {$conflictDate}) dalam grup bentrok dengan peminjaman lain.");
            }
        }

        // Jika semua aman, update status semua booking dalam grup menjadi 'approved'
        $this->bookingModel->where('event_group_id', $groupId)
                        ->set(['status' => 'approved', 'catatan_admin' => null])
                        ->update();

        return redirect()->to('/admin/bookings')->with('success', 'Seluruh rangkaian peminjaman berhasil disetujui.');
    }
    public function rejectGroup($groupId)
    {
        $catatan = $this->request->getPost('catatan_admin');
        
        // Update semua booking dalam grup yang statusnya pending
        $this->bookingModel->where('event_group_id', $groupId)
                        ->where('status', 'pending')
                        ->set(['status' => 'rejected', 'catatan_admin' => $catatan])
                        ->update();

        return redirect()->to('/admin/bookings')->with('success', 'Seluruh rangkaian peminjaman telah ditolak.');
    }
}