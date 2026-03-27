<?php

namespace App\Controllers;

use App\Models\SchoolModel;
use App\Models\ClassModel;
use App\Models\UserModel;
use App\Models\SubjectModel;
use App\Models\AcademicYearModel;
use App\Models\StudentModel;
use App\Models\AssignmentModel;
use App\Models\TermModel;
use App\Models\ExamBlueprintModel; 
use App\Models\ProgramModel;

class SchoolAdmin extends BaseController
{
    protected $schoolModel;
    protected $classModel;
    protected $userModel;
    protected $subjectModel;
    protected $ayModel;
    protected $studentModel;
    protected $assignmentModel;
    protected $termModel;
    protected $blueprintModel; 
    protected $schoolId;

    public function __construct()
    {
        $this->schoolModel     = new SchoolModel();
        $this->classModel      = new ClassModel();
        $this->userModel       = new UserModel();
        $this->subjectModel    = new SubjectModel();
        $this->ayModel         = new AcademicYearModel();
        $this->studentModel    = new StudentModel();
        $this->assignmentModel = new AssignmentModel();
        $this->termModel       = new TermModel();
        $this->blueprintModel  = new ExamBlueprintModel(); 

        $role = session()->get('role');
        if (!session()->get('isLoggedIn') || !in_array($role, ['schooladmin', 'clerk'])) {
            header("Location: " . base_url('login'));
            exit();
        }

        $this->schoolId = session()->get('school_id');
    }

    public function index()
    {
        if (!$this->schoolId) return redirect()->to(base_url('login'));
        $db = \Config\Database::connect();
        $studentCount = $this->studentModel->where(['school_id' => $this->schoolId, 'status' => 'Active'])->countAllResults();
        $programStats = ['Early Years' => 0, 'Primary' => 0, 'Lower Secondary' => 0, 'IGCSE' => 0, 'A-Level' => 0];
        $programCounts = $db->table('students')
            ->select('classes.program_level, COUNT(students.id) as count')
            ->join('classes', 'classes.id = students.current_class_id')
            ->where(['students.school_id' => $this->schoolId, 'students.status' => 'Active'])
            ->groupBy('classes.program_level')->get()->getResultArray();
        foreach ($programCounts as $row) {
            if (array_key_exists($row['program_level'], $programStats)) $programStats[$row['program_level']] = $row['count'];
        }
        $data = [
            'title' => 'School Dashboard',
            'school' => $this->schoolModel->find($this->schoolId),
            'student_count' => $studentCount,
            'program_stats' => $programStats,
            'teacher_count' => $this->userModel->where(['school_id' => $this->schoolId, 'role' => 'teacher'])->countAllResults(),
            'subject_count' => $this->subjectModel->where('school_id', $this->schoolId)->countAllResults(),
        ];
        return view('schooladmin/dashboard', $data);
    }

    /* --- STAFF MANAGEMENT --- */

    public function users()
    {
        helper(['form']);
        $search = $this->request->getGet('search');
        $role = $this->request->getGet('role');
        $available_roles = $this->userModel->where('school_id', $this->schoolId)->distinct()->findColumn('role') ?? [];
        $builder = $this->userModel->where('school_id', $this->schoolId);
        if (!empty($role)) $builder->where('role', $role);
        if (!empty($search)) {
            $builder->groupStart()->like('full_name', $search)->orLike('email', $search)->groupEnd();
        }
        $data = [
            'title' => 'Staff Management',
            'users' => $builder->paginate(10), 
            'pager' => $this->userModel->pager,
            'search' => $search,
            'role_filter' => $role,
            'available_roles' => $available_roles 
        ];
        return view('schooladmin/users/index', $data);
    }

    public function editUser($id)
    {
        $user = $this->userModel->where(['id' => $id, 'school_id' => $this->schoolId])->first();
        if (!$user) return redirect()->to(base_url('schooladmin/users'))->with('error', 'User not found.');
        $data = ['title' => 'Edit Staff Member', 'user' => $user, 'roles' => ['teacher', 'clerk', 'schooladmin', 'parent']];
        return view('schooladmin/users/edit', $data);
    }

