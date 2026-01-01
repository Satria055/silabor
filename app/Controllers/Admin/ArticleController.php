<?php

namespace App\Controllers\Admin;

use App\Models\ArticleModel;

class ArticleController extends \App\Controllers\Admin\BaseController
{
    protected $articleModel;

    public function __construct()
    {
        $this->articleModel = new ArticleModel();
        helper('url');
    }

    // Menampilkan daftar semua artikel
    public function index()
    {
        $data = [
            'title'    => 'Manajemen Artikel',
            'articles' => $this->articleModel->select('articles.*, users.nama_lengkap as author')
                                             ->join('users', 'users.id = articles.user_id')
                                             ->orderBy('articles.created_at', 'DESC')
                                             ->findAll(),
        ];
        return view('admin/articles/index', $data);
    }

    // Menampilkan form untuk membuat artikel baru
    public function create()
    {
        $data['title'] = 'Tulis Artikel Baru';
        return view('admin/articles/create', $data);
    }

    // Menyimpan artikel baru ke database
    public function store()
    {
        $rules = [
            'title'     => 'required|min_length[3]',
            'content'   => 'required',
            'status'    => 'required|in_list[published,draft]',
            'thumbnail' => 'max_size[thumbnail,2048]|ext_in[thumbnail,jpg,jpeg,png,gif]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Siapkan data untuk disimpan
        $data = [
            'user_id' => session()->get('user_id'), // Ambil ID admin yang sedang login
            'title'   => $this->request->getPost('title'),
            'content' => $this->request->getPost('content'),
            'status'  => $this->request->getPost('status'),
            'slug'    => url_title($this->request->getPost('title'), '-', true),
        ];

        // Proses upload thumbnail jika ada
        $file = $this->request->getFile('thumbnail');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move('uploads/thumbnails', $newName);
            $data['thumbnail'] = $newName;
        }

        $this->articleModel->save($data);
        return redirect()->to('/admin/articles')->with('success', 'Artikel berhasil disimpan.');
    }

    // Menampilkan form untuk mengedit artikel
    public function edit($id)
    {
        $data = [
            'title'   => 'Edit Artikel',
            'article' => $this->articleModel->find($id),
        ];
        if (empty($data['article'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Artikel tidak ditemukan.');
        }
        return view('admin/articles/edit', $data);
    }

    // Mengupdate artikel di database
    public function update($id)
    {
        $rules = [
            'title'     => 'required|min_length[3]',
            'content'   => 'required',
            'status'    => 'required|in_list[published,draft]',
            'thumbnail' => 'max_size[thumbnail,2048]|ext_in[thumbnail,jpg,jpeg,png,gif]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Siapkan data untuk diupdate
        $data = [
            'user_id' => session()->get('user_id'),
            'title'   => $this->request->getPost('title'),
            'content' => $this->request->getPost('content'),
            'status'  => $this->request->getPost('status'),
            'slug'    => url_title($this->request->getPost('title'), '-', true),
        ];

        // Proses upload thumbnail jika ada yang baru
        $file = $this->request->getFile('thumbnail');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Hapus thumbnail lama jika ada
            $oldArticle = $this->articleModel->find($id);
            if ($oldArticle['thumbnail'] && file_exists('uploads/thumbnails/' . $oldArticle['thumbnail'])) {
                unlink('uploads/thumbnails/' . $oldArticle['thumbnail']);
            }
            $newName = $file->getRandomName();
            $file->move('uploads/thumbnails', $newName);
            $data['thumbnail'] = $newName;
        }

        $this->articleModel->update($id, $data);
        return redirect()->to('/admin/articles')->with('success', 'Artikel berhasil diperbarui.');
    }

    // Menghapus artikel
    public function delete($id)
    {
        // Hapus file thumbnail terkait
        $article = $this->articleModel->find($id);
        if ($article && $article['thumbnail'] && file_exists('uploads/thumbnails/' . $article['thumbnail'])) {
            unlink('uploads/thumbnails/' . $article['thumbnail']);
        }

        $this->articleModel->delete($id);
        return redirect()->to('/admin/articles')->with('success', 'Artikel berhasil dihapus.');
    }
    // TAMBAHKAN METODE BARU INI
    public function uploadImage()
    {
        $validationRules = [
            'file' => 'uploaded[file]|max_size[file,2048]|ext_in[file,jpg,jpeg,png,gif]',
        ];

        if (!$this->validate($validationRules)) {
            // Jika validasi gagal, kirim response error
            return $this->response->setStatusCode(400)->setJSON(['error' => $this->validator->getErrors()]);
        }

        $img = $this->request->getFile('file');

        if (!$img->hasMoved()) {
            $newName = $img->getRandomName();
            // Pindahkan file ke folder public/uploads/articles
            $img->move('uploads/articles', $newName); 

            // Kirim response JSON yang dibutuhkan oleh TinyMCE
            return $this->response->setJSON(['location' => base_url('uploads/articles/' . $newName)]);
        }

        return $this->response->setStatusCode(500)->setJSON(['error' => 'Gagal memindahkan file.']);
    }
}