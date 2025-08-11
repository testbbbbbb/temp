<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductKeyModel extends Model
{
    protected $table      = 'product_keys';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'license_key',
        'amount',
        'assigned_to_user_id',
        'assigned_by_admin_id',
        'assign_to_user_type',
        'retailer_user_id',
        'rd_user_id',
        'created_at',
        'status'
    ];

    protected $useTimestamps = true; // auto-manage created_at
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at'; // no updated_at column
}
