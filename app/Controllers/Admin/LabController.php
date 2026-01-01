<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\LabModel;

class LabController extends \App\Controllers\Admin\BaseController
{
    protected $labModel;

    public function __construct()
    {
        $this->labModel = new LabModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Manajemen Laboratorium',
            'labs'  => $this->labModel->findAll()
        ];
        return view('admin/labs/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Laboratorium Baru'
        ];
        return view('admin/labs/create', $data);
    }

    public function store()
    {
        $rules = [
            'nama_lab' => 'required|is_unique[labs.nama_lab]',
            'kapasitas' => 'required|numeric',
            'penanggung_jawab' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // PERBAIKAN: Tambahkan 'color' ke data yang disimpan
        $this->labModel->save([
            'nama_lab' => $this->request->getVar('nama_lab'),
            'kapasitas' => $this->request->getVar('kapasitas'),
            'penanggung_jawab' => $this->request->getVar('penanggung_jawab'),
            'deskripsi' => $this->request->getVar('deskripsi'),
            'color' => $this->request->getVar('color')
        ]);

        return redirect()->to('/admin/labs')->with('success', 'Data lab berhasil ditambahkan!');
    }
    
    public function edit($id)
    {
        $data = [
            'title' => 'Edit Data Laboratorium',
            'lab'   => $this->labModel->find($id)
        ];
        if (empty($data['lab'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data Laboratorium tidak ditemukan.');
        }
        return view('admin/labs/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'nama_lab' => "required|is_unique[labs.nama_lab,id,{$id}]",
            'kapasitas' => 'required|numeric',
            'penanggung_jawab' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // PERBAIKAN: Tambahkan 'color' ke data yang diupdate
        $this->labModel->update($id, [
            'nama_lab' => $this->request->getVar('nama_lab'),
            'kapasitas' => $this->request->getVar('kapasitas'),
            'penanggung_jawab' => $this->request->getVar('penanggung_jawab'),
            'deskripsi' => $this->request->getVar('deskripsi'),
            'color' => $this->request->getVar('color')
        ]);
        
        return redirect()->to('/admin/labs')->with('success', 'Data lab berhasil diupdate!');
    }

    public function delete($id)
    {
        $this->labModel->delete($id);
        return redirect()->to('/admin/labs')->with('success', 'Data lab berhasil dihapus!');
    }
}