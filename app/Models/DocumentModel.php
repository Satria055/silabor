<?php

namespace App\Models;

use CodeIgniter\Model;

class DocumentModel extends Model
{
    protected $table            = 'documents';
    protected $primaryKey       = 'id';
    protected $allowedFields    = [
        'title', 'description', 'file_path', 'file_size', 'file_type'
    ];
    protected $useTimestamps    = true;
}