    public function updateUser($id)
    {
        $userData = [
            'full_name' => $this->request->getPost('full_name'),
            'email' => $this->request->getPost('email'),
            'role' => $this->request->getPost('role'),
            'status' => $this->request->getPost('status'),
        ];
        $password = $this->request->getPost('password');
        if (!empty($password)) $userData['password'] = password_hash($password, PASSWORD_DEFAULT);
        $this->userModel->update($id, $userData);
        return redirect()->to(base_url('schooladmin/users'))->with('success', 'User updated successfully.');
    }

    public function addUser()
    {
        return view('schooladmin/users/add', ['title' => 'Add New Staff']);
    }

    public function saveUser()
    {
        $password = $this->request->getPost('password');
        $data = [
            'school_id' => $this->schoolId,
            'full_name' => $this->request->getPost('full_name'),
            'email' => $this->request->getPost('email'),
            'username' => $this->request->getPost('username'),
            'password' => password_hash($password, PASSWORD_DEFAULT),
            'role' => $this->request->getPost('role'), 
        ];
        $this->userModel->insert($data);
        return redirect()->to(base_url('schooladmin/users'))->with('success', 'User created successfully.');
    }

    /* --- STUDENT ADMISSION --- */

    public function addStudent()
    {
        $data = [
            'title' => 'Student Admission',
            'school' => $this->schoolModel->find($this->schoolId),
            'classes' => $this->classModel->where('school_id', $this->schoolId)->findAll(),
        ];
        return view('schooladmin/add_student', $data);
    }

    public function saveStudent()
    {
        $db = \Config\Database::connect();
        $currentYear = $this->ayModel->where(['school_id' => $this->schoolId, 'is_current' => 1])->first();
        if (!$currentYear) return redirect()->back()->withInput()->with('error', 'Set an Active Academic Year first.');
        
        $yearLabel = substr($currentYear['year_name'], 0, 4);
        $school = $this->schoolModel->find($this->schoolId);
        $words = explode(" ", $school['school_name']);
        $initials = "";
        foreach ($words as $w) { if (!empty($w)) $initials .= strtoupper($w[0]); }
        $gender = $this->request->getPost('gender');
        $gChar = ($gender == 'Male') ? 'M' : 'F';
        $pattern = "{$initials}/{$yearLabel}/%";
        $count = $db->table('students')->where('school_id', $this->schoolId)->where("admission_number LIKE '$pattern'")->countAllResults();
        $newSequence = str_pad($count + 1, 5, '0', STR_PAD_LEFT);
        $generatedAdmNo = "{$initials}/{$yearLabel}/{$gChar}/{$newSequence}";

        $db->transStart();
        $parentEmail = trim($this->request->getPost('parent_email'));
        $parent = $this->userModel->where('email', $parentEmail)->first();
        $parentId = $parent ? $parent['id'] : $this->userModel->insert([
            'school_id' => $this->schoolId,
            'full_name' => $this->request->getPost('parent_name'),
            'email' => $parentEmail,
            'password' => password_hash('parent123', PASSWORD_DEFAULT),
            'role' => 'parent',
            'phone' => $this->request->getPost('parent_phone'),
            'status' => 'Active' 
        ]);

        $studentId = $this->studentModel->insert([
            'school_id' => $this->schoolId,
            'admission_number' => $generatedAdmNo,
            'full_name' => $this->request->getPost('student_name'),
            'date_of_birth' => $this->request->getPost('dob'),
            'gender' => $gender,
            'current_class_id' => $this->request->getPost('class_id'),
            'status' => 'Active' 
        ]);

        $db->table('student_parent_map')->insert(['student_id' => $studentId, 'parent_user_id' => $parentId, 'relationship_type' => $this->request->getPost('relationship')]);
        $db->transComplete();

        if ($db->transStatus() === FALSE) return redirect()->back()->withInput()->with('error', 'Failed to register student.');
        $path = (session()->get('role') === 'clerk') ? 'clerk' : 'schooladmin/students';
        return redirect()->to(base_url($path))->with('success', "Admitted. Adm No: $generatedAdmNo");
    }

    /* --- CLASS & TEACHER MANAGEMENT --- */

    public function manageClasses()
    {
        $data = ['title' => 'Manage Classes', 'school' => $this->schoolModel->find($this->schoolId), 'classes' => $this->classModel->getClassesBySchool($this->schoolId)];
        return view('schooladmin/classes', $data);
    }

