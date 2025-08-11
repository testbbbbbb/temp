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
        $uid = 'rd_' . $session->get('admin_id');
        


        $totalPurchased = $productKeyModel->where('rd_user_id', $session->get('admin_id'))->countAllResults();
    
  
        $total_used = $productKeyModel->where('rd_user_id', $session->get('admin_id'))->where('status', 'used')->countAllResults();
        
        $totalAssigned = $productKeyModel->where('rd_user_id', $session->get('admin_id'))->where('assign_to_user_type', 'retailer')->countAllResults();
        
        $unassignedKeys = $totalPurchased - $totalAssigned;
        if($unassignedKeys < 0){
            $unassignedKeys = 0;
        }
        
        
        $retaileModel = new RetailerModel();
        $retailerCount = $retaileModel->where('create_user_id', $uid)->where('active_status', 1)->countAllResults();

        return view('admin/dashboard', [
            'admin_name' => $session->get('admin_name'),
            'keys_purches' => $totalPurchased,
            'keys_used' => $total_used,
            'retailers' => $retailerCount,
            'assignedKeys' => $totalAssigned,
            'unassignedKeys' => $unassignedKeys,
        ]);
    }

    
    public function admin_list(){
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        $adminModel = new SuperModel();
        // $admins = $adminModel->where('active_status', 1)->findAll(); // Fetch all admins = 1
        $admins = $adminModel->findAll();

        return view('admin/admin_list', [
            'admin_name' => $session->get('admin_name'),
            'admins' => $admins
        ]);
    }

    public function key_generation_stats()
    {
        $session = session();
        $model = new \App\Models\KeyAssignmentModel();

        // Daily RD
        $rdDaily = $model->select("DATE(created_at) as date, COUNT(*) as total")
            ->where('assigned_to_role', 'rd')
            ->where('assigned_by_id',  $session->get('admin_id'))
            ->where('assigned_by_role', 'rd')
            ->groupBy("DATE(created_at)")
            ->orderBy("DATE(created_at)", 'DESC')
            ->limit(7)
            ->findAll();
    
        // Daily Retailer
        $retailerDaily = $model->select("DATE(created_at) as date, COUNT(*) as total")
            ->where('assigned_to_role', 'retailer')
            ->where('assigned_by_id',  $session->get('admin_id'))
            ->where('assigned_by_role', 'rd')
            ->groupBy("DATE(created_at)")
            ->orderBy("DATE(created_at)", 'DESC')
            ->limit(7)
            ->findAll();
    
        // Weekly RD
        $rdWeekly = $model->select("WEEK(created_at) as week, COUNT(*) as total")
            ->where('assigned_to_role', 'rd')
            ->where('assigned_by_id',  $session->get('admin_id'))
            ->where('assigned_by_role', 'rd')
            ->groupBy("WEEK(created_at)")
            ->orderBy("WEEK(created_at)", 'DESC')
            ->limit(4)
            ->findAll();
    
        // Weekly Retailer
        $retailerWeekly = $model->select("WEEK(created_at) as week, COUNT(*) as total")
            ->where('assigned_to_role', 'retailer')
            ->where('assigned_by_id',  $session->get('admin_id'))
            ->where('assigned_by_role', 'rd')
            ->groupBy("WEEK(created_at)")
            ->orderBy("WEEK(created_at)", 'DESC')
            ->limit(4)
            ->findAll();
    
        // Monthly RD
        $rdMonthly = $model->select("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total")
            ->where('assigned_to_role', 'rd')
            ->where('assigned_by_id',  $session->get('admin_id'))
            ->where('assigned_by_role', 'rd')
            ->groupBy("month")
            ->orderBy("month", 'DESC')
            ->limit(6)
            ->findAll();
    
        // Monthly Retailer
        $retailerMonthly = $model->select("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total")
            ->where('assigned_to_role', 'retailer')
            ->where('assigned_by_id',  $session->get('admin_id'))
            ->where('assigned_by_role', 'rd')
            ->groupBy("month")
            ->orderBy("month", 'DESC')
            ->limit(6)
            ->findAll();
    
        return $this->response->setJSON([
            'daily' => [
                'rd' => array_reverse($rdDaily),
                'retailer' => array_reverse($retailerDaily)
            ],
            'weekly' => [
                'rd' => array_reverse($rdWeekly),
                'retailer' => array_reverse($retailerWeekly)
            ],
            'monthly' => [
                'rd' => array_reverse($rdMonthly),
                'retailer' => array_reverse($retailerMonthly)
            ]
        ]);
    }
}
