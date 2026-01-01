<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        // Jika sudah login sbg admin, redirect ke dashboard
        if (session()->get('isLoggedIn') && session()->get('role') === 'admin') {
            return redirect()->to('/admin/dashboard');
        }
        return view('admin/auth/login');
    }

    public function processLogin()
    {
        $users = new UserModel();
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');
        $user = $users->where('username', $username)->where('role', 'admin')->first();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $ses_data = [
                    'user_id'       => $user['id'],
                    'username'      => $user['username'],
                    'nama_lengkap'  => $user['nama_lengkap'],
                    'role'          => $user['role'],
                    'photo'         => $user['photo'],
                    'isLoggedIn'    => TRUE
                ];
                session()->set($ses_data);
                return redirect()->to('/admin/dashboard');
            } else {
                session()->setFlashdata('error', 'Password Salah');
                return redirect()->to('/secure-admin-login');
            }
        } else {
            session()->setFlashdata('error', 'Akun admin tidak ditemukan');
            return redirect()->to('/secure-admin-login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/secure-admin-login');
    }
}