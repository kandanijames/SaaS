<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table      = 'students';
    protected $primaryKey = 'id';

    // These match your SQL table columns
    protected $allowedFields = [
        'school_id', 
        'admission_number', 
        'full_name', 
        'date_of_birth', 
        'gender', 
        'current_class_id', 
        'status'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at'; // Changed from empty to updated_at

    /**
     * Fetch students for a specific school with their class and parent info.
     * Added a status parameter so you can reuse this for Active or Inactive lists.
     */
    public function getStudentsWithDetails($schoolId, $status = 'active')
    {
        return $this->select('students.*, classes.class_name, users.full_name as parent_name, users.phone as parent_phone')
            ->join('student_parent_map', 'student_parent_map.student_id = students.id', 'left')
            ->join('users', 'users.id = student_parent_map.parent_user_id', 'left')
            ->join('classes', 'classes.id = students.current_class_id', 'left')
            ->where('students.school_id', $schoolId)
            ->where('students.status', $status) // Filters by the status passed (default active)
            ->findAll();
    }

    /**
     * Fetch a SINGLE student with full Parent and Class details.
     */
    public function getStudentFullDetails($id, $schoolId)
    {
        return $this->select('students.*, classes.class_name, users.full_name as parent_name, users.phone as parent_phone, users.email as parent_email, student_parent_map.relationship_type')
            ->join('classes', 'classes.id = students.current_class_id', 'left')
            ->join('student_parent_map', 'student_parent_map.student_id = students.id', 'left')
            ->join('users', 'users.id = student_parent_map.parent_user_id', 'left')
            ->where([
                'students.id' => $id,
                'students.school_id' => $schoolId
            ])
            ->first();
    }
}