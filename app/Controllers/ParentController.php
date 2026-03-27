<?php 

namespace App\Controllers;

use Dompdf\Dompdf;

class ParentController extends BaseController
{
    public function __construct()
    {
        // Simple middleware check in constructor
        if (session()->get('role') !== 'parent') {
            header('Location: ' . base_url('login'));
            exit();
        }
    }

    /**
     * Parent Dashboard - List of children and recent alerts
     */
    public function dashboard()
    {
        $db = \Config\Database::connect();
        $parentId = session()->get('user_id'); 
        $schoolId = session()->get('school_id');

        // 1. Fetch children linked to this parent
        $children = $db->table('student_parent_map')
            ->select('students.*, classes.class_name')
            ->join('students', 'students.id = student_parent_map.student_id')
            ->join('classes', 'classes.id = students.current_class_id', 'left')
            ->where('student_parent_map.parent_user_id', $parentId)
            ->get()->getResultArray();

        // 2. Fetch recent notifications
        $notifications = $db->table('notifications')
            ->where(['user_id' => $parentId, 'school_id' => $schoolId])
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->get()->getResultArray();

        return view('parent/dashboard', [
            'children'      => $children,
            'notifications' => $notifications,
            'title'         => 'Parent Dashboard'
        ]);
    }

    /**
     * Detailed Attendance View for a specific child
     */
    public function viewChildAttendance($studentId)
    {
        $db = \Config\Database::connect();
        $parentId = session()->get('user_id');
        $schoolId = session()->get('school_id');

        // Security: Ensure this parent is actually linked to this student
        $isLinked = $db->table('student_parent_map')
            ->where(['student_id' => $studentId, 'parent_user_id' => $parentId])
            ->countAllResults() > 0;

        if (!$isLinked) {
            return redirect()->to('parent/dashboard')->with('error', 'Access denied.');
        }

        // Get Filters from URL
        $subjectId = $this->request->getGet('subject');
        $fromDate  = $this->request->getGet('from');
        $toDate    = $this->request->getGet('to');

        // Base Student Info
        $student = $db->table('students')->where('id', $studentId)->get()->getRowArray();

        // Build Attendance Query
        $builder = $db->table('attendance')
            ->select('attendance.*, subjects.subject_name, users.full_name as teacher_name')
            ->join('subjects', 'subjects.id = attendance.subject_id', 'left')
            ->join('users', 'users.id = attendance.teacher_id', 'left')
            ->where('attendance.student_id', $studentId);

        if ($subjectId) $builder->where('attendance.subject_id', $subjectId);
        if ($fromDate)  $builder->where('attendance.attendance_date >=', $fromDate);
        if ($toDate)    $builder->where('attendance.attendance_date <=', $toDate);

        $attendance = $builder->orderBy('attendance_date', 'DESC')->get()->getResultArray();

        // Calculate Stats for Cards
        $total   = count($attendance);
        $present = count(array_filter($attendance, fn($r) => $r['status'] == 'present'));
        $absent  = count(array_filter($attendance, fn($r) => $r['status'] == 'absent'));
        $percent = ($total > 0) ? round(($present / $total) * 100, 1) : 0;

        return view('parent/attendance_details', [
            'student'    => $student,
            'attendance' => $attendance,
            'subjects'   => $db->table('subjects')->where('school_id', $schoolId)->get()->getResultArray(),
            'stats'      => [
                'total'      => $total,
                'present'    => $present,
                'absent'     => $absent,
                'percentage' => $percent
            ]
        ]);
    }

    /**
     * Generate PDF Report
     */
    public function downloadAttendancePdf($studentId)
    {
        $db = \Config\Database::connect();
        $schoolId = session()->get('school_id');

        $data['student']    = $db->table('students')->where('id', $studentId)->get()->getRowArray();
        $data['school']     = $db->table('schools')->where('id', $schoolId)->get()->getRowArray();
        $data['attendance'] = $db->table('attendance')
            ->select('attendance.*, subjects.subject_name')
            ->join('subjects', 'subjects.id = attendance.subject_id', 'left')
            ->where('student_id', $studentId)
            ->orderBy('attendance_date', 'DESC')
            ->get()->getResultArray();

        $dompdf = new Dompdf();
        $html = view('parent/attendance_pdf', $data);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream($data['student']['full_name'] . "_Attendance.pdf");
    }
}