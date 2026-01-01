<?php

namespace App\Controllers;

use App\Models\SliderModel;
use App\Models\FrontendSettingModel;
use App\Models\GalleryModel;
use App\Models\TeamModel;
use App\Models\LabModel;
use App\Models\DocumentModel;
use App\Models\ServiceModel;
use App\Models\ArticleModel;

class Home extends BaseController
{
    public function index(): string
    {
        $sliderModel = new SliderModel();
        $settingModel = new FrontendSettingModel();
        $serviceModel = new ServiceModel(); // Inisialisasi model baru

        $settings = $settingModel->findAll();

        $data = [
            'title'    => 'Selamat Datang',
            'hero'     => $sliderModel->find(1),
            'settings' => array_column($settings, 'setting_value', 'setting_key'),
            'services' => $serviceModel->orderBy('order_no', 'ASC')->findAll(), // Ambil data layanan
        ];
        
        return view('home', $data);
    }

    public function tataTertib()
    {
        $settingModel = new FrontendSettingModel();
        $data['title'] = 'Tata Tertib';
        $data['content'] = $settingModel->find('tata_tertib_content')['setting_value'] ?? 'Konten belum diatur.';
        return view('pages/tata_tertib', $data);
    }

    public function galeri()
    {
        $galleryModel = new GalleryModel();
        $data['title'] = 'Galeri Fasilitas';
        $data['galleries'] = $galleryModel->orderBy('order_no', 'ASC')->findAll();
        return view('pages/galeri', $data);
    }

    public function tim()
    {
        $teamModel = new TeamModel();
        $data['title'] = 'Tim Laboratorium';
        $data['teams'] = $teamModel->orderBy('order_no', 'ASC')->findAll();
        return view('pages/tim', $data);
    }

    public function jadwal()
    {
        $labModel = new LabModel();
        $data = [
            'title' => 'Jadwal Pemakaian',
            'labs' => $labModel->findAll() // Kirim daftar lab ke view
        ];
        return view('pages/jadwal', $data);
    }
    public function unduh()
    {
        $docModel = new DocumentModel();
        $data['title'] = 'Pusat Unduhan';
        $data['documents'] = $docModel->findAll();
        return view('pages/unduh', $data);
    }
    // Metode untuk menampilkan daftar semua artikel
    public function beritaIndex()
    {
        $articleModel = new ArticleModel();
        $data = [
            'title'    => 'Berita & Pengumuman',
            'articles' => $articleModel->select('articles.*, users.nama_lengkap as author')
                                       ->join('users', 'users.id = articles.user_id')
                                       ->where('status', 'published')
                                       ->orderBy('articles.created_at', 'DESC')
                                       ->paginate(6, 'articles'), // Menampilkan 5 artikel per halaman
            'pager'    => $articleModel->pager,
        ];

        return view('pages/berita_index', $data);
    }

    // Metode untuk menampilkan satu artikel detail
    public function beritaDetail($slug)
    {
        $articleModel = new ArticleModel();
        $article = $articleModel->select('articles.*, users.nama_lengkap as author')
                                ->join('users', 'users.id = articles.user_id')
                                ->where('slug', $slug)
                                ->where('status', 'published')
                                ->first();

        if (!$article) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Artikel tidak ditemukan.');
        }

        $data = [
            'title'   => $article['title'],
            'article' => $article,
        ];

        return view('pages/berita_detail', $data);
    }
}