<?php

namespace App\Controllers;
use App\Models\RdModel;
use App\Models\ProductKeyModel;
use App\Models\RetailerModel;
use CodeIgniter\Controller;

class RdController extends Controller
{
    public function index()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }

        $db = \Config\Database::connect();
        // 1. Total retailer Registered
        $uid = 'super_' . $session->get('admin_id');
        
        $RdModel = new RdModel();
        $totalrds = $RdModel->where('create_user_id', $uid)->where('active_status', 1)->countAllResults();
        
        // 1. Total retailer Registered
        $retailerModel = new RetailerModel();
        $totalRetailers = $retailerModel->where('create_user_id', $uid)->where('active_status', 1)->countAllResults();



        // 2. Total Keys Sold (assigned)
        // $totalKeysSold = '0';
        $builder = $db->table('key_assignments ka');
        $builder->join('product_keys pk', 'pk.id = ka.key_id');
        $builder->where('ka.assigned_by_id', $session->get('admin_id'));
        $builder->where('ka.assigned_by_role', 'super');
        $builder->where('ka.assigned_to_role', 'rd');
        // $builder->where('pk.status', 'assigned');
        $totalKeysSold = $builder->countAllResults();
        
        // 3. Total Keys Used
        // $totalKeysUsed = '0';
        $builder = $db->table('key_assignments ka');
        $builder->join('product_keys pk', 'pk.id = ka.key_id');
        $builder->where('ka.assigned_by_id', $session->get('admin_id'));
        $builder->where('ka.assigned_by_role', 'super');
        $builder->where('ka.assigned_to_role', 'rd');
        $builder->where('pk.status', 'used');
        $totalKeysUsed = $builder->countAllResults();
        
        // 4. Business Generated Last Month (Sum of amount)
        $businessLastMonth = '0';
        
        return view('rd/dashboard', [
            'admin_name' => $session->get('admin_name'),
            'totalrds'        => $totalrds,
            'totalKeysSold'      => $totalKeysSold,
            'totalKeysUsed'      => $totalKeysUsed,
            'businessLastMonth'  => $businessLastMonth
        ]);
       
    }
    public function create_rd()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        return view('rd/create_rd', [
            'admin_name' => $session->get('admin_name'),
            'admin_id' => $session->get('admin_id')
        ]);
    }
    public function rd_list(){
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        $RdModel = new RdModel();
        $productKeyModel = new ProductKeyModel();
        // $admins = $adminModel->where('active_status', 1)->findAll(); // Fetch all admins = 1
        $rds = $RdModel->where('create_user_id', 'super_'.$session->get('admin_id'))->findAll();

        foreach ($rds as $key => $rd) {
            $assignedCount = $productKeyModel
                ->where('rd_user_id', $rd['id'])
                ->where('status', 'assigned')
                ->countAllResults(false); // Don't reset builder
                
            $productKeyModel->resetQuery();
            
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

    public function add_rd()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        
        helper(['form']);

        $rules = [
            'name'             => 'required|min_length[3]',
            'mobile'           => 'required|numeric|min_length[10]|max_length[10]',
            'email'            => 'required|valid_email',
            'address'          => 'required',
            'city'             => 'required',
            'state'            => 'required'
        ];

        if (!$this->validate($rules)) {
            return view('rd/create_rd', [
                'validation' => $this->validator,
                'admin_name' => $session->get('admin_name'),
                'admin_id' => $session->get('admin_id')
            ]);
        }

        $RdModel = new RdModel();

        $RdModel->save([
            'name'             => $this->request->getPost('name'),
            'mobile'           => $this->request->getPost('mobile'),
            'email'            => $this->request->getPost('email'),
            'password'         => null,
            'address'          => $this->request->getPost('address'),
            'city'             => $this->request->getPost('city'),
            'state'            => $this->request->getPost('state'),
            'create_user_id' => "super_" . $session->get('admin_id'),
            'active_status'    => 1
        ]);

       return redirect()->to('/rd_list');
    }

    public function toggle_rd_status()
    {
        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');

        $model = new RdModel();
        $admin = $model->find($id);

        if (!$admin) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'rd not found.'
            ]);
        }

        $model->update($id, ['active_status' => $status]);

        $message = $status == 1 ? 'RD account activated successfully.' : 'RD account deactivated successfully.';

        return $this->response->setJSON([
            'status' => 'success',
            'message' => $message
        ]);
    }
    
    public function update_rd()
    {
        $id = $this->request->getPost('rd_id');
        $name = $this->request->getPost('rd_name');
        $password = $this->request->getPost('rd_password');

        $model = new RdModel();

        $data = [
            'name' => $name
        ];

        if (!empty($password)) {
            $data['password'] = $password;
        }

        $model->update($id, $data);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'RD updated successfully.'
        ]);
    }
}
