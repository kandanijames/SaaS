<?php

namespace App\Models;

use CodeIgniter\Model;

class SchoolModel extends Model
{
    protected $table            = 'schools';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    
    protected $allowedFields = [
        'school_name', 
        'school_email', 
        'has_early_years', 
        'has_primary', 
        'has_lower_secondary', 
        'has_igcse', 
        'has_alevel', 
        'created_at'
    ];

    // 1. Register the hooks
    protected $afterInsert = ['syncPrograms'];
    protected $afterUpdate = ['syncPrograms'];

    /**
     * Automatically creates or removes entries in the 'programs' table 
     * based on the boolean flags in the 'schools' table.
     */
    protected function syncPrograms(array $data)
    {
        // Get the ID of the school being saved
        // If it's a new insert, ID is in $data['id']. If update, it's usually in $data['id'][0]
        $schoolId = is_array($data['id']) ? $data['id'][0] : $data['id'];

        // Fetch the school record to see which checkboxes are ticked
        $school = $this->find($schoolId);
        if (!$school) return $data;

        $programModel = new \App\Models\ProgramModel();

        // Map the database columns to the display names
        $programMap = [
            'has_early_years'     => 'Early Years',
            'has_primary'         => 'Primary',
            'has_lower_secondary' => 'Lower Secondary',
            'has_igcse'           => 'IGCSE',
            'has_alevel'          => 'A Level'
        ];

        foreach ($programMap as $column => $label) {
            // Check if this program already exists for this school
            $existing = $programModel->where([
                'school_id'    => $schoolId, 
                'program_name' => $label
            ])->first();

            if ($school[$column] == 1) {
                // Checkbox is ON: Create if missing
                if (!$existing) {
                    $programModel->insert([
                        'school_id'    => $schoolId,
                        'program_name' => $label
                    ]);
                }
            } else {
                // Checkbox is OFF: Remove if exists
                if ($existing) {
                    $programModel->delete($existing['id']);
                }
            }
        }

        return $data;
    }
}