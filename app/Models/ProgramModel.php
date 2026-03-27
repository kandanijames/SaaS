<?php

namespace App\Models;

use CodeIgniter\Model;

class ProgramModel extends Model
{
    protected $table            = 'programs';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array'; // <--- ADD THIS LINE
    protected $allowedFields    = ['program_name', 'school_id'];
    protected $useTimestamps    = true;
}

