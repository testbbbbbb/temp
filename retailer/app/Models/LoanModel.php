<?php
namespace App\Models;

use CodeIgniter\Model;

class LoanModel extends Model
{
    protected $table = 'loans';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'name', 'email', 'contact', 'pan', 'aadhar',
        'principal_amount', 'no_of_emi',
        'mobile_brand', 'mobile_model', 'imei',
        'license_key', 'status', 'mobile_status',
        'pan_file', 'aadhar_file', 'consent_file','retailer_key'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
}
