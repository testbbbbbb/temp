<?php

namespace App\Controllers;

use App\Models\SuperModel;
use App\Models\ProductKeyModel;
use App\Models\AdminModel;
use App\Models\BillSuperModel;

use CodeIgniter\Controller;

class KeysController extends BaseController
{
    public function index()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $keyModel = new ProductKeyModel();

        // Join with admin and super user tables
        $keys = $keyModel
            ->select('product_keys.*, 
                    su.name as super_name, 
                    a.name as admin_name')
            ->join('super su', 'su.id = product_keys.assigned_to_user_id', 'left')
            ->join('users a', 'a.id = product_keys.assigned_by_admin_id', 'left')
            ->orderBy('product_keys.created_at', 'DESC')
            ->findAll();

        return view('keys/dashboard', [
            'admin_name' => $session->get('admin_name'),
            'keys'       => $keys
        ]);
       
    }

    public function create_key_form()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $superModel = new SuperModel();
        $productKeyModel = new ProductKeyModel();

        $supers = $superModel->where('active_status', 1)->findAll();
         // Loop and attach key counts
        foreach ($supers as &$super) {
            $assignedCount = $productKeyModel
                ->where('assigned_to_user_id', $super['id'])
                ->countAllResults(); // Don't reset query builder

            $usedCount = $productKeyModel
                ->where([
                    'assigned_to_user_id' => $super['id'],
                    'status' => 'used' // or 'used' if you store as 'used'
                ])
                ->countAllResults();

            $super['assigned_keys'] = $assignedCount;
            $super['used_keys'] = $usedCount;
        }

        return view('keys/create_key', [
            'supers' => $supers,
            'admin_name' => $session->get('admin_name')
        ]);
    }

    public function generate_keys()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $assignKeyModel = new ProductKeyModel();

        $superId = $this->request->getPost('super_id');
        $quantity = (int)$this->request->getPost('key_quantity');
        $amount = $this->request->getPost('amount');
        $prefix = strtoupper(substr($this->request->getPost('prefix'), 0, 2));

        if (!$superId || $quantity < 1 || $quantity > 5000 || !$prefix) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid input data.'
            ]);
        }

        $keys = [];
        for ($i = 0; $i < $quantity; $i++) {
            $timestamp = date('YmdHis');
            $rand = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 4));
            $key = $prefix . '' . $timestamp . '' . $rand;

            $keys[] = [
                'license_key'          => $key,
                'amount'               => $amount,
                'assigned_by_admin_id' => $session->get('admin_id'),
                'status'               => 'unused'
            ];
        }

        // Chunk insert for large volume
        $chunks = array_chunk($keys, 1000);
        foreach ($chunks as $chunk) {
            $assignKeyModel->insertBatch($chunk);
        }
        
        $billModel = new BillSuperModel();
        $billModel->insert([
            'amount'     => $amount,
            'total_keys' => $quantity,
            'super_id'   => $superId,
            'admin_id'   => $session->get('admin_id')
        ]);

        // Generate CSV server-side
        $exportDir = WRITEPATH . 'exports/';
        if (!is_dir($exportDir)) {
            mkdir($exportDir, 0777, true);
        }

        $csvPath = WRITEPATH . 'exports/generated_keys_' . time() . '.csv';
        $file = fopen($csvPath, 'w');
        fputcsv($file, ['No', 'License Key']);
        foreach ($keys as $index => $row) {
            fputcsv($file, [$index + 1, $row['license_key']]);
        }
        fclose($file);

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Keys generated successfully!',
            'csv_url' => base_url('download_csv?file=' . basename($csvPath)),
            'keys' => array_column($keys, 'license_key')
        ]);
    }

    public function download_csv()
    {
        $file = $this->request->getGet('file');
        $path = WRITEPATH . 'exports/' . $file;

        if (!file_exists($path)) {
            return redirect()->back()->with('error', 'CSV file not found');
        }

        return $this->response
            ->download($path, null)
            ->setFileName('generated_keys.csv');
    }

    public function assign_keys_to_user()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $assignKeyModel = new ProductKeyModel();

        $userId = $this->request->getPost('assign_user_id');
        $keys = $this->request->getPost('keys'); // Expecting array of license_key strings

        if (!$userId || empty($keys)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid user or keys selected.'
            ]);
        }

        foreach ($keys as $key) {
            $assignKeyModel
                ->where('license_key', $key)
                ->set([
                    'assigned_to_user_id'  => $userId,
                    'status'               => 'assigned',
                    'updated_at'           => date('Y-m-d H:i:s')
                ])
                ->update();
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => count($keys) . ' keys assigned to user successfully.'
        ]);
    }
    
    public function download_all_keys()
    {
        $keyModel = new ProductKeyModel();
        $superModel = new SuperModel();
        $adminModel = new AdminModel();
    
        $keys = $keyModel->findAll();
    
        // Prepare CSV headers
        $filename = 'all_keys_' . date('Ymd_His') . '.csv';
        $filepath = WRITEPATH . 'exports/' . $filename;
    
        $file = fopen($filepath, 'w');
        fputcsv($file, ['License Key', 'Super Name', 'Admin Name', 'Created Date', 'Status']);
    
        foreach ($keys as $key) {
            $superName = $superModel->find($key['assigned_to_user_id'])['name'] ?? 'N/A';
            $adminName = $adminModel->find($key['assigned_by_admin_id'])['name'] ?? 'N/A';
            $createdAt = $key['created_at'] ?? 'N/A';
    
            fputcsv($file, [
                $key['license_key'],
                $superName,
                $adminName,
                $createdAt,
                ucfirst($key['status']),
            ]);
        }
    
        fclose($file);
    
        return $this->response->download($filepath, null)
                              ->setFileName($filename);
    }
}