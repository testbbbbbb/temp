<?php

namespace App\Controllers;
use App\Models\RetailerModel;
use App\Models\ProductKeyModel;
use CodeIgniter\Controller;

class RetailerController extends Controller
{
    public function index()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $retailerModel = new RetailerModel();
        $retailers = $retailerModel->findAll();

        return view('retailer/retailer_list', [
            'admin_name' => $session->get('admin_name'),
            'retailers' => $retailers
        ]);
    }
    
    public function retailer_list()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $retailerModel = new RetailerModel();
        $productKeyModel = new ProductKeyModel();
        
        $retailers = $retailerModel->findAll();
        
        foreach ($retailers as $key => $retailer) {
            $assignedCount = $productKeyModel
                ->where('retailer_user_id', $retailer['id'])
                ->where('status', 'assigned')
                ->countAllResults(); // Don't reset builder
                
            $productKeyModel->resetQuery();
                
            $usedCount = $productKeyModel
                ->where('retailer_user_id', $retailer['id'])
                ->where('status', 'used')
                ->countAllResults();
            // echo $productKeyModel->db->getLastQuery();
            // return 1;
            $retailers[$key]['assigned_keys'] = $assignedCount;
            $retailers[$key]['used_keys'] = $usedCount;
        }

        return view('retailer/retailer_list', [
            'admin_name' => $session->get('admin_name'),
            'retailers' => $retailers
        ]);
    }
}
