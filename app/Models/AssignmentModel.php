<?php
namespace App\Models;
use CodeIgniter\Model;

class AssignmentModel extends Model {
    protected $table = 'class_assignments';
    protected $primaryKey = 'id';
    protected $allowedFields = ['school_id', 'academic_year_id', 'class_id', 'teacher_id', 'subject_id', 'is_class_teacher'];

    public function getFullAssignments($schoolId, $yearId) {
        return $this->select('class_assignments.*, users.full_name as teacher_name, classes.class_name, subjects.subject_name')
            ->join('users', 'users.id = class_assignments.teacher_id')
            ->join('classes', 'classes.id = class_assignments.class_id')
            ->join('subjects', 'subjects.id = class_assignments.subject_id', 'left')
            ->where(['class_assignments.school_id' => $schoolId, 'class_assignments.academic_year_id' => $yearId])
            ->findAll();
    }
}