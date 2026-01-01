<?php

namespace App\Models;

use CodeIgniter\Model;

class FrontendSettingModel extends Model
{
    protected $table            = 'frontend_settings';
    protected $primaryKey       = 'setting_key';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['setting_key', 'setting_value'];
}