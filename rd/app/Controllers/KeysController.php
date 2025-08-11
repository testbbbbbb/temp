<?php

namespace App\Controllers;

use App\Models\RdModel;
use App\Models\RetailerModel;
use App\Models\ProductKeyModel;
use App\Models\AdminModel;
use App\Models\BillSuperModel;
use App\Models\KeyAssignmentModel;


use App\Models\SuperModel;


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

        $productKeyModel = new ProductKeyModel();
        $keyAssignModel = new KeyAssignmentModel();
        $rdModel = new RdModel();
        $retailerModel = new RetailerModel();
        $uid = 'rd_' . $session->get('admin_id');
     
        $retailers = $retailerModel->where('create_user_id', $uid)->where('active_status', 1)->findAll();
        
        foreach ($retailers as &$retailer) {
            $retailer['assigned_keys'] = $productKeyModel->where('retailer_user_id', $retailer['id'])->where('status', 'assigned')->countAllResults(false);
            $productKeyModel->resetQuery();
            $retailer['used_keys'] = $productKeyModel->where('retailer_user_id', $retailer['id'])->where('status', 'used')->countAllResults();
        }
        
  
        $totalPurchased = $productKeyModel->where('rd_user_id', $session->get('admin_id'))->countAllResults();
    
        // Total assigned keys (excluding NULL assignment)
        $total_used = $productKeyModel->where('rd_user_id', $session->get('admin_id'))->where('status', 'used')->countAllResults();
        

        $totalAssigned = $productKeyModel->where('rd_user_id', $session->get('admin_id'))->where('assign_to_user_type', 'retailer')->countAllResults();
    
        $balanceKeys = $totalPurchased - $totalAssigned;
        if($balanceKeys < 0){
            $balanceKeys = 0;
        }
    
        return view('keys/create_key', [
            'admin_name' => $session->get('admin_name'),
            'total_purchased'=> $totalPurchased,
            'total_assigned' => $totalAssigned,
            'total_used'     => $total_used,
            'balance_keys'   => $balanceKeys,
            'retailers'      => $retailers
        ]);
    }

    public function download_all_keys()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        
        $KeyAssignmentModel = new KeyAssignmentModel();
        $productKeyModel = new ProductKeyModel();
        $superModel = new SuperModel();
        $rdModel = new RdModel();
        $retailerModel = new RetailerModel();
    
        // $keys = $productKeyModel
        //     ->where('assigned_to_user_id', $session->get('admin_id'))->findAll();
            
        $uid = 'rd_' . $session->get('admin_id');
        // $db = \Config\Database::connect();
        // $builder = $db->table('product_keys pk');
        // $builder->select('pk.*'); 
        // $builder->join('key_assignments ka', 'ka.key_id = pk.id');
        // $builder->where('ka.assigned_to_id', $session->get('admin_id'));
        // $builder->where('ka.assigned_to_role', 'rd');
        // $builder->where('pk.rd_user_id', $session->get('admin_id'));
        // $builder->where('pk.status', 'assigned');
        $keys = $productKeyModel->where('rd_user_id', $session->get('admin_id'))->findAll();
        // echo "<pre>";
        // print_r($keys);
        
        // return 1;
    
        // Prepare CSV headers
        $filename = 'rd_assigned_keys_' . date('Ymd_His') . '.csv';
        $filepath = WRITEPATH . 'exports/' . $filename;
    
        $file = fopen($filepath, 'w');
        fputcsv($file, ['License Key', 'Retalier Name', 'Status']);
    
        foreach ($keys as $key) {
         
            $assignment = $KeyAssignmentModel->where('key_id', $key['id'])->first();
            $assignedToId = $assignment['assigned_to_id'] ?? 'N/A';
            $assignedToRole = $assignment['assigned_to_role'] ?? 'N/A';
            // if($assignedToRole == "rd"){
            //     $superName = $rdModel->find($assignedToId)['name'] ?? 'N/A';
            // }else{
            if($key['retailer_user_id'] != null){
                $superName = $retailerModel->find($key['retailer_user_id'])['name'] ?? 'N/A';
            }else{
                $superName = 'N/A';
            }
            // }
            $createdAt = $key['created_at'] ?? 'N/A';
    
            fputcsv($file, [
                $key['license_key'],
                $superName,
                // $assignedToRole,
                // $createdAt,
                ucfirst($key['status']),
            ]);
        }
    
        fclose($file);
    
        return $this->response->download($filepath, null)->setFileName($filename);
    }
    
    public function assign_keys_to_user()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        
        
        $adminid = $session->get('admin_id');
        $user_id = $this->request->getPost('user_id');         // If RD is selected
        $user_role = $this->request->getPost('user_role'); // If Retailer is selected
        $qty = (int) $this->request->getPost('keys');
        
        
        $productKeyModel = new ProductKeyModel();
        $keyAssignModel = new KeyAssignmentModel();
        
        // Get unused, unassigned keys of current super user
        // $availableKeys = $productKeyModel
        //     ->where('assigned_to_user_id', $adminid)
        //     ->where('status', 'assigned')
        //     ->where('assign_to_user_type', null)
        //     ->limit($qty)
        //     ->findAll();
        // $db = \Config\Database::connect();
        // $builder = $db->table('product_keys pk');
        // $builder->select('pk.*'); 
        // $builder->join('key_assignments ka', 'ka.key_id = pk.id');
        // $builder->where('ka.assigned_to_id', $session->get('admin_id'));
        // $builder->where('ka.assigned_to_role', 'rd');
        // $builder->where('pk.assign_to_user_type', 'rd');
        // $builder->where('pk.status', 'assigned');
        $availableKeys =  $productKeyModel->where('rd_user_id', $adminid)->where('retailer_user_id', null)->where('status', 'assigned')->limit($qty)->findAll();
            
        if (count($availableKeys) < $qty) {
            return $this->response->setJSON([
                'error' => true,
                'message' => 'Not enough unassigned keys available.'
            ]);
        }
    
        $assignments = [];
        $keyUpdates = [];
        
        foreach ($availableKeys as $key) {
            $assignments[] = [
                'key_id' => $key['id'],
                'assigned_to_id' => $user_id,
                'assigned_to_role' => 'retailer',
                'assigned_by_id' => $adminid,
                'assigned_by_role' => 'rd',
                'created_at' => date('Y-m-d H:i:s')
            ];
    
            $keyUpdates[] = [
                'id' => $key['id'],
                'assign_to_user_type' => $user_role,
                'retailer_user_id' => $user_id,
                'updated_at' => date('Y-m-d H:i:s')
            ];
        }
        
        // Insert into key_assignments table
        $keyAssignModel->insertBatch($assignments);
    
        // Update product_keys
        $productKeyModel->updateBatch($keyUpdates, 'id');
    
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Keys assigned successfully.'
        ]);
    }
}