<?php

namespace App\Controllers;
use App\Models\ProductKeyModel;
use App\Models\SuperModel;
use App\Models\RdModel;
use App\Models\RetailerModel;
use App\Models\LoanModel;


class Dashboard extends BaseController
{
    public function index()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        $productKeyModel = new ProductKeyModel();
        
        $LoanModel = new LoanModel();
        $allloan = $LoanModel->where('retailer_key', $session->get('admin_id'))->countAllResults();
        $openloan = $LoanModel->where('status', 'open')->countAllResults();
        $closeloan = $LoanModel->where('status', 'close')->countAllResults();
        
        
        $keys_purches = $productKeyModel->where('retailer_user_id', $session->get('admin_id'))->where('status', 'assigned')->countAllResults();
        $keys_used = $productKeyModel->where('retailer_user_id', $session->get('admin_id'))->where('status', 'used')->countAllResults();
        
        return view('admin/dashboard', [
            'admin_name' => $session->get('admin_name'),
            'allloan' => $allloan,
            'openloan' =>  $openloan,
            'closeloan' => $closeloan,
            'keys_purches' => $keys_purches,
            'keys_used' => $keys_used
        ]);
    }

    
    public function loan_history(){
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        $LoanModel = new LoanModel();
        // $admins = $adminModel->where('active_status', 1)->findAll(); // Fetch all admins = 1
        $admins = $LoanModel->findAll();

        return view('admin/loan_history', [
            'admin_name' => $session->get('admin_name'),
            'admins' => $admins
        ]);
    }
    
    public function create_loan()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        
        $productKeyModel = new ProductKeyModel();
        $key = $productKeyModel->select('license_key')->where('retailer_user_id', $session->get('admin_id'))->where('status', 'assigned')->first();
        
        
        return view('admin/create_loan', [
            'admin_name' => $session->get('admin_name'),
            'admin_id' => $session->get('admin_id'),
            'key' => $key['license_key']
        ]);
    }
    
     public function get_loans_by_pan()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        
        $pan = $this->request->getPost('pan');
        
        $loanModel = new LoanModel();
        $existingLoans = $loanModel->where('pan', $pan)->findAll();

        if (empty($existingLoans)) {
            return $this->response->setJSON([
                'status' => 'no-data',
                'message' => 'No loan records found for the provided PAN.'
            ]);
        }
    
        return $this->response->setJSON([
            'status' => 'success',
            'data' => $existingLoans
        ]);
    }
    
    public function submit_loan()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        
        
        $request = service('request');
        $loanModel = new LoanModel();
    
        helper(['form', 'url']);
    
        // Handle file uploads
        $panFile = $this->request->getFile('pan_file');
        $aadharFile = $this->request->getFile('aadhar_file');
        $consentFile = $this->request->getFile('consent_file');
    
        $key = $this->request->getPost('license_key');
        $docPath = 'assets/loan_doc/' . $key;
    
        if (!is_dir($docPath)) {
            mkdir($docPath, 0777, true);
        }
    
        $data = [
            'name'              => $this->request->getPost('name'),
            'email'             => $this->request->getPost('email'),
            'contact'           => $this->request->getPost('contact'),
            'pan'               => $this->request->getPost('pan'),
            'aadhar'            => $this->request->getPost('aadhar'),
            'principal_amount'  => $this->request->getPost('principal_amount'),
            'no_of_emi'         => $this->request->getPost('no_of_emi'),
            'mobile_brand'      => $this->request->getPost('mobile_brand'),
            'mobile_model'      => $this->request->getPost('mobile_model'),
            'imei'              => $this->request->getPost('imei'),
            'license_key'       => $key,
            'status'            => 'open',
            'pan_file'          => '',
            'aadhar_file'       => '',
            'consent_file'      => '',
            'retailer_key'      => $session->get('admin_id')
        ];
    
        // Upload files
        if ($panFile->isValid()) {
            $panPath = $docPath . '/pan_' . time() . '.' . $panFile->getClientExtension();
            $panFile->move($docPath, basename($panPath));
            $data['pan_file'] = $panPath;
        }
    
        if ($aadharFile->isValid()) {
            $aadharPath = $docPath . '/aadhar_' . time() . '.' . $aadharFile->getClientExtension();
            $aadharFile->move($docPath, basename($aadharPath));
            $data['aadhar_file'] = $aadharPath;
        }
    
        if ($consentFile->isValid()) {
            $consentPath = $docPath . '/consent_' . time() . '.' . $consentFile->getClientExtension();
            $consentFile->move($docPath, basename($consentPath));
            $data['consent_file'] = $consentPath;
        }
        
        $keyUpdates[] = [
            'license_key' => $key,
            'status' => 'used',
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $productKeyModel = new ProductKeyModel();
        $productKeyModel->updateBatch($keyUpdates, 'license_key');
        // Insert into database
        $loanModel->insert($data);
    
        return redirect()->back()->with('success', 'Loan details submitted successfully!');
    }

    public function key_generation_stats()
    {
        $session = session();
        $model = new LoanModel();

        // Daily RD
        $rdDaily = $model->select("DATE(created_at) as date, COUNT(*) as total")
            ->where('retailer_key', $session->get('admin_id'))
            ->groupBy("DATE(created_at)")
            ->orderBy("DATE(created_at)", 'DESC')
            ->limit(7)
            ->findAll();
    
        // Weekly RD
        $rdWeekly = $model->select("WEEK(created_at) as week, COUNT(*) as total")
            ->where('retailer_key', $session->get('admin_id'))
            ->groupBy("WEEK(created_at)")
            ->orderBy("WEEK(created_at)", 'DESC')
            ->limit(4)
            ->findAll();
    
        // Monthly RD
        $rdMonthly = $model->select("DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as total")
            ->where('retailer_key', $session->get('admin_id'))
            ->groupBy("month")
            ->orderBy("month", 'DESC')
            ->limit(6)
            ->findAll();
    
        return $this->response->setJSON([
            'daily' => [
                'rd' => array_reverse($rdDaily)
            ],
            'weekly' => [
                'rd' => array_reverse($rdWeekly)
            ],
            'monthly' => [
                'rd' => array_reverse($rdMonthly)
            ]
        ]);
    }
    
    public function toggle_mobile_status()
    {
        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');

        $model = new LoanModel();
        $admin = $model->find($id);

        if (!$admin) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'retailer not found.'
            ]);
        }

        $model->update($id, ['mobile_status' => $status]);

        $message = $status == 1 ? 'Mobile User account activated successfully.' : 'Mobile User account deactivated successfully.';

        return $this->response->setJSON([
            'status' => 'success',
            'message' => $message
        ]);
    }
}
