<?php

namespace App\Models;

use CodeIgniter\Model;

class SuperModel extends Model
{
    protected $table = 'super'; // Table name

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'name',
        'mobile',
        'panno',
        'email',
        'password',
        'business_name',
        'business_address',
        'city',
        'state',
        'admin_name',
        'admin_id',
        'active_status'
    ];

    protected $useTimestamps = true; // Enables created_at & updated_at

    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
