<?php

namespace App\Controllers;
use App\Models\ProductKeyModel;
use App\Models\SuperModel;
use App\Models\RdModel;
use App\Models\RetailerModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        $productKeyModel = new ProductKeyModel();

        $soldCount = $productKeyModel->countAllResults(); // All generated keys
        $usedCount = $productKeyModel->where('status', 'used')->countAllResults();
        $superKey = $productKeyModel->where('assigned_to_user_id IS NOT', null)->where('status', 'assigned')->countAllResults();
        $rdKey = $productKeyModel->where('rd_user_id IS NOT', null)->where('status', 'assigned')->countAllResults();
        $retailerkey = $productKeyModel->where('retailer_user_id IS NOT', null)->where('status', 'assigned')->countAllResults();


        $unassignedKeys = $soldCount - $superKey;


        $superModel = new SuperModel();
        $superCount    = $superModel->where('active_status', 1)->countAllResults();
        $rdrModel = new RdModel();
        $rdCount       = $rdrModel->where('active_status', 1)->countAllResults();
        $retaileModel = new RetailerModel();
        $retailerCount = $retaileModel->where('active_status', 1)->countAllResults();

        return view('admin/dashboard', [
            'admin_name' => $session->get('admin_name'),
            'keys_sold' => $soldCount,
            'keys_used' => $usedCount,
            'rd_user' => $rdCount,
            'retailers' => $retailerCount,
            'usedKeys' => $usedCount,
            'assignedKeys' => $superKey,
            'unassignedKeys' => $unassignedKeys,
            'superCount'     => $superCount,
            'rdCount'        => $rdCount,
            'retailerCount'  => $retailerCount,
            'rdKey' => $rdKey,
            'retailerkey' => $retailerkey,
            'superKey' => $superKey
        ]);
    }

    
    public function admin_list(){
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        $adminModel = new \App\Models\AdminModel();
        // $admins = $adminModel->where('active_status', 1)->findAll(); // Fetch all admins = 1
        $admins = $adminModel->findAll();

        return view('admin/admin_list', [
            'admin_name' => $session->get('admin_name'),
            'admins' => $admins
        ]);
    }

    public function key_generation_stats()
    {
        $productKeyModel = new ProductKeyModel();

        // Daily (Last 7 days)
        $daily = $productKeyModel->select("DATE(created_at) as date, COUNT(*) as total")
            ->groupBy("DATE(created_at)")
            ->orderBy("DATE(created_at)", 'DESC')
            ->limit(7)
            ->findAll();

        // Weekly (Last 4 weeks)
        $weekly = $productKeyModel->select("WEEK(created_at) as week, COUNT(*) as total")
            ->groupBy("WEEK(created_at)")
            ->orderBy("WEEK(created_at)", 'DESC')
            ->limit(4)
            ->findAll();

        // Monthly (Last 6 months)
        $monthly = $productKeyModel->select("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total")
            ->groupBy("month")
            ->orderBy("month", 'DESC')
            ->limit(6)
            ->findAll();

        return $this->response->setJSON([
            'daily' => array_reverse($daily),
            'weekly' => array_reverse($weekly),
            'monthly' => array_reverse($monthly),
        ]);
    }
}
