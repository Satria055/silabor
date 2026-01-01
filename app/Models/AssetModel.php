<?php

namespace App\Models;

use CodeIgniter\Model;

class AssetModel extends Model
{
    protected $table            = 'assets';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['lab_id', 'kode_aset', 'nama_aset', 'spesifikasi', 'foto_dokumen', 'status'];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAssetsWithLab($labId = null)
    {
        $builder = $this->db->table('assets')
            ->select('assets.*, labs.nama_lab')
            ->join('labs', 'labs.id = assets.lab_id');

        // Jika ada filter labId, tambahkan kondisi WHERE
        if ($labId) {
            $builder->where('assets.lab_id', $labId);
        }

        return $builder->get()->getResultArray();
    }

    public function getAssetStatusCounts()
    {
        return $this->db->table('assets')
            ->select('status, COUNT(id) as total')
            ->groupBy('status')
            ->get()->getResultArray();
    }
}