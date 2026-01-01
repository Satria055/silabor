<?php

namespace App\Controllers\Admin;

use App\Models\DocumentModel;

class DocumentController extends \App\Controllers\Admin\BaseController
{
    public function index()
    {
        $docModel = new DocumentModel();
        $data = [
            'title'     => 'Manajemen Unduhan',
            'documents' => $docModel->findAll()
        ];
        return view('admin/documents/index', $data);
    }

    public function create()
    {
        $data['title'] = 'Unggah Dokumen Baru';
        return view('admin/documents/create', $data);
    }

    public function store()
    {
        $validationRules = [
            'title' => 'required|min_length[3]',
            'document_file' => [
                'label' => 'Document File',
                'rules' => 'uploaded[document_file]'
                    . '|max_size[document_file,5120]' // Maksimal 5MB
                    . '|ext_in[document_file,pdf,doc,docx,png,jpg,jpeg]'
            ],
        ];
    
        if (! $this->validate($validationRules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
    
        $docModel = new \App\Models\DocumentModel();
        $file = $this->request->getFile('document_file');
        
        $originalName = $file->getName();
        $file->move('uploads/documents', $originalName);
        $fileName = $file->getName();
    
        // =======================================================
        // PERBAIKAN DI SINI: Gunakan getClientMimeType()
        // =======================================================
        $fileType = $file->getClientMimeType(); // Mengambil tipe dari browser, bukan dari server
    
        $docModel->save([
            'title'       => $this->request->getVar('title'),
            'description' => $this->request->getVar('description'),
            'file_path'   => $fileName,
            'file_size'   => $file->getSize('kb'),
            'file_type'   => $fileType
        ]);
    
        return redirect()->to('/admin/documents')->with('success', 'Dokumen berhasil diunggah.');
    }

    public function delete($id)
    {
        $docModel = new DocumentModel();
        $doc = $docModel->find($id);
        if ($doc['file_path'] && file_exists('uploads/documents/' . $doc['file_path'])) {
            unlink('uploads/documents/' . $doc['file_path']);
        }
        $docModel->delete($id);
        return redirect()->to('/admin/documents')->with('success', 'Dokumen berhasil dihapus.');
    }
}