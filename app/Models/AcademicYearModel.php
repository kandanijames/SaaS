<?php

namespace App\Models;

use CodeIgniter\Model;

class AcademicYearModel extends Model
{
    protected $table      = 'academic_years';
    protected $primaryKey = 'id';
    protected $allowedFields = ['school_id', 'year_name', 'start_date', 'end_date', 'is_current'];

    public function getCurrentYear($schoolId)
    {
        return $this->where(['school_id' => $schoolId, 'is_current' => 1])->first();
    }
}