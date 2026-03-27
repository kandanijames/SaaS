<?php
namespace App\Models;
use CodeIgniter\Model;

class TermModel extends Model {
    protected $table = 'terms';
    protected $primaryKey = 'id';
    protected $allowedFields = ['school_id', 'academic_year_id', 'term_name', 'start_date', 'end_date', 'status', 'is_current'];
}