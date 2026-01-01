<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\AssetModel;
use App\Models\UserModel;
use App\Models\LabModel;

class DashboardController extends \App\Controllers\Admin\BaseController
{
    public function index()
    {
        $bookingModel = new BookingModel();
        $assetModel = new AssetModel();
        $userModel = new UserModel();
        $labModel = new LabModel();

        $totalBookings = $bookingModel->where('status !=', 'pending')->countAllResults();
        $totalAssets = $assetModel->countAll();
        $totalUsers = $userModel->where('role', 'user')->countAllResults(); // Hanya hitung role 'user'
        $totalLabs = $labModel->countAll();

        // --- Data untuk Chart Penggunaan Lab (Bar Chart) ---
        $labUsageData = $bookingModel->getBookingCountsByLab();
        $labNames = [];
        $bookingCounts = [];
        foreach ($labUsageData as $row) {
            $labNames[] = $row['nama_lab'];
            $bookingCounts[] = $row['total_bookings'];
        }

        // --- Data untuk Chart Status Aset (Pie Chart) ---
        $assetStatusData = $assetModel->getAssetStatusCounts();
        $statusLabels = [];
        $statusCounts = [];
        foreach ($assetStatusData as $row) {
            $statusLabels[] = ucfirst($row['status']); // Jadi 'Baik', 'Rusak', dll.
            $statusCounts[] = $row['total'];
        }

        $data = [
            'title'              => 'Admin Dashboard Utama',
            'totalBookings'      => $totalBookings,
            'totalAssets'        => $totalAssets,
            'totalUsers'         => $totalUsers,
            'totalLabs'          => $totalLabs,
            'labNames'           => json_encode($labNames),
            'bookingCounts'      => json_encode($bookingCounts),
            'assetStatusLabels'  => json_encode($statusLabels),
            'assetStatusCounts'  => json_encode($statusCounts)
        ];

        return view('admin/dashboard/index', $data);
    }

    /**
     * //FUNGSI BARU: Menampilkan halaman profil untuk admin.
     */
    public function profile()
    {
        $userModel = new \App\Models\UserModel();
        $userId = session()->get('user_id');

        $data = [
            'title' => 'Profil Saya',
            'user'  => $userModel->find($userId)
        ];
        // Karena controller ini extends Admin\BaseController,
        // data notifikasi sudah otomatis tersedia.
        return view('admin/profile', $data);
    }

    /**
     * FUNGSI BARU: Memproses update profil admin.
     */
    public function updateProfile()
    {
        // Logika ini sama persis dengan yang ada di DashboardController utama,
        // hanya redirect-nya yang berbeda.
        $userModel = new \App\Models\UserModel();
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
            $dataToUpdate['password'] = password_hash($this->request->getVar('password'), PASSWORD_DEFAULT);
        }
        $userModel->update($userId, $dataToUpdate);
        session()->set('nama_lengkap', $dataToUpdate['nama_lengkap']);
        session()->set('photo', $dataToUpdate['photo']);
        
        // Redirect kembali ke halaman profil admin
        return redirect()->to('/admin/profile')->with('success', 'Profil berhasil diperbarui.');
    }
}