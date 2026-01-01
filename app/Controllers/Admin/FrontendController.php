<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\SliderModel;
use App\Models\FrontendSettingModel;
use App\Models\GalleryModel;
use App\Models\TeamModel;

class FrontendController extends \App\Controllers\Admin\BaseController
{
    // --- MANAJEMEN SLIDER ---
    public function sliders()
    {
        $sliderModel = new SliderModel();
        $data = [
            'title'   => 'Manajemen Slider',
            'sliders' => $sliderModel->orderBy('order_no', 'ASC')->findAll()
        ];
        return redirect()->to('/admin/frontend/sliders/edit/1');
    }
    
    /**
     * FUNGSI BARU: Menampilkan form edit untuk slide.
     */
    public function editSlider($id)
    {
        $sliderModel = new SliderModel();
        $data = [
            'title'  => 'Edit Slide',
            'slider' => $sliderModel->find($id)
        ];
        if (empty($data['slider'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Slide tidak ditemukan.');
        }
        return view('admin/frontend/edit_slider', $data);
    }

    /**
     * FUNGSI BARU: Memproses update data slide.
     */
    public function updateSlider($id)
    {
        $sliderModel = new SliderModel();
        $oldSlider = $sliderModel->find($id);

        $file = $this->request->getFile('image');
        $fileName = $oldSlider['image'];

        if ($file->isValid() && !$file->hasMoved()) {
            if ($oldSlider['image'] && file_exists('uploads/sliders/' . $oldSlider['image'])) {
                unlink('uploads/sliders/' . $oldSlider['image']);
            }
            $fileName = $file->getRandomName();
            $file->move('uploads/sliders', $fileName);
        }

        $sliderModel->update($id, [
            'title'    => $this->request->getVar('title'),
            'subtitle' => $this->request->getVar('subtitle'),
            'image'    => $fileName
            // 'status' kita hapus dari sini
        ]);

        return redirect()->to('/admin/frontend/sliders/edit/1')->with('success', 'Hero Section berhasil diupdate.');
    }
    
    // --- MANAJEMEN KONTEN TEKS ---
    public function settings()
    {
        $settingModel = new FrontendSettingModel();
        $settings = $settingModel->findAll();
        
        // Ubah array menjadi format yang lebih mudah diakses di view
        $data['settings'] = array_column($settings, 'setting_value', 'setting_key');
        $data['title'] = 'Pengaturan Konten Halaman Depan';
        
        return view('admin/frontend/settings', $data);
    }

    public function updateSettings()
    {
        $settingModel = new FrontendSettingModel();
        $settings = $this->request->getPost();

        foreach($settings as $key => $value) {
            $settingModel->save([
                'setting_key' => $key,
                'setting_value' => $value
            ]);
        }
        
        return redirect()->to('/admin/frontend/settings')->with('success', 'Pengaturan berhasil diperbarui.');
    }

    public function galleries()
{
    $galleryModel = new GalleryModel();
    $data = [
        'title'     => 'Manajemen Galeri',
        'galleries' => $galleryModel->orderBy('order_no', 'ASC')->findAll()
    ];
    return view('admin/frontend/galleries', $data);
}

public function createGallery()
{
    $data['title'] = 'Tambah Foto Galeri';
    return view('admin/frontend/create_gallery', $data);
}

public function storeGallery()
{
    $file = $this->request->getFile('image');
    $fileName = $file->getRandomName();
    $file->move('uploads/gallery', $fileName);

    $galleryModel = new GalleryModel();
    $galleryModel->save([
        'title' => $this->request->getVar('title'),
        'image' => $fileName
    ]);
    return redirect()->to('/admin/frontend/galleries')->with('success', 'Foto baru berhasil ditambahkan.');
}

public function deleteGallery($id)
{
    $galleryModel = new GalleryModel();
    $gallery = $galleryModel->find($id);
    if ($gallery['image'] && file_exists('uploads/gallery/' . $gallery['image'])) {
        unlink('uploads/gallery/' . $gallery['image']);
    }
    $galleryModel->delete($id);
    return redirect()->to('/admin/frontend/galleries')->with('success', 'Foto berhasil dihapus.');
}

// --- MANAJEMEN TIM ---
public function teams()
{
    $teamModel = new TeamModel();
    $data = [
        'title' => 'Manajemen Tim',
        'teams' => $teamModel->orderBy('order_no', 'ASC')->findAll()
    ];
    return view('admin/frontend/teams', $data);
}

public function createTeam()
{
    $data['title'] = 'Tambah Anggota Tim';
    return view('admin/frontend/create_team', $data);
}

public function storeTeam()
{
    $file = $this->request->getFile('photo');
    $fileName = $file->getRandomName();
    $file->move('uploads/teams', $fileName);

    $teamModel = new TeamModel();
    $teamModel->save($this->request->getPost());
    $teamModel->update($teamModel->getInsertID(), ['photo' => $fileName]);

    return redirect()->to('/admin/frontend/teams')->with('success', 'Anggota tim berhasil ditambahkan.');
}

public function editTeam($id)
{
    $teamModel = new TeamModel();
    $data = [
        'title' => 'Edit Anggota Tim',
        'team' => $teamModel->find($id)
    ];
    return view('admin/frontend/edit_team', $data);
}

public function updateTeam($id)
{
    $teamModel = new TeamModel();
    $oldTeam = $teamModel->find($id);
    $fileName = $oldTeam['photo'];

    $file = $this->request->getFile('photo');
    if ($file->isValid() && !$file->hasMoved()) {
        if ($oldTeam['photo'] && file_exists('uploads/teams/' . $oldTeam['photo'])) {
            unlink('uploads/teams/' . $oldTeam['photo']);
        }
        $fileName = $file->getRandomName();
        $file->move('uploads/teams', $fileName);
    }

    $teamModel->update($id, $this->request->getPost());
    $teamModel->update($id, ['photo' => $fileName]);

    return redirect()->to('/admin/frontend/teams')->with('success', 'Data anggota tim berhasil diupdate.');
}

public function deleteTeam($id)
{
    $teamModel = new TeamModel();
    $team = $teamModel->find($id);
    if ($team['photo'] && file_exists('uploads/teams/' . $team['photo'])) {
        unlink('uploads/teams/' . $team['photo']);
    }
    $teamModel->delete($id);
    return redirect()->to('/admin/frontend/teams')->with('success', 'Anggota tim berhasil dihapus.');
}

}