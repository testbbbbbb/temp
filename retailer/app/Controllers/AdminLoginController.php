<?php

namespace App\Controllers;

use App\Models\RetailerModel;
use CodeIgniter\Controller;

class AdminLoginController extends BaseController
{
    public function index()
    {
        return view('/login');
    }

    public function login()
    {
        $session = session();

        $model = new RetailerModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $admin = $model->where('email', $email)->where('active_status', '1')->first();

        if ($admin) {
            if (is_null($admin['password'])) {
                return view('setpassword', [
                    'id'     => $admin['id'],
                    'email' => $admin['email']
                ]);
            } elseif(empty($password)){
                return view('login', [
                    'showpassfield' => "true",
                    'email' => $email
                ]);
            }elseif ($password == $admin['password']) {
                $sessionData = [
                    'admin_id' => $admin['id'],
                    'admin_name' => $admin['name'],
                    'admin_email' => $admin['email'],
                    'isLoggedIn' => true
                ];
                $session->set($sessionData);
                return redirect()->to('/dashboard');
            } else {
                return redirect()->back()->with('error', 'Invalid password');
            }
        } else {
            return redirect()->back()->with('error', 'Email not found or inactive');
        }
    }
    
    public function save_password()
    {
        $session = session();

        $password = $this->request->getPost('password');
        $confirm = $this->request->getPost('confirm_password');
        $email = $this->request->getPost('email');
    
        if ($password !== $confirm) {
            return redirect()->to('/')->with('error', 'Passwords do not match');
        }
    
        $model = new RetailerModel();
        
        $model->update( $this->request->getPost('id'), ['password' => $password]);
    
        return view('login', [
            'showpassfield' => "yes",
            'email' => $email
        ]);
    }


    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }

    public function update()
    {
        $id = $this->request->getPost('admin_id');
        $name = $this->request->getPost('admin_name');
        $password = $this->request->getPost('admin_password');
        $mobile = $this->request->getPost('admin_mobile');

        $model = new RetailerModel();

        $data = [
            'name' => $name
        ];

        if (!empty($password)) {
            $data['password'] = $password;
        }
        if (!empty($mobile)) {
            $data['mobile'] = $mobile;
        }

        $model->update($id, $data);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Admin updated successfully.'
        ]);
    }

    public function toggle_status()
    {
        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');

        $model = new RetailerModel();
        $admin = $model->find($id);

        if (!$admin) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Super not found.'
            ]);
        }

        $model->update($id, ['active_status' => $status]);

        $message = $status == 1 ? 'Admin account activated successfully.' : 'Admin account deactivated successfully.';

        return $this->response->setJSON([
            'status' => 'success',
            'message' => $message
        ]);
    }

    public function add_user()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        
        helper(['form']);

        $rules = [
            'name'             => 'required|min_length[3]',
            'mobile'           => 'required|numeric|min_length[10]|max_length[10]',
            'emp_id'           => 'required',
            'email'            => 'required|valid_email',
            'password'         => 'required'
        ];

        if (!$this->validate($rules)) {
            return view('super/create_admin', [
                'validation' => $this->validator,
                'admin_name' => $session->get('admin_name'),
                'admin_id' => $session->get('admin_id')
            ]);
        }


        $email = $this->request->getPost('email');


        $model = new RetailerModel();

        // Check if email already exists
        if ($model->where('email', $email)->first()) {
            return view('super/create_admin', [
                'validation' => 'Email already in use.',
                'admin_name' => $session->get('admin_name'),
                'admin_id' => $session->get('admin_id')
            ]);
        }

        $model->save([
            'name' => $this->request->getPost('name'),
            'mobile' => $this->request->getPost('mobile'),
            'emp_id' => $this->request->getPost('emp_id'),
            'email' => $this->request->getPost('email'),
            'password' => $this->request->getPost('password'),
            'active_status' => 1
        ]);

        return redirect()->to('/admin_list');
    }

    public function create_admin()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/');
        }
        return view('admin/create_admin', [
            'admin_name' => $session->get('admin_name'),
            'admin_id' => $session->get('admin_id')
        ]);
    }
}
