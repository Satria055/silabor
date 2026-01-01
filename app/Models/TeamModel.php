<?php

namespace App\Models;

use CodeIgniter\Model;

class TeamModel extends Model
{
    protected $table            = 'teams';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'name', 'position', 'photo', 'facebook_url', 'whatsapp_url', 
        'instagram_url', 'linkedin_url', 'order_no'
    ];
    protected $useTimestamps    = true;
}