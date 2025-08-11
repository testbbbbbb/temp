<?php

namespace App\Controllers;

use App\Models\SuperModel;
use App\Models\ProductKeyModel;
use CodeIgniter\Controller;

class SuperController extends BaseController
{
    public function index()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $superModel = new SuperModel();
        $productKeyModel = new ProductKeyModel();

        // 1. Total Super Registered
        $totalSupers = $superModel->where('active_status', 1)->countAllResults();

        // 2. Total Keys Sold (assigned)
        $totalKeysSold = $productKeyModel->where('assigned_to_user_id IS NOT NULL')->countAllResults();

        // 3. Total Keys Used
        $totalKeysUsed = $productKeyModel->where('status', 'used')->countAllResults();

        // 4. Business Generated Last Month (Sum of amount)
        $lastMonthStart = date('Y-m-01 00:00:00', strtotime('first day of last month'));
        $lastMonthEnd = date('Y-m-t 23:59:59', strtotime('last day of last month'));

        $db = \Config\Database::connect();
        $builder = $db->table('bill_super');
        $builder->selectSum('amount');
        $builder->where('created_at >=', $lastMonthStart);
        $builder->where('created_at <=', $lastMonthEnd);
        $query = $builder->get();
        $businessLastMonth = $query->getRow()->amount ?? 0;
        
        return view('super/dashboard', [
            'admin_name' => $session->get('admin_name'),
            'totalSupers'        => $totalSupers,
            'totalKeysSold'      => $totalKeysSold,
            'totalKeysUsed'      => $totalKeysUsed,
            'businessLastMonth'  => $businessLastMonth
        ]);
       
    }
    public function create_super()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        return view('super/create_super', [
            'admin_name' => $session->get('admin_name'),
            'admin_id' => $session->get('admin_id')
        ]);
    }
    public function super_list(){
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        $superModel = new SuperModel();
        $productKeyModel = new ProductKeyModel();
        // $admins = $adminModel->where('active_status', 1)->findAll(); // Fetch all admins = 1
        $supers = $superModel->findAll();

        foreach ($supers as $key => $super) {
            $assignedCount = $productKeyModel
                ->where('assigned_to_user_id', $super['id'])
                ->countAllResults(false); // Don't reset builder
                
            $productKeyModel->resetQuery();
            
            $usedCount = $productKeyModel
                ->where([
                    'assigned_to_user_id' => $super['id'],
                    'status' => 'used'
                ])
                ->countAllResults(false);

            $supers[$key]['assigned_keys'] = $assignedCount;
            $supers[$key]['used_keys'] = $usedCount;
        }

        return view('super/super_list', [
            'admin_name' => $session->get('admin_name'),
            'supers' => $supers
        ]);
    }

    public function add_super()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        
        helper(['form']);

        $rules = [
            'name'             => 'required|min_length[3]',
            'mobile'           => 'required|numeric|min_length[10]|max_length[10]',
            'panno'            => 'required',
            'email'            => 'required|valid_email',
            'business_name'    => 'required',
            'business_address' => 'required',
            'city'             => 'required',
            'state'            => 'required',
            'admin_name'       => 'required',
            'admin_id'         => 'required'
        ];

        if (!$this->validate($rules)) {
            return view('super/create_super', [
                'validation' => $this->validator,
                'admin_name' => $session->get('admin_name'),
                'admin_id' => $session->get('admin_id')
            ]);
        }

        $superModel = new SuperModel();

        $superModel->save([
            'name'             => $this->request->getPost('name'),
            'mobile'           => $this->request->getPost('mobile'),
            'panno'            => $this->request->getPost('panno'),
            'email'            => $this->request->getPost('email'),
            'password'         => null,
            'business_name'    => $this->request->getPost('business_name'),
            'business_address' => $this->request->getPost('business_address'),
            'city'             => $this->request->getPost('city'),
            'state'            => $this->request->getPost('state'),
            'admin_name'       => $this->request->getPost('admin_name'),
            'admin_id'         => $this->request->getPost('admin_id'),
            'active_status'    => 1
        ]);

       return redirect()->to('/super_list');
    }

    public function toggle_super_status()
    {
        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');

        $model = new SuperModel();
        $admin = $model->find($id);

        if (!$admin) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Super not found.'
            ]);
        }

        $model->update($id, ['active_status' => $status]);

        $message = $status == 1 ? 'Super account activated successfully.' : 'Super account deactivated successfully.';

        return $this->response->setJSON([
            'status' => 'success',
            'message' => $message
        ]);
    }
    
    public function update_super()
    {
        $id = $this->request->getPost('super_id');
        $name = $this->request->getPost('super_name');
        $password = $this->request->getPost('super_password');

        $model = new SuperModel();

        $data = [
            'name' => $name
        ];

        if (!empty($password)) {
            $data['password'] = $password;
        }

        $model->update($id, $data);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Super password updated successfully.'
        ]);
    }
}