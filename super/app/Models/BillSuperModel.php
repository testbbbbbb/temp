<?php

namespace App\Models;

use CodeIgniter\Model;

class BillSuperModel extends Model
{
    protected $table = 'bill_super';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'amount',
        'total_keys',
        'super_id',
        'admin_id',
        'created_at'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';
}
