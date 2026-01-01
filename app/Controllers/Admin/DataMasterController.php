<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\JamPelajaranModel;

class DataMasterController extends \App\Controllers\Admin\BaseController
{
    // --- MANAJEMEN JAM PELAJARAN ---
    public function jamPelajaran()
    {
        $jamModel = new JamPelajaranModel();
        $data = [
            'title' => 'Manajemen Jam Pelajaran',
            'jam_pelajaran' => $jamModel->findAll()
        ];
        return view('admin/datamaster/jam_pelajaran_index', $data);
    }

    public function createJamPelajaran()
    {
        $data['title'] = 'Tambah Jam Pelajaran Baru';
        return view('admin/datamaster/jam_pelajaran_create', $data);
    }

    public function storeJamPelajaran()
    {
        $jamModel = new JamPelajaranModel();
        $jamModel->save($this->request->getPost());
        return redirect()->to('/admin/datamaster/jam-pelajaran')->with('success', 'Data jam pelajaran berhasil ditambahkan.');
    }

    public function editJamPelajaran($id)
    {
        $jamModel = new JamPelajaranModel();
        $data = [
            'title' => 'Edit Jam Pelajaran',
            'jam'   => $jamModel->find($id)
        ];
        return view('admin/datamaster/jam_pelajaran_edit', $data);
    }

    public function updateJamPelajaran($id)
    {
        $jamModel = new JamPelajaranModel();
        $jamModel->update($id, $this->request->getPost());
        return redirect()->to('/admin/datamaster/jam-pelajaran')->with('success', 'Data jam pelajaran berhasil diupdate.');
    }

    public function deleteJamPelajaran($id)
    {
        $jamModel = new JamPelajaranModel();
        $jamModel->delete($id);
        return redirect()->to('/admin/datamaster/jam-pelajaran')->with('success', 'Data jam pelajaran berhasil dihapus.');
    }
}