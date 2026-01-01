<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table            = 'bookings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields = ['event_group_id', 'user_id', 'judul_kegiatan', 'waktu_mulai', 'waktu_selesai', 'status', 'tipe_waktu', 'id_jam_pelajaran', 'tipe_kegiatan', 'catatan_admin', 'surat_peminjaman'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function saveMultiLabBooking($data, $labIds)
    {
        $this->db->transStart();
        $this->insert($data);
        $bookingId = $this->insertID();

        if (!empty($labIds) && is_array($labIds)) {
            $batchData = [];
            foreach ($labIds as $labId) {
                $batchData[] = [
                    'booking_id' => $bookingId,
                    'lab_id'     => $labId
                ];
            }
            $this->db->table('booking_labs')->insertBatch($batchData);
        }

        $this->db->transComplete();
        return $this->db->transStatus();
    }
    
    public function getBookings($filters = [])
    {
        $builder = $this->db->table('bookings');
        $builder->select('bookings.*, users.nama_lengkap as pemesan');
        $builder->select("(SELECT GROUP_CONCAT(labs.nama_lab SEPARATOR ', ') FROM booking_labs JOIN labs ON labs.id = booking_labs.lab_id WHERE booking_labs.booking_id = bookings.id) as labs_booked");
        $builder->join('users', 'users.id = bookings.user_id');

        if (!empty($filters['default_view']) && $filters['default_view'] === true) {
            $builder->groupStart();
            $builder->where('bookings.status', 'pending');
            $builder->orGroupStart();
                $builder->where('bookings.status', 'approved');
                $builder->where('DATE(bookings.waktu_mulai) >=', date('Y-m-d'));
            $builder->groupEnd();
            $builder->groupEnd();
        } else {
            if (!empty($filters['status'])) { $builder->where('bookings.status', $filters['status']); }
            if (!empty($filters['start_date'])) { $builder->where('DATE(bookings.waktu_mulai) >=', $filters['start_date']); }
            if (!empty($filters['end_date'])) { $builder->where('DATE(bookings.waktu_mulai) <=', $filters['end_date']); }

            if (!empty($filters['lab_id'])) {
                // Kita perlu join ke booking_labs untuk bisa memfilter berdasarkan lab_id
                $builder->join('booking_labs', 'booking_labs.booking_id = bookings.id');
                $builder->where('booking_labs.lab_id', $filters['lab_id']);
            }
        }
        
        $builder->orderBy('bookings.waktu_mulai', 'DESC');
        return $builder->get()->getResultArray();
    }

    public function getBookingsByUser($userId)
    {
        $builder = $this->db->table('bookings');
        $builder->select('bookings.*');
        $builder->select("(SELECT GROUP_CONCAT(labs.nama_lab SEPARATOR ', ') FROM booking_labs JOIN labs ON labs.id = booking_labs.lab_id WHERE booking_labs.booking_id = bookings.id) as labs_booked");
        $builder->where('bookings.user_id', $userId);
        $builder->orderBy('bookings.waktu_mulai', 'DESC');
        return $builder->get()->getResultArray();
    }
    
    public function getBookingDetails($id)
    {
        $builder = $this->db->table('bookings');
        $builder->select('bookings.*, users.nama_lengkap as pemesan');
        $builder->join('users', 'users.id = bookings.user_id');
        $builder->where('bookings.id', $id);
        return $builder->get()->getRowArray();
    }

    public function getApprovedBookingsForCalendar($labId = null)
    {
        $builder = $this->db->table('booking_labs');
        $builder->select("CONCAT(labs.nama_lab, ': ', b.judul_kegiatan) as title, b.waktu_mulai as start, b.waktu_selesai as end, labs.color as color, labs.color as backgroundColor, '#FFFFFF' as textColor");
        $builder->join('bookings as b', 'b.id = booking_labs.booking_id');
        $builder->join('labs', 'labs.id = booking_labs.lab_id');
        $builder->where('b.status', 'approved');
        if ($labId) { $builder->where('booking_labs.lab_id', $labId); }
        $builder->where('b.waktu_mulai >=', date('Y-m-d H:i:s', strtotime('-1 month')));
        $builder->where('b.waktu_mulai <=', date('Y-m-d H:i:s', strtotime('+3 months')));
        return $builder->get()->getResult();
    }

    public function hasConflict($labIds, $startTime, $endTime, $excludeBookingId = null)
    {
        if (!is_array($labIds)) { $labIds = [$labIds]; }
        if (empty($labIds)) { return false; }
        
        $builder = $this->db->table('booking_labs');
        $builder->join('bookings', 'bookings.id = booking_labs.booking_id');
        $builder->whereIn('booking_labs.lab_id', $labIds);
        $builder->whereIn('bookings.status', ['approved', 'pending']);
        $builder->where('bookings.waktu_mulai <', $endTime);
        $builder->where('bookings.waktu_selesai >', $startTime);
        if ($excludeBookingId) { $builder->where('bookings.id !=', $excludeBookingId); }
        return $builder->countAllResults() > 0;
    }
    public function findConflict($labIds, $startTime, $endTime, $excludeBookingId = null)
    {
        if (!is_array($labIds)) { $labIds = [$labIds]; }
        if (empty($labIds)) { return null; }
        
        $builder = $this->db->table('booking_labs');
        $builder->select('bookings.judul_kegiatan, labs.nama_lab, bookings.waktu_mulai, bookings.waktu_selesai'); // Pilih data yang kita butuhkan
        $builder->join('bookings', 'bookings.id = booking_labs.booking_id');
        $builder->join('labs', 'labs.id = booking_labs.lab_id'); // Join dengan tabel lab
        $builder->whereIn('booking_labs.lab_id', $labIds);
        $builder->whereIn('bookings.status', ['approved', 'pending']);
        
        // Logika tumpang tindih waktu
        $builder->where('bookings.waktu_mulai <', $endTime);
        $builder->where('bookings.waktu_selesai >', $startTime);

        if ($excludeBookingId) {
            $builder->where('bookings.id !=', $excludeBookingId);
        }
        
        // Ambil baris pertama yang bentrok
        return $builder->get()->getRowArray();
    }

    public function getPendingBookingsCount()
    {
        return $this->where('status', 'pending')->countAllResults();
    }

    /**
     * FUNGSI BARU YANG DITAMBAHKAN
     * Menghitung total peminjaman untuk setiap laboratorium.
     */
    public function getBookingCountsByLab()
    {
        return $this->db->table('booking_labs')
            ->select('labs.nama_lab, COUNT(booking_labs.booking_id) as total_bookings')
            ->join('labs', 'labs.id = booking_labs.lab_id')
            ->groupBy('labs.nama_lab')
            ->orderBy('total_bookings', 'DESC')
            ->get()->getResultArray();
    }
    
    public function getLabsByBookingId($bookingId)
    {
        return $this->db->table('booking_labs')->where('booking_id', $bookingId)->get()->getResultArray();
    }

    public function updateMultiLabBooking($bookingId, $bookingData, $labIds)
    {
        $this->db->transStart();
        $this->update($bookingId, $bookingData);
        $this->db->table('booking_labs')->where('booking_id', $bookingId)->delete();
        if (!empty($labIds) && is_array($labIds)) {
            $batchData = [];
            foreach ($labIds as $labId) {
                $batchData[] = [
                    'booking_id' => $bookingId,
                    'lab_id'     => $labId
                ];
            }
            $this->db->table('booking_labs')->insertBatch($batchData);
        }
        $this->db->transComplete();
        return $this->db->transStatus();
    }

    public function getRecentPendingBookings($limit = 5)
    {
        $builder = $this->db->table('bookings');
        $builder->select('bookings.*, users.nama_lengkap as pemesan');
        $builder->select("(SELECT GROUP_CONCAT(labs.nama_lab SEPARATOR ', ') FROM booking_labs JOIN labs ON labs.id = booking_labs.lab_id WHERE booking_labs.booking_id = bookings.id) as labs_booked");
        $builder->join('users', 'users.id = bookings.user_id');
        $builder->where('bookings.status', 'pending');
        $builder->orderBy('bookings.created_at', 'DESC');
        $builder->limit($limit);
        return $builder->get()->getResultArray();
    }
}