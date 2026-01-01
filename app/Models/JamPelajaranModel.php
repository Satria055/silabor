<?php

namespace App\Models;

use CodeIgniter\Model;

class JamPelajaranModel extends Model
{
    protected $table            = 'jam_pelajaran';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['nama_jam', 'waktu_mulai', 'waktu_selesai', 'keterangan'];
    protected $useTimestamps    = true;
}