<?php

namespace App\Models;

use CodeIgniter\Model;

class ExamBlueprintModel extends Model
{
    protected $table      = 'exam_blueprints'; // Match your migration table name
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;

    // List the fields you want to be able to insert/update
    protected $allowedFields = ['name', 'description', 'created_at']; 

    protected $useTimestamps = true;
}