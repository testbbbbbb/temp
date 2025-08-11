<?php

namespace App\Controllers;

use App\Models\ProductKeyModel;
use App\Models\BillSuperModel;
use CodeIgniter\Controller;

class FinanceController extends BaseController
{
    public function index()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $keyModel = new ProductKeyModel();
        $billModel = new BillSuperModel();

        // 1. Key sold & used monthly
        $monthlySold = [];
        $monthlyUsed = [];

        for ($i = 1; $i <= 12; $i++) {
            $sold = $keyModel
                ->where("MONTH(created_at)", $i)
                ->countAllResults();

            $used = $keyModel
                ->where("MONTH(created_at)", $i)
                ->where('status', 'used')
                ->countAllResults();

            $monthlySold[] = $sold;
            $monthlyUsed[] = $used;
        }

        // 2. Total bills per month (qty + amount)
        $billAmt = [];
        for ($i = 1; $i <= 12; $i++) {
            $billAmt[] = $billModel->selectSum('amount')
                ->where("MONTH(created_at)", $i)->first()['amount'] ?? 0;
        }

        

        return view('finance/dashboard', [
            'admin_name' => $session->get('admin_name'),
            'monthlySold' => json_encode($monthlySold),
            'monthlyUsed' => json_encode($monthlyUsed),
            'billAmt'     => json_encode($billAmt)
        ]);
       
    }
}