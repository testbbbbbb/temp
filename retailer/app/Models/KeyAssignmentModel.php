<?php

namespace App\Models;
use CodeIgniter\Model;

class KeyAssignmentModel extends Model
{
    protected $table = 'key_assignments';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'key_id',
        'assigned_to_id',
        'assigned_to_role',
        'assigned_by_id',
        'assigned_by_role',
        'created_at'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';
}
