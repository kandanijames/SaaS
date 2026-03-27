<?php

namespace App\Models;

use CodeIgniter\Model;

class ClassModel extends Model
{
    protected $table            = 'classes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    
    // Allowed fields for insert/update
    protected $allowedFields    = [
        'school_id', 
        'program_level', 
        'class_name'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get all classes for a specific school
     */
    public function getClassesBySchool($schoolId)
    {
        return $this->where('school_id', $schoolId)
                    ->orderBy('program_level', 'ASC')
                    ->findAll();
    }
}