<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return $this->redirectUserByRole(session()->get('role'));
        }
        return view('auth/login');
    }

    public function loginProcess()
    {
        $session = session();
        $model = new UserModel();
        
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');
        
        $user = $model->where('email', $email)->first();

        if ($user) {
            if (password_verify($password, $user['password'])) {
                $ses_data = [
                    'user_id'    => $user['id'],
                    'id'         => $user['id'], 
                    'school_id'  => $user['school_id'],
                    'full_name'  => $user['full_name'],
                    'email'      => $user['email'],
                    'role'       => $user['role'],
                    'isLoggedIn' => TRUE
                ];
                $session->set($ses_data);

                return $this->redirectUserByRole($user['role']);
            } else {
                return redirect()->back()->with('error', 'Invalid Password');
            }
        } else {
            return redirect()->back()->with('error', 'Email not found');
        }
    }

    // --- PARENT ACTIVATION LOGIC START ---

    public function activate()
    {
        return view('auth/forgot_password');
    }

    public function sendOtp()
    {
        $phone = trim($this->request->getPost('phone'));
        $db = \Config\Database::connect();
        
        $user = $db->table('users')
                   ->where("TRIM(phone) =", $phone)
                   ->get()
                   ->getRow();

        if ($user) {
            $otp = rand(1000, 9999);
            
            $updateData = ['otp_code' => $otp];
            if (empty($user->role)) {
                $updateData['role'] = 'parent';
            }

            $db->table('users')->where('id', $user->id)->update($updateData);

            $db->table('notifications')->insert([
                'school_id'    => $user->school_id,
                'user_id'      => $user->id,
                'phone_number' => $phone,
                'message'      => "Your Parent Portal activation code is: $otp",
                'status'       => 'logged',
                'created_at'   => date('Y-m-d H:i:s')
            ]);

            session()->set('reset_phone', $phone);
            return redirect()->to('auth/verify_otp')->with('success', 'Activation code generated! Check system logs.');
        }

        return redirect()->back()->with('error', 'Phone number not found in our system.');
    }

    public function verifyOtp()
    {
        if (!session()->get('reset_phone')) return redirect()->to('auth/activate');
        return view('auth/verify_otp');
    }

    public function checkOtp()
    {
        $otp = $this->request->getPost('otp');
        $phone = session()->get('reset_phone');
        $db = \Config\Database::connect();

        $user = $db->table('users')->where(['phone' => $phone, 'otp_code' => $otp])->get()->getRow();

        if ($user) {
            session()->set('verified_user_id', $user->id);
            return redirect()->to('auth/reset_password');
        }
        return redirect()->back()->with('error', 'Invalid activation code.');
    }

    public function resetPassword()
    {
        if (!session()->get('verified_user_id')) return redirect()->to('auth/activate');
        return view('auth/reset_password');
    }

    public function updatePassword()
    {
        $id = session()->get('verified_user_id');
        $pass = $this->request->getPost('password');
        
        $db = \Config\Database::connect();
        $db->table('users')->where('id', $id)->update([
            'password' => password_hash($pass, PASSWORD_DEFAULT),
            'otp_code' => null 
        ]);

        session()->remove(['reset_phone', 'verified_user_id']);
        return redirect()->to('login')->with('success', 'Account activated! You can now login with your email.');
    }

    // --- PARENT ACTIVATION LOGIC END ---

    /**
     * Updated Helper: Now includes the 'clerk' role
     */
    private function redirectUserByRole($role)
    {
        switch ($role) {
            case 'superadmin':
                return redirect()->to(base_url('superadmin/dashboard'));
            case 'schooladmin':
                return redirect()->to(base_url('schooladmin/dashboard'));
            case 'clerk':
                return redirect()->to(base_url('clerk')); // REDIRECT TO /clerk
            case 'teacher':
                return redirect()->to(base_url('teacher/dashboard'));
            case 'student':
                return redirect()->to(base_url('student/dashboard'));
            case 'parent':
                return redirect()->to(base_url('parent/dashboard'));
            default:
                // Log them out if role is invalid to prevent redirect loops
                session()->destroy();
                return redirect()->to(base_url('login'))->with('error', 'Role not recognized.');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url('login'))->with('success', 'You have been logged out.');
    }
}