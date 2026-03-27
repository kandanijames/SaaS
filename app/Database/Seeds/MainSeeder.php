<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MainSeeder extends Seeder
{
    public function run()
    {
     $data = [
        'full_name'  => 'James Phiri',
        'email'      => 'admin@saas.com',
        'password'   => password_hash('admin123', PASSWORD_DEFAULT),
        'role'       => 'superadmin',
        'school_id'  => null, // Correct: Superadmin is platform-level
        'created_at' => date('Y-m-d H:i:s'),
    ];

    $this->db->table('users')->insert($data);
    }
}
