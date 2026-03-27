<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    // Updated to allow phone and otp_code
    
    protected $allowedFields    = [
        'school_id', 
        'full_name', 
        'email', 
        'password', 
        'role', 
        'phone',     // <--- Added this
        'otp_code',  // <--- Added this for the activation flow
        'created_at'
    ];

    protected $useTimestamps = false; 
}