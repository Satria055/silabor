<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends \App\Controllers\Admin\BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // Menampilkan daftar semua pengguna dengan role 'user'
    public function index()
    {
        $data = [
            'title' => 'Manajemen Pengguna',
            // Ambil data pengguna dengan role 'user'
            'users' => $this->userModel->where('role', 'user')->findAll(),
            // Ambil data admin dengan role 'admin'
            'admins' => $this->userModel->where('role', 'admin')->findAll()
        ];
        return view('admin/users/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Pengguna Baru'
        ];
        return view('admin/users/create', $data);
    }

/**
 * FUNGSI BARU: Menyimpan data pengguna baru dari form.
 */
    public function store()
    {
        $rules = [
            'nama_lengkap' => 'required|min_length[3]',
            'username'     => 'required|min_length[3]|is_unique[users.username]',
            'email'        => 'required|valid_email|is_unique[users.email]',
            'nomor_hp'     => 'required|numeric',
            'password'     => 'required|min_length[6]',
            'passconf'     => 'required|matches[password]',
            'role'         => 'required|in_list[admin,user]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->save([
            'nama_lengkap' => $this->request->getVar('nama_lengkap'),
            'username'     => $this->request->getVar('username'),
            'email'        => $this->request->getVar('email'),
            'nomor_hp'     => $this->request->getVar('nomor_hp'),
            'password'     => $this->request->getVar('password'),
            'role'         => $this->request->getVar('role')
        ]);

        return redirect()->to('/admin/users')->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Data Pengguna',
            'user'  => $this->userModel->find($id)
        ];

        if (empty($data['user'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Pengguna tidak ditemukan.');
        }

        return view('admin/users/edit', $data);
    }
    public function update($id)
    {
        $rules = [
            'nama_lengkap' => 'required',
            'nomor_hp'     => 'required|numeric',
            'role'         => 'required|in_list[admin,user]',
            'photo'        => 'max_size[photo,2048]|ext_in[photo,jpg,png,jpeg]' // Validasi foto
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if ($id == session()->get('user_id') && $this->request->getVar('role') !== 'admin') {
            return redirect()->back()->withInput()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        $user = $this->userModel->find($id);
        $fileName = $user['photo'];
        $filePhoto = $this->request->getFile('photo');

        if ($filePhoto->isValid() && !$filePhoto->hasMoved()) {
            if ($user['photo'] && $user['photo'] != 'undraw_profile.svg' && file_exists('uploads/profile/' . $user['photo'])) {
                unlink('uploads/profile/' . $user['photo']);
            }
            $fileName = $filePhoto->getRandomName();
            $filePhoto->move('uploads/profile', $fileName);
        }

        $this->userModel->update($id, [
            'nama_lengkap' => $this->request->getVar('nama_lengkap'),
            'nomor_hp'     => $this->request->getVar('nomor_hp'),
            'role'         => $this->request->getVar('role'),
            'photo'        => $fileName
        ]);

        return redirect()->to('/admin/users')->with('success', 'Data pengguna berhasil diupdate.');
    }

    // Menghapus data pengguna
    public function delete($id)
    {
        // Pencegahan agar admin tidak bisa menghapus akunnya sendiri
        if ($id == session()->get('user_id')) {
            return redirect()->to('/admin/users')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $this->userModel->delete($id);
        return redirect()->to('/admin/users')->with('success', 'Data pengguna berhasil dihapus!');
    }

    public function resetPasswordByAdmin($id)
    {
        $newPassword = substr(bin2hex(random_bytes(10)), 0, 8);

        $this->userModel->update($id, [
            'password' => $newPassword,
            'wajib_ganti_password' => true // Ini harus 'true'
        ]);

        return redirect()->to('/admin/users')->with('success', 'Password pengguna telah direset. Password sementara: <strong>' . $newPassword . '</strong>');
    }
}