    public function saveClass()
    {
        if (!$this->validate(['program_level' => 'required', 'class_name' => 'required'])) return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        $this->classModel->save(['id' => $this->request->getPost('id'), 'school_id' => $this->schoolId, 'program_level' => $this->request->getPost('program_level'), 'class_name' => $this->request->getPost('class_name')]);
        return redirect()->to(base_url('schooladmin/classes'))->with('success', 'Class saved.');
    }

    public function manageTeachers()
    {
        $data = ['title' => 'Manage Teachers', 'school' => $this->schoolModel->find($this->schoolId), 'teachers' => $this->userModel->where(['school_id' => $this->schoolId, 'role' => 'teacher'])->findAll()];
        return view('schooladmin/teachers', $data);
    }

    public function saveTeacher()
    {
        $id = $this->request->getPost('id');
        $rules = ['full_name' => 'required|min_length[3]', 'email' => "required|valid_email|is_unique[users.email,id,{$id}]"];
        if (!$id) $rules['password'] = 'required|min_length[6]';
        if (!$this->validate($rules)) return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        $saveData = ['id' => $id, 'school_id' => $this->schoolId, 'full_name' => $this->request->getPost('full_name'), 'email' => $this->request->getPost('email'), 'role' => 'teacher'];
        if (!empty($this->request->getPost('password'))) $saveData['password'] = password_hash($this->request->getPost('password'), PASSWORD_DEFAULT);
        $this->userModel->save($saveData);
        return redirect()->to(base_url('schooladmin/teachers'))->with('success', 'Teacher saved.');
    }

    /* --- ACADEMIC SETTINGS --- */

    public function manageAcademicYears()
    {
        $data = ['title' => 'Academic Settings', 'school' => $this->schoolModel->find($this->schoolId), 'years' => $this->ayModel->where('school_id', $this->schoolId)->orderBy('start_date', 'DESC')->findAll()];
        return view('schooladmin/academic_years', $data);
    }

    public function saveAcademicYear()
    {
        $id = $this->request->getPost('id');
        $isCurrent = $this->request->getPost('is_current') ? 1 : 0;
        if ($isCurrent == 1) $this->ayModel->where('school_id', $this->schoolId)->set(['is_current' => 0])->update();
        $this->ayModel->save(['id' => $id, 'school_id' => $this->schoolId, 'year_name' => $this->request->getPost('year_name'), 'start_date' => $this->request->getPost('start_date'), 'end_date' => $this->request->getPost('end_date'), 'is_current' => $isCurrent]);
        if ($isCurrent == 1) {
            $current = $this->ayModel->where(['school_id' => $this->schoolId, 'is_current' => 1])->first();
            if ($current) session()->set('current_year_id', $current['id']);
        }
        return redirect()->to(base_url('schooladmin/academic-years'))->with('success', 'Academic year updated.');
    }

    /* --- SUBJECTS & ASSIGNMENTS --- */

    public function manageSubjects()
    {
        $programModel = new ProgramModel();
        $data = [
            'title' => 'Manage Subjects', 
            'school' => $this->schoolModel->find($this->schoolId), 
            'subjects' => $this->subjectModel->where('school_id', $this->schoolId)->findAll(),
            'programs' => $programModel->findAll()
        ];
        return view('schooladmin/subjects', $data);
    }

    public function saveSubject()
    {
        $saveData = [
            'id' => $this->request->getPost('id'),
            'school_id' => $this->schoolId,
            'subject_name' => $this->request->getPost('subject_name'),
            'subject_code' => $this->request->getPost('subject_code'),
            'program_id' => $this->request->getPost('program_id'),
            'program_level' => $this->request->getPost('program_level'),
            'afl_count' => $this->request->getPost('afl_count'), 
            'exam_count' => $this->request->getPost('exam_count'),
        ];
        $this->subjectModel->save($saveData);
        return redirect()->to(base_url('schooladmin/subjects'))->with('success', 'Subject saved.');
    }

    public function deleteSubject($id)
    {
        $this->subjectModel->where(['id' => $id, 'school_id' => $this->schoolId])->delete();
        return redirect()->to(base_url('schooladmin/subjects'))->with('success', 'Subject deleted.');
    }

