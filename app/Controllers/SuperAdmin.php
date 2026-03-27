<?php 

namespace App\Controllers;

use App\Models\SchoolModel;
use App\Models\UserModel;

class SuperAdmin extends BaseController 
{
    public function __construct()
    {
        // If not logged in OR not a superadmin, kick them out
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'superadmin') {
            header('Location: ' . base_url('login'));
            exit();
        }
    }
    
    public function addSchool() 
    {
        return view('superadmin/add_school', ['title' => 'Register New School']);
    }

    public function storeSchool() 
    {
        $schoolModel = new SchoolModel();
        $userModel   = new UserModel();

        // Basic Validation
        $rules = [
            'school_name'  => 'required|min_length[3]',
            'school_email' => 'required|valid_email|is_unique[schools.school_email]',
            'admin_email'  => 'required|valid_email|is_unique[users.email]',
            'password'     => 'required|min_length[8]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Validation failed. Please check your inputs or email uniqueness.');
        }

        // 1. Save School
        $schoolData = [
            'school_name'         => $this->request->getPost('school_name'),
            'school_email'        => $this->request->getPost('school_email'),
            'has_early_years'     => $this->request->getPost('early_years') ? 1 : 0,
            'has_primary'         => $this->request->getPost('primary') ? 1 : 0,
            'has_lower_secondary' => $this->request->getPost('lower_secondary') ? 1 : 0,
            'has_igcse'           => $this->request->getPost('igcse') ? 1 : 0,
            'has_alevel'          => $this->request->getPost('alevel') ? 1 : 0,
            'created_at'          => date('Y-m-d H:i:s'),
        ];

        $schoolId = $schoolModel->insert($schoolData);

        // 2. Create School Admin
        $userModel->insert([
            'school_id'  => $schoolId,
            'full_name'  => $this->request->getPost('admin_name'),
            'email'      => $this->request->getPost('admin_email'),
            'password'   => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'       => 'schooladmin',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/superadmin/dashboard')->with('success', 'School and Admin account successfully registered!');
    }

    public function dashboard()
    {
        $schoolModel = new SchoolModel();
        $data = [
            'title'   => 'SuperAdmin Dashboard',
            'schools' => $schoolModel->findAll(), // Get all schools for the list
        ];

        return view('superadmin/dashboard', $data);
    }
}