<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function processLogin()
    {
        $users = new UserModel();
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');

        // ==== PERBAIKAN DI BARIS INI ====
        $user = $users->where('username', $username)->first();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                // Buat session data terlebih dahulu
                $ses_data = [
                    'user_id'       => $user['id'],
                    'username'      => $user['username'],
                    'nama_lengkap'  => $user['nama_lengkap'],
                    'role'          => $user['role'],
                    'photo'         => $user['photo'],
                    'isLoggedIn'    => TRUE,
                    'wajib_ganti_password' => (bool) $user['wajib_ganti_password'] 
                ];
                session()->set($ses_data);

                if ($user['wajib_ganti_password']) {
                    return redirect()->to('/change-password');
                }
                
                return redirect()->to('/dashboard');
            } else {
                session()->setFlashdata('error', 'Password Salah');
                return redirect()->to('/login');
            }
        } else {
            session()->setFlashdata('error', 'Username tidak ditemukan');
            return redirect()->to('/login');
        }
    }

    public function register()
    {
        return view('auth/register');
    }

    public function processRegister()
    {
        $rules = [
            'nama_lengkap' => 'required|min_length[3]',
            'username'     => 'required|min_length[3]|is_unique[users.username]',
            'email'        => 'required|valid_email|is_unique[users.email]',
            'nomor_hp'     => 'required|numeric',
            'password'     => 'required|min_length[6]',
            'passconf'     => 'required|matches[password]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $users = new UserModel();
        $users->save([
            'nama_lengkap' => $this->request->getVar('nama_lengkap'),
            'username'     => $this->request->getVar('username'),
            'email'        => $this->request->getVar('email'),
            'nomor_hp'     => $this->request->getVar('nomor_hp'),
            'password'     => $this->request->getVar('password'),
            'role'         => 'user'
        ]);

        session()->setFlashdata('success', 'Registrasi berhasil! Silakan login.');
        return redirect()->to('/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}