    public function manageAssignments()
    {
        $currentYear = $this->ayModel->where(['school_id' => $this->schoolId, 'is_current' => 1])->first();
        if (!$currentYear) return redirect()->to(base_url('schooladmin/academic-years'))->with('error', 'Set Current Year first.');
        $data = [
            'title' => 'Class Assignments',
            'school' => $this->schoolModel->find($this->schoolId),
            'currentYear' => (object)$currentYear,
            'assignments' => $this->assignmentModel->getFullAssignments($this->schoolId, $currentYear['id']),
            'teachers' => $this->userModel->where(['school_id' => $this->schoolId, 'role' => 'teacher'])->findAll(),
            'classes' => $this->classModel->where('school_id', $this->schoolId)->findAll(),
            'subjects' => $this->subjectModel->where('school_id', $this->schoolId)->findAll(),
        ];
        return view('schooladmin/assignments', $data);
    }

    public function saveAssignment()
    {
        $this->assignmentModel->save([
            'id' => $this->request->getPost('id'),
            'school_id' => $this->schoolId,
            'academic_year_id' => $this->request->getPost('academic_year_id'),
            'class_id' => $this->request->getPost('class_id'),
            'teacher_id' => $this->request->getPost('teacher_id'),
            'subject_id' => $this->request->getPost('subject_id') ?: null,
            'is_class_teacher' => $this->request->getPost('is_class_teacher') ? 1 : 0
        ]);
        return redirect()->to(base_url('schooladmin/assignments'))->with('success', 'Assignment updated.');
    }

    /* --- EXAM MANAGEMENT (CAMBRIDGE BLUEPRINTS) --- */

    public function setupBlueprint() 
    {
        $programModel = new ProgramModel();
        $data = [
            'programs' => $programModel->findAll(),
            'subjects' => $this->subjectModel->select('id, subject_name, program_id')->findAll(),
        ];
        return view('schooladmin/exams/setup_blueprint', $data);
    }

    public function saveBlueprint()
    {
        $db = \Config\Database::connect();
        $components = $this->request->getPost('components');
        
        if (empty($components)) {
            return redirect()->back()->with('error', 'You must add at least one component to the blueprint.');
        }

        $db->transStart(); 
        $headerData = [
            'program_id'  => $this->request->getPost('program_id'),
            'subject_id'  => $this->request->getPost('subject_id'),
            'exam_series' => $this->request->getPost('exam_series'),
            'route'        => $this->request->getPost('route') ?? 'N/A',
            'school_id'   => $this->schoolId,
        ];

        $db->table('exam_blueprints')->insert($headerData);
        $blueprintId = $db->insertID();

        foreach ($components as $comp) {
            $db->table('blueprint_components')->insert([
                'blueprint_id'   => $blueprintId,
                'component_name' => $comp['name'],
                'weight'          => $comp['weight'],
                'ao1'             => $comp['ao1'] ?: 0,
                'ao2'             => $comp['ao2'] ?: 0,
                'ao3'             => $comp['ao3'] ?: 0,
            ]);
        }
        $db->transComplete(); 

        return redirect()->to(base_url('schooladmin/blueprints'))->with('success', 'Blueprint locked successfully!');
    }

    public function listBlueprints()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('exam_blueprints eb')
            ->select('eb.*, p.program_name, s.subject_name')
            ->join('programs p', 'p.id = eb.program_id')
            ->join('subjects s', 's.id = eb.subject_id')
            ->where('eb.school_id', $this->schoolId)
            ->orderBy('eb.created_at', 'DESC');
        
        $blueprints = $builder->get()->getResultArray();

        foreach ($blueprints as &$bp) {
            $bp['components'] = $db->table('blueprint_components')->where('blueprint_id', $bp['id'])->get()->getResultArray();
        }

