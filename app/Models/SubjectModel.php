<?php

namespace App\Models;

use CodeIgniter\Model;

class SubjectModel extends Model 
{
    protected $table      = 'subjects';
    protected $primaryKey = 'id';
    
    // CRITICAL: This tells CodeIgniter to return data as arrays so $s['program_id'] works
    protected $returnType = 'array'; 

    protected $allowedFields = [
        'school_id', 
        'subject_name', 
        'subject_code', 
        'program_level', 
        'afl_count', 
        'program_id',
        'exam_count'
    ];
}