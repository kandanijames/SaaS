namespace App\Controllers;

class ExamAdmin extends BaseController
{
    public function setBlueprint()
    {
        // Logic to fetch subjects and existing blueprints
        $data['subjects'] = $this->subjectModel->findAll();
        return view('schooladmin/exams/setup_blueprint', $data);
    }

   public function saveBlueprint()
    {
        $db = \Config\Database::connect();
        
        // 1. Collect General Info
        $subjectId   = $this->request->getPost('subject_id');
        $program     = $this->request->getPost('program_level'); // IGCSE, AS, A-Level
        $components  = $this->request->getPost('components');   // The dynamic array

        $db->transStart();

        // 2. Insert Main Blueprint Record
        $blueprintData = [
            'subject_id'    => $subjectId,
            'program_level' => $program,
            'created_at'    => date('Y-m-d H:i:s'),
        ];
        $db->table('exam_blueprints')->insert($blueprintData);
        $blueprintId = $db->insertID();

        // 3. Loop through the dynamic Papers/Components
        foreach ($components as $comp) {
            $db->table('blueprint_components')->insert([
                'blueprint_id'   => $blueprintId,
                'component_name' => $comp['name'],   // e.g., "Paper 1" or "AS Carry-over"
                'weightage'      => $comp['weight'], // e.g., 50 or 25
                'ao1_percent'    => $comp['ao1'],
                'ao2_percent'    => $comp['ao2'],
                'ao3_percent'    => $comp['ao3'],
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === FALSE) {
            return redirect()->back()->with('error', 'Failed to lock blueprint.');
        }

        return redirect()->to('schooladmin/blueprints')->with('success', 'Blueprint locked successfully!');
    }
}