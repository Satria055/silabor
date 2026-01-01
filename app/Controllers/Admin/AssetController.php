<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AssetModel;
use App\Models\LabModel;

class AssetController extends \App\Controllers\Admin\BaseController
{
    protected $assetModel;
    protected $labModel;

    public function __construct()
    {
        $this->assetModel = new AssetModel();
        $this->labModel = new LabModel();
    }

    // Menampilkan daftar semua aset
    public function index()
    {
        // Ambil lab_id dari URL query string (?lab_id=...)
        $labId = $this->request->getGet('lab_id');

        // Panggil metode model dengan filter (jika ada)
        $assets = $this->assetModel->getAssetsWithLab($labId);
        
        // Ambil semua data lab untuk ditampilkan di dropdown filter
        $labs = $this->labModel->findAll();

        $data = [
            'title'         => 'Manajemen Aset',
            'assets'        => $assets,
            'labs'          => $labs,
            'selectedLabId' => $labId // Kirim ID lab yang dipilih ke view
        ];
        return view('admin/assets/index', $data);
    }

    // Menampilkan form tambah aset
    public function create()
    {
        $data = [
            'title' => 'Tambah Aset Baru',
            'labs'  => $this->labModel->findAll() // Untuk dropdown pilihan lab
        ];
        return view('admin/assets/create', $data);
    }

    // Menyimpan data aset baru
    public function store()
    {
        // Aturan validasi
        $rules = [
            'lab_id'      => 'required',
            'kode_aset'   => 'required|is_unique[assets.kode_aset]',
            'nama_aset'   => 'required',
            'status'      => 'required',
            'foto_dokumen' => 'max_size[foto_dokumen,2048]|ext_in[foto_dokumen,jpg,jpeg,png,pdf,doc,docx]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('foto_dokumen');
        $fileName = '';
        if ($file->isValid() && !$file->hasMoved()) {
            $fileName = $file->getRandomName();
            $file->move('uploads/assets', $fileName);
        }

        $this->assetModel->save([
            'lab_id'       => $this->request->getVar('lab_id'),
            'kode_aset'    => $this->request->getVar('kode_aset'),
            'nama_aset'    => $this->request->getVar('nama_aset'),
            'spesifikasi'  => $this->request->getVar('spesifikasi'),
            'status'       => $this->request->getVar('status'),
            'foto_dokumen' => $fileName
        ]);

        return redirect()->to('/admin/assets')->with('success', 'Data aset berhasil ditambahkan!');
    }

    // Menampilkan form edit aset
    public function edit($id)
    {
        $data = [
            'title' => 'Edit Data Aset',
            'asset' => $this->assetModel->find($id),
            'labs'  => $this->labModel->findAll()
        ];
        return view('admin/assets/edit', $data);
    }

    // Mengupdate data aset
    public function update($id)
    {
        $asset = $this->assetModel->find($id);

        $file = $this->request->getFile('foto_dokumen');
        $fileName = $asset['foto_dokumen']; // Gunakan file lama sebagai default

        if ($file->isValid() && !$file->hasMoved()) {
            // Hapus file lama jika ada file baru yang diupload
            if ($asset['foto_dokumen'] && file_exists('uploads/assets/' . $asset['foto_dokumen'])) {
                unlink('uploads/assets/' . $asset['foto_dokumen']);
            }
            $fileName = $file->getRandomName();
            $file->move('uploads/assets', $fileName);
        }

        $this->assetModel->update($id, [
            'lab_id'       => $this->request->getVar('lab_id'),
            'kode_aset'    => $this->request->getVar('kode_aset'),
            'nama_aset'    => $this->request->getVar('nama_aset'),
            'spesifikasi'  => $this->request->getVar('spesifikasi'),
            'status'       => $this->request->getVar('status'),
            'foto_dokumen' => $fileName
        ]);

        return redirect()->to('/admin/assets')->with('success', 'Data aset berhasil diupdate!');
    }
    
    // Menghapus data aset
    public function delete($id)
    {
        $asset = $this->assetModel->find($id);
        
        // Hapus file terkait jika ada
        if ($asset['foto_dokumen'] && file_exists('uploads/assets/' . $asset['foto_dokumen'])) {
            unlink('uploads/assets/' . $asset['foto_dokumen']);
        }
        
        $this->assetModel->delete($id);
        return redirect()->to('/admin/assets')->with('success', 'Data aset berhasil dihapus!');
    }
}