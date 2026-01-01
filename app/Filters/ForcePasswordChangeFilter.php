<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class ForcePasswordChangeFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Cek jika pengguna sudah login dan wajib ganti password
        if (session()->get('isLoggedIn') && session()->get('wajib_ganti_password')) {
            
            // Dapatkan path URL saat ini
            $current_path = uri_string();

            // Jika pengguna mencoba mengakses halaman SELAIN halaman ganti password,
            // paksa mereka kembali ke halaman ganti password.
            if ($current_path !== 'change-password') {
                return redirect()->to('/change-password');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}