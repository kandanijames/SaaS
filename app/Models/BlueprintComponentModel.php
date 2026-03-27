<?php

namespace App\Models;

use CodeIgniter\Model;

class BlueprintComponentModel extends Model
{
    protected $table            = 'blueprint_components';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    // Matches the dynamic fields from your form
    protected $allowedFields = [
        'blueprint_id', 
        'component_name', 
        'weight', 
        'ao1', 
        'ao2', 
        'ao3'
    ];
}