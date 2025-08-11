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
        $db = \Config\Database::connect();
        // 1. Total retailer Registered
        $uid = 'super_' . $session->get('admin_id');
        
        // 1. Total retailer Registered
        $retailerModel = new RetailerModel();
        $totalRetailers = $retailerModel->where('create_user_id', $uid)->where('active_status', 1)->countAllResults();


        // 2. Total Keys Sold (assigned)
        // $totalKeysSold = '0';
        $builder = $db->table('key_assignments ka');
        $builder->join('product_keys pk', 'pk.id = ka.key_id');
        $builder->where('ka.assigned_by_id', $session->get('admin_id'));
        $builder->where('ka.assigned_by_role', 'super');
        $builder->where('ka.assigned_to_role', 'retailer');
        $builder->where('pk.status', 'assigned');
        $totalKeysSold = $builder->countAllResults();
        
        // 3. Total Keys Used
        // $totalKeysUsed = '0';
        $builder = $db->table('key_assignments ka');
        $builder->join('product_keys pk', 'pk.id = ka.key_id');
        $builder->where('ka.assigned_by_id', $session->get('admin_id'));
        $builder->where('ka.assigned_by_role', 'super');
        $builder->where('ka.assigned_to_role', 'retailer');
        $builder->where('pk.status', 'used');
        $totalKeysUsed = $builder->countAllResults();
        
        // 4. Business Generated Last Month (Sum of amount)
        $businessLastMonth = '0';
        
        return view('retailer/dashboard', [
            'admin_name' => $session->get('admin_name'),
            'totalRetailers'    => $totalRetailers,
            'totalKeysSold'      => $totalKeysSold,
            'totalKeysUsed'      => $totalKeysUsed,
            'businessLastMonth'  => $businessLastMonth
        ]);
       
    }
    public function create_retailer()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        return view('retailer/create_retailer', [
            'admin_name' => $session->get('admin_name'),
            'admin_id' => $session->get('admin_id')
        ]);
    }
    public function retailer_list(){
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        $RetailerModel = new RetailerModel();
        $productKeyModel = new ProductKeyModel();
        // $admins = $adminModel->where('active_status', 1)->findAll(); // Fetch all admins = 1
        $retailers = $RetailerModel->where('create_user_id', 'super_'.$session->get('admin_id'))->findAll();

        foreach ($retailers as $key => $retailer) {
            $assignedCount = $productKeyModel
                ->where('retailer_user_id', $retailer['id'])
                ->where('status', 'assigned')
                ->countAllResults(false); // Don't reset builder
                
            $productKeyModel->resetQuery();
            
            $usedCount = $productKeyModel
                ->where('retailer_user_id', $retailer['id'])
                ->where('status', 'used')
                ->countAllResults();

            $retailers[$key]['assigned_keys'] = $assignedCount;
            $retailers[$key]['used_keys'] = $usedCount;
        }

        return view('retailer/retailer_list', [
            'admin_name' => $session->get('admin_name'),
            'retailers' => $retailers
        ]);
    }

    public function add_retailer()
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
            return view('retailer/create_retailer', [
                'validation' => $this->validator,
                'admin_name' => $session->get('admin_name'),
                'admin_id' => $session->get('admin_id')
            ]);
        }

        $RetailerModel = new RetailerModel();

        $RetailerModel->save([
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

       return redirect()->to('/retailer_list');
    }

    public function toggle_retailer_status()
    {
        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');

        $model = new RetailerModel();
        $admin = $model->find($id);

        if (!$admin) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'retailer not found.'
            ]);
        }

        $model->update($id, ['active_status' => $status]);

        $message = $status == 1 ? 'Retailer account activated successfully.' : 'Retailer account deactivated successfully.';

        return $this->response->setJSON([
            'status' => 'success',
            'message' => $message
        ]);
    }
    
    public function update_retailer()
    {
        $id = $this->request->getPost('retailer_id');
        $name = $this->request->getPost('retailer_name');
        $password = $this->request->getPost('retailer_password');

        $model = new RetailerModel();

        $data = [
            'name' => $name
        ];

        if (!empty($password)) {
            $data['password'] = $password;
        }

        $model->update($id, $data);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Retailer password updated successfully.'
        ]);
    }
}
