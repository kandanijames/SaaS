<?php

namespace App\Controllers;

use App\Models\AssignmentModel;
use App\Models\StudentModel;

class Teacher extends BaseController
{
    public function __construct()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'teacher') {
            header('Location: ' . base_url('login'));
            exit();
        }
    }

    public function index()
    {
        $db = \Config\Database::connect();
        $teacherId = session()->get('id');
        $schoolId = session()->get('school_id');
        $today = date('Y-m-d');

        $currentYear = $db->table('academic_years')
            ->where(['school_id' => $schoolId, 'is_current' => 1])
            ->get()->getRow();

        if (!$currentYear) {
            return "Error: No active academic year found. Please contact Admin.";
        }

        $assignmentModel = new AssignmentModel();
        
        // Fetch assignments
        $assignments = $assignmentModel->select('class_assignments.*, classes.class_name, subjects.subject_name')
            ->join('classes', 'classes.id = class_assignments.class_id')
            ->join('subjects', 'subjects.id = class_assignments.subject_id', 'left')
            ->where([
                'teacher_id' => $teacherId,
                'academic_year_id' => $currentYear->id
            ])->findAll();

        // CHECK ATTENDANCE STATUS FOR EACH ASSIGNMENT
        foreach ($assignments as &$assign) {
            // Check if Subject Attendance was marked today
            $assign['subject_done'] = $db->table('attendance')
                ->where([
                    'subject_id' => $assign['subject_id'],
                    'class_id'   => $assign['class_id'],
                    'attendance_date' => $today
                ])->countAllResults() > 0;

            // Check if Daily Register was marked today
            $assign['daily_done'] = $db->table('attendance')
                ->where([
                    'subject_id' => null,
                    'class_id'   => $assign['class_id'],
                    'attendance_date' => $today
                ])->countAllResults() > 0;
        }

        $data = [
            'title'         => 'Teacher Dashboard',
            'currentYear'   => $currentYear,
            'myAssignments' => $assignments
        ];

        return view('teacher/dashboard', $data);
    }

    // --- ADDED THIS TO FIX YOUR 404 ERROR ---
    /**
     * Maps the 'teacher/my-classes' route to the dashboard logic
     */
    public function myClasses()
    {
        return $this->index();
    }

    // --- DAILY REGISTER METHODS (Whole Class) ---

    public function dailyRegister($classId)
    {
        $db = \Config\Database::connect();
        $schoolId = session()->get('school_id');

        $class = $db->table('classes')
            ->where(['id' => $classId, 'school_id' => $schoolId])
            ->get()->getRowArray();

        if (!$class) {
            return redirect()->to('teacher/dashboard')->with('error', 'Class not found.');
        }

        $studentModel = new StudentModel();
        $students = $studentModel->where([
            'current_class_id' => $classId,
            'school_id'        => $schoolId,
            'status'           => 'active'
        ])->orderBy('full_name', 'ASC')->findAll();

        $data = [
            'title'    => 'Daily Class Register',
            'class'    => $class,
            'students' => $students,
            'date'     => date('Y-m-d')
        ];

        return view('teacher/daily_register', $data);
    }

    public function saveDailyAttendance()
    {
        $db = \Config\Database::connect();
        $schoolId = session()->get('school_id');
        $teacherId = session()->get('id'); 
        
        $classId = $this->request->getPost('class_id');
        $statuses = $this->request->getPost('status'); 
        $remarks = $this->request->getPost('remarks');
        $date = date('Y-m-d');

        $ay = $db->table('academic_years')
                 ->where(['school_id' => $schoolId, 'is_current' => 1])
                 ->get()->getRow();

        if (!$ay) return redirect()->back()->with('error', 'Academic Year not set.');

        $db->transStart();

        foreach ($statuses as $studentId => $status) {
            $insertData = [
                'school_id'        => $schoolId,
                'academic_year_id' => $ay->id,
                'class_id'         => $classId,
                'subject_id'       => null, 
                'student_id'       => $studentId,
                'teacher_id'       => $teacherId,
                'status'           => $status,
                'remarks'          => $remarks[$studentId] ?? null,
                'attendance_date'  => $date
            ];

            $exists = $db->table('attendance')->where([
                'student_id'      => $studentId,
                'subject_id'      => null, 
                'attendance_date' => $date
            ])->get()->getRow();

            if ($exists) {
                $db->table('attendance')->where('id', $exists->id)->update($insertData);
            } else {
                $db->table('attendance')->insert($insertData);
            }
        }

        $db->transComplete();
        return redirect()->to('teacher/dashboard')->with('success', 'Daily register submitted successfully.');
    }

    // --- SUBJECT REGISTER METHODS (Filtered for IGCSE/A-Level) ---

    public function subjectRegister($assignmentId)
    {
        $db = \Config\Database::connect();
        $schoolId = session()->get('school_id');
        
        $currentYear = $db->table('academic_years')
            ->where(['school_id' => $schoolId, 'is_current' => 1])
            ->get()->getRow();

        $assignment = $db->table('class_assignments')
                ->select('class_assignments.*, classes.class_name, subjects.subject_name')
                ->join('classes', 'classes.id = class_assignments.class_id')
                ->join('subjects', 'subjects.id = class_assignments.subject_id')
                ->where(['class_assignments.id' => $assignmentId, 'class_assignments.school_id' => $schoolId])
                ->get()
                ->getRowArray();

        if (!$assignment) {
            return redirect()->to('teacher/dashboard')->with('error', 'Assignment not found.');
        }

        $students = $db->table('student_subjects')
            ->select('students.*')
            ->join('students', 'students.id = student_subjects.student_id')
            ->where([
                'student_subjects.subject_id'       => $assignment['subject_id'],
                'student_subjects.academic_year_id' => $currentYear->id,
                'students.status'                   => 'active'
            ])
            ->orderBy('students.full_name', 'ASC')
            ->get()->getResultArray();

        $data = [
            'title'      => 'Subject Register',
            'assignment' => $assignment,
            'students'   => $students,
            'date'       => date('Y-m-d')
        ];

        return view('teacher/subject_register', $data);
    }

    public function saveSubjectAttendance()
    {
        $db = \Config\Database::connect();
        $schoolId = session()->get('school_id');
        $teacherId = session()->get('id'); 
        
        $classId = $this->request->getPost('class_id');
        $subjectId = $this->request->getPost('subject_id');
        $statuses = $this->request->getPost('status'); 
        $remarks = $this->request->getPost('remarks');
        $date = date('Y-m-d');

        $ay = $db->table('academic_years')
                 ->where(['school_id' => $schoolId, 'is_current' => 1])
                 ->get()->getRow();

        if (!$ay) return redirect()->back()->with('error', 'Academic Year not set.');

        $db->transStart();

        foreach ($statuses as $studentId => $status) {
            $insertData = [
                'school_id'        => $schoolId,
                'academic_year_id' => $ay->id,
                'class_id'         => $classId,
                'subject_id'       => $subjectId,
                'student_id'       => $studentId,
                'teacher_id'       => $teacherId,
                'status'           => $status,
                'remarks'          => $remarks[$studentId] ?? null,
                'attendance_date'  => $date
            ];

            $exists = $db->table('attendance')->where([
                'student_id'      => $studentId,
                'subject_id'      => $subjectId,
                'attendance_date' => $date
            ])->get()->getRow();

            if ($exists) {
                $db->table('attendance')->where('id', $exists->id)->update($insertData);
            } else {
                $db->table('attendance')->insert($insertData);
            }

            if ($status === 'absent') {
                $this->notifyParent($studentId, $subjectId);
            }
        }

        $db->transComplete();
        return redirect()->to('teacher/dashboard')->with('success', 'Subject attendance submitted!');
    }

    public function absenceReport()
    {
        $db = \Config\Database::connect();
        $teacherId = session()->get('id');
        $schoolId = session()->get('school_id');
        $today = date('Y-m-d');

        $absentees = $db->table('attendance')
            ->select('attendance.*, students.full_name, students.admission_number, classes.class_name, subjects.subject_name')
            ->join('students', 'students.id = attendance.student_id')
            ->join('classes', 'classes.id = attendance.class_id')
            ->join('subjects', 'subjects.id = attendance.subject_id', 'left')
            ->where([
                'attendance.teacher_id' => $teacherId,
                'attendance.school_id'  => $schoolId,
                'attendance.status'     => 'absent',
                'attendance.attendance_date' => $today
            ])
            ->orderBy('classes.class_name', 'ASC')
            ->get()->getResultArray();

        $data = [
            'title'     => 'Today\'s Absence Report',
            'absentees' => $absentees,
            'today'     => $today
        ];

        return view('teacher/absence_report', $data);
    }

    private function notifyParent($studentId, $subjectId)
    {
        if (empty($subjectId)) return;

        $db = \Config\Database::connect();
        
        $data = $db->table('student_parent_map')
            ->select('users.id as parent_id, users.phone, users.full_name as parent_name, students.full_name as student_name, subjects.subject_name')
            ->join('students', 'students.id = student_parent_map.student_id')
            ->join('users', 'users.id = student_parent_map.parent_user_id')
            ->join('subjects', 'subjects.id = ' . $db->escape($subjectId))
            ->where('student_parent_map.student_id', $studentId)
            ->get()->getRow();

        if ($data && !empty($data->phone)) {
            $messageBody = "Attendance Alert: Dear {$data->parent_name}, {$data->student_name} was marked ABSENT for {$data->subject_name} today.";

            $db->table('notifications')->insert([
                'school_id'    => session()->get('school_id'),
                'user_id'      => $data->parent_id,
                'phone_number' => $data->phone,
                'message'      => $messageBody,
                'status'       => 'logged',
                'created_at'   => date('Y-m-d H:i:s')
            ]);
        }
    }
}