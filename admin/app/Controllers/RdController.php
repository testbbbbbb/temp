<?php

namespace App\Controllers;
use App\Models\RdModel;
use App\Models\ProductKeyModel;
use CodeIgniter\Controller;

class RdController extends Controller
{
    public function index()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $rdModel = new RdModel();
        $productKeyModel = new ProductKeyModel();
        $rds = $rdModel->findAll();
        
        foreach ($rds as $key => $rd) {
            $assignedCount = $productKeyModel
                ->where('rd_user_id', $rd['id'])
                ->where('status', 'assigned')
                ->countAllResults(); // Don't reset builder

            $usedCount = $productKeyModel
                ->where('rd_user_id', $rd['id'])
                ->where('status', 'used')
                ->countAllResults();

            $rds[$key]['assigned_keys'] = $assignedCount;
            $rds[$key]['used_keys'] = $usedCount;
        }

        return view('rd/rd_list', [
            'admin_name' => $session->get('admin_name'),
            'rds' => $rds
        ]);
    }
    
    public function rd_list()
    {
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $rdModel = new RdModel();
        $productKeyModel = new ProductKeyModel();
        $rds = $rdModel->findAll();
        
        foreach ($rds as $key => $rd) {
            $assignedCount = $productKeyModel
                ->where('rd_user_id', $rd['id'])
                ->where('status', 'assigned')
                ->countAllResults(); // Don't reset builder
                
            $productKeyModel->resetQuery();
                
            $usedCount = $productKeyModel
                ->where('rd_user_id', $rd['id'])
                ->where('status', 'used')
                ->countAllResults();
            // echo $productKeyModel->db->getLastQuery();
            // return 1;
            $rds[$key]['assigned_keys'] = $assignedCount;
            $rds[$key]['used_keys'] = $usedCount;
        }

        return view('rd/rd_list', [
            'admin_name' => $session->get('admin_name'),
            'rds' => $rds
        ]);
    }
}
