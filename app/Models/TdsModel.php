<?php

namespace App\Models;

use CodeIgniter\Model;

class TdsModel extends Model
{
    protected $table = 'tbl_tds';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'nilai_tds',
        'status',
        'created_at',
    ];
    protected $useTimestamps = false;
}
