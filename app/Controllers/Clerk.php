<?php

namespace App\Controllers;

use App\Models\StudentModel;
use App\Models\ClassModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Clerk extends BaseController
{
    protected $studentModel;
    protected $classModel;
    protected $userModel;
    protected $schoolId;

    public function __construct()
    {
        $this->studentModel = new StudentModel();
        $this->classModel   = new ClassModel();
        $this->userModel    = new UserModel();
        
        // Grab school_id from session
        $this->schoolId = session()->get('school_id');
    }

    /**
     * Dashboard showing Class Cards
     */
    public function index()
    {
        $db = \Config\Database::connect();
        
        $classes = $db->table('classes')
            ->select('classes.*, COUNT(students.id) as student_count')
            ->join('students', 'students.current_class_id = classes.id AND students.status = "active"', 'left')
            ->where('classes.school_id', $this->schoolId)
            ->groupBy('classes.id')
            ->get()->getResultArray();

        return view('clerk/dashboard', [
            'title'          => 'Clerk Dashboard',
            'classes'        => $classes,
            'total_students' => $this->studentModel->where([
                'school_id' => $this->schoolId, 
                'status'    => 'active'
            ])->countAllResults()
        ]);
    }

    /**
     * View students within a specific class
     */
    public function viewClass($classId)
    {
        $class = $this->classModel->where(['id' => $classId, 'school_id' => $this->schoolId])->first();
        
        if (!$class) {
            return redirect()->to(base_url('clerk'))->with('error', 'Class not found.');
        }

        $data = [
            'title'    => 'Class List: ' . $class['class_name'],
            'class'    => $class,
            'students' => $this->studentModel->where([
                'current_class_id' => $classId, 
                'status'           => 'active',
                'school_id'        => $this->schoolId
            ])->findAll()
        ];
        
        return view('clerk/class_view', $data);
    }

    /**
     * Show the transfer form
     */
    public function transferStudent($studentId)
    {
        $student = $this->studentModel->where(['id' => $studentId, 'school_id' => $this->schoolId])->first();
        
        if (!$student) {
            return redirect()->back()->with('error', 'Student not found.');
        }

        $data = [
            'title'         => 'Transfer Student: ' . $student['full_name'],
            'student'       => $student,
            'current_class' => $this->classModel->find($student['current_class_id']),
            'classes'       => $this->classModel->where('school_id', $this->schoolId)->findAll(),
        ];

        return view('clerk/transfer_student', $data);
    }

    /**
     * Process the transfer
     */
    public function processTransfer(): RedirectResponse
    {
        $studentId  = $this->request->getPost('student_id');
        $newClassId = $this->request->getPost('new_class_id');

        if (!$studentId || !$newClassId) {
            return redirect()->back()->with('error', 'Invalid transfer data.');
        }

        $this->studentModel->update($studentId, ['current_class_id' => $newClassId]);

        return redirect()->to(base_url('clerk/viewClass/' . $newClassId))
                         ->with('success', 'Student transferred successfully.');
    }

    /**
     * Withdraw a student (Corrected to ensure status is saved)
     */
    /**
 * Withdraw a student (Matches DB Enum: 'Withdrawn')
 */
    public function withdrawStudent($studentId): RedirectResponse
    {
        $student = $this->studentModel->where(['id' => $studentId, 'school_id' => $this->schoolId])->first();

        if (!$student) {
            return redirect()->back()->with('error', 'Student not found.');
        }

        // We MUST use 'Withdrawn' (Capitalized) to match your DB Enum
        if ($this->studentModel->update($studentId, ['status' => 'Withdrawn'])) {
            return redirect()->to(base_url('clerk/viewClass/' . $student['current_class_id']))
                             ->with('success', $student['full_name'] . ' has been marked as withdrawn.');
        }

        return redirect()->back()->with('error', 'Failed to update status.');
    }

    /**
     * List all withdrawn students (Matches DB Enum: 'Withdrawn')
     */
    public function withdrawnStudents()
    {
        $data = [
            'title'    => 'Withdrawn Students',
            'students' => $this->studentModel
                               ->where(['school_id' => $this->schoolId, 'status' => 'Withdrawn'])
                               ->findAll()
        ];
        return view('clerk/withdrawn_list', $data);
    }

    /**
     * Re-enroll a student (Matches DB Enum: 'Active')
     */
    public function reEnroll($studentId): RedirectResponse
    {
        // We MUST use 'Active' (Capitalized) to match your DB Enum
        $this->studentModel->update($studentId, ['status' => 'Active']);
        return redirect()->to(base_url('clerk/withdrawnStudents'))->with('success', 'Student re-enrolled successfully.');
    }

    /**
     * Manage subjects
     */
    public function manageStudentSubjects($studentId)
    {
        $db = \Config\Database::connect();
        
        $student = $this->studentModel
            ->select('students.*, classes.class_name, classes.program_level, classes.program_level AS class_program')
            ->join('classes', 'classes.id = students.current_class_id')
            ->where(['students.id' => $studentId, 'students.school_id' => $this->schoolId])
            ->first();

        if (!$student) {
            return redirect()->back()->with('error', 'Student or Class information not found.');
        }

        $program = $student['program_level'] ?? '';

        $subjects = $db->table('subjects')
            ->where('school_id', $this->schoolId)
            ->where('program_level', $program) 
            ->get()->getResultArray();

        $enrolledIds = $db->table('student_subjects')
            ->where('student_id', $studentId)
            ->get()->getResultArray();

        return view('schooladmin/students/manage_subjects', [
            'title'    => 'Subject Enrollment',
            'student'  => $student,
            'subjects' => $subjects,
            'enrolled' => array_column($enrolledIds, 'subject_id')
        ]);
    }

    /**
     * Save subjects
     */
    public function saveStudentSubjects(): RedirectResponse
    {
        $db = \Config\Database::connect();
        $studentId = $this->request->getPost('student_id');
        $subjects  = $this->request->getPost('subjects') ?? [];

        $db->table('student_subjects')->where('student_id', $studentId)->delete();

        if (!empty($subjects)) {
            $data = [];
            foreach ($subjects as $subId) {
                $data[] = [
                    'student_id' => $studentId,
                    'subject_id' => $subId
                ];
            }
            $db->table('student_subjects')->insertBatch($data);
        }

        return redirect()->back()->with('success', 'Subject combination updated successfully.');
    }
}