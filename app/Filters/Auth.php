<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class Auth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // 1. If not logged in at all, go to login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to(base_url('login'))->with('error', 'Please login first.');
        }

        // 2. Check if specific roles are required (e.g., 'auth:schooladmin,clerk')
        if (!empty($arguments)) {
            $userRole = session()->get('role');

            // If the user's role is NOT in the allowed list for this route
            if (!in_array($userRole, $arguments)) {
                
                // IMPORTANT: Redirect them to THEIR specific dashboard.
                // This prevents the infinite loop.
                return $this->redirectByRole($userRole);
            }
        }
    }

    /**
     * Helper to send users to the right place if they try to access
     * a page that doesn't belong to their role.
     */
    private function redirectByRole($role)
    {
        switch ($role) {
            case 'superadmin':  
                return redirect()->to(base_url('superadmin/dashboard'));
            case 'schooladmin': 
                return redirect()->to(base_url('schooladmin/dashboard'));
            case 'clerk':       
                return redirect()->to(base_url('clerk')); // Ensure this route exists in Routes.php
            case 'accounts':    
                return redirect()->to(base_url('accounts/dashboard'));
            case 'teacher':     
                return redirect()->to(base_url('teacher/dashboard'));
            case 'parent':      
                return redirect()->to(base_url('parent/dashboard'));
            default:            
                // If role is unknown, destroy session and force login to be safe
                session()->destroy();
                return redirect()->to(base_url('login'))->with('error', 'Unauthorized role.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}