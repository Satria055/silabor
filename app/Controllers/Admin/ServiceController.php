<?php

namespace App\Controllers\Admin;

use App\Models\ServiceModel;

class ServiceController extends \App\Controllers\Admin\BaseController
{
    protected $serviceModel;

    public function __construct()
    {
        $this->serviceModel = new ServiceModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Manajemen Layanan',
            'services' => $this->serviceModel->orderBy('order_no', 'ASC')->findAll(),
        ];
        return view('admin/services/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Tambah Layanan Baru';
        return view('admin/services/create', $data);
    }

    public function store()
    {
        $rules = [
            'icon'  => 'required',
            'title' => 'required|min_length[3]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->serviceModel->save($this->request->getPost());
        return redirect()->to('/admin/services')->with('success', 'Layanan baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title'   => 'Edit Layanan',
            'service' => $this->serviceModel->find($id),
        ];
        return view('admin/services/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'icon'  => 'required',
            'title' => 'required|min_length[3]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->serviceModel->update($id, $this->request->getPost());
        return redirect()->to('/admin/services')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->serviceModel->delete($id);
        return redirect()->to('/admin/services')->with('success', 'Layanan berhasil dihapus.');
    }
}