        return view('schooladmin/exams/list_blueprints', ['blueprints' => $blueprints]);
    }

    public function viewBlueprint($id)
    {
        $db = \Config\Database::connect();
        $blueprint = $db->table('exam_blueprints eb')
            ->select('eb.*, p.program_name, s.subject_name')
            ->join('programs p', 'p.id = eb.program_id')
            ->join('subjects s', 's.id = eb.subject_id')
            ->where(['eb.id' => $id, 'eb.school_id' => $this->schoolId])
            ->get()->getRowArray();

        if (!$blueprint) return redirect()->to(base_url('schooladmin/blueprints'))->with('error', 'Not found.');

        $blueprint['components'] = $db->table('blueprint_components')->where('blueprint_id', $id)->get()->getResultArray();

        return view('schooladmin/exams/view_blueprint', ['bp' => $blueprint]);
    }

    public function deleteBlueprint($id)
    {
        $db = \Config\Database::connect();
        $db->transStart();
        $db->table('blueprint_components')->where('blueprint_id', $id)->delete();
        $db->table('exam_blueprints')->where(['id' => $id, 'school_id' => $this->schoolId])->delete();
        $db->transComplete();

        return redirect()->to(base_url('schooladmin/blueprints'))->with('success', 'Blueprint deleted.');
    }

    public function cloneBlueprint($id)
    {
        $db = \Config\Database::connect();
        
        // 1. Get the original blueprint
        $original = $db->table('exam_blueprints')->where(['id' => $id, 'school_id' => $this->schoolId])->get()->getRowArray();
        
        if (!$original) {
            return redirect()->back()->with('error', 'Original blueprint not found.');
        }

        // 2. Get the original components
        $components = $db->table('blueprint_components')->where('blueprint_id', $id)->get()->getResultArray();

        $db->transStart();

        // 3. Insert new header (cloned)
        $newHeader = $original;
        unset($newHeader['id']); // Remove old ID
        unset($newHeader['created_at']);
        $newHeader['exam_series'] = $original['exam_series'] . ' (Copy)'; 
        
        $db->table('exam_blueprints')->insert($newHeader);
        $newId = $db->insertID();

        // 4. Insert new components linked to the new ID
        foreach ($components as $comp) {
            unset($comp['id']); // Remove old component ID
            $comp['blueprint_id'] = $newId;
            $db->table('blueprint_components')->insert($comp);
        }

        $db->transComplete();

        if ($db->transStatus() === FALSE) {
            return redirect()->to(base_url('schooladmin/blueprints'))->with('error', 'Cloning failed.');
        }

        return redirect()->to(base_url('schooladmin/blueprints'))->with('success', 'Blueprint cloned! You can now edit the name.');
    }

    public function editBlueprint($id)
    {
        $db = \Config\Database::connect();
        $blueprint = $db->table('exam_blueprints')->where(['id' => $id, 'school_id' => $this->schoolId])->get()->getRowArray();
        
        if (!$blueprint) return redirect()->to(base_url('schooladmin/blueprints'))->with('error', 'Not found.');

        $data = [
            'title'     => 'Edit Blueprint',
            'programs'  => (new \App\Models\ProgramModel())->findAll(),
            'subjects'  => $this->subjectModel->where('school_id', $this->schoolId)->findAll(),
            'blueprint' => $blueprint,
            'components'=> $db->table('blueprint_components')->where('blueprint_id', $id)->get()->getResultArray()
        ];

        return view('schooladmin/exams/edit_blueprint', $data);
    }

    public function updateBlueprint($id)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        // 1. Update Header
        $db->table('exam_blueprints')->where('id', $id)->update([
            'program_id'  => $this->request->getPost('program_id'),
            'subject_id'  => $this->request->getPost('subject_id'),
            'exam_series' => $this->request->getPost('exam_series'),
            'route'       => $this->request->getPost('route') ?: 'N/A'
        ]);

        // 2. Clear old components and insert new ones
        $db->table('blueprint_components')->where('blueprint_id', $id)->delete();
        
        $components = $this->request->getPost('components');
        foreach ($components as $comp) {
            $db->table('blueprint_components')->insert([
                'blueprint_id'   => $id,
                'component_name' => $comp['name'],
                'weight'         => $comp['weight'],
                'ao1'            => $comp['ao1'] ?: 0,
                'ao2'            => $comp['ao2'] ?: 0,
                'ao3'            => $comp['ao3'] ?: 0,
            ]);
        }

        $db->transComplete();
        return redirect()->to(base_url('schooladmin/blueprints'))->with('success', 'Blueprint updated.');
